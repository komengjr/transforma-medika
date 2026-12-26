<?php

namespace App\Http\Controllers\inventaris;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use Maatwebsite\Excel\Facades\Excel;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;

class MasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function url_akses($akses, $id)
    {
        $data = DB::table('z_menu_user')
            ->join('z_menu_sub', 'z_menu_sub.menu_sub_code', '=', 'z_menu_user.menu_sub_code')
            ->join('z_menu', 'z_menu.menu_code', '=', 'z_menu_sub.menu_code')
            ->where('z_menu.menu_super_code', $id)
            ->where('z_menu_user.menu_sub_code', $akses)
            ->where('z_menu_user.access_code', Auth::user()->access_code)->first();
        if ($data) {
            return true;
        } else {
            return false;
        }
    }
    public function url_akses_sub($akses, $id)
    {
        $data = DB::table('z_menu_user_sub')
            ->join('z_menu_sub_main', 'z_menu_sub_main.menu_main_sub_code', '=', 'z_menu_user_sub.menu_main_sub_code')
            ->join('z_menu_sub', 'z_menu_sub.menu_sub_code', '=', 'z_menu_sub_main.menu_sub_code')
            ->join('z_menu', 'z_menu.menu_code', '=', 'z_menu_sub.menu_code')
            ->where('z_menu.menu_super_code', $id)
            ->where('z_menu_user_sub.menu_main_sub_code', $akses)
            ->where('z_menu_user_sub.access_code', Auth::user()->access_code)->first();
        if ($data) {
            return true;
        } else {
            return false;
        }
    }
    // MASTER BARANG
    public function master_barang($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $data = DB::table('inv_data_master')->where('inv_data_master_cabang', Auth::user()->access_cabang)->get();
            return view('app-inventaris.master.master-barang', ['akses' => $akses, 'code' => $id, 'data' => $data]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function master_barang_add(Request $request)
    {
        $class = DB::table('inv_data_class')->get();
        $loc = DB::table('inv_data_location')
            ->join('inv_master_location', 'inv_master_location.inv_master_location_code', '=', 'inv_data_location.inv_master_location_code')->get();
        return view('app-inventaris.master.master-barang.form-add-barang', [
            'class' => $class,
            'loc' => $loc,
        ]);
    }
    public function master_barang_add_upload_gambar(Request $request)
    {
        $receiver = new FileReceiver('file', $request, HandlerFactory::classFromRequest($request));
        if (!$receiver->isUploaded()) {
            // file not uploaded
        }
        $fileReceived = $receiver->receive(); // receive file
        if ($fileReceived->isFinished()) { // file uploading is complete / all chunks are uploaded
            $file = $fileReceived->getFile(); // get file
            $extension = $file->getClientOriginalExtension();
            $fileName = str_replace('.' . $extension, '', $file->getClientOriginalName()); //file name without extenstion
            $fileName .= '_' . md5(time()) . '.' . $extension; // a unique file name
            $disk = Storage::disk(config('filesystems.default'));
            $path = $disk->putFileAs('public/inventaris/data_barang/' . auth::user()->access_cabang, $file, $fileName);
            // $path1 = $disk('videos', $file, $fileName);
            // delete chunked file
            unlink($file->getPathname());
            return [
                'path' => Storage::url('inventaris/data_barang/' . auth::user()->access_cabang . '/' . $fileName),
                'filename' => $fileName
            ];
        }
        // otherwise return percentage informatoin
        $handler = $fileReceived->handler();
        return [
            'done' => $handler->getPercentageDone(),
            'status' => true
        ];
    }
    public function master_barang_add_save_data(Request $request)
    {
        // $entitas = DB::table('tbl_entitas_cabang')
        //     ->join('tbl_cabang', 'tbl_cabang.kd_entitas_cabang', '=', 'tbl_entitas_cabang.kd_entitas_cabang')
        //     ->join('tbl_setting_cabang', 'tbl_setting_cabang.kd_cabang', '=', 'tbl_cabang.kd_cabang')
        //     ->where('tbl_setting_cabang.kd_cabang', Auth::user()->access_cabang)->first();
        $total = DB::table('inv_data_master')->where('inv_data_master_cabang', Auth::user()->access_cabang)->count();
        // $lokasi = DB::table('tbl_nomor_ruangan_cabang')->where('id_nomor_ruangan_cbaang', $request->lokasi)->first();
        $nilai = preg_replace("/[^0-9]/", "", $request->harga_perolehan);
        if ($request->link == null) {
            $link = null;
        } else {
            $link = 'inventaris/data_barang/' . Auth::user()->access_cabang . '/' . $request->link;
        }
        DB::table('inv_data_master')->insert([
            'inv_data_master_code' => Auth::user()->access_cabang . '' . date('Ymdhis') . '' . str_pad($total + 1, 4, '0', STR_PAD_LEFT),
            'inv_data_master_name' => $request->nama_barang,
            'inv_data_location_code' => $request->lokasi,
            'id_inv_data_class_code' => $request->klasifikasi,
            // 'inventaris_data_number' => 'no belum dibuat',
            'inv_data_master_aset' => $request->jenis,
            'inv_data_master_harga' => $nilai,
            'inv_data_master_merk' => $request->merk,
            'inv_data_master_type' => $request->type,
            'inv_data_master_seri' => $request->seri,
            'inv_data_master_status' => 0,
            'inv_data_master_tgl_beli' => $request->tgl_beli,
            'inv_data_master_cabang' => Auth::user()->access_cabang,
            'inv_data_master_no' => $total + 1,
            'inv_data_master_file' => $link,
            'inv_data_master_supplier' => $request->suplier,
            'created_at' => now(),
        ]);
        return 'Sukses';
    }
    // MASTER LOKASI
    public function menu_master_lokasi($akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $locations = Schema::hasTable('inv_master_location')
            ? DB::table('inv_master_location as ml')
            ->select(
                'ml.*',
                Schema::hasTable('inv_data_location')
                    ? DB::raw('(SELECT COUNT(*) FROM inv_data_location dl WHERE dl.inv_master_location_code = ml.inv_master_location_code) as total_sub_lokasi')
                    : DB::raw('0 as total_sub_lokasi')
            )
            ->orderBy('ml.inv_master_location_code')
            ->get()
            : collect();

        return view('app-inventaris.master.master-lokasi', [
            'akses'     => $akses,
            'code'      => $id,
            'locations' => $locations,
        ]);
    }
    public function store_master_lokasi(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'inv_master_location_code'   => 'required|string|max:100|unique:inv_master_location,inv_master_location_code',
            'inv_master_location_name'   => 'required|string|max:255',
            'inv_master_location_status' => 'required|in:AKTIF,NONAKTIF',
        ], [
            'inv_master_location_code.required' => 'Kode master lokasi wajib diisi.',
            'inv_master_location_code.unique'   => 'Kode master lokasi sudah digunakan.',
            'inv_master_location_name.required' => 'Nama master lokasi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        DB::table('inv_master_location')->insert([
            'inv_master_location_code'   => strtoupper(trim($request->inv_master_location_code)),
            'inv_master_location_name'   => trim($request->inv_master_location_name),
            'inv_master_location_status' => $request->inv_master_location_status,
            'created_at'                 => now(),
            'updated_at'                 => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Master lokasi berhasil ditambahkan.',
        ]);
    }
    public function update_master_lokasi(Request $request, $akses, $id, $locationId)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $existing = DB::table('inv_master_location')
            ->where('id_inv_master_location', $locationId)
            ->first();

        if (!$existing) {
            return response()->json(['success' => false, 'message' => 'Data master lokasi tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'inv_master_location_code'   => [
                'required',
                'string',
                'max:100',
                Rule::unique('inv_master_location', 'inv_master_location_code')
                    ->ignore($locationId, 'id_inv_master_location'),
            ],
            'inv_master_location_name'   => 'required|string|max:255',
            'inv_master_location_status' => 'required|in:AKTIF,NONAKTIF',
        ], [
            'inv_master_location_code.unique' => 'Kode master lokasi sudah digunakan data lain.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $newCode = strtoupper(trim($request->inv_master_location_code));

        DB::beginTransaction();
        try {
            DB::table('inv_master_location')
                ->where('id_inv_master_location', $locationId)
                ->update([
                    'inv_master_location_code'   => $newCode,
                    'inv_master_location_name'   => trim($request->inv_master_location_name),
                    'inv_master_location_status' => $request->inv_master_location_status,
                    'updated_at'                 => now(),
                ]);

            // Sinkronkan kode relasi di inv_data_location jika kode master berubah
            if ($existing->inv_master_location_code !== $newCode && Schema::hasTable('inv_data_location')) {
                DB::table('inv_data_location')
                    ->where('inv_master_location_code', $existing->inv_master_location_code)
                    ->update([
                        'inv_master_location_code' => $newCode,
                        'updated_at'               => now(),
                    ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Master lokasi berhasil diperbarui.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
    public function destroy_master_lokasi($akses, $id, $locationId)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $existing = DB::table('inv_master_location')
            ->where('id_inv_master_location', $locationId)
            ->first();

        if (!$existing) {
            return response()->json(['success' => false, 'message' => 'Data master lokasi tidak ditemukan.'], 404);
        }

        if (Schema::hasTable('inv_data_location')) {
            $dipakai = DB::table('inv_data_location')
                ->where('inv_master_location_code', $existing->inv_master_location_code)
                ->count();

            if ($dipakai > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Tidak dapat dihapus karena masih dipakai oleh {$dipakai} sub-lokasi.",
                ], 422);
            }
        }

        DB::table('inv_master_location')
            ->where('id_inv_master_location', $locationId)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Master lokasi berhasil dihapus.',
        ]);
    }
    public function master_barang_show_data(Request $request)
    {
        $draw       = (int) $request->get('draw', 1);
        $start      = (int) $request->get('start', 0);
        $rowperpage = (int) $request->get('length', 10);

        $columnIndex_arr = $request->get('order', []);
        $columnName_arr  = $request->get('columns', []);
        $search_arr      = $request->get('search', []);

        $columnIndex     = $columnIndex_arr[0]['column'] ?? 0;
        $columnSortOrder = strtolower($columnIndex_arr[0]['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $searchValue     = trim($search_arr['value'] ?? '');

        $cabang = Auth::user()->access_cabang;

        // Mapping kolom DataTables ke kolom tabel inv_data_master
        $sortableColumns = [
            'id'              => 'id_inv_data_master',
            'nama_barang'     => 'inv_data_master_name',
            'no_inventaris'   => 'inv_data_master_code',
            'kd_inventaris'   => 'id_inv_data_class_code',
            'merk'            => 'inv_data_master_merk',
            'tglbeli'         => 'inv_data_master_tgl_beli',
            'harga_perolehan' => 'inv_data_master_harga',
            'kd_lokasi'       => 'inv_data_location_code',
            'status'          => 'inv_data_master_status',
        ];

        $dtColName = $columnName_arr[$columnIndex]['data'] ?? null;
        $orderByCol = $sortableColumns[$dtColName] ?? 'id_inv_data_master';

        // Total records per cabang
        $totalRecords = DB::table('inv_data_master')
            ->where('inv_data_master_cabang', $cabang)
            ->count();

        // Base query dengan filter cabang & pencarian
        $baseQuery = DB::table('inv_data_master')
            ->where('inv_data_master_cabang', $cabang);

        if ($searchValue !== '') {
            $baseQuery->where(function ($query) use ($searchValue) {
                $query->where('inv_data_master_name', 'like', '%' . $searchValue . '%')
                    ->orWhere('inv_data_master_code', 'like', '%' . $searchValue . '%')
                    ->orWhere('id_inv_data_class_code', 'like', '%' . $searchValue . '%')
                    ->orWhere('inv_data_master_merk', 'like', '%' . $searchValue . '%')
                    ->orWhere('inv_data_master_type', 'like', '%' . $searchValue . '%')
                    ->orWhere('inv_data_master_seri', 'like', '%' . $searchValue . '%')
                    ->orWhere('inv_data_location_code', 'like', '%' . $searchValue . '%');
            });
        }

        $totalRecordswithFilter = (clone $baseQuery)->count();

        $recordsQuery = (clone $baseQuery)
            ->select('inv_data_master.*')
            ->orderBy($orderByCol, $columnSortOrder);

        if ($rowperpage > 0) {
            $recordsQuery->skip($start)->take($rowperpage);
        }

        $records = $recordsQuery->get();

        $data_arr = [];
        $no = $start + 1;

        foreach ($records as $record) {
            $nama_barang   = e($record->inv_data_master_name ?? '-');
            $kd_lokasi     = e($record->inv_data_location_code ?? '-');
            $no_inventaris = '<span class="font-mono-code">' . e($record->inv_data_master_code ?? '-') . '</span>';
            $kd_inventaris = '<span class="font-mono-code">' . e($record->id_inv_data_class_code ?? '-') . '</span>';

            $hargaVal        = is_numeric($record->inv_data_master_harga) ? (float) $record->inv_data_master_harga : 0;
            $harga_perolehan = '<span class="font-mono-code fw-bold text-warning">Rp ' . number_format($hargaVal, 0, ',', '.') . '</span>';

            $merkParts = array_filter([
                $record->inv_data_master_merk ?? null,
                $record->inv_data_master_type ?? null,
                $record->inv_data_master_seri ?? null,
            ], fn($val) => trim((string) $val) !== '');

            $merk = !empty($merkParts)
                ? implode('<br>', array_map('e', $merkParts))
                : '<span class="text-muted">-</span>';

            $tglbeli = !empty($record->inv_data_master_tgl_beli)
                ? '<span class="font-mono-code">' . date('d-m-Y', strtotime($record->inv_data_master_tgl_beli)) . '</span>'
                : '<span class="text-muted">-</span>';

            $button = '<div class="btn-group" role="group">
                        <button class="btn btn-sm btn-falcon-primary dropdown-toggle" id="btnActionBarang' . (int) $record->id_inv_data_master . '"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="btnActionBarang' . (int) $record->id_inv_data_master . '">
                            <button class="dropdown-item" type="button" data-bs-toggle="modal"
                                data-bs-target="#modal-master-barang-xl" id="button-update-barang"
                                data-code="' . e($record->inv_data_master_code ?? $record->inv_data_location_code) . '">
                                <i class="far fa-edit me-2 text-primary"></i>Edit Barang
                            </button>
                            <div class="dropdown-divider"></div>
                            <button class="dropdown-item" type="button" data-bs-toggle="modal"
                                data-bs-target="#modal-cabang" id="button-data-barang-cabang"
                                data-code="' . e($record->inv_data_location_code) . '">
                                <i class="fas fa-file-import me-2 text-success"></i>Import Excel
                            </button>
                        </div>
                    </div>';

            if (empty($record->inv_data_master_file)) {
                $gambar = '<img src="' . asset('img/app.png') . '" alt="' . $nama_barang . '" class="img-thumbnail" style="width:44px;height:44px;object-fit:cover;border-radius:8px;" />';
            } else {
                $gambar = '<img src="' . Storage::url($record->inv_data_master_file) . '" alt="' . $nama_barang . '" class="img-thumbnail" style="width:44px;height:44px;object-fit:cover;border-radius:8px;" />';
            }

            if ((string) $record->inv_data_master_status === '1') {
                $status = '<span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Aktif</span>';
            } else {
                $status = '<span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">Belum Aktif</span>';
            }

            $data_arr[] = [
                'id'              => '<span class="font-mono-code fw-semibold">' . $no++ . '</span>',
                'gambar'          => $gambar,
                'nama_barang'     => '<span class="fw-bold">' . $nama_barang . '</span>',
                'no_inventaris'   => $no_inventaris,
                'kd_inventaris'   => $kd_inventaris,
                'merk'            => $merk,
                'tglbeli'         => $tglbeli,
                'harga_perolehan' => $harga_perolehan,
                'kd_lokasi'       => '<span class="font-mono-code">' . $kd_lokasi . '</span>',
                'status'          => $status,
                'btn'             => $button,
            ];
        }

        return response()->json([
            'draw'                 => $draw,
            'iTotalRecords'        => $totalRecords,
            'iTotalDisplayRecords' => $totalRecordswithFilter,
            'aaData'               => $data_arr,
        ]);
    }
    // PENERIMAAN NOTA
    public function inventaris_penerimaan_nota($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            return view('app-inventaris.keuangan.penerimaan-nota', ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function inventaris_penerimaan_nota_add(Request $request)
    {
        $data = DB::table('inv_data_master')->where('inv_data_master_cabang', Auth::user()->access_cabang)->where('inv_data_master_status', 0)->get();
        $supp = DB::table('master_supplier')->get();
        $inv = DB::table('inv_data_invoice')->count();
        $code = 'INV' . date('Ymd') . str_pad($inv + 1, 4, '0', STR_PAD_LEFT);
        return view('app-inventaris.keuangan.form.form-add-nota', ['data' => $data, 'supp' => $supp, 'code' => $code]);
    }
    public function inventaris_penerimaan_nota_add_barang(Request $request)
    {
        return 123;
    }
    public function inventaris_penerimaan_nota_save(Request $request)
    {
        return 123;
    }
    public function master_barang_edit(Request $request)
    {
        $code = $request->input('code');
        $data = DB::table('inv_data_master')
            ->where('inv_data_master_code', $code)
            ->where('inv_data_master_cabang', Auth::user()->access_cabang)
            ->first();
        if (!$data) {
            return response('<div class="alert alert-danger m-3 rounded-3">Data barang tidak ditemukan.</div>', 404);
        }
        $class = DB::table('inv_data_class')
            ->orderBy('id_inv_data_class_name', 'asc')
            ->get();
        $locations = DB::table('inv_data_location')
            ->orderBy('inv_data_location_name', 'asc')
            ->get();
        return view('app-inventaris.master.master-barang.form-edit-barang', compact('data', 'class', 'locations'));
    }
    public function master_barang_update_save_data(Request $request)
    {
        $code = $request->input('code');
        $existing = DB::table('inv_data_master')
            ->where('inv_data_master_code', $code)
            ->where('inv_data_master_cabang', Auth::user()->access_cabang)
            ->first();
        if (!$existing) {
            return response()->json([
                'status'  => false,
                'message' => 'Data barang tidak ditemukan atau akses ditolak.'
            ], 404);
        }
        // Bersihkan format Rupiah menjadi angka bulat untuk kolom bigInteger
        $hargaClean = preg_replace('/[^0-9]/', '', (string) $request->input('harga_perolehan'));
        $updateData = [
            'inv_data_master_name'     => $request->input('nama_barang'),
            'inv_data_location_code'   => $request->input('lokasi'),
            'id_inv_data_class_code'   => $request->input('klasifikasi'),
            'inv_data_master_merk'     => $request->input('merk') ?? '',
            'inv_data_master_type'     => $request->input('type') ?? '',
            'inv_data_master_seri'     => $request->input('seri') ?? '',
            'inv_data_master_aset'     => (int) $request->input('jenis', $existing->inv_data_master_aset),
            'inv_data_master_tgl_beli' => $request->input('tgl_beli'),
            'inv_data_master_harga'    => $hargaClean !== '' ? (int) $hargaClean : 0,
            'inv_data_master_no'       => $request->input('no_barang') ?? $existing->inv_data_master_no,
            'inv_data_master_supplier' => $request->input('suplier') ?? '',
            'inv_data_master_status'   => (string) $request->input('status', $existing->inv_data_master_status),
            'updated_at'               => now(),
        ];
        if ($request->filled('link')) {
            if (!empty($existing->inv_data_master_file) && Storage::exists($existing->inv_data_master_file)) {
                Storage::delete($existing->inv_data_master_file);
            }
            $updateData['inv_data_master_file'] = $request->input('link');
        }
        DB::table('inv_data_master')
            ->where('inv_data_master_code', $code)
            ->where('inv_data_master_cabang', Auth::user()->access_cabang)
            ->update($updateData);
        return response()->json([
            'status'  => true,
            'message' => 'Data barang inventaris berhasil diperbarui.'
        ]);
    }
}
