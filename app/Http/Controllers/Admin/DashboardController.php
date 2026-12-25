<?php
namespace App\Http\Controllers\Admin;

use App\Exports\DestinasiExport;
use App\Http\Controllers\Controller;
use App\Models\{Destinasi, PemesananTiket, Popularitas};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index()
    {
        // grafik kunjungan 12 bulan terakhir (tiket lunas/selesai)
        $grafik = PemesananTiket::whereIn('status', ['lunas', 'selesai'])
            ->where('tanggal_kunjungan', '>=', now()->subMonths(11)->startOfMonth())
            ->select(DB::raw("DATE_FORMAT(tanggal_kunjungan,'%Y-%m') as bulan"), DB::raw('SUM(jumlah_tiket) as total'))
            ->groupBy('bulan')->orderBy('bulan')->pluck('total', 'bulan');

        return view('admin.dashboard', [
            'grafik' => $grafik,
            'populer' => Popularitas::with('destinasi')->orderBy('peringkat')->take(10)->get(),
            'ringkas' => [
                'destinasi' => Destinasi::count(),
                'pemesanan' => PemesananTiket::count(),
                'pendapatan' => PemesananTiket::whereIn('status', ['lunas', 'selesai'])->sum('total_bayar'),
            ],
        ]);
    }

    public function pdf()
    {
        $data = Destinasi::with('kategori', 'popularitas')->get()->sortBy(fn ($d) => $d->popularitas->peringkat ?? 9999);
        return Pdf::loadView('laporan.destinasi_pdf', ['data' => $data, 'tanggal' => now()])->download('laporan-destinasi.pdf');
    }

    public function excel() { return Excel::download(new DestinasiExport, 'laporan-destinasi.xlsx'); }
}
