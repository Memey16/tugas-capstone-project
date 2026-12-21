<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Balasan - {{ $nomorSurat }}</title>
    <style>
        @page {
            margin: 1.5cm 2cm 1.8cm 2.2cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-logo {
            width: 112px;
            vertical-align: middle;
            text-align: left;
            padding-right: 8px;
        }
        .kop-logo img {
            width: 104px;
            height: auto;
            display: block;
        }
        .kop-text {
            text-align: center;
            vertical-align: middle;
        }
        .kop-instansi {
            font-family: "Times New Roman", Times, serif;
            font-size: 11.5pt;
            font-weight: bold;
            line-height: 1.22;
        }
        .kop-satker {
            font-family: "Times New Roman", Times, serif;
            font-size: 13pt;
            font-weight: bold;
            line-height: 1.25;
        }
        .kop-alamat {
            font-family: "Times New Roman", Times, serif;
            font-size: 9pt;
            line-height: 1.25;
        }
        .garis-kop-tebal {
            border-top: 2.5px solid #000;
            margin-top: 6px;
        }
        .garis-kop-tipis {
            border-top: 1px solid #000;
            margin-top: 2px;
            margin-bottom: 18px;
        }
        .header-meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .header-meta td {
            vertical-align: top;
            padding: 1.5px 0;
        }
        .tujuan-block {
            margin-bottom: 18px;
            line-height: 1.38;
        }
        .poin-table {
            width: 100%;
            border-collapse: collapse;
        }
        .poin-table td {
            vertical-align: top;
            padding-bottom: 10px;
            text-align: justify;
        }
        .poin-no {
            width: 24px;
        }
        .peserta-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 10px 14px;
        }
        .peserta-table td {
            vertical-align: top;
            padding: 1.5px 2px;
            text-align: left;
        }
        .ttd-section {
            width: 100%;
            margin-top: 26px;
        }
        .ttd-box {
            width: 52%;
            margin-left: auto;
            text-align: left;
        }
        .ttd-area {
            position: relative;
            height: 88px;
            margin: 4px 0;
        }
        .cap-img {
            position: absolute;
            left: -28px;
            top: -12px;
            height: 100px;
            max-width: 118px;
            opacity: 0.9;
            z-index: 2;
        }
        .ttd-img {
            position: absolute;
            left: 16px;
            top: 4px;
            height: 78px;
            max-width: 205px;
            z-index: 1;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT DINAMIS -->
    <table class="kop-table">
        <tr>
            @if($logoBase64)
                <td class="kop-logo">
                    <img src="{{ $logoBase64 }}" alt="Logo">
                </td>
            @endif
            <td class="kop-text">
                <div class="kop-instansi">MAHKAMAH AGUNG REPUBLIK INDONESIA</div>
                <div class="kop-instansi">DIREKTORAT JENDERAL BADAN PERADILAN MILITER</div>
                <div class="kop-instansi">DAN PERADILAN TATA USAHA NEGARA</div>
                <div class="kop-instansi">{{ strtoupper($pengaturan->nama_dilmilti) }}</div>
                <div class="kop-satker">{{ strtoupper($pengaturan->nama_satker) }}</div>
                <div class="kop-alamat">{{ $pengaturan->alamat_satker }}</div>
                @if($pengaturan->telepon_satker)
                    <div class="kop-alamat">{{ $pengaturan->telepon_satker }}</div>
                @endif
                @if($pengaturan->email_satker)
                    <div class="kop-alamat">Email : {{ $pengaturan->email_satker }}</div>
                @endif
                @if($pengaturan->website_satker)
                    <div class="kop-alamat">Website : {{ $pengaturan->website_satker }}</div>
                @endif
            </td>
        </tr>
    </table>
    <div class="garis-kop-tebal"></div>
    <div class="garis-kop-tipis"></div>

    <!-- KEPALA SURAT -->
    <table class="header-meta">
        <tr>
            <td style="width: 14%;">Nomor</td>
            <td style="width: 2%;">:</td>
            <td style="width: 49%;">{{ $nomorSurat }}</td>
            <td style="width: 35%; text-align: right;">
                {{ $pengaturan->kota_surat }}, {{ $tanggalSuratFormatted }}
            </td>
        </tr>
        <tr>
            <td>Sifat</td>
            <td>:</td>
            <td>{{ $sifatSurat }}</td>
            <td></td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>{{ $lampiranSurat }}</td>
            <td></td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>:</td>
            <td>{{ $halSurat }}</td>
            <td></td>
        </tr>
    </table>

    <!-- TUJUAN SURAT -->
    <div class="tujuan-block">
        <div>{{ $tujuanYth }}</div>
        {!! nl2br(e($alamatTujuan)) !!}
    </div>

    <!-- ISI SURAT BERNOMOR 1, 2, 3 -->
    <table class="poin-table">
        <tr>
            <td class="poin-no">1.</td>
            <td>
                Berdasarkan Surat {{ $instansiSurat }} Nomor : {{ $nomorSuratPemohon }}
                tanggal {{ $tglSuratPemohonFmt }} tentang {{ $perihalSuratPemohon }}.
            </td>
        </tr>
        <tr>
            <td class="poin-no">2.</td>
            <td>
                Sehubungan dasar tersebut di atas, disampaikan bahwa {{ $pengaturan->nama_satker_surat }} memberikan izin kepada
                {{ $sebutanPeserta }} {{ $instansiSurat }} bernama :

                <!-- Daftar Peserta (a, b, c, d...) -->
                <table class="peserta-table">
                    @foreach($pesertaList as $index => $peserta)
                        @php
                            $huruf = $index < 26
                                ? chr(97 + $index)
                                : chr(96 + intdiv($index, 26)) . chr(97 + ($index % 26));
                            $punyaNomor = !empty($peserta['nomor']) && !empty($peserta['jenis_id']);
                        @endphp
                        <tr>
                            <td style="width: 22px;">{{ $huruf }}.</td>
                            <td style="width: 68px;">Nama</td>
                            <td style="width: 12px;">:</td>
                            <td style="{{ $punyaNomor ? '' : 'padding-bottom: 6px;' }}">{{ $peserta['nama'] }}</td>
                        </tr>
                        @if($punyaNomor)
                            <tr>
                                <td></td>
                                <td>{{ $peserta['jenis_id'] }}</td>
                                <td>:</td>
                                <td style="padding-bottom: 6px;">{{ $peserta['nomor'] }}</td>
                            </tr>
                        @endif
                    @endforeach
                </table>

                <div style="text-indent: 24px;">
                    Untuk melaksanakan {{ $jenisKegiatanSurat }}
                    di {{ $pengaturan->nama_satker_surat }} yang akan dimulai pada tanggal
                    {{ $tglMulaiFmt }}@if($tglSelesaiFmt) s.d. {{ $tglSelesaiFmt }}@endif.
                </div>
            </td>
        </tr>
        <tr>
            <td class="poin-no">3.</td>
            <td>Demikian untuk menjadi maklum.</td>
        </tr>
    </table>

    <!-- TANDA TANGAN & CAP DINAS -->
    <div class="ttd-section">
        <div class="ttd-box">
            <div>{{ $pengaturan->jabatan }},</div>

            <div class="ttd-area">
                @if($capBase64)
                    <img src="{{ $capBase64 }}" alt="Cap Dinas" class="cap-img">
                @endif
                @if($ttdBase64)
                    <img src="{{ $ttdBase64 }}" alt="Tanda Tangan" class="ttd-img">
                @endif
            </div>

            <div>{{ trim(($pengaturan->pangkat_korps ? $pengaturan->pangkat_korps . ' ' : '') . $pengaturan->nama_pejabat) }}</div>
            @if($pengaturan->nrp)
                <div>NRP {{ $pengaturan->nrp }}</div>
            @endif
        </div>
    </div>

</body>
</html>