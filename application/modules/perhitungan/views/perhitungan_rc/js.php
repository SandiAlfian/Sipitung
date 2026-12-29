<script src="<?= base_url('assets/vendor/jquery-number/jquery.number.min.js'); ?>"></script>
<script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>
<script src="https://cdn.canvasjs.com/ga/canvasjs.min.js"></script>

<script>
    $('.number').number(true);
    var key = $("#key").text();

    // Kirim Data ke Form
    function redirectPost(url, data) {
        var form = $('<form></form>');
        form.attr("method", "post");
        form.attr("action", url);

        $.each(data, function(key, value) {
            var input = $('<input type="hidden" name="' + key + '" value="' + value + '">');
            form.append(input);
        });

        $(document.body).append(form);
        form.submit();
    }

    $(document).on('click', '#kirimData', function(e) {
        e.preventDefault();
        var data_kecamatan = $(this).data('kecamatan');
        var data_kelurahan = $(this).data('kelurahan');
        var data_tps = $(this).data('tps');

        redirectPost('<?php echo site_url('perhitungan/perhitungan_rc/created') ?>', {
            kecamatan: data_kecamatan,
            kelurahan: data_kelurahan,
            tps: data_tps,
            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
        });
    });


    $('#kecamatan').change(function() {
        var kecamatan = $('#kecamatan').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perhitungan/perhitungan_rc/kelurahan') ?>",
            data: {
                kecamatan: kecamatan,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {

                var html = '';
                html += '<option value="">Pilih Kelurahan/Desa</option>';
                if (data.length > 0) {
                    data.forEach(function(kelurahan) {
                        html += '<option value="' + kelurahan.kode + '">' + kelurahan.kelurahan + '</option>';
                    });
                }

                $('#kelurahan').html(html).trigger('change');
            }
        });
    })

    $('#kelurahan').change(function() {
        var kelurahan = $('#kelurahan').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perhitungan/perhitungan_rc/tps') ?>",
            data: {
                kelurahan: kelurahan,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {

                var html = '';
                html += '<option value="">Pilih TPS</option>';
                if (data.length > 0) {
                    data.forEach(function(tps) {
                        html += '<option value="' + tps.tps + '">' + tps.tps + '</option>';
                    });
                }


                $('#tps').html(html).trigger('change');
            }
        });
    })

    // Upload Dokumen
    $(document).ready(function() {
        var kecamatan = $('#ket_kecamatan').text();
        var kelurahan = $('#ket_kelurahan').text();
        var tps = $('#ket_tps').text();
        $("#dokumen-upload").uploadFile({
            url: "<?= site_url('perhitungan/perhitungan_rc/upload_file') ?>",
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
                $.post('<?= site_url('perhitungan/perhitungan_rc/delete_dokumen'); ?>', {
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

    // Filter
    function perhitunganSuara(kecamatan = '', kelurahan = '', tps = '') {
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perhitungan/perhitungan_rc/perhitungan_suara') ?>",
            data: {
                kecamatan: kecamatan,
                kelurahan: kelurahan,
                tps: tps,
                tokensys: key
            },
            success: function(data) {
                $('#hitung_paslon1').html(data.paslon1);
                $('#hitung_paslon2').html(data.paslon2);
                $('#hitung_tidak_sah').html(data.tidak_sah);
                $('#hitung_total_suara').html(data.jumlah);
                $('#jumlah_pemilih').html(data.jumlah_pemilih);
            }
        });
    }


    function grafikPerhitungan(kecamatan = '', kelurahan = '', tps = '') {
        return $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perhitungan/perhitungan_rc/grafik_perhitungan') ?>",
            data: {
                kecamatan: kecamatan,
                kelurahan: kelurahan,
                tps: tps,
                tokensys: key
            },
            success: function(data) {
                var chart = new CanvasJS.Chart("chartContainer", {
                    animationEnabled: true,
                    theme: "light2", // "light1", "light2", "dark1", "dark2"
                    axisY: {
                        title: "Perolehan Suara",
                        // interval: 20, // Mengatur jarak antar label pada sumbu Y menjadi 1
                        valueFormatString: "#", // Mengatur agar hanya menampilkan angka bulat
                    },
                    data: [{
                        type: "column",
                        showInLegend: true,
                        legendMarkerColor: "grey",
                        legendText: "HASIL REAL COUNT PEROLEHAN SUARA",
                        dataPoints: data // Menggunakan hasil dari Ajax
                    }]
                });
                chart.render();
            },
            error: function(xhr, status, error) {
                console.log("Error:", error);
            }
        });
    }
    
    var table;
    $(document).ready(function() {
        var process = window.location.href + '/ajax_list';
        $('#tableIDX').hide();

        $('#filter').click(function() {
            var kecamatan = $('#kecamatan').val();
            var kelurahan = $('#kelurahan').val();
            var tps = $('#tps').val();
            if (kecamatan != '' && kelurahan != '' || tps != '') {
                $('#tableIDX').DataTable().destroy();
                fill_datatable(kecamatan, kelurahan, tps);
                perhitunganSuara(kecamatan, kelurahan, tps);
                grafikPerhitungan(kecamatan, kelurahan, tps);
                $('#tableIDX').show();
            } else {
                Swal.fire({
                    icon: "info",
                    title: "Pemberitahuan",
                    color: "#555",
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    width: 400,
                    text: "Kolom Kecamatan & Kelurahan harus diisi",
                    timer: 3000,
                });
                $('#tableIDX').DataTable().destroy();
            }
        });

        if ($.fn.DataTable.isDataTable('#tableIDX')) {
            $('#tableIDX').DataTable().destroy();
        }

        function fill_datatable(kecamatan = '', kelurahan = '', tps = '') {
            table = $('#tableIDX').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: process,
                    type: "POST",
                    data: {
                        kecamatan: kecamatan,
                        kelurahan: kelurahan,
                        tps: tps,
                        tokensys: key
                    }
                },
                paging: true,
                lengthChange: false,
                searching: true,
                ordering: true,
                info: true,
                autoWidth: true,
                language: {
                    lengthMenu: "Tampilkan _MENU_ Baris",
                    zeroRecords: "Maaf - Data Tidak Ditemukan",
                    info: "Lihat Halaman _PAGE_ Dari _PAGES_",
                    infoEmpty: "Tidak Ada Data Tersedia",
                    infoFiltered: "(filtered from _MAX_ total records)",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Lanjut",
                        previous: "Sebelum"
                    },
                    search: "Pencarian:",
                },
                responsive: true,
                columnDefs: [{
                        targets: [0],
                        orderable: false,
                        responsivePriority: 1
                    },
                    {
                        targets: [-1],
                        orderable: false,
                        responsivePriority: 2
                    },
                ],
            });
        }
    });

    // Detail Hasil Pop Up
    $(document).on('click', '#getHasil', function(e) {
        e.preventDefault();

        var id = $(this).data('id'); // get id

        $('#hasil-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('perhitungan/perhitungan_rc/detail_perhitungan'); ?>',
                type: 'POST',
                data: {
                    'id': id,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                //console.log(data); 
                $('#hasil-content').html(''); // blank before load.
                $('#hasil-content').html(data); // load here
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#hasil-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });

    });

    // Kirim Perhitungan
    $(document).on('click', '#kirimPerolehanSuara', function(e) {
        e.preventDefault();

        var kecamatan = $(this).data('kecamatan'); // get id
        var kelurahan = $(this).data('kelurahan'); // get id
        var tps = $(this).data('tps'); // get id

        // Simpan Data Pada Modal
        $('#modal-perhitungan').data('kecamatan', kecamatan);
        $('#modal-perhitungan').data('kelurahan', kelurahan);
        $('#modal-perhitungan').data('tps', tps);

        $('#perhitungan-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('perhitungan/perhitungan_rc/form_perolehan_suara'); ?>',
                type: 'POST',
                data: {
                    'kecamatan': kecamatan,
                    'kelurahan': kelurahan,
                    'tps': tps,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                //console.log(data); 
                $('#perhitungan-content').html(''); // blank before load.
                $('#perhitungan-content').html(data); // load here
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#perhitungan-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });

    });


    $('#modal-perhitungan').on('hidden.bs.modal', function() {
        // Ambil data yang disimpan di dalam modal
        var kecamatan = $(this).data('kecamatan');
        var kelurahan = $(this).data('kelurahan');
        var tps = $(this).data('tps');

        perhitunganSuara(kecamatan, kelurahan, tps);
        grafikPerhitungan(kecamatan, kelurahan, tps);

    });

    // Preview Dokumen C1 Pop Up
    $(document).on('click', '#getDokumen', function(e) {
        e.preventDefault();

        var dokumen = $(this).data('dokumen'); // get nama dokumen

        $('#dokumen-content').html(''); // leave this div blank
        $('#download-dokumen').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('perhitungan/perhitungan_rc/previewDokumen'); ?>',
                type: 'POST',
                data: {
                    'dokumen': dokumen,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                $('#dokumen-content').html(''); // blank before load.
                $('#dokumen-content').html(data); // load here
                $('#download-dokumen').html('<a href="<?= site_url('uploads/dokumen_c1') ?>' + dokumen + '" download class="btn btn-flat btn-success" data-toggle="tooltip" title="Download"><i class="fa fa-download"></i> Download</a>');
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#dokumen-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });

    });
</script>