<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-group mr5"></i>Manajemen Tim</a>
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
          <input name="kelurahan_id" id="kelurahan_id" type="hidden" value="<?= $record->kelurahan_id ?>">
          <input name="nik_lama" id="nik_lama" type="hidden" value="<?= $record->nik ?>">
          <input name="no_tps" id="no_tps" type="hidden" value="<?= $record->tps ?>">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('nik') ? 'has-error' : null; ?>">
                <?php
                echo form_label('NIK', 'nik');
                $data = array('class' => 'form-control', 'name' => 'nik', 'id' => 'nik', 'type' => 'text', 'value' => set_value('nik', $record->nik));
                echo form_input($data);
                echo form_error('nik') ? form_error('nik', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('nama') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Lengkap', 'nama');
                $data = array('class' => 'form-control', 'name' => 'nama', 'id' => 'nama', 'type' => 'text', 'value' => set_value('nama', $record->nama));
                echo form_input($data);
                echo form_error('nama') ? form_error('nama', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('panggilan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Panggilan', 'panggilan');
                $data = array('class' => 'form-control', 'name' => 'panggilan', 'id' => 'panggilan', 'type' => 'text', 'value' => set_value('panggilan', $record->panggilan));
                echo form_input($data);
                echo form_error('panggilan') ? form_error('panggilan', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('sex') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Jenis Kelamin', 'sex');
                $selected = set_value('sex', $record->sex);
                echo form_dropdown('sex', array('' => 'Pilih Jenis Kelamin', '1' => 'Laki-Laki', '2' => 'Perempuan'), $selected, "class='form-control select2' style='width: 100%;' id='sex'");
                echo form_error('sex') ? form_error('sex', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('hp') ? 'has-error' : null; ?>">
                <?php
                echo form_label('No HP', 'hp');
                $data = array('class' => 'form-control', 'name' => 'hp', 'id' => 'hp', 'type' => 'text', 'value' => set_value('hp', $record->hp));
                echo form_input($data);
                echo form_error('hp') ? form_error('hp', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('alamat') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Alamat / Domisili', 'alamat');
                $data = array('class' => 'form-control', 'name' => 'alamat', 'id' => 'alamat', 'type' => 'text', 'value' => set_value('alamat', $record->alamat));
                echo form_input($data);
                echo form_error('alamat') ? form_error('alamat', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('rt') ? 'has-error' : null; ?>">
                <?php
                echo form_label('RT', 'rt');
                $data = array('class' => 'form-control', 'name' => 'rt', 'id' => 'rt', 'type' => 'text', 'value' => set_value('rt', $record->rt));
                echo form_input($data);
                echo form_error('rt') ? form_error('rt', '<p class="help-block">', '</p>') : '';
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
              <div class="form-group">
                <label class="col-sm-12 control-label">Kategori Personil</label>
                <div class="col-sm-12">
                  <?php if ($kategori) : ?>
                    <?php foreach ($kategori as $value) : ?>
                      <div class="checkbox">
                        <label>
                          <input required="required" name="kategori[]" id="kategori" type="checkbox" value="<?= $value->id ?>" <?= kategori_personil_id($record->id, $value->id) ? 'checked' : ''; ?>>
                          <?= $value->kategori ?>
                        </label>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>

          </div>
          <div class="box-footer">
            <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save_personil()"><i class="fa fa-save"></i> <span>Simpan</span></button>
            <button type="button" id="simpan-keluar" class="btn btn-sm btn-flat btn-info" onclick="saveout_personil();"><i class="fa fa-save"></i> <span>Simpan & Keluar</span></button>
            <button type="reset" id="reset" class="btn btn-sm btn-flat btn-warning"><i class="fa fa-refresh"></i> Reset</button>
            <button type="button" id="keluar" class="btn btn-sm btn-flat btn-danger" onclick="back();"><i class="fa fa-close"></i> Keluar</button>
          </div>
        </form>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>