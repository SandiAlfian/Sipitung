<div class="pl10 pr10">
  <form id="formID" role="form" action="" method="post">
    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
    <div class="row">
      <div class="col-md-12 mb25">
        <dt>
          <h4><b>KECAMATAN</b></h4>
          <h5 class="text-uppercase" id="ket_kecamatan"><?= kecamatan($record->kecamatan_id) ?></h5>
        </dt>
        <dt>
          <h4><b>KELURAHAN/DESA</b></h4>
          <h5 class="text-uppercase" id="ket_kelurahan"><?= kelurahan($record->kelurahan_id) ?></h5>
        </dt>
        <dt>
          <h4><b>TPS</b></h4>
          <h5 class="text-uppercase" id="ket_tps"><?= $record->tps ?></h5>
        </dt>
        <dt>
          <h4><b>Jumlah Pemilih</b></h4>
          <h5 class="text-uppercase" id="ket_jml_pemilih"><?= jumlah_pemilih($record->kecamatan_id, $record->kelurahan_id, $record->tps) ?></h5>
        </dt>
        <hr>
      </div>
      <div class="col-md-12">
        <input class="form-control" type="hidden" name="kecamatan_id" value="<?= $record->kecamatan_id ?>">
        <input class="form-control" type="hidden" name="kelurahan_id" value="<?= $record->kelurahan_id ?>">
        <input class="form-control" type="hidden" name="tps" value="<?= $record->tps ?>">
        <input class="form-control" type="hidden" name="id" value="<?= $record->id ?>">
        <input class="form-control" type="hidden" name="tps_id" value="<?= $tps_id ?>">
      </div>
      <div class="col-md-12">
        <div class="form-group <?php echo form_error('paslon1') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Perolehan Suara ' . paslon('01')->nama, 'paslon1');
          $data = array('class' => 'form-control number', 'name' => 'paslon1', 'id' => 'paslon1', 'type' => 'text', 'value' => set_value('paslon1', $record->paslon1));
          echo form_input($data);
          echo form_error('paslon1') ? form_error('paslon1', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group <?php echo form_error('paslon2') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Perolehan Suara ' . paslon('02')->nama, 'paslon2');
          $data = array('class' => 'form-control number', 'name' => 'paslon2', 'id' => 'paslon2', 'type' => 'text', 'value' => set_value('paslon2', $record->paslon2));
          echo form_input($data);
          echo form_error('paslon2') ? form_error('paslon2', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group <?php echo form_error('tidak_sah') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Suara Tidak Sah', 'tidak_sah');
          $data = array('class' => 'form-control number', 'name' => 'tidak_sah', 'id' => 'tidak_sah', 'type' => 'text', 'value' => set_value('tidak_sah', $record->tidak_sah));
          echo form_input($data);
          echo form_error('tidak_sah') ? form_error('tidak_sah', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group <?php echo form_error('jumlah') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Jumlah Suara', 'jumlah');
          $data = array('class' => 'form-control number', 'name' => 'jumlah', 'readonly' => true, 'id' => 'jumlah', 'type' => 'text', 'value' => set_value('jumlah', $record->jumlah));
          echo form_input($data);
          echo form_error('jumlah') ? form_error('jumlah', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group">
          <label for="dokumen">Upload Dokumen C1</label>
          <input type="hidden" id="dokumen" name="dokumen">
          <input type="hidden" id="dokumen_lama" name="dokumen_lama" value="<?= set_value('dokumen_lama', $record->dokumen) ?>">
          <div id="dokumen-upload"></div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="box-footer">
          <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="kirim_data()"><i class="fa fa-save"></i> <span>Simpan</span></button>
          <button type="reset" class="btn btn-sm btn-flat btn-warning"><i class="fa fa-refresh"></i> Reset</button>
          <button type="button" data-dismiss="modal" class="btn btn-sm btn-flat btn-danger"><i class="fa fa-close"></i> Keluar</button>
        </div>
      </div>
  </form>
</div>

<script>
  $('.number').number(true);
  var key = $("#key").text();

  // Button Load
  $("#simpan").click(function() {
    var button = $(this);

    button.attr('disabled', 'disabled');
    button.find('span').text('Loading...');

    setTimeout(function() {
      button.removeAttr('disabled');
      button.find('span').text('Simpan');
    }, 3000);
  });

  $("#simpan-keluar").click(function() {
    var button = $(this);

    button.attr('disabled', 'disabled');
    button.find('span').text('Loading...');

    setTimeout(function() {
      button.removeAttr('disabled');
      button.find('span').text('Simpan & Keluar');
    }, 3000);
  });

  // Total Jumlah Suara
  $(document).ready(function() {
    function hitungTotal() {
      var paslon1 = $('#paslon1').val();
      var paslon2 = $('#paslon2').val();
      var tidak_sah = $('#tidak_sah').val();
      var jumlah = (parseInt(paslon1, 10) || 0) + (parseInt(paslon2, 10) || 0) + (parseInt(tidak_sah, 10) || 0);
      $('#jumlah').val(jumlah);
    }

    $('#paslon1, #paslon2, #tidak_sah').on('input', function() {
      hitungTotal();
    });
    // Hitung total saat halaman pertama kali dimuat
    hitungTotal();
  })
  // Upload Dokumen
  $(document).ready(function() {
    var kecamatan = $('#ket_kecamatan').text();
    var kelurahan = $('#ket_kelurahan').text();
    var tps = $('#ket_tps').text();
    $("#dokumen-upload").uploadFile({
      url: "<?= site_url('perolehan_suara/upload_file') ?>",
      fileName: "dokumen-upload",
      multiple: false,
      autoSubmit: true,
      dragDrop: true,
      sequential: true,
      sequentialCount: 1,
      maxFileCount: 1,
      showDelete: true,
      allowedTypes: "pdf,jpg,png,jpeg",
      showProgress: true,
      showFileSize: true,
      showFileCounter: false,
      maxFileSize: 5120000,
      returnType: "json",
      formData: {
        kecamatan: kecamatan,
        kelurahan: kelurahan,
        tps: tps,
        <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
      },
      onSuccess: function(files, data, xhr, pd) {
        $('#dokumen').val(data.file_name);
      },
      deleteCallback: function(data, pd) {
        $.post('<?= site_url('perolehan_suara/delete_dokumen'); ?>', {
            dokumen: data.file_name,
            <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
          },
          function(resp, textStatus, jqXHR) {
            alert("Berhasil menghapus file");
          });
        pd.statusbar.hide();
      },
    });

  });

  // Kirim Data Perolehan Suara
  function kirim_data() {
    tinyMCE.triggerSave();

    $.ajax({
      url: '<?php echo site_url('perolehan_suara/kirim_data_suara') ?>',
      type: "POST",
      data: $("#formID").serialize(),
      dataType: "JSON",
      success: function(data) {
        if (data.success == true) {
          Swal.fire({
            icon: "success",
            title: "Berhasil",
            color: "#555",
            showConfirmButton: false,
            allowOutsideClick: false,
            width: 400,
            text: "Data berhasil disimpan",
            timer: 3000,
          }).then(() => {
            $(".form-group").removeClass("has-error").removeClass("has-success");
            $(".text-danger").remove();
            $('#modal-perhitungan').modal('hide');
            reload_table();
            window.location.reload();
          });

        } else {
          Swal.fire({
            icon: "error",
            title: "Gagal",
            color: "#555",
            showConfirmButton: false,
            allowOutsideClick: false,
            width: 400,
            text: "Data gagal disimpan",
            timer: 3000,
          });
          $.each(data.messages, function(key, value) {
            var element = $("#" + key);
            element
              .closest("div.form-group")
              .removeClass("has-error")
              .addClass(value.length > 0 ? "has-error" : "has-success")
              .find(".text-danger")
              .remove();
            element.after(value);
          });
        }
      },
      error: function(jqXHR, textStatus, errorThrown) {
        alert("Ada kesalahan dalam proses penyimpanan/pembaharuan data.");
      },
    });
  }
</script>