<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename . ".xlsx");
?>
<title><?= $filename ?></title>
<link rel="stylesheet" href="<?= base_url('assets/styles/print_page.css'); ?>" />

<div class="title">
    <div class="judul">
        <h3>REKAP DATA DTDC<br>SIPITUNG<br></h3>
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
                        <th>Tanggal Input</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Tanggal Lahir</th>
                        <th>No. Handphone</th>
                        <th>Kecamatan</th>
                        <th>Kelurahan/Desa</th>
                        <th>TPS</th>
                        <th>Koordinator/Relawan</th>
                        <th>Inputer</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($record) : ?>
                        <?php $no = 1 ?>
                        <?php foreach ($record as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="text"><?= ddMMMYYYY($row->tanggal); ?></td>
                                <td><?= nama_dpt($row->dpt_id)->nama; ?></td>
                                <td class="text"><?= $row->nik; ?></td>
                                <td><?= ddMMMYYYY($row->tanggal_lahir); ?></td>
                                <td class="text"><?= $row->hp; ?></td>
                                <td><?= $row->kecamatan; ?></td>
                                <td><?= $row->kelurahan; ?></td>
                                <td class="text"><?= $row->tps; ?></td>
                                <td><?= $row->personil ?></td>
                                <td><?= user($row->created_id)->fullname; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>