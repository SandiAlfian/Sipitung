<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-indent mr5"></i>Data Pemilih</a>
      </li>
      <li class="active"><?= $head ?></li>
    </ol>
    <div id="message"></div>
    <?php if ($this->session->flashdata('flashconfirm')): ?>
      <div class="alert alert-success alert-dismissable">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="icon fa fa-check"></i> Sukses! <?php echo $this->session->flashdata('flashconfirm'); ?>.
      </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('flasherror')): ?>
      <div class="alert alert-info alert-dismissable">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="icon fa fa-info"></i> Perhatian! <?php echo $this->session->flashdata('flasherror'); ?>.
      </div>
    <?php endif; ?>
    <div class="panel panel-primary">
      <header class="panel-heading">
        <div class="h5">
          <i class="fa fa-indent mr5"></i>
          <b><?= isset($head) ? $head : ''; ?></b>
        </div>
      </header>
      <!-- box-body -->
      <div class="panel-body">
        <div class="row">
          <div class="col-md-12">
            <div class="action-head">
              <!-- <a class="mr5 btn btn-sm btn-flat btn-success" onclick="add_data();" href="<#?= site_url('daftar_pemilih/dpt/created'); ?>"><i class="fa fa-plus-circle"></i> Tambah Data</a> -->
              <!-- <button class="mr5 btn btn-sm btn-flat btn-danger" onclick="deleted_all();"><i class="fa fa-trash"></i> Hapus</button> -->
              <button class="mr5 btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
              <div class="mr5 filter-action">
                <?= form_dropdown('kecamatan', $kecamatan, '', "class='form-control select2' name='kecamatan' id='kecamatan'"); ?>
              </div>
              <div class="mr5 filter-action">
                <select class="form-control select2" name="kelurahan" id="kelurahan">
                  <option value="">Pilih Kelurahan/Desa</option>
                </select>
              </div>
              <div class="mr5 filter-action" style='display: flex;'>
                <select class="form-control select2" name="tps" id="tps">
                  <option value="">Pilih TPS</option>
                </select>
              </div>
              <div class="mr5 filter-action" style='display: flex;'>
                <select class="form-control select2" name="personil_filter" id="personil_filter">
                  <option value="">Pilih Koordinator/Relawan</option>
                </select>
              </div>
              <div class="mr5 filter-action" style='display: flex;'>
                <select class="form-control select2" name="keterangan" id="keterangan">
                  <option value="">Keterangan</option>
                  <option value="1">Terdaftar DTDC</option>
                  <option value="2">Belum Terdaftar DTDC</option>
                </select>
                <button class="ml5 btn btn-sm btn-flat btn-success" data-toggle="tooltip" title="Filter Data" id="filter" data-placement="top"><i class="fa fa-search"></i></button>
              </div>
            </div>

            <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
            <div class="table-responsive mt20">
              <table id="tableIDX" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th colspan="10">Total DPT : <span id="total_data"></span></th>
                  </tr>
                  <tr>
                    <th width="5px"><input type="checkbox" id="check-all"></th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>Jenis Kelamin</th>
                    <th>Usia</th>
                    <th>Tahun Lahir</th>
                    <th>Alamat</th>
                    <th>Kecamatan</th>
                    <th>Kelurahan/Desa</th>
                    <th>TPS</th>
                    <th>RT</th>
                    <th>Keterangan</th>
                    <!-- <th width="30px">Aksi</th> -->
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

<div id="modal-daftar" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title">
          <i class="fa fa-flag"></i> Pendaftaran DTDC
        </h4>
      </div>
      <div class="modal-body">
        <div id="modal-loader" style="display: none; text-align: center;">
          <!-- ajax loader -->
          <p>Loading...</p>
        </div>
        <div id="daftar-content"></div>
      </div>
    </div>
  </div>
</div>