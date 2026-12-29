<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-dropbox mr5"></i>Master Data</a>
      </li>
      <li class="active"><?= $head ?></li>
    </ol>
    <div id="message"></div>
    <div class="panel panel-primary">
      <header class="panel-heading">
        <div class="h5">
          <i class="fa fa-user mr5"></i>
          <b><?= isset($head) ? $head : ''; ?></b>
        </div>
      </header>

      <!-- box-body -->
      <div class="panel-body">
        <form id="formID" role="form" action="" method="post">
          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
          <div class="row">
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('kecamatan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kecamatan', 'kecamatan');
                $selected = set_value('kecamatan', $record->kecamatan_id);
                echo form_dropdown('kecamatan', $kecamatan, $selected, "class='form-control select2' style='width: 100%;'");
                echo form_error('kecamatan') ? form_error('kecamatan', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('kode') ? 'has-error' : null; ?>">
                <?php
                echo form_label('ID', 'kode');
                $data = array('class' => 'form-control', 'name' => 'kode', 'id' => 'kode', 'type' => 'text', 'placeholder' => 'Contoh : 6303010101', 'value' => set_value('kode', $record->kode));
                echo form_input($data);
                echo form_error('kode') ? form_error('kode', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('kelurahan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kelurahan/Desa', 'kelurahan');
                $data = array('class' => 'form-control', 'name' => 'kelurahan', 'id' => 'kelurahan', 'type' => 'text', 'value' => set_value('kelurahan', $record->kelurahan));
                echo form_input($data);
                echo form_error('kelurahan') ? form_error('kelurahan', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
          </div>
          <div class="box-footer">
            <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save()"><i class="fa fa-save"></i> <span>Simpan</span></button>
            <button type="button" id="simpan-keluar" class="btn btn-sm btn-flat btn-info" onclick="saveout();"><i class="fa fa-save"></i> <span>Simpan & Keluar</span></button>
            <button type="reset" class="btn btn-sm btn-flat btn-warning"><i class="fa fa-refresh"></i> Reset</button>
            <button type="button" class="btn btn-sm btn-flat btn-danger" onclick="back();"><i class="fa fa-close"></i> Keluar</button>
          </div>
        </form>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>