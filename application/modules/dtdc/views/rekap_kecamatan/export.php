<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename . ".xlsx");
?>
<title><?= $filename ?></title>
<link rel="stylesheet" href="<?= base_url('assets/styles/print_page.css'); ?>" />

<div class="title">
    <div class="judul">
        <h3>REKAP DATA DTDC/PENDUKUNG PER KECAMATAN<br>SIPITUNG<br></h3>
        <span><?= ddMMMyyyy(date('Y-m-d')) ?></span>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table id="table-print" class="table table-striped table-bordered print" cellspacing="0" width="100%" border="1px">
                <thead>
                    <tr>
                        <th width="2%">NO</th>
                        <th width="85%">Kecamatan</th>
                        <th>Jumlah Pendukung</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($record) : ?>
                        <?php $no = 1 ?>
                        <?php foreach ($record as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row->kecamatan ?></td>
                                <td class="text"><?= jumlah_dtdc_kecamatan($row->kode) != null ? jumlah_dtdc_kecamatan($row->kode) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>