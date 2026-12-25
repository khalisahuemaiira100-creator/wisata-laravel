<?php
namespace App\Exports;

use App\Models\Destinasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DestinasiExport implements FromCollection, WithHeadings
{
    public function headings(): array
    {
        return ['Peringkat', 'Destinasi', 'Kategori', 'Jumlah View', 'Jumlah Kunjungan', 'Rata-rata Rating', 'Total Tiket Lunas'];
    }
    public function collection()
    {
        return Destinasi::with('kategori', 'popularitas')->withSum(['pemesanan as tiket_lunas' => fn ($q) => $q->whereIn('status', ['lunas', 'selesai'])], 'jumlah_tiket')
            ->get()->sortBy(fn ($d) => $d->popularitas->peringkat ?? 9999)->map(fn ($d) => [
                $d->popularitas->peringkat ?? '-', $d->nama_destinasi, $d->kategori->nama_kategori,
                $d->popularitas->jumlah_view ?? 0, $d->popularitas->jumlah_kunjungan ?? 0,
                $d->popularitas->rata_rating ?? 0, $d->tiket_lunas ?? 0,
            ])->values();
    }
}
