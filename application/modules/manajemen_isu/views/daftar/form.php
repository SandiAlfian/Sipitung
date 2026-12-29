<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-comments-o"></i> Manajemen Isu</a>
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
              <div class="form-group <?php echo form_error('judul') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Judul Isu', 'judul');
                $data = array('class' => 'form-control', 'name' => 'judul', 'id' => 'judul', 'type' => 'text', 'value' => set_value('judul', $record->judul));
                echo form_input($data);
                echo form_error('judul') ? form_error('judul', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('tanggal') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tanggal Isu', 'tanggal');
                $data = array('class' => 'form-control datepicker', 'placeholder' => ' dd-mm-yyyy ', 'name' => 'tanggal', 'id' => 'tanggal', 'type' => 'text', 'value' => set_value('tanggal', tgl_indo($record->tanggal)));
                echo form_input($data);
                echo form_error('tanggal') ? form_error('tanggal', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('kategori_id') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kategori Isu', 'kategori_id');
                $selected = set_value('kategori_id', $record->kategori_id);
                echo form_dropdown('kategori_id', $kategori, $selected, "class='form-control select2' name='kategori_id' id='kategori_id'");
                echo form_error('kategori_id') ? form_error('kategori_id', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('isu') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Isu', 'isu');
                $data = array('class' => 'form-control', 'name' => 'isu', 'id' => 'isu', 'type' => 'text', 'value' => set_value('isu', $record->isu));
                echo form_textarea($data);
                echo form_error('isu') ? form_error('isu', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('url') ? 'has-error' : null; ?>">
                <?php
                echo form_label('URL Isu', 'url');
                $data = array('class' => 'form-control', 'name' => 'url', 'id' => 'url', 'type' => 'text', 'value' => set_value('url', $record->url));
                echo form_input($data);
                echo form_error('url') ? form_error('url', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('tindaklanjut') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tindak Lanjut', 'tindaklanjut');
                $data = array('class' => 'form-control', 'name' => 'tindaklanjut', 'id' => 'tindaklanjut', 'type' => 'text', 'value' => set_value('tindaklanjut', $record->tindaklanjut));
                echo form_textarea($data);
                echo form_error('tindaklanjut') ? form_error('tindaklanjut', '<p class="help-block">', '</p>') : '';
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