<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-calendar mr5"></i>Agenda</a>
      </li>
      <li class="active"><?= $head ?></li>
    </ol>
    <div id="message"></div>
    <div class="panel panel-primary">
      <header class="panel-heading">
        <div class="h5">
          <i class="fa fa-calendar mr5"></i>
          <b><?= isset($head) ? $head : ''; ?></b>
        </div>
      </header>
      <!-- box-body -->
      <div class="panel-body">
        <div class="row">
          <div class="col-md-12">
            <div class="action-head">
              <?php if (group(array('1', '2'))) : ?>
                <a class="mr5 btn btn-sm btn-flat btn-success" onclick="add_data();" href="<?= site_url('agenda/daftar/created'); ?>"><i class="fa fa-plus-circle"></i> Tambah Data</a>
                <button class="mr5 btn btn-sm btn-flat btn-danger" onclick="deleted_all();"><i class="fa fa-trash"></i> Hapus</button>
              <?php endif; ?>
              <button class="mr5 btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
              <div class="mr5 filter-action" style="display: flex;">
                <?= form_dropdown('filterKategori', $kategori, '', "class='form-control select2' name='filterKategori' id='filterKategori'"); ?>
                <button class="ml5 btn btn-sm btn-flat btn-success" data-toggle="tooltip" title="Filter Data" id="filter" data-placement="right"><i class="fa fa-search"></i></button>
              </div>
            </div>
            <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
            <div class="table-responsive mt20">
              <table id="tableID" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th width="5px"><input type="checkbox" id="check-all"></th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th>Agenda</th>
                    <th>Tempat</th>
                    <th>Kategori</th>
                    <th>Target Hadir</th>
                    <th>Peserta Hadir</th>
                    <th>Penanggung Jawab</th>
                    <th>No. HP</th>
                    <?php if (group(array('1', '2'))) : ?>
                      <th width="30px">Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>