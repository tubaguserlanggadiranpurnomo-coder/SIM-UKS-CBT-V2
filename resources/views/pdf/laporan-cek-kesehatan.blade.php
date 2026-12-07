<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Cek Kesehatan Siswa</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: Arial, sans-serif; font-size: 9pt; color: #333; line-height: 1.3; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 14pt; text-transform: uppercase; }
        .header h2 { margin: 2px 0 0; font-size: 12pt; color: #047857; }
        .header p { margin: 2px 0 0; font-size: 8pt; color: #666; }
        .title { text-align: center; font-size: 11pt; font-weight: bold; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ddd; padding: 5px; text-align: left; }
        th { background-color: #f3f4f6; font-size: 8pt; text-transform: uppercase; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 20px; float: right; text-align: center; width: 220px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK WIKRAMA BOGOR</h1>
        <h2>UNIT KESEHATAN SEKOLAH (SIM-UKS)</h2>
        <p>Jl. Raya Wangun Kel. Sindangsari Kec. Bogor Timur, Kota Bogor · Telp. (0251) 8242411</p>
    </div>

    <div class="title">
        LAPORAN REKAP CEK KESEHATAN SISWA<br>
        <span style="font-size: 9pt; font-weight: normal; color: #555;">Periode: {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 24px;">#</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>NIS / Rombel / Rayon</th>
                <th class="text-center">TB (cm)</th>
                <th class="text-center">BB (kg)</th>
                <th class="text-center">LP / LILA (cm)</th>
                <th class="text-center">IMT (Gizi)</th>
                <th class="text-center">Status Kesehatan</th>
                <th>Catatan Petugas</th>
                <th>Pemeriksa</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $c)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ ($c->tanggal_periksa ?? $c->created_at)->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $c->user->name ?? '-' }}</strong></td>
                    <td>{{ $c->user->siswa->nis ?? '-' }} / {{ $c->user->siswa->rombel ?? '-' }} / {{ $c->user->siswa->rayon ?? '-' }}</td>
                    <td class="text-center">{{ $c->tinggi_badan !== null ? number_format($c->tinggi_badan, 1) : '-' }}</td>
                    <td class="text-center">{{ $c->berat_badan !== null ? number_format($c->berat_badan, 1) : '-' }}</td>
                    <td class="text-center">{{ $c->lingkar_perut !== null ? number_format($c->lingkar_perut, 1) : '-' }} / {{ $c->lingkar_lengan !== null ? number_format($c->lingkar_lengan, 1) : '-' }}</td>
                    <td class="text-center">{{ $c->imt !== null ? number_format($c->imt, 2) : '-' }} ({{ $c->kategori_gizi ?? '-' }})</td>
                    <td class="text-center">{{ $c->status_kesehatan ?? $c->status }}</td>
                    <td>{{ $c->catatan_petugas ?? '-' }}</td>
                    <td>{{ $c->petugas->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">Tidak ada data cek kesehatan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Bogor, {{ now()->translatedFormat('d F Y') }}<br>Petugas UKS,</p>
        <br><br><br>
        <p><strong>{{ auth()->user()->name ?? 'Petugas UKS' }}</strong></p>
    </div>
</body>
</html>
