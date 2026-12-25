<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename . ".xls");
?>

<?php
function img_base64($path)
{
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = file_get_contents($path);
    return 'data:image/' . $type . ';base64,' . base64_encode($data);
}

$logo_bumn = img_base64(FCPATH . 'assets/images/logo-bumn.png');
$logo_pln = img_base64(FCPATH . 'assets/images/logo-pln.png');
?>

<title><?= $filename ?></title>
<style>
    body {
        margin: 5px;
        padding: 5px;
        background-color: #fff;
        font-size: 11px;
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    }

    .title {
        text-align: center;
        margin-bottom: 20px;
    }

    .judul {
        padding-top: 10px;
    }

    .title h2,
    .title h3,
    .title p {
        margin: 0;
        padding: 0;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .keterangan h4 {
        margin: 0;
        padding: 0;
        font-weight: 400;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .keterangan {
        margin-bottom: 20px;
    }

    @page {
        size: A4 landscape !important;
    }

    @media print {
        body {
            margin: 0px;
            padding: 0px;
        }

        caption {
            display: none !important;
        }

        .panel {
            display: none !important;
        }

        table.print {
            width: 100% !important;
            margin: 0px !important;
            padding: 0px !important;
            font-size: 10px !important;
        }

        thead {
            display: table-header-group !important;
            -webkit-print-color-adjust: exact !important;
        }
    }

    h2 {
        margin: 0px;
        padding-top: 5px;
        padding-bottom: 5px;
    }

    h5 {
        margin: 0px;
        padding-top: 0px;
        padding-bottom: 0px;
    }

    table.print {
        border-collapse: collapse;
        width: 100%;
        font-size: 8px;
    }

    table.print th {
        background-color: #15db81;
        color: white;
        text-align: center;
    }

    table.print thead tr th {
        text-align: left;
        vertical-align: middle;
        border: 1px solid #000;
        padding: 4px;
        font-size: 10px;
    }

    table.print tfoot tr th {
        text-align: left;
        vertical-align: top;
        border: 1px solid #000;
        padding: 4px;
    }

    table.print tr td {
        text-align: left;
        vertical-align: top;
        border: 1px solid #000;
        padding: 4px;
    }

    caption {
        margin-bottom: 20px;
        text-align: center;
    }

    .num {
        mso-number-format: General;
    }

    .text {
        mso-number-format: "\@";
        /*force text*/
    }

    .left {
        text-align: left !important;
    }

    .right {
        text-align: right !important;
    }

    .center {
        text-align: center !important;
    }

    p {
        padding: 0px !important;
        margin: 0px !important;
    }
    .footer{
        padding: 10px;
        border-top: 1px solid;
        position: absolute;
        bottom: -20px;
        text-align: center;

    }
</style>

<div class="title">
    <table class="table" width="100%">
        <tr>
            <?php if ($export == 'pdf') : ?>
                <td align="center" width="10%">
                    <div class="logo">
                        <div>
                            <img width="100px" src="<?= $logo_bumn ?>" alt="BUMN">
                        </div>
                    </div>
                </td>
            <?php endif ?>
            <td align="center">
                <div class="judul">
                    <h3>PT. PLN ( Persero ) Unit Induk Distribusi Kalimantan Selatan & Kalimantan Tengah</h3>
                    <span>Jl. Panglima Batur No.1, Loktabat Utara, Kec. Banjarbaru Utara, Kota Banjar Baru, Kalimantan Selatan 70711</span>
                </div>
            </td>
            <?php if ($export == 'pdf') : ?>
                <td align="center" width="10%">
                    <div class="logo">
                        <div>
                            <img width="80px" src="<?= $logo_pln ?>" alt="PLN">
                        </div>
                    </div>
                </td>
            <?php endif ?>
        </tr>
    </table>
</div>

<hr>

<div class="keterangan">
    <h3>Laporan Rekap History Laporan Gangguan</h3>
    <table width="100%">
        <tr>
            <td width="100px">
                <h4>Bulan | Tahun</h4>
            </td>
            <td width="2px">
                <h4>: </h4>
            </td>
            <td>
                <h4><?= $bulan ? $bulan : '-' ?> | <?= $tahun ? $tahun : '-' ?></h4>
            </td>
        </tr>
    </table>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table id="table-print" class="table table-striped table-bordered print" cellspacing="0" width="100%" border="1px">
                <thead>
                    <tr>
                        <th width="2%">No</th>
                        <th>Waktu Gangguan</th>
                        <th>Kategori Gangguan</th>
                        <th>Indikasi Gangguan</th>
                        <th>Waktu Tutup Gangguan </th>
                        <th>Durasi Gangguan </th>
                        <th>Total Beban (MW)</th>
                        <th>Terdampak</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($record) : ?>
                        <?php $no = 1 ?>
                        <?php foreach ($record as $row) : ?>
                            <tr>
                                <td>
                                    <?= $no ?>
                                </td>
                                <td>
                                    <?= ddMMMyyyy($row->tanggal) . '<br>' . date('H:i:s', strtotime($row->buka)) . ' WITA'; ?>
                                </td>
                                <td>
                                    <?= kategori_gangguan($row->kategori_gangguan_id)->kategori; ?>
                                </td>
                                <td>
                                    <?= $row->gangguan; ?>
                                </td>
                                <td>
                                    <?= ($row->tutup ? ddMMMyyyy(date_only($row->tutup))  : '-') . '<br>' . ($row->tutup ? date('H:i:s', strtotime(time_only($row->tutup))) . ' WITA'  : '-'); ?>
                                </td>
                                <td>
                                    <?= $row->tutup ? durasi_berlalu($row->buka, $row->tutup) : '-'; ?>
                                </td>
                                <td>
                                    <?= beban_terdampak_gangguan($row->id, null) . ' MW'; ?>
                                </td>
                                <td>
                                    <?= penyulang_terdampak_gangguan($row->id, null) . ' Penyulang <br>' .  pelanggan_terdampak_gangguan($row->id, null) . ' Pelanggan'; ?>
                                </td>
                            </tr>
                            <?php $no++ ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <footer class="footer">
                <div>
                    Laporan ini dicetak pada tanggal <?= ddMMMyyyy(date('Y-m-d')) ?>
                </div>
            </footer>
        </div>
    </div>
</div>