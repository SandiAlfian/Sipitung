<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-truck mr5"></i>Logistik</a>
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
        <form id="formID" role="form" action="" method="post" enctype="multipart/form-data">
          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
          <div class="row">
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('tanggal') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tanggal Pemesanan', 'tanggal');
                $data = array('class' => 'form-control datepicker', 'placeholder' => ' dd-mm-yyyy ', 'name' => 'tanggal', 'id' => 'tanggal', 'type' => 'text', 'value' => set_value('tanggal', tgl_indo($record->tanggal)));
                echo form_input($data);
                echo form_error('tanggal') ? form_error('tanggal', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('nama_barang') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Barang', 'nama_barang');
                $data = array('class' => 'form-control', 'name' => 'nama_barang', 'id' => 'nama_barang', 'type' => 'text', 'value' => set_value('nama_barang', $record->nama_barang));
                echo form_input($data);
                echo form_error('nama_barang') ? form_error('nama_barang', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('kategori_id') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kategori Barang', 'kategori_id');
                $selected = set_value('kategori_id', $record->kategori_id);
                echo form_dropdown('kategori_id', $kategori, $selected, "class='form-control select2' name='kategori_id' id='kategori_id'");
                echo form_error('kategori_id') ? form_error('kategori_id', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('jumlah') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Jumlah Barang', 'jumlah');
                $data = array('class' => 'form-control', 'name' => 'jumlah', 'id' => 'jumlah', 'type' => 'number', 'value' => set_value('jumlah', $record->jumlah));
                echo form_input($data);
                echo form_error('jumlah') ? form_error('jumlah', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('kemasan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Satuan Barang', 'kemasan');
                $selected = set_value('kemasan', $record->kemasan);
                echo form_dropdown('kemasan', $satuan, $selected, "class='form-control select2' name='kemasan' id='kemasan'");
                echo form_error('kemasan') ? form_error('kemasan', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('harga') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Harga Satuan', 'harga');
                $data = array('class' => 'form-control number', 'name' => 'harga', 'id' => 'harga', 'type' => 'text', 'value' => set_value('harga', $record->harga));
                echo form_input($data);
                echo form_error('harga') ? form_error('harga', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('total') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Total Harga', 'total');
                $data = array('class' => 'form-control number', 'name' => 'total', 'id' => 'total', 'type' => 'text', 'readonly' => true, 'value' => set_value('total', $record->total));
                echo form_input($data);
                echo form_error('total') ? form_error('total', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('pemesan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Pemesan', 'pemesan');
                $data = array('class' => 'form-control', 'name' => 'pemesan', 'id' => 'pemesan', 'type' => 'text', 'value' => set_value('pemesan', $record->pemesan));
                echo form_input($data);
                echo form_error('pemesan') ? form_error('pemesan', '<p class="help-block">', '</p>') : '';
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
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('toko') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Beli Di Toko', 'toko');
                $data = array('class' => 'form-control', 'name' => 'toko', 'id' => 'toko', 'type' => 'text', 'value' => set_value('toko', $record->toko));
                echo form_input($data);
                echo form_error('toko') ? form_error('toko', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('telpon') ? 'has-error' : null; ?>">
                <?php
                echo form_label('No. Telpon', 'telpon');
                $data = array('class' => 'form-control', 'name' => 'telpon', 'id' => 'telpon', 'type' => 'text', 'value' => set_value('telpon', $record->telpon));
                echo form_input($data);
                echo form_error('telpon') ? form_error('telpon', '<p class="help-block">', '</p>') : '';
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
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('status') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Status', 'status');
                $selected = set_value('status', $record->status);
                $status = array('1' => 'Sudah diTerima', '2' => 'Belum diTerima');
                echo form_dropdown('status', $status, $selected, "class='form-control select2' name='status' id='status'");
                echo form_error('status') ? form_error('status', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group <?php echo form_error('verifikasi') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Verifikasi', 'verifikasi');
                $selected = set_value('verifikasi', $record->verifikasi);
                $verifikasi = array('0' => 'Belum Verifikasi', '1' => 'Sudah Verifikasi');
                echo form_dropdown('verifikasi', $verifikasi, $selected, "class='form-control select2' name='verifikasi' id='verifikasi'");
                echo form_error('verifikasi') ? form_error('verifikasi', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label for="dokumen">Dokumen Kuitansi</label>
                <input type="hidden" id="dokumen" name="dokumen">
                <input type="hidden" id="dokumen_lama" name="dokumen_lama" value="<?= set_value('dokumen_lama', $record->dokumen) ?>">
                <div id="dokumen-upload"></div>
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
          </div>
        </form>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>