<div class="row">
    <div class="col-md-12">
        <table id="table" class="table table-striped table-bordered responsive" border="0" cellspacing="0" width="100%">
            <tbody>
                <tr>
                    <td width="25%">Agenda</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->agenda ?>
                    </td>
                </tr>
                <tr>
                    <td>Tanggal | Jam</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= ddMMMyyyy($record->tanggal) ?> | <?= date('H:i', strtotime($record->jam)) ?>
                    </td>
                </tr>
                <tr>
                    <td>Tempat</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->tempat ?>
                    </td>
                </tr>
                <tr>
                    <td>Kategori</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= kategori_agenda($record->kategori_id) ?>
                    </td>
                </tr>
                <tr>
                    <td>Target Hadir</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->target ?>
                    </td>
                </tr>
                <tr>
                    <td>Peserta Hadir</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->hadir ?>
                    </td>
                </tr>
                <tr>
                    <td>Penanggung Jawab</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->penanggung_jawab ?>
                    </td>
                </tr>
                <tr>
                    <td>No. HP</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= $record->hp ?>
                    </td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td class="text-center">:</td>
                    <td>
                        <?= status_agenda($record->status) ?>
                    </td>
                </tr>
                <tr>
                    <td>Keterangan</td>
                    <td class="text-center">:</td>
                    <td height="100px">
                        <?= $record->keterangan ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>