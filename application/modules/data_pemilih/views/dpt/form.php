<div class="row">
  <div class="col-md-12">
    <form id="formID" role="form" action="" method="post">
      <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
      <input type="hidden" class="form-control" name="dpt_id" id="dpt_id" value="<?= set_value('dpt_id', $record->id) ?>">
      <div class="col-md-12">
        <div class="form-group <?php echo form_error('tanggal') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Tanggal', 'tanggal');
          $data = array('class' => 'form-control', 'name' => 'tanggal', 'readonly' => true, 'id' => 'tanggal', 'type' => 'text', 'value' => set_value('tanggal',  date('d-m-Y')));
          echo form_input($data);
          echo form_error('tanggal') ? form_error('tanggal', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group <?php echo form_error('kecamatan') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Kecamatan', 'kecamatan');
          $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'kecamatan', 'id' => 'kecamatan', 'type' => 'text', 'value' => set_value('kecamatan', kecamatan($record->kecamatan_id)));
          echo form_input($data);
          echo form_error('kecamatan') ? form_error('kecamatan', '<p class="help-block">', '</p>') : '';
          ?>
          <input type="hidden" class="form-control" name="kecamatan_id" id="kecamatan_id" value="<?= set_value('kecamatan_id', $record->kecamatan_id) ?>">
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group <?php echo form_error('kelurahan') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Kelurahan/Desa', 'kelurahan');
          $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'kelurahan', 'id' => 'kelurahan', 'type' => 'text', 'value' => set_value('kelurahan', kelurahan($record->kelurahan_id)));
          echo form_input($data);
          echo form_error('kelurahan') ? form_error('kelurahan', '<p class="help-block">', '</p>') : '';
          ?>
          <input type="hidden" class="form-control" name="kelurahan_id" id="kelurahan_id" value="<?= set_value('kelurahan_id', $record->kelurahan_id) ?>">
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group <?php echo form_error('tps') ? 'has-error' : null; ?>">
          <?php
          echo form_label('TPS', 'tps');
          $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'tps', 'id' => 'tps', 'type' => 'text', 'value' => set_value('tps', $record->nomor_tps));
          echo form_input($data);
          echo form_error('tps') ? form_error('tps', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group <?php echo form_error('personil') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Nama Koordinator/Relawan', 'personil');
          $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'personil', 'id' => 'personil', 'type' => 'text', 'required' => 'required', 'value' => personil_nik($personil_id));
          echo form_input($data);
          echo form_error('personil') ? form_error('personil', '<p class="help-block">', '</p>') : '';
          ?>
          <input type="hidden" class="form-control" name="personil_id" id="personil_id" value="<?= set_value('personil_id', $personil_id) ?>">
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group <?php echo form_error('nama') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Nama Lengkap', 'nama');
          $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'nama', 'id' => 'nama', 'type' => 'text', 'value' => set_value('nama', $record->nama));
          echo form_input($data);
          echo form_error('nama') ? form_error('nama', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group <?php echo form_error('tanggal_lahir') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Tanggal Lahir', 'tanggal_lahir');
          $data = array('class' => 'form-control datepicker', 'name' => 'tanggal_lahir', 'id' => 'tanggal_lahir', 'type' => 'text', 'required' => 'required');
          echo form_input($data);
          echo form_error('tanggal_lahir') ? form_error('tanggal_lahir', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group <?php echo form_error('usia') ? 'has-error' : null; ?>">
          <?php
          echo form_label('Usia', 'usia');
          $data = array('class' => 'form-control', 'name' => 'usia', 'readonly' => true, 'id' => 'usia', 'type' => 'number', 'required' => 'required', 'value' => set_value('usia', $record->usia));
          echo form_input($data);
          echo form_error('usia') ? form_error('usia', '<p class="help-block">', '</p>') : '';
          ?>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group" id="input-validasi-nik">
          <?php
          echo form_label('NIK', 'nik');
          $data = array('class' => 'form-control', 'name' => 'nik', 'id' => 'nik', 'type' => 'text', 'pattern' => '[0-9]{16}', 'required' => 'required', 'value' => set_value('nik', $nik));
          echo '<div style="display: flex;">';
          echo form_input($data);
          echo form_error('nik') ? form_error('nik', '<p class="help-block">', '</p>') : '';
          ?>
          <button type="button" class="btn btn-danger" id="clear-nik"><i class="fa fa-close"></i></button>
        </div>
        <p class="help-block" id="validasi_nik"></p>
      </div>
  </div>
  <div class="col-md-12">
    <div class="form-group <?php echo form_error('hp') ? 'has-error' : null; ?>">
      <?php
      echo form_label('No. HP', 'hp');
      $data = array('class' => 'form-control', 'name' => 'hp', 'id' => 'hp', 'type' => 'text', 'required' => 'required', 'value' => set_value('hp', '08XXXXXXXXXX'));
      echo form_input($data);
      echo form_error('hp') ? form_error('hp', '<p class="help-block">', '</p>') : '';
      ?>
    </div>
  </div>
  <div class="col-md-12 text-right">
    <div class="box-footer">
      <button type="submit" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save_dtdc()"><i class="fa fa-save"></i> <span> Simpan</span></button>
      <button type="button" class="btn btn-sm btn-flat btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Keluar</button>
    </div>
  </div>
  </form>
</div>
</div>


<script>
  // Hitung Usia
  $(document).ready(function() {
    var usia = $('#usia').val();

    var tahunSekarang = new Date().getFullYear();

    // Perkiraan Tahun Lahir
    var minYear = tahunSekarang - usia - 1; // Usia - 1
    var maxYear = tahunSekarang - usia; // Usia

    function hitungUsia() {
      var tanggal_lahir = $('#tanggal_lahir').val();

      $.ajax({
        type: "POST",
        dataType: "JSON",
        url: "<?php echo site_url('data_pemilih/dpt/usia') ?>",
        data: {
          tanggal_lahir: tanggal_lahir,
          '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
        },
        success: function(data) {
          $('#usia').val(data);
        }
      });
    }
    $('#tanggal_lahir').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      // startView: 2, // Memulai dari tampilan tahun
      // minViewMode: 2, // Pilihan hanya tahun
      startDate: new Date(minYear, 0, 1), // Tanggal awal (minYear)
      endDate: new Date(maxYear, 11, 31), // Tanggal akhir (maxYear)
    }).on('changeDate', function(e) {
      const tanggal_lahir = $(this).val();
      hitungUsia(tanggal_lahir);
    }).datepicker('setDate', '01-01-' + maxYear);

    hitungUsia();
  });

  // Tim Relawan
  // $('#personil').on('focus', function() {

  //   var kecamatan = $('#kecamatan_id').val();
  //   var kelurahan = $('#kelurahan_id').val();

  //   $.ajax({
  //     type: "POST",
  //     dataType: "JSON",
  //     url: "<#?php echo site_url('data_pemilih/dpt/tim_personil') ?>",
  //     data: {
  //       kecamatan: kecamatan,
  //       kelurahan: kelurahan,
  //       '<#?php echo $this->security->get_csrf_token_name(); ?>': '<#?php echo $this->security->get_csrf_hash(); ?>'
  //     },
  //     success: function(data) {

  //       $('#personil').typeahead({
  //         source: data,
  //         autoSelect: true,
  //         minLength: 3,
  //         displayText: function(item) {
  //           return item.nama;
  //         },
  //         afterSelect: function(item) {
  //           // Tampilkan nilai yang dipilih
  //           $('#personil').val(item.nama);
  //           $('#personil_id').val(item.id);
  //         }
  //       });
  //     },
  //   });
  // });

  $('#nik').keyup(function() {
    var nik = $('#nik').val();
    $.ajax({
      type: "POST",
      dataType: "JSON",
      url: "<?php echo site_url('data_pemilih/dpt/validasi_nik') ?>",
      data: {
        nik: nik,
        '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
      },
      success: function(data) {
        if (data.validasi === true) {
          $('#validasi_nik').html('NIK sudah terdaftar');
          $('#input-validasi-nik').addClass('has-error');
          $('#simpan').attr('disabled', 'disabled');
        } else {
          $('#validasi_nik').html('');
          $('#input-validasi-nik').removeClass('has-error');
          $('#simpan').removeAttr('disabled', 'disabled');
        }
      }
    });
  });

  $('#clear-nik').click(function() {
    $('#nik').val('');
  })

  // SIMPAN DTDC
  $("#simpan").click(function() {
    var button = $(this);

    button.attr('disabled', 'disabled');
    button.find('span').text('Loading...');

    setTimeout(function() {
      button.removeAttr('disabled');
      button.find('span').text('Simpan');
    }, 3000);
  });

  function save_dtdc() {
    tinyMCE.triggerSave();

    $.ajax({
      url: '<?php echo site_url('data_pemilih/dpt/pendaftaran_dtdc') ?>',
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
            timer: 1000,
          }).then(() => {
            $(".form-group").removeClass("has-error").removeClass("has-success");
            $(".text-danger").remove();
            $('#modal-daftar').modal('hide');
            reload_table();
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