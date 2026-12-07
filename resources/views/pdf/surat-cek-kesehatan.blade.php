<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Cek Kesehatan - {{ $cekKesehatan->user->name ?? 'Siswa' }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 14mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            line-height: 1.4;
            color: #333333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
            font-weight: bold;
        }
        .header h2 {
            margin: 2px 0 0 0;
            font-size: 12pt;
            color: #047857;
        }
        .header p {
            margin: 2px 0 0 0;
            font-size: 8pt;
            color: #555555;
        }
        .title {
            text-align: center;
            font-size: 11.5pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 12px;
        }
        table.info {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
        }
        table.info td {
            padding: 2.5px 0;
            vertical-align: top;
            font-size: 9.5pt;
        }
        .label-col {
            width: 38%;
            font-weight: bold;
            color: #444;
        }
        .colon-col {
            width: 3%;
        }
        .section-title {
            font-size: 9.5pt;
            font-weight: bold;
            color: #047857;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 2px;
            margin: 10px 0 6px 0;
            text-transform: uppercase;
        }
        .desc-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            border-radius: 4px;
            margin-top: 8px;
            margin-bottom: 12px;
            font-size: 9.5pt;
        }
        .signature-table {
            width: 100%;
            margin-top: 18px;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 9.5pt;
        }
        .sign-space {
            height: 46px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Unit Kesehatan Sekolah (UKS)</h1>
        <h2>SMK WIKRAMA BOGOR</h2>
        <p>Jl. Raya Wangun Kel. Sindangsari, Kec. Bogor Timur, Kota Bogor, Jawa Barat</p>
    </div>

    <div class="title">SURAT KETERANGAN HASIL CEK KESEHATAN</div>

    <p style="margin-bottom: 8px; font-size: 9.5pt;">
        Berdasarkan hasil pemeriksaan kesehatan (antropometri &amp; status gizi) di UKS SMK Wikrama Bogor, menerangkan bahwa siswa berikut:
    </p>

    <table class="info">
        <tr>
            <td class="label-col">Nama Lengkap</td>
            <td class="colon-col">:</td>
            <td><strong>{{ $cekKesehatan->user->name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">NIS / Kelas</td>
            <td class="colon-col">:</td>
            <td>{{ $cekKesehatan->user?->siswa?->nis ?? '-' }} / {{ $cekKesehatan->user?->siswa?->rombel ?? '-' }} ({{ $cekKesehatan->user?->siswa?->rayon ?? '-' }})</td>
        </tr>
        <tr>
            <td class="label-col">Tanggal Periksa</td>
            <td class="colon-col">:</td>
            <td>{{ ($cekKesehatan->tanggal_periksa ?? $cekKesehatan->created_at ?? now())->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
        @if($cekKesehatan->keperluan)
            <tr>
                <td class="label-col">Keperluan</td>
                <td class="colon-col">:</td>
                <td>{{ $cekKesehatan->keperluan }}</td>
            </tr>
        @endif
    </table>

    <div class="section-title">Hasil Pengukuran Antropometri &amp; IMT</div>

    <table class="info">
        <tr>
            <td class="label-col">Tinggi / Berat Badan</td>
            <td class="colon-col">:</td>
            <td>{{ $cekKesehatan->tinggi_badan !== null ? number_format($cekKesehatan->tinggi_badan, 1) : '-' }} cm / {{ $cekKesehatan->berat_badan !== null ? number_format($cekKesehatan->berat_badan, 1) : '-' }} kg</td>
        </tr>
        <tr>
            <td class="label-col">Lingkar Perut / Lengan</td>
            <td class="colon-col">:</td>
            <td>{{ $cekKesehatan->lingkar_perut !== null ? number_format($cekKesehatan->lingkar_perut, 1).' cm' : '-' }} / {{ $cekKesehatan->lingkar_lengan !== null ? number_format($cekKesehatan->lingkar_lengan, 1).' cm' : '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Indeks Massa Tubuh (IMT)</td>
            <td class="colon-col">:</td>
            <td><strong>{{ $cekKesehatan->imt !== null ? number_format($cekKesehatan->imt, 2) : '-' }}</strong> ({{ $cekKesehatan->kategori_gizi ?? '-' }})</td>
        </tr>
        <tr>
            <td class="label-col">Status Kesehatan</td>
            <td class="colon-col">:</td>
            <td><strong>{{ $cekKesehatan->status_kesehatan ?? '-' }}</strong></td>
        </tr>
    </table>

    <div class="desc-box">
        <strong>Catatan / Rekomendasi Petugas:</strong><br>
        {{ $cekKesehatan->catatan_petugas ?: 'Kondisi siswa telah diperiksa dan dicatat dalam sistem UKS.' }}
    </div>

    <table class="signature-table">
        <tr>
            <td></td>
            <td>
                Bogor, {{ ($cekKesehatan->tanggal_periksa ?? now())->translatedFormat('d F Y') }}<br>
                Petugas UKS / PMR Piket,
                <div class="sign-space"></div>
                <strong>{{ $cekKesehatan->petugas->name ?? 'Petugas UKS' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
