<div class="row">
    <div class="col-md-12">
        <form id="formID" role="form" action="" method="post">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
            <input type="hidden" class="form-control" name="barang_id" id="barang_id" value="<?= set_value('barang_id', $barang_id) ?>">
            <input type="hidden" class="form-control" name="kategori_id" id="kategori_id" value="<?= set_value('kategori_id', $kategori_id) ?>">
            <div class="col-md-6">
                <div class="form-group <?php echo form_error('tanggal') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('Tanggal Keluar', 'tanggal');
                    $data = array('class' => 'form-control datepicker', 'placeholder' => ' dd-mm-yyyy ', 'name' => 'tanggal', 'id' => 'tanggal', 'type' => 'text');
                    echo form_input($data);
                    echo form_error('tanggal') ? form_error('tanggal', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group <?php echo form_error('diserahkan_di') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('DiSerahkan Ke', 'diserahkan_di');
                    $data = array('class' => 'form-control', 'name' => 'diserahkan_di', 'id' => 'diserahkan_di', 'type' => 'text');
                    echo form_input($data);
                    echo form_error('diserahkan_di') ? form_error('diserahkan_di', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group <?php echo form_error('diserahkan_oleh') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('Diserahkan Oleh', 'diserahkan_oleh');
                    $data = array('class' => 'form-control', 'name' => 'diserahkan_oleh', 'id' => 'diserahkan_oleh', 'type' => 'text');
                    echo form_input($data);
                    echo form_error('diserahkan_oleh') ? form_error('diserahkan_oleh', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group <?php echo form_error('diterima_oleh') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('Diterima Oleh', 'diterima_oleh');
                    $data = array('class' => 'form-control', 'name' => 'diterima_oleh', 'id' => 'diterima_oleh', 'type' => 'text');
                    echo form_input($data);
                    echo form_error('diterima_oleh') ? form_error('diterima_oleh', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group <?php echo form_error('jumlah_masuk') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('Jumlah Masuk', 'jumlah_masuk');
                    $data = array('class' => 'form-control',  'readonly' => true, 'name' => 'jumlah_masuk', 'id' => 'jumlah_masuk', 'type' => 'number', 'value' => set_value('jumlah_masuk', $jumlah_masuk));
                    echo form_input($data);
                    echo form_error('jumlah_masuk') ? form_error('jumlah_masuk', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group <?php echo form_error('sisa_barang') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('Sisa Barang', 'sisa_barang');
                    $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'sisa_barang', 'id' => 'sisa_barang', 'type' => 'number', 'value' => set_value('sisa_barang', $sisa_barang));
                    echo form_input($data);
                    echo form_error('sisa_barang') ? form_error('sisa_barang', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group <?php echo form_error('jumlah_keluar') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('Jumlah Keluar', 'jumlah_keluar');
                    $data = array('class' => 'form-control', 'name' => 'jumlah_keluar', 'id' => 'jumlah_keluar', 'type' => 'number');
                    echo form_input($data);
                    echo form_error('jumlah_keluar') ? form_error('jumlah_keluar', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group <?php echo form_error('hp') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('No. HP Penerima', 'hp');
                    $data = array('class' => 'form-control', 'name' => 'hp', 'id' => 'hp', 'type' => 'text');
                    echo form_input($data);
                    echo form_error('hp') ? form_error('hp', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group <?php echo form_error('keterangan') ? 'has-error' : null; ?>">
                    <?php
                    echo form_label('Keterangan', 'keterangan');
                    $data = array('class' => 'form-control', 'name' => 'keterangan', 'id' => 'keterangan', 'type' => 'textarea');
                    echo form_textarea($data);
                    echo form_error('keterangan') ? form_error('keterangan', '<p class="help-block">', '</p>') : '';
                    ?>
                </div>
            </div>

            <div class="col-md-12 text-right">
                <div class="box-footer">
                    <button type="submit" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save_distribusi()"><i class="fa fa-save"></i> <span> Simpan</span></button>
                    <button type="button" class="btn btn-sm btn-flat btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Keluar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="<?= base_url('assets/vendor/jquery-number/jquery.number.min.js'); ?>"></script>

<script>
    $('.number').number(true);

    $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
    });

    // Total Harga Barang
    $(document).ready(function() {
        function hitungSisa() {
            var sisa_barang = <?= $sisa_barang ?>;
            var jumlah_keluar = $('#jumlah_keluar').val();
            var total = sisa_barang - jumlah_keluar;
            if (jumlah_keluar == 0 && jumlah_keluar > 0) {
                $('#sisa_barang').val();
            } else if (jumlah_keluar > sisa_barang) {
                $('#sisa_barang').val(0);
                $('#jumlah_keluar').val(sisa_barang);
            } else if (jumlah_keluar < 0) {
                $('#jumlah_keluar').val(0);
            } else {
                $('#sisa_barang').val(total);
            }
        }

        $('#jumlah_keluar').on('input', function() {
            hitungSisa();
        });
        // Hitung total saat halaman pertama kali dimuat
        hitungSisa();
    })

    // SIMPAN DISTRIBUSI BARANG
    $("#simpan").click(function() {
        var button = $(this);

        button.attr('disabled', 'disabled');
        button.find('span').text('Loading...');

        setTimeout(function() {
            button.removeAttr('disabled');
            button.find('span').text('Simpan');
        }, 3000);
    });

    function save_distribusi() {
        tinyMCE.triggerSave();

        $.ajax({
            url: '<?php echo site_url('logistik/persediaan/distribusiBarang') ?>',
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
                        $('#modal-distribusi').modal('hide');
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