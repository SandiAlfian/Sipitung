<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename . ".xlsx");
?>
<title><?= $filename ?></title>
<link rel="stylesheet" href="<?= base_url('assets/styles/print_page.css'); ?>" />

<div class="title">
    <div class="judul">
        <h3>REKAP DATA TPS<br>SIPITUNG<br></h3>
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
            <td width="100px">
                <h4>Kelurahan/Desa</h4>
            </td>
            <td width="2px">
                <h4>: </h4>
            </td>
            <td>
                <h4><?= $kelurahan ? $kelurahan : '-' ?></h4>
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
                        <th width="25%">Kecamatan</th>
                        <th width="25%">Kelurahan/Desa</th>
                        <th width="25%">Kode</th>
                        <th width="25%">Nomor TPS</th>
                        <th width="25%">Jumlah DPT</th>
                        <th>TPS Quick Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($record) : ?>
                        <?php $no = 1 ?>
                        <?php foreach ($record as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row->kecamatan ?></td>
                                <td><?= $row->kelurahan ?></td>
                                <td class="text"><?= $row->kode ?></td>
                                <td class="text"><?= $row->tps ?></td>
                                <td class="text"><?= jumlah_pemilih($row->kecamatan_id, $row->kelurahan_id, $row->tps) ?></td>
                                <td class="text"><?= $row->qc == 1 ? 'YA' : 'TIDAK' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>