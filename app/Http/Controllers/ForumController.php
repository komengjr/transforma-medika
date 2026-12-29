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
            'access_code'  => ['required', 'string', 'max:64'],
            'mac_address'  => [
                'nullable',
                'string',
                'max:32',
                'regex:/^([0-9A-Fa-f]{2}[:-]){5}[0-9A-Fa-f]{2}$|^([0-9A-Fa-f]{12})$/',
            ],
        ], [
            'access_code.required' => 'Kode masuk forum wajib diisi.',
            'mac_address.regex'    => 'Format MAC address tidak valid (contoh: AA:BB:CC:DD:EE:FF).',
        ]);

        $providedCode = trim($validated['access_code']);

        $validAccessCode = DB::table('forum_access_codes')
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->get()
            ->first(function ($row) use ($providedCode) {
                return Hash::check($providedCode, $row->code_hash);
            });

        if (!$validAccessCode) {
            return back()
                ->withInput($request->except('access_code'))
                ->withErrors(['access_code' => 'Kode masuk forum tidak valid atau sudah kedaluwarsa.']);
        }

        $detectedIp = $request->ip() ?? '0.0.0.0';
        $displayName = trim($validated['display_name']);
        $normalizedMac = null;

        if (!empty($validated['mac_address'])) {
            $hex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $validated['mac_address']));
            $normalizedMac = implode(':', str_split($hex, 2));
        }

        $token = $request->cookie('forum_device_token') ?: hash('sha256', Str::uuid() . '|' . $detectedIp);
        $uaHash = hash('sha256', (string) $request->userAgent());

        $device = ForumDevice::where('device_token', $token)
            ->when($normalizedMac, function ($q) use ($normalizedMac) {
                $q->orWhere('mac_address', $normalizedMac);
            })
            ->first();

        if ($device) {
            $device->update([
                'display_name'    => $displayName,
                'ip_address'      => $detectedIp,
                'mac_address'     => $normalizedMac ? $normalizedMac : $device->mac_address,
                'user_agent_hash' => $uaHash,
                'is_online'       => true,
                'last_seen_at'    => now(),
            ]);
        } else {
            $device = ForumDevice::create([
                'display_name'    => $displayName,
                'ip_address'      => $detectedIp,
                'mac_address'     => $normalizedMac,
                'device_token'    => $token,
                'user_agent_hash' => $uaHash,
                'is_online'       => true,
                'last_seen_at'    => now(),
            ]);
        }

        // Set perangkat lama milik user/perangkat yang sama menjadi offline
        ForumDevice::where('id', '!=', $device->id)
            ->where(function ($q) use ($token, $normalizedMac, $displayName) {
                $q->where('device_token', $token)
                    ->orWhere('display_name', $displayName);

                if ($normalizedMac) {
                    $q->orWhere('mac_address', $normalizedMac);
                }
            })
            ->update(['is_online' => false]);

        $request->session()->put('forum_verified_device_id', $device->id);
        $request->session()->put('forum_access_code_id', (int) $validAccessCode->id);

        $slug = trim((string) ($validAccessCode->channel ?: 'code_' . $validAccessCode->id));
        $request->session()->put('forum_locked_channel', $slug);

        return redirect()
            ->route('forum.index')
            ->cookie('forum_device_token', $device->device_token, 60 * 24 * 30, null, null, request()->isSecure(), true);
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
        $device = $this->resolveCurrentDevice($request);
        if ($device) {
            $device->update(['is_online' => false]);
        }

        $request->session()->forget([
            'forum_verified_device_id',
            'forum_access_code_id',
            'forum_locked_channel',
        ]);

        return redirect()
            ->route('forum.index')
            ->withoutCookie('forum_device_token');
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

    private function resolveCurrentDevice(Request $request): ?ForumDevice
    {
        $token = $request->cookie('forum_device_token');
        $verifiedId = (int) $request->session()->get('forum_verified_device_id', 0);

        if (!$token || $verifiedId <= 0) {
            return null;
        }

        return ForumDevice::where('id', $verifiedId)
            ->where('device_token', $token)
            ->first();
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
