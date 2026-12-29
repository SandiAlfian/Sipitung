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
          <input name="kelurahan_id" id="kelurahan_id" type="hidden" value="<?= $record->kelurahan_id ?>">
          <input name="no_tps" id="no_tps" type="hidden" value="<?= $record->tps ?>">
          <input name="no_nik" id="no_nik" type="hidden" value="<?= $record->nik ?>">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('tanggal') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tanggal', 'tanggal');
                $data = array('class' => 'form-control', 'name' => 'tanggal', 'readonly' => true, 'id' => 'tanggal', 'type' => 'text', 'value' => set_value('tanggal',  $record->tanggal != NULL ? tgl_indo($record->tanggal) : date('d-m-Y')));
                echo form_input($data);
                echo form_error('tanggal') ? form_error('tanggal', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group <?php echo form_error('kecamatan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kecamatan', 'kecamatan');
                $selected = set_value('kecamatan', $record->kecamatan_id);
                echo form_dropdown('kecamatan', $kecamatan, $selected, "class='form-control select2' style='width: 100%;' id='kecamatan' name='kecamatan' required");
                echo form_error('kecamatan') ? form_error('kecamatan', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group <?php echo form_error('kelurahan') ? 'has-error' : null; ?>">
                <label for="kelurahan">Kelurahan / Desa</label>
                <select class="form-control select2" name="kelurahan" id="kelurahan">
                  <option value="">Kelurahan/Desa</option>
                </select>
              </div>
              <?php echo form_error('kelurahan') ? form_error('kelurahan', '<p class="help-block">', '</p>') : '';  ?>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('tps') ? 'has-error' : null; ?>">
                <label for="tps">TPS</label>
                <select class="form-control select2" name="tps" id="tps">
                  <option value="">TPS</option>
                </select>
              </div>
              <?php echo form_error('tps') ? form_error('tps', '<p class="help-block">', '</p>') : '';  ?>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('personil') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Koordinator/Relawan', 'personil');
                $data = array('class' => 'form-control typeahead', 'name' => 'personil', 'id' => 'personil', 'type' => 'text', 'value' => set_value('personil',   $record->personil_id != NULL ? personil_nik($record->personil_id) : ''));
                echo form_input($data);
                echo form_error('personil') ? form_error('personil', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
              <input name="personil_id" id="personil_id" type="hidden" value="<?= $record->personil_id ?>">
            </div>

            <div class="col-md-8">
              <div class="form-group <?php echo form_error('tanggal_lahir') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tanggal Lahir', 'tanggal_lahir');
                $data = array('class' => 'form-control datepicker', 'name' => 'tanggal_lahir', 'id' => 'tanggal_lahir', 'type' => 'text', 'value' => set_value('tanggal_lahir', $record->tanggal_lahir != NULL ? tgl_indo($record->tanggal_lahir) : ''));
                echo form_input($data);
                echo form_error('tanggal_lahir') ? form_error('tanggal_lahir', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group <?php echo form_error('usia') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Usia', 'usia');
                $data = array('class' => 'form-control', 'name' => 'usia', 'readonly' => true, 'id' => 'usia', 'type' => 'number', 'value' => set_value('usia',   $record->dpt_id != NULL ? nama_dpt($record->dpt_id)->usia : ''));
                echo form_input($data);
                echo form_error('usia') ? form_error('usia', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('dpt') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Lengkap', 'dpt');
                $data = array('class' => 'form-control typeahead', 'name' => 'dpt', 'id' => 'dpt', 'type' => 'text', 'value' => set_value('dpt',  $record->dpt_id != NULL ? nama_dpt_usia($record->dpt_id) : ''));
                echo form_input($data);
                echo form_error('dpt') ? form_error('dpt', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
              <input name="dpt_id" id="dpt_id" type="hidden" value="<?= $record->dpt_id ?>">
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('nik') ? 'has-error' : null; ?>">
                <?php
                echo form_label('NIK', 'nik');
                $data = array('class' => 'form-control', 'name' => 'nik', 'id' => 'nik', 'type' => 'text', 'value' => set_value('nik',  $record->nik));
                echo form_input($data);
                echo form_error('nik') ? form_error('nik', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>


            <div class="col-md-12">
              <div class="form-group <?php echo form_error('hp') ? 'has-error' : null; ?>">
                <?php
                echo form_label('No. HP', 'hp');
                $data = array('class' => 'form-control', 'name' => 'hp', 'id' => 'hp', 'type' => 'text', 'value' => set_value('hp',  $record->hp));
                echo form_input($data);
                echo form_error('hp') ? form_error('hp', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
          </div>
          <div class="box-footer">
            <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save_dtdc()"><i class="fa fa-save"></i> <span>Simpan</span></button>
            <button type="button" id="simpan-keluar" class="btn btn-sm btn-flat btn-info" onclick="saveout_dtdc();"><i class="fa fa-save"></i> <span>Simpan & Keluar</span></button>
            <button type="reset" id="reset" class="btn btn-sm btn-flat btn-warning"><i class="fa fa-refresh"></i> Reset</button>
            <button type="button" id="keluar" class="btn btn-sm btn-flat btn-danger" onclick="back();"><i class="fa fa-close"></i> Keluar</button>
          </div>
        </form>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>