<script>
    $('select').select2({
        theme: 'bootstrap',
        width: '100%'
    });

    $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
    });

    // Save DTDC
    var isProcessing = false;

    function save_dtdc() {
        if (isProcessing) return; // Cegah eksekusi jika sudah dalam proses
        isProcessing = true;

        var location = window.location.href;
        var process = location.substring(location.lastIndexOf("/") + 1);

        if (process == "created") {
            var current = window.location.toString();
            var url = current.replace(/created/, "ajax_save");
        } else {
            var current = window.location.toString();
            var url = current.replace(/updated/, "ajax_update");
        }

        tinyMCE.triggerSave();

        $.ajax({
            url: url,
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
                        <?php if ($record->id == '') : ?>
                            $('#dpt').val('');
                            $('#dpt_id').val('');
                            $('#hp').val('');
                            $('#nik').val('');
                            $('#tanggal_lahir').val('');
                            $('#usia').val('');
                        <?php endif; ?>
                        $(".form-group").removeClass("has-error").removeClass("has-success");
                        $(".text-danger").remove();

                        // tutup pesan
                        $(".alert-success")
                            .delay(250)
                            .show(10, function() {
                                $(this)
                                    .delay(1000)
                                    .hide(10, function() {
                                        $(this).remove();
                                    });
                            });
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
                    isProcessing = false;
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
                isProcessing = false;
                alert("Ada kesalahan dalam proses penyimpanan/pembaharuan data.");
            },
        });
    }

    function saveout_dtdc() {
        var location = window.location.href;
        var process = location.substring(location.lastIndexOf("/") + 1);
        var n = location.search("created");

        if (process == "created") {
            var current = window.location.toString();
            var url = current.replace(/created/, "ajax_save");
        } else {
            var current = window.location.toString();
            var url = current.replace(/updated/, "ajax_update");
        }

        $.ajax({
            url: url,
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

                        // tutup pesan
                        $(".alert-success")
                            .delay(250)
                            .show(10, function() {
                                $(this)
                                    .delay(1000)
                                    .hide(10, function() {
                                        $(this).remove();
                                    });
                            });

                        var location = window.location.href;
                        var n = location.search("created");

                        if (n > 0) {
                            var current = window.location.toString();
                            var lastIndex = location.substring(
                                location.lastIndexOf("created") - 1
                            );
                            var url = current.replace(lastIndex, "");
                            window.location.href = url;
                            reload_table();
                        } else {
                            var current = window.location.toString();
                            var lastIndex = location.substring(
                                location.lastIndexOf("updated") - 1
                            );
                            var url = current.replace(lastIndex, "");
                            window.location.href = url;
                            reload_table();
                        }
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

    // Hitung Usia
    $(document).ready(function() {
        function hitungUsia() {
            var tanggal_lahir = $('#tanggal_lahir').val();

            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('dtdc/daftar/usia') ?>",
                data: {
                    tanggal_lahir: tanggal_lahir,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                success: function(data) {
                    $('#usia').val(data);
                    $('#dpt').on('focus', function() {
                        nama_dpt(data);
                    });
                }
            });
        }
        $('#tanggal_lahir').datepicker({
            format: 'dd-mm-yyyy', // Format sesuai yang dibutuhkan
            autoclose: true
        }).on('changeDate', function(e) {
            const tanggal_lahir = $(this).val();
            hitungUsia(tanggal_lahir);
            $('.typeahead').typeahead('destroy')
        });

        hitungUsia();

        $('#dpt').on('focus', function() {
            var usia = $('#usia').val();
            nama_dpt(usia);
        });
    });

    var key = $("#key").text();
    var kelurahan_id = $("#kelurahan_id").val();
    var no_tps = $("#no_tps").val();

    $('#kecamatan').change(function() {
        var kecamatan = $('#kecamatan').val();
        localStorage.setItem('kecamatan', kecamatan);

        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('dtdc/daftar/kelurahan') ?>",
            data: {
                kecamatan: kecamatan,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {

                var html = '';
                html += '<option value="">Kelurahan/Desa</option>';
                if (data.length > 0) {
                    data.forEach(function(kelurahan) {
                        html += '<option value="' + kelurahan.kode + '">' + kelurahan.kelurahan + '</option>';
                    });
                }

                $('#kelurahan').html(html).trigger('change');
            }
        });
    })

    $('#kecamatan').ready(function() {
        var kecamatan = $('#kecamatan').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('dtdc/daftar/kelurahan_update') ?>",
            data: {
                kelurahan_id: kelurahan_id,
                kecamatan: kecamatan,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {
                $('#kelurahan').html(data);
            }
        });
    })

    $('#kelurahan').change(function() {
        var kelurahan = $('#kelurahan').val();
        localStorage.setItem('kelurahan', kelurahan);

        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('dtdc/daftar/tps') ?>",
            data: {
                kelurahan: kelurahan,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {

                var html = '';
                html += '<option value="">TPS</option>';
                if (data.length > 0) {
                    data.forEach(function(tps) {
                        html += '<option value="' + tps.tps + '">' + tps.tps + '</option>';
                    });
                }

                $('#tps').html(html).trigger('change');
            }
        });
    })

    $('#kelurahan').ready(function() {
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('dtdc/daftar/tps_update') ?>",
            data: {
                no_tps: no_tps,
                kelurahan_id: kelurahan_id,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {
                $('#tps').html(data);
            }
        });
    })

    $('#tps').change(function() {
        var tps = $('#tps').val();
        localStorage.setItem('tps', tps);
    });

    // Record Sementara Inputan Select Option
    <?php if ($record->kecamatan_id == '') : ?>
        $(document).ready(function() {
            var record_kecamatan = localStorage.getItem('kecamatan');

            if (record_kecamatan) {
                $('#kecamatan').val(record_kecamatan).trigger('change');


                if (record_kecamatan != '') {
                    var record_kelurahan = localStorage.getItem('kelurahan');

                    $.ajax({
                        type: "POST",
                        dataType: "JSON",
                        url: "<?php echo site_url('dtdc/daftar/kelurahan_update') ?>",
                        data: {
                            kelurahan_id: record_kelurahan,
                            kecamatan: record_kecamatan,
                            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                        },
                        success: function(data) {
                            $('#kelurahan').html(data).trigger('change');
                        }
                    });
                }
            }
        });
    <?php endif; ?>

    // Nama DPT
    function nama_dpt(usia = '') {
        var kelurahan = $('#kelurahan').val();
        var tps = $('#tps').val();
        var usia = $('#usia').val();
        var nik = $('#no_nik').val();

        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('dtdc/daftar/dpt') ?>",
            data: {
                kelurahan: kelurahan,
                tps: tps,
                usia: usia,
                nik: nik,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {

                $('#dpt').typeahead({
                    source: data,
                    autoSelect: true,
                    minLength: 3,
                    displayText: function(item) {
                        return item.nama;
                    },
                    afterSelect: function(item) {
                        $('#dpt').val(item.nama);
                        $('#dpt_id').val(item.id); // Simpan id dari item yang dipilih
                    }
                });
            },
        });
    };

    // Tim Relawan
    $('#personil').on('focus', function() {

        updateTypeahead();

        // Ambil nilai dari localStorage saat halaman direfresh
        if (localStorage.getItem('personil')) {
            $('#personil').val(localStorage.getItem('personil'));
        }
        if (localStorage.getItem('personil_id')) {
            $('#personil_id').val(localStorage.getItem('personil_id'));
        }

        // Fungsi untuk memperbarui typeahead berdasarkan kecamatan dan kelurahan
        function updateTypeahead() {
            var kecamatan = $('#kecamatan').val();
            var kelurahan = $('#kelurahan').val();

            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('dtdc/daftar/tim_personil') ?>",
                data: {
                    kecamatan: kecamatan,
                    kelurahan: kelurahan,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                success: function(data) {
                    $('#personil').typeahead('destroy');

                    $('#personil').typeahead({
                        source: data,
                        autoSelect: true,
                        minLength: 3,
                        displayText: function(item) {
                            return item.nama;
                        },
                        afterSelect: function(item) {
                            // Simpan data ke localStorage ketika item dipilih
                            localStorage.setItem('personil', item.nama);
                            localStorage.setItem('personil_id', item.id);

                            // Tampilkan nilai yang dipilih
                            $('#personil').val(item.nama);
                            $('#personil_id').val(item.id);
                        }
                    });
                },
            });
        }

        $(document).on('change', '#kecamatan, #kelurahan', function() {
            updateTypeahead();
            clearLocalStorage();
        });

        function clearLocalStorage() {
            localStorage.removeItem('personil');
            localStorage.removeItem('personil_id');
        }

    });

    // Hapus value record sementara ketika berpindah halaman
    $('#simpan-keluar, #keluar, #reset, a').click(function() {
        localStorage.removeItem('personil');
        localStorage.removeItem('personil_id');
        localStorage.removeItem('kecamatan');
        localStorage.removeItem('kelurahan');
        localStorage.removeItem('tps');
    })

    $(document).keypress(function(e) {
        if (e.which == 13) {
            if (isProcessing) return;
            isProcessing = true;

            $('#simpan').trigger('click');

            <?php if ($record->id == '') : ?>
                $('#dpt').val('');
                $('#dpt_id').val('');
                $('#hp').val('');
                $('#nik').val('');
                $('#tanggal_lahir').val('');
                $('#usia').val('');
            <?php endif; ?>
        }
        isProcessing = false;
    });
</script>