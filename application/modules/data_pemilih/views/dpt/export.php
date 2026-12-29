<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename . ".xlsx");
?>
<link rel="stylesheet" href="<?= base_url('assets/styles/print_page.css'); ?>" />

<title><?= $filename ?></title>
<div class="title">
    <div class="judul">
        <h3>REKAP DATA DPT<br>SIPITUNG<br></h3>
        <span><?= ddMMMyyyy(date('Y-m-d')) ?></span>
    </div>
</div>

<div class="keterangan">
    <table width="100%">
        <tr>
            <td width="100px">
                <h4>Kecamatan</h4>
            </td>
            <td width="2px">
                <h4>: </h4>
            </td>
            <td>
                <h4><?= $kecamatan ? $kecamatan : '-' ?></h4>
            </td>
        </tr>
        <tr>
            <td>
                <h4>Kelurahan</h4>
            </td>
            <td>
                <h4>: </h4>
            </td>
            <td>
                <h4><?= $kelurahan ? $kelurahan : '-' ?></h4>
            </td>
        </tr>
        <tr>
            <td>
                <h4>TPS</h4>
            </td>
            <td>
                <h4>: </h4>
            </td>
            <td>
                <h4><?= $tps ? $tps : '-' ?></h4>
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
                        <th width="2%">NO</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Usia</th>
                        <th>Alamat</th>
                        <th>Kecamatan</th>
                        <th>Kelurahan/Desa</th>
                        <th>TPS</th>
                        <th>RT</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($record) : ?>
                        <?php $no = $nomor ?>
                        <?php foreach ($record as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="text"><?= $row->nik ? $row->nik : '-'; ?></td>
                                <td><?= $row->nama; ?></td>
                                <td><?= $row->sex; ?></td>
                                <td><?= $row->usia; ?></td>
                                <td><?= $row->alamat; ?></td>
                                <td><?= kecamatan($row->kecamatan_id); ?></td>
                                <td><?= kelurahan($row->kelurahan_id); ?></td>
                                <td class="text"><?= $row->nomor_tps; ?></td>
                                <td><?= $row->rt; ?></td>
                                <td><?= $row->keterangan ? 'TERDAFTAR DTDC' : 'BELUM TERDAFTAR DTDC'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>