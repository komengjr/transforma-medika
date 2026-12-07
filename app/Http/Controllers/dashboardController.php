<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class dashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        return view('dashboard', ['akses' => '213']);
        // return view('dashboard.index',['akses'=>'213']);
    }
    public function profile()
    {
        return view('dashboard.profile', ['akses' => 123]);
    }
    public function setting()
    {
        return view('dashboard.setting');
    }
    public function news()
    {
        return view('dashboard.news');
    }
    public function actifity()
    {
        return view('dashboard.actifity');
    }
    public function app_check_menu(Request $request)
    {
        $cek = DB::table('z_menu_super')->where('menu_super_code', $request->code)->first();
        if ($cek) {
            return url('console/' . $request->code . '/dashboard');
        } else {
            return route('dashboard.home');
        }
    }
    public function dashboard_all($id)
    {
        if ($id == 'hrm') {
            return view('app-hrm.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'medical') {
            return view('application.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'accounting') {
            return view('app-accounting.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'inventaris') {
            return view('app-inventaris.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'logistik') {
            return view('app-logistik.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'pembelian') {
            return view('app-pembelian.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'supplier') {
            return view('app-supplier.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'brodcast') {
            return view('app-brodcast.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'farmasi') {
            $today = now()->toDateString();

            $transaksiHariIni = DB::table('farm_order_data')
                ->whereDate('farm_order_data_date', $today)
                ->count();

            $omzetHariIni = (float) DB::table('farm_order_data_list as l')
                ->join('farm_order_data as o', 'o.farm_order_data_code', '=', 'l.farm_order_data_code')
                ->whereDate('o.farm_order_data_date', $today)
                ->sum(DB::raw('(COALESCE(l.farm_order_data_list_price, 0) * COALESCE(l.farm_order_data_list_qty, 0)) + COALESCE(l.farm_order_data_list_jasa, 0)'));

            $belumPostJurnal = DB::table('farm_order_data as o')
                ->leftJoin('farm_jurnal_umum as j', function ($join) {
                    $join->on('j.farm_jurnal_ref_code', '=', 'o.farm_order_data_code')
                        ->where('j.farm_jurnal_tipe', '=', 'PENJUALAN')
                        ->where('j.farm_jurnal_status', '!=', 'VOID');
                })
                ->whereNull('j.id_jurnal')
                ->count();

            $stokAlertList = DB::table('farm_data_obat as o')
                ->leftJoin('farm_gudang_stok as st', function ($join) {
                    $join->on('st.farm_data_obat_code', '=', 'o.farm_data_obat_code')
                        ->where('st.farm_gudang_code', '=', 'GDG-UTAMA');
                })
                ->select('o.farm_data_obat_code', 'o.farm_data_obat_name', DB::raw('COALESCE(SUM(st.farm_stok_qty), 0) as stok_katalog'))
                ->groupBy('o.farm_data_obat_code', 'o.farm_data_obat_name')
                ->havingRaw('COALESCE(SUM(st.farm_stok_qty), 0) <= 10')
                ->orderBy('stok_katalog')
                ->limit(6)
                ->get();

            $recentOrders = DB::table('farm_order_data as o')
                ->orderByDesc('o.farm_order_data_date')
                ->orderByDesc('o.created_at')
                ->limit(5)
                ->get()
                ->map(function ($ord) {
                    $ord->total_nominal = (float) DB::table('farm_order_data_list')
                        ->where('farm_order_data_code', $ord->farm_order_data_code)
                        ->sum(DB::raw('(COALESCE(farm_order_data_list_price, 0) * COALESCE(farm_order_data_list_qty, 0)) + COALESCE(farm_order_data_list_jasa, 0)'));

                    $ord->is_posted_jurnal = DB::table('farm_jurnal_umum')
                        ->where('farm_jurnal_ref_code', $ord->farm_order_data_code)
                        ->where('farm_jurnal_tipe', 'PENJUALAN')
                        ->where('farm_jurnal_status', '!=', 'VOID')
                        ->exists();

                    return $ord;
                });

            $chartLabels = [];
            $chartValues = [];
            for ($i = 6; $i >= 0; $i--) {
                $dt = now()->subDays($i);
                $chartLabels[] = $dt->format('d M');
                $chartValues[] = (float) DB::table('farm_order_data_list as l')
                    ->join('farm_order_data as o', 'o.farm_order_data_code', '=', 'l.farm_order_data_code')
                    ->whereDate('o.farm_order_data_date', $dt->toDateString())
                    ->sum(DB::raw('(COALESCE(l.farm_order_data_list_price, 0) * COALESCE(l.farm_order_data_list_qty, 0)) + COALESCE(l.farm_order_data_list_jasa, 0)'));
            }
            return view('app-farmasi.dashboard', [
                'akses'            => $id,
                'code'             => $id,
                'omzetHariIni'     => $omzetHariIni,
                'transaksiHariIni' => $transaksiHariIni,
                'itemStokMenipis'  => $stokAlertList->count(),
                'belumPostJurnal'  => $belumPostJurnal,
                'recentOrders'     => $recentOrders,
                'stokAlertList'    => $stokAlertList,
                'chartLabels'      => $chartLabels,
                'chartValues'      => $chartValues,
            ]);
        } elseif ($id == 'movie') {
            return view('app-movie.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'news') {
            return view('app-news.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'event') {
            return view('app-event.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'koperasi') {
            return view('app-koperasi.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'photobooth') {
            return view('app-photobooth.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'brain-test') {
            return view('app-brain-test.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'qc-lab') {
            return view('app-qc-lab.dashboard', ['akses' => $id, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function dashboard_medica() {}
}
