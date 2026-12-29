<div class="row">
    <div class="col-md-12">
        <table id="table" class="table table-striped table-bordered responsive" border="0" cellspacing="0" width="100%">
            <tbody>
                <tr>
                    <td width="25%">Kecamatan</td>
                    <td width="1px" class="text-center">:</td>
                    <td>
                        <?= kecamatan($record->kecamatan_id) ?>
                    </td>
                </tr>
                <tr>
                    <td width="25%">Kelurahan</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= kelurahan($record->kelurahan_id) ?>
                    </td>
                </tr>
                <tr>
                    <td width="25%">TPS</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->tps ?>
                    </td>
                </tr>
                <tr>
                    <td width="25%">Perolehan Suara <br><b><?= strtoupper(paslon('01')->nama) ?></b></td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->paslon1 ?>
                    </td>
                </tr>
                <tr>
                    <td width="25%">Perolehan Suara <br><b><?= strtoupper(paslon('02')->nama) ?></b></td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->paslon2 ?>
                    </td>
                </tr>
                <tr>
                    <td width="25%">Suara Tidak Sah</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->tidak_sah ?>
                    </td>
                </tr>
                <tr>
                    <td width="25%">Jumlah Suara</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->jumlah ?>
                    </td>
                </tr>
                <tr>
                    <td width="25%">Jumlah Pemilih</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= jumlah_pemilih($record->kecamatan_id, $record->kelurahan_id, $record->tps) ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>