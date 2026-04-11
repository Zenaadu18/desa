<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Surat Permohonan - {{ $pengajuan->user->name }}</title>
    <style>
        /* CSS STANDAR SURAT DINAS */
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #000;
            line-height: 1.5;
            margin: 0.5cm;
        }

        .kop-surat {
            border-bottom: 4px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .kop-surat h2 {
            margin: 0;
            font-size: 16pt;
            text-transform: uppercase;
        }

        .kop-surat h3 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
        }

        .kop-surat p {
            margin: 0;
            font-size: 10pt;
        }

        .judul-surat {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul-surat h4 {
            margin: 0;
            text-decoration: underline;
            text-transform: uppercase;
            font-size: 14pt;
        }

        .judul-surat p {
            margin: 5px 0 0 0;
            font-size: 11pt;
        }

        .pembuka {
            margin-bottom: 15px;
            text-align: justify;
        }

        .tabel-data {
            margin: 15px 0 15px 30px;
            border-collapse: collapse;
            width: 90%;
        }

        .tabel-data td {
            padding: 4px 5px;
            vertical-align: top;
        }

        .label {
            width: 180px;
        }

        .titik-dua {
            width: 10px;
        }

        .penutup {
            margin-top: 20px;
            text-align: justify;
        }

        .footer-surat {
            margin-top: 40px;
            width: 100%;
        }

        .ttd-box {
            float: right;
            width: 250px;
            text-align: center;
        }

        .space {
            height: 70px;
        }
    </style>
</head>

<body>

    <div class="kop-surat">
        <h2>Pemerintah Kabupaten Kupang</h2>
        <h3>Kecamatan Fatuleu - Desa Camplong II</h3>
        <p>Alamat: Jalan Raya Camplong, Kode Pos 85361 | Email: desa.camplong2@gmail.com</p>
    </div>

    <div class="judul-surat">
        <h4>Surat Permohonan {{ $pengajuan->layanan->nama_layanan }}</h4>
        <p>Nomor: {{ $pengajuan->id }}/PEM-DS/{{ date('m') }}/{{ date('Y') }}</p>
    </div>

    <div class="pembuka">
        Menyatakan dengan sebenarnya, saya yang bertanda tangan di bawah ini:
    </div>

    <table class="tabel-data">
        <tr>
            <td class="label">Nama Lengkap</td>
            <td class="titik-dua">:</td>
            <td style="font-weight: bold; text-transform: uppercase;">{{ $pengajuan->user->name }}</td>
        </tr>
        <tr>
            <td class="label">NIK</td>
            <td class="titik-dua">:</td>
            <td>{{ $pengajuan->user->nik }}</td>
        </tr>

        {{-- MENAMPILKAN DATA DARI KOLOM DATA_FORM --}}
        @if(!empty($dataForm))
        @foreach($dataForm as $key => $value)
        <tr>
            <td class="label">
                {{-- Mengubah 'nama_ayah' menjadi 'Nama Ayah' agar rapi --}}
                {{ ucwords(str_replace(['_', '-'], ' ', $key)) }}
            </td>
            <td class="titik-dua">:</td>
            <td>
                {{-- Jika value berupa array (misal checkbox), gabung jadi teks --}}
                @if(is_array($value))
                {{ implode(', ', $value) }}
                @else
                {{ $value }}
                @endif
            </td>
        </tr>
        @endforeach
        @endif
    </table>

    <div class="penutup">
        <p>Dengan ini mengajukan permohonan <strong>{{ $pengajuan->layanan->nama_layanan }}</strong> sesuai dengan data dan dokumen yang telah saya lampirkan pada sistem administrasi digital Desa Camplong II.</p>

        <p>Demikian surat permohonan ini saya buat dengan penuh tanggung jawab tanpa ada paksaan dari pihak manapun, untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    {{-- Bagian TTD di dalam file cetak_pdf.blade.php --}}
<div class="footer-surat">
    <div class="ttd-box">
        <p>Camplong II, {{ date('d F Y') }}</p>
        <p>Hormat Saya, <br> Pemohon</p>
        
        <div class="space" style="height: 100px; text-align: center;">
            @if($pengajuan->ttd_path && file_exists(public_path('storage/' . $pengajuan->ttd_path)))
                <img src="{{ public_path('storage/' . $pengajuan->ttd_path) }}" style="width: 120px; height: auto;">
            @else
                {{-- Jika tidak ada TTD, beri ruang kosong yang cukup --}}
                <div style="height: 80px;"></div>
            @endif
        </div>
        
        <p><strong>( {{ $pengajuan->user->name }} )</strong></p>
        <p style="font-size: 9pt; margin-top: -5px;">NIK: {{ $pengajuan->user->nik }}</p>
    </div>
</div>

</body>

</html>