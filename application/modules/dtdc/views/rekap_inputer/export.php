<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename . ".xlsx");
?>
<title><?= $filename ?></title>
<link rel="stylesheet" href="<?= base_url('assets/styles/print_page.css'); ?>" />

<div class="title">
    <div class="judul">
        <h3>REKAP DATA INPUTER DATA DTDC<br>SIPITUNG<br></h3>
    </div>
</div>

<div class="keterangan">
    <table width="100%">
        <tr>
            <td width="100px">
                <h4>tanggal</h4>
            </td>
            <td width="2px">
                <h4>: </h4>
            </td>
            <td>
                <h4><?= $tanggal ? $tanggal : '-' ?></h4>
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
                        <th width="40%">Nama Inputer</th>
                        <th width="40%">Jumlah</th>
                        <th>Ranking</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($record) : ?>
                        <?php $no = 1 ?>
                        <?php foreach ($record as $row) : ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $row->nama ?></td>
                                <td><?= $row->jumlah ?></td>
                                <?php
                                if ($no == 1) {
                                    $medal = $export == 'excel' ? 'Ranking 1' :'<img width="50px" src="' . base_url('assets/images/medal-1.png') . '">';
                                } else if ($no == 2) {
                                    $medal = $export == 'excel' ? 'Ranking 2' :'<img width="50px" src="' . base_url('assets/images/medal-2.png') . '">';
                                } else if ($no == 3) {
                                    $medal = $export == 'excel' ? 'Ranking 3' :'<img width="50px" src="' . base_url('assets/images/medal-3.png') . '">';
                                } else {
                                    $medal = '-';
                                }
                                ?>
                                <td class="text"><?= $medal ?></td>
                            </tr>
                        <?php $no++ ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>