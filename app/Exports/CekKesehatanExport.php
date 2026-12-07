<?php

namespace App\Exports;

use App\Models\CekKesehatan;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CekKesehatanExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private int $no = 0;

    public function __construct(
        private ?string $dari = null,
        private ?string $sampai = null,
        private ?string $status = null,
        private ?string $statusKesehatan = null,
        private ?int $userId = null,
        private ?int $cekId = null,
    ) {}

    public function query(): Builder
    {
        return CekKesehatan::query()
            ->with(['user.siswa', 'petugas'])
            ->when($this->cekId, fn ($q, $id) => $q->whereKey($id))
            ->when($this->userId, fn ($q, $uid) => $q->where('user_id', $uid))
            ->when($this->dari, fn ($q, $d) => $q->whereDate('tanggal_periksa', '>=', $d))
            ->when($this->sampai, fn ($q, $s) => $q->whereDate('tanggal_periksa', '<=', $s))
            ->when($this->status, fn ($q, $st) => $q->where('status', $st))
            ->when($this->statusKesehatan, fn ($q, $sk) => $q->where('status_kesehatan', $sk))
            ->orderBy('tanggal_periksa');
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Periksa',
            'NIS',
            'Nama Siswa',
            'Rombel',
            'Rayon',
            'Keperluan',
            'Tinggi Badan (cm)',
            'Berat Badan (kg)',
            'Lingkar Perut (cm)',
            'Lingkar Lengan (cm)',
            'IMT',
            'Kategori Gizi',
            'Status Kesehatan',
            'Catatan / Saran Petugas',
            'Petugas Pemeriksa',
            'Status',
        ];
    }

    public function map($c): array
    {
        return [
            ++$this->no,
            ($c->tanggal_periksa ?? $c->created_at)?->format('d/m/Y H:i') ?? '-',
            $c->user->siswa->nis ?? '-',
            $c->user->name ?? '-',
            $c->user->siswa->rombel ?? '-',
            $c->user->siswa->rayon ?? '-',
            $c->keperluan ?? '-',
            $c->tinggi_badan !== null ? number_format($c->tinggi_badan, 1) : '-',
            $c->berat_badan !== null ? number_format($c->berat_badan, 1) : '-',
            $c->lingkar_perut !== null ? number_format($c->lingkar_perut, 1) : '-',
            $c->lingkar_lengan !== null ? number_format($c->lingkar_lengan, 1) : '-',
            $c->imt !== null ? number_format($c->imt, 2) : '-',
            $c->kategori_gizi ?? '-',
            $c->status_kesehatan ?? '-',
            $c->catatan_petugas ?? '-',
            $c->petugas->name ?? '-',
            $c->status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '059669']],
            ],
        ];
    }

    public function title(): string
    {
        return 'Cek Kesehatan';
    }
}
