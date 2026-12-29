<div class="row">
  <div class="col-md-12">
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
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('kategori_id') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kategori', 'kategori_id');
                $selected = set_value('kategori_id', $record->kategori_id);
                echo form_dropdown('kategori_id', $kategori, $selected, "class='form-control select2' name='kategori_id' id='kategori_id'");
                echo form_error('kategori_id') ? form_error('kategori_id', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('status') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Status', 'status');
                $selected = set_value('status', $record->status);
                $status = array('' => 'Pilih Status', '1' => 'OK', '2' => 'DONE', '3' => 'DRAFT', '4' => 'CANCEL');
                echo form_dropdown('status', $status, $selected, "class='form-control select2' name='status' id='status'");
                echo form_error('status') ? form_error('status', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group <?php echo form_error('tanggal') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tanggal', 'tanggal');
                $data = array('class' => 'form-control datepicker', 'placeholder' => ' dd-mm-yyyy ', 'name' => 'tanggal', 'id' => 'tanggal', 'type' => 'text', 'value' => set_value('tanggal', tgl_indo($record->tanggal)));
                echo form_input($data);
                echo form_error('tanggal') ? form_error('tanggal', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group <?php echo form_error('jam') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Jam', 'jam');
                $data = array('class' => 'form-control', 'name' => 'jam', 'id' => 'jam', 'type' => 'time', 'value' => set_value('jam', $record->jam));
                echo form_input($data);
                echo form_error('jam') ? form_error('jam', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('tempat') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tempat', 'tempat');
                $data = array('class' => 'form-control', 'name' => 'tempat', 'id' => 'tempat', 'type' => 'text', 'value' => set_value('tempat', $record->tempat));
                echo form_input($data);
                echo form_error('tempat') ? form_error('tempat', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('agenda') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Agenda', 'agenda');
                $data = array('class' => 'form-control', 'name' => 'agenda', 'id' => 'agenda', 'type' => 'text', 'value' => set_value('agenda', $record->agenda));
                echo form_input($data);
                echo form_error('agenda') ? form_error('agenda', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('target') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Target Peserta', 'target');
                $data = array('class' => 'form-control number', 'name' => 'target', 'id' => 'target', 'type' => 'text', 'value' => set_value('target', $record->target));
                echo form_input($data);
                echo form_error('target') ? form_error('target', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('hadir') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Peserta Hadir', 'hadir');
                $data = array('class' => 'form-control number', 'name' => 'hadir', 'id' => 'hadir', 'type' => 'text', 'value' => set_value('hadir', $record->hadir));
                echo form_input($data);
                echo form_error('hadir') ? form_error('hadir', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('penanggung_jawab') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Penanggung Jawab', 'penanggung_jawab');
                $data = array('class' => 'form-control', 'name' => 'penanggung_jawab', 'id' => 'penanggung_jawab', 'type' => 'text', 'value' => set_value('penanggung_jawab', $record->penanggung_jawab));
                echo form_input($data);
                echo form_error('penanggung_jawab') ? form_error('penanggung_jawab', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('hp') ? 'has-error' : null; ?>">
                <?php
                echo form_label('No. HP', 'hp');
                $data = array('class' => 'form-control', 'name' => 'hp', 'id' => 'hp', 'type' => 'text', 'value' => set_value('hp', $record->hp));
                echo form_input($data);
                echo form_error('hp') ? form_error('hp', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('keterangan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Keterangan', 'keterangan');
                $data = array('class' => 'form-control', 'name' => 'keterangan', 'id' => 'keterangan', 'type' => 'textarea', 'value' => set_value('keterangan', $record->keterangan));
                echo form_textarea($data);
                echo form_error('keterangan') ? form_error('keterangan', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="box-footer">
                <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save()"><i class="fa fa-save"></i> <span>Simpan</span></button>
                <button type="button" id="simpan-keluar" class="btn btn-sm btn-flat btn-info" onclick="saveout();"><i class="fa fa-save"></i> <span>Simpan & Keluar</span></button>
                <button type="reset" class="btn btn-sm btn-flat btn-warning"><i class="fa fa-refresh"></i> Reset</button>
                <button type="button" class="btn btn-sm btn-flat btn-danger" onclick="back();"><i class="fa fa-close"></i> Keluar</button>
              </div>
            </div>
        </form>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>