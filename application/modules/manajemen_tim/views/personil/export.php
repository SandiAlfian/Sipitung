<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename . ".xlsx");
?>
<link rel="stylesheet" href="<?= base_url('assets/styles/print_page.css'); ?>" />

<title><?= $filename ?></title>
<div class="title">
    <div class="judul">
        <h3>REKAP DATA PERSONIL<br>SIPITUNG<br></h3>
        <span><?= ddMMMyyyy(date('Y-m-d')) ?></span>
    </div>
</div>

<div class="keterangan">
    <table width="100%">
        <tr>
            <td width="100px"><h4>Kecamatan</h4></td>
            <td width="2px"><h4>: </h4></td>
            <td><h4><?= $kecamatan ? $kecamatan : '-' ?></h4></td>
        </tr>
        <tr>
            <td><h4>Kelurahan</h4></td>
            <td><h4>: </h4></td>
            <td><h4><?= $kelurahan ? $kelurahan : '-' ?></h4></td>
        </tr>
        <tr>
            <td><h4>TPS</h4></td>
            <td><h4>: </h4></td>
            <td><h4><?= $tps ? $tps : '-' ?></h4></td>
        </tr>
        <tr>
            <td><h4>Tim</h4></td>
            <td><h4>: </h4></td>
            <td><h4><?= $kategori ? $kategori : '-' ?></h4></td>
        </tr>
    </table>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table id="table-print" class="table table-striped table-bordered print" cellspacing="0" width="100%" border="1px">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Panggilan</th>
                        <th>No Handphone</th>
                        <th>Alamat Lengkap</th>
                        <th>Kecamatan</th>
                        <th>Kelurahan</th>
                        <th>TPS</th>
                        <th>Tim</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($record) : ?>
                        <?php $no = 1 ?>
                        <?php foreach ($record as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="text"><?= $row->nik ?></td>
                                <td><?= $row->nama ?></td>
                                <td><?= $row->panggilan ?></td>
                                <td class="text"><?= $row->hp ?></td>
                                <td><?= $row->alamat ?></td>
                                <td><?= kecamatan($row->kecamatan_id) ?></td>
                                <td><?= kelurahan($row->kelurahan_id) ?></td>
                                <td><?= $row->tps ?></td>
                                <td><?= tim_personil_group($row->id) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>