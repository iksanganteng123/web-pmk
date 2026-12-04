
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi UMKM</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #19324F;
        }

        .report-header {
            text-align: center;
            margin-bottom: 15px;
        }

        .report-header h2 {
            font-size: 16px;
            margin: 0 0 5px;
        }

        .report-header h3 {
            font-size: 13px;
            margin: 0 0 5px;
        }

        .report-header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .report-line {
            border-top: 2px solid #17385F;
            margin: 15px 0;
        }

        .table-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #BFCBDD;
            padding: 8px;
            font-size: 9px;
        }

        th {
            background-color: #EAF2FF;
            text-align: center;
        }

        td.center {
            text-align: center;
        }

        tfoot td {
            background-color: #F3F7FD;
            font-weight: bold;
        }

        .signature-section {
            margin-top: 30px;
            width: 100%;
        }

        .signature-box {
            width: 230px;
            margin-left: auto;
            text-align: center;
            line-height: 1.7;
        }

        .signature-space {
            height: 60px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .status-success {
            color: #21945A;
            font-weight: bold;
        }

        .status-warning {
            color: #C28A25;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="report-header">
        <h2>{{ $formatLaporan->nama_instansi ?? 'PEMERINTAH KOTA SERANG' }}</h2>

        <h3>{{ $formatLaporan->judul_laporan ?? 'KECAMATAN WALANTAKA' }}</h3>

        @if($formatLaporan && $formatLaporan->alamat_instansi)
            <p>{{ $formatLaporan->alamat_instansi }}</p>
        @endif

        <p>Laporan Rekapitulasi Data UMKM</p>
        <p>Periode: Sampai dengan {{ now()->format('d/m/Y') }}</p>
    </div>

    <div class="report-line"></div>

    <div class="table-title">
        Rekapitulasi UMKM Berdasarkan Kelurahan
    </div>

    <table>
        <thead>
            <tr>
                <th width="6%">No</th>
                <th>Nama Kelurahan</th>

                @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                    <th>Target UMKM</th>
                @endif

                <th>Jumlah UMKM</th>

                @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                    <th>Persentase</th>
                    <th>Status</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($kelurahan as $index => $item)
                @php
                    $target = $item->target_umkm ?? 0;

                    $persentase = $target > 0
                        ? round(($item->umkm_count / $target) * 100, 1)
                        : 0;

                    $tercapai = $target > 0
                        && $item->umkm_count >= $target;
                @endphp

                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama_kelurahan }}</td>

                    @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                        <td class="center">
                            {{ number_format($target, 0, ',', '.') }}
                        </td>
                    @endif

                    <td class="center">
                        {{ number_format($item->umkm_count, 0, ',', '.') }}
                    </td>

                    @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                        <td class="center">
                            {{ number_format($persentase, 1, ',', '.') }}%
                        </td>

                        <td class="center">
                            @if($tercapai)
                                <span class="status-success">Tercapai</span>
                            @else
                                <span class="status-warning">Belum Tercapai</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ (!$formatLaporan || $formatLaporan->tampilkan_target) ? 6 : 3 }}"
                        class="center">
                        Belum ada data kelurahan untuk ditampilkan.
                    </td>
                </tr>
            @endforelse
        </tbody>

        @if($kelurahan->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="2">TOTAL</td>

                    @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                        <td class="center">
                            {{ number_format($kelurahan->sum('target_umkm'), 0, ',', '.') }}
                        </td>
                    @endif

                    <td class="center">
                        {{ number_format($kelurahan->sum('umkm_count'), 0, ',', '.') }}
                    </td>

                    @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                        <td class="center">
                            {{ number_format(
                                $kelurahan->sum('target_umkm') > 0
                                    ? ($kelurahan->sum('umkm_count') / $kelurahan->sum('target_umkm')) * 100
                                    : 0,
                                1,
                                ',',
                                '.'
                            ) }}%
                        </td>

                        <td class="center">-</td>
                    @endif
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="signature-section">
        <div class="signature-box">
            <p>Walantaka, {{ now()->format('d/m/Y') }}</p>
            <p>Mengetahui,</p>
            <p>{{ $formatLaporan->penandatangan ?? 'Camat Walantaka' }}</p>

            <div class="signature-space"></div>

            <div class="signature-name">
                ........................................
            </div>

            <p>NIP. ....................................</p>
        </div>
    </div>

</body>
</html>
