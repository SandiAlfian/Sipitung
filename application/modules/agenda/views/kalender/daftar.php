<div class="row">
    <div class="col-md-12">
        <h3><?= ddMMMyyyy($tanggal) ?></h3>
        <?php if ($record) : ?>
            <table class="table table-striped table-bordered responsive nowrap mt20" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Agenda</th>
                        <th>Tempat</th>
                        <th>Status</th>
                        <?php if (group(array('1', '2'))): ?>
                            <th width="2%"></th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <?php foreach ($record as $row): ?>
                    <tbody>
                        <tr>
                            <td><span class="label label-info" style="background-color: <?= $row->warna ?>;"><?= $row->agenda ?></span></td>
                            <td><?= $row->tempat ?></td>
                            <td><?= status_agenda($row->status) ?></td>
                            <?php if (group(array('1', '2'))): ?>
                                <td>
                                    <a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="<?= site_url('agenda/daftar/updated/' . $row->id) ?>" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    </tbody>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <div class="mt20">
                <h4>
                    <i class="fa fa-info-circle"></i> Tidak ada agenda ditanggal berikut...
                </h4>
            </div>
        <?php endif; ?>
    </div>
</div>