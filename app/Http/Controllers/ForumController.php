<?php

namespace App\Http\Controllers;

use App\Models\ForumDevice;
use App\Models\ForumMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ForumController extends Controller
{
    private array $stickers = [
        'thumbs_up' => ['label' => 'Mantap', 'emoji' => '👍', 'accent' => 'from-sky-500/25 to-blue-600/25'],
        'rocket'    => ['label' => 'Gas', 'emoji' => '🚀', 'accent' => 'from-indigo-500/25 to-violet-600/25'],
        'check'     => ['label' => 'Done', 'emoji' => '✅', 'accent' => 'from-emerald-500/25 to-teal-600/25'],
        'bug'       => ['label' => 'Bug', 'emoji' => '🐞', 'accent' => 'from-rose-500/25 to-orange-600/25'],
        'coffee'    => ['label' => 'Ngopi', 'emoji' => '☕', 'accent' => 'from-amber-500/25 to-yellow-600/25'],
        'heart'     => ['label' => 'Support', 'emoji' => '💙', 'accent' => 'from-cyan-500/25 to-sky-600/25'],
    ];

    public function index(Request $request)
    {
        $detectedIp = $request->ip() ?? '0.0.0.0';
        $channels = $this->getChannels($request);
        $channelKeys = array_keys($channels);

        $requestedChannel = (string) $request->get('channel', '');
        $lockedChannel = (string) $request->session()->get('forum_locked_channel', '');

        $channel = in_array($requestedChannel, $channelKeys, true)
            ? $requestedChannel
            : ($lockedChannel !== '' && in_array($lockedChannel, $channelKeys, true) ? $lockedChannel : $channelKeys[0]);

        $device = $this->resolveCurrentDevice($request);

        $messages = collect();
        $onlineDevices = collect();

        if ($device) {
            $device->update([
                'ip_address'   => $detectedIp,
                'is_online'    => true,
                'last_seen_at' => now(),
            ]);

            $messages = ForumMessage::with(['device', 'replyTo.device'])
                ->where('channel', $channel)
                ->latest()
                ->take(60)
                ->get()
                ->reverse()
                ->values();

            $onlineDevices = $this->getOnlineDevices();
        }

        return view('forum.index', [
            'device'        => $device,
            'detectedIp'    => $detectedIp,
            'channels'      => $channels,
            'stickers'      => $this->stickers,
            'activeChannel' => $channel,
            'messages'      => $messages,
            'onlineDevices' => $onlineDevices,
        ]);
    }

    public function messages(Request $request)
    {
        $device = $this->resolveCurrentDevice($request);
        if (!$device) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $channels = $this->getChannels($request);
        $channelKeys = array_keys($channels);

        $channel = in_array($request->get('channel'), $channelKeys, true)
            ? $request->get('channel')
            : $channelKeys[0];
        $afterId = (int) $request->get('after_id', 0);

        $device->update([
            'ip_address'   => $request->ip() ?? $device->ip_address,
            'is_online'    => true,
            'last_seen_at' => now(),
        ]);

        $query = ForumMessage::with(['device', 'replyTo.device'])
            ->where('channel', $channel)
            ->orderBy('id');

        if ($afterId > 0) {
            $query->where('id', '>', $afterId);
        } else {
            $query->latest()->take(60);
        }

        $rows = $query->get();
        if ($afterId === 0) {
            $rows = $rows->reverse()->values();
        }

        $onlineDevices = $this->getOnlineDevices()
            ->map(function ($d) {
                return [
                    'id'           => $d->id,
                    'display_name' => $d->display_name,
                    'ip_address'   => $d->ip_address,
                    'mac_address'  => $d->mac_address,
                    'is_online'    => (bool) $d->is_online,
                ];
            });

        return response()->json([
            'current_device_id' => $device->id,
            'online_devices'    => $onlineDevices,
            'messages'          => $rows->map(function (ForumMessage $m) {
                return $this->formatMessage($m);
            }),
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'min:2', 'max:60'],
            'access_code'  => ['required', 'string', 'max:100'],
            'mac_address'  => ['nullable', 'string', 'max:32'],
        ]);

        $rawCode        = trim($validated['access_code']);
        $normalizedCode = strtoupper($rawCode);
        $shaRaw         = hash('sha256', $rawCode);
        $shaUpper       = hash('sha256', $normalizedCode);

        // Ambil semua kode akses yang aktif dan belum kedaluwarsa
        $activeCodes = DB::table('forum_access_codes')
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->get();

        if ($activeCodes->isEmpty()) {
            return back()
                ->withInput($request->except('access_code'))
                ->with('error', 'Belum ada kode akses forum yang aktif di sistem.');
        }

        $matchedCode = null;

        foreach ($activeCodes as $row) {
            $storedHash = (string) $row->code_hash;

            // 1. Cek jika hash di DB format bcrypt / argon ($2y$, $2a$, $argon2...)
            if (
                str_starts_with($storedHash, '$2y$')
                || str_starts_with($storedHash, '$2a$')
                || str_starts_with($storedHash, '$argon2')
            ) {
                if (Hash::check($rawCode, $storedHash) || Hash::check($normalizedCode, $storedHash)) {
                    $matchedCode = $row;
                    break;
                }
            }

            // 2. Cek jika hash di DB format SHA-256 (64 karakter hex)
            if (strlen($storedHash) === 64 && ctype_xdigit($storedHash)) {
                $lowerStored = strtolower($storedHash);
                if (hash_equals($lowerStored, $shaRaw) || hash_equals($lowerStored, $shaUpper)) {
                    $matchedCode = $row;
                    break;
                }
            }
        }

        if (!$matchedCode) {
            return back()
                ->withInput($request->except('access_code'))
                ->with('error', 'Kode masuk forum salah, nonaktif, atau sudah kedaluwarsa.');
        }

        // Simpan / perbarui perangkat
        $token = $request->cookie('forum_device_token') ?: Str::random(64);
        $ip    = $request->ip() ?? '0.0.0.0';
        $mac   = !empty($validated['mac_address']) ? strtoupper(trim($validated['mac_address'])) : null;

        $device = ForumDevice::updateOrCreate(
            ['device_token' => $token],
            [
                'display_name'    => trim($validated['display_name']),
                'ip_address'      => $ip,
                'mac_address'     => $mac,
                'user_agent_hash' => hash('sha256', (string) $request->userAgent()),
                'last_seen_at'    => now(),
                'is_online'       => true,
            ]
        );

        // Kunci channel jika kode akses punya kolom channel terisi (misal 'web' / 'umum')
        if (!empty($matchedCode->channel)) {
            $request->session()->put('forum_locked_channel', $matchedCode->channel);
        } else {
            $request->session()->forget('forum_locked_channel');
        }

        $request->session()->put('forum_device_id', $device->id);

        return redirect()
            ->route('forum.index')
            ->withCookie(cookie('forum_device_token', $token, 60 * 24 * 30)); // 30 hari
    }

    public function storeMessage(Request $request)
    {
        $device = $this->resolveCurrentDevice($request);
        if (!$device) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('forum.index')->with('error', 'Masukkan kode akses & daftarkan perangkat Anda terlebih dahulu.');
        }

        $channels = $this->getChannels($request);
        $channelKeys = array_keys($channels);
        $fallbackChannel = $channelKeys[0];

        $validated = $request->validate([
            'channel'      => ['required', Rule::in($channelKeys)],
            'type'         => ['nullable', 'in:text,sticker'],
            'sticker_code' => ['nullable', 'string', 'max:40'],
            'body'         => ['nullable', 'string', 'max:2000'],
            'reply_to_id'  => [
                'nullable',
                'integer',
                Rule::exists('forum_messages', 'id')->where(function ($q) use ($request, $fallbackChannel) {
                    $q->where('channel', $request->input('channel', $fallbackChannel));
                }),
            ],
        ]);

        $type = $validated['type'] ?? 'text';
        $stickerCode = null;
        $body = null;

        if ($type === 'sticker') {
            $code = $validated['sticker_code'] ?? '';
            if (!array_key_exists($code, $this->stickers)) {
                return response()->json(['message' => 'Stiker tidak valid.'], 422);
            }
            $stickerCode = $code;
        } else {
            $body = trim((string) ($validated['body'] ?? ''));
            if ($body === '') {
                return response()->json(['message' => 'Pesan tidak boleh kosong.'], 422);
            }
        }

        $msg = ForumMessage::create([
            'forum_device_id' => $device->id,
            'reply_to_id'     => $validated['reply_to_id'] ?? null,
            'channel'         => $validated['channel'],
            'type'            => $type,
            'sticker_code'    => $stickerCode,
            'body'            => $body,
        ]);

        $msg->load(['device', 'replyTo.device']);

        $device->update([
            'ip_address'   => $request->ip() ?? $device->ip_address,
            'is_online'    => true,
            'last_seen_at' => now(),
        ]);

        $payload = $this->formatMessage($msg);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $payload], 201);
        }

        return redirect()->route('forum.index', ['channel' => $validated['channel']]);
    }

    public function leave(Request $request)
    {
        $sessionDeviceId = $request->session()->get('forum_device_id');
        $cookieToken     = (string) ($request->cookie('forum_device_token') ?: $request->session()->get('forum_device_token', ''));

        if ($sessionDeviceId) {
            ForumDevice::where('id', $sessionDeviceId)->update([
                'is_online'    => false,
                'last_seen_at' => now(),
            ]);
        } elseif ($cookieToken !== '') {
            ForumDevice::where('device_token', $cookieToken)->update([
                'is_online'    => false,
                'last_seen_at' => now(),
            ]);
        }

        $request->session()->forget([
            'forum_device_id',
            'forum_device_token',
            'forum_locked_channel',
        ]);
        $request->session()->regenerateToken();

        $cookieConfig = config('session');
        $expiredCookie = cookie(
            'forum_device_token',
            '',
            -2628000,
            $cookieConfig['path'] ?? '/',
            $cookieConfig['domain'] ?? null,
            (bool) ($cookieConfig['secure'] ?? false),
            true,
            false,
            $cookieConfig['same_site'] ?? 'lax'
        );

        return redirect()
            ->route('forum.index')
            ->withCookie($expiredCookie);
    }

    private function formatMessage(ForumMessage $m): array
    {
        $sticker = $m->sticker_code && isset($this->stickers[$m->sticker_code])
            ? $this->stickers[$m->sticker_code]
            : null;

        $replyData = null;
        if ($m->replyTo) {
            $parent = $m->replyTo;
            $parentSticker = $parent->sticker_code && isset($this->stickers[$parent->sticker_code])
                ? $this->stickers[$parent->sticker_code]
                : null;

            $preview = $parent->type === 'sticker' && $parentSticker
                ? 'Stiker ' . $parentSticker['emoji'] . ' ' . $parentSticker['label']
                : mb_strimwidth((string) $parent->body, 0, 120, '...');

            $replyData = [
                'id'          => $parent->id,
                'sender_name' => optional($parent->device)->display_name ?? 'User',
                'preview'     => $preview,
            ];
        }

        return [
            'id'              => $m->id,
            'forum_device_id' => $m->forum_device_id,
            'sender_name'     => optional($m->device)->display_name ?? 'User',
            'sender_ip'       => optional($m->device)->ip_address ?? '',
            'channel'         => $m->channel,
            'type'            => $m->type ? $m->type : 'text',
            'sticker_code'    => $m->sticker_code,
            'sticker'         => $sticker,
            'body'            => $m->body,
            'reply_to'        => $replyData,
            'time'            => $m->created_at ? $m->created_at->format('H:i') : now()->format('H:i'),
        ];
    }

    protected function resolveCurrentDevice(Request $request): ?ForumDevice
    {
        $sessionDeviceId = $request->session()->get('forum_device_id');
        if ($sessionDeviceId) {
            $device = ForumDevice::find($sessionDeviceId);
            if ($device) {
                return $device;
            }
        }

        $token = (string) ($request->cookie('forum_device_token') ?: $request->session()->get('forum_device_token', ''));
        if ($token !== '') {
            $device = ForumDevice::where('device_token', $token)->first();
            if ($device) {
                $request->session()->put('forum_device_id', $device->id);
                return $device;
            }
        }

        return null;
    }

    private function getOnlineDevices()
    {
        return ForumDevice::where('is_online', true)
            ->where('last_seen_at', '>=', now()->subMinutes(5))
            ->orderByDesc('last_seen_at')
            ->take(20)
            ->get();
    }

    private function getChannels(Request $request): array
    {
        $accessCodeId = (int) $request->session()->get('forum_access_code_id', 0);

        $query = DB::table('forum_access_codes')
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });

        if ($accessCodeId > 0) {
            $query->where('id', $accessCodeId);
        }

        $rows = $query->orderBy('id')->get(['id', 'channel', 'label']);

        $channels = [];
        foreach ($rows as $row) {
            $slug = trim((string) ($row->channel ?: 'code_' . $row->id));
            $label = trim((string) ($row->label ?: $slug));
            $channels[$slug] = $label;
        }

        if (empty($channels)) {
            return ['umum' => 'Umum'];
        }

        return $channels;
    }
}
