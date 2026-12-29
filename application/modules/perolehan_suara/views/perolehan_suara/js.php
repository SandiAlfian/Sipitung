<script src="<?= base_url('assets/vendor/jquery-number/jquery.number.min.js'); ?>"></script>
<script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>
<script src="https://cdn.canvasjs.com/ga/canvasjs.min.js"></script>

<script>
    // Tabel
    $(document).ready(function() {
        var process = window.location.href + '/ajax_list';
        var kecamatan = '<?= $personil->kecamatan_id; ?>';
        var kelurahan = '<?= $personil->kelurahan_id; ?>';
        var tps = '<?= $personil->tps; ?>';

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
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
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
    });

    // Perhitungan Suara
    $(document).ready(function() {
        var kecamatan = '<?= $personil->kecamatan_id; ?>';
        var kelurahan = '<?= $personil->kelurahan_id; ?>';
        var tps = '<?= $personil->tps; ?>';

        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perolehan_suara/perhitungan_suara') ?>",
            data: {
                kecamatan: kecamatan,
                kelurahan: kelurahan,
                tps: tps,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {
                $('#hitung_paslon1').html(data.paslon1);
                $('#hitung_paslon2').html(data.paslon2);
                $('#hitung_tidak_sah').html(data.tidak_sah);
                $('#hitung_total_suara').html(data.jumlah);
            }
        });
    });

    // Grafik Perhitungan Suara
    $(document).ready(function() {
        var kecamatan = '<?= $personil->kecamatan_id; ?>';
        var kelurahan = '<?= $personil->kelurahan_id; ?>';
        var tps = '<?= $personil->tps; ?>';

        return $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perolehan_suara/grafik_perhitungan_suara') ?>",
            data: {
                kecamatan: kecamatan,
                kelurahan: kelurahan,
                tps: tps,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {
                var chart = new CanvasJS.Chart("chartContainer", {
                    animationEnabled: true,
                    theme: "light2", // "light1", "light2", "dark1", "dark2"
                    axisY: {
                        title: "Perolehan Suara",
                        interval: 20,  // Mengatur jarak antar label pada sumbu Y menjadi 1
                        valueFormatString: "#",  // Mengatur agar hanya menampilkan angka bulat
                    },
                    data: [{
                        type: "column",
                        showInLegend: true,
                        legendMarkerColor: "grey",
                        legendText: "HASIL PEROLEHAN SUARA",
                        dataPoints: data // Menggunakan hasil dari Ajax
                    }]
                });
                chart.render();
            },
            error: function(xhr, status, error) {
                console.log("Error:", error);
            }
        });
    });

    // Detail Perhitungan Pop Up
    $(document).on('click', '#getHasil', function(e) {
        e.preventDefault();

        var id = $(this).data('id'); // get id

        $('#hasil-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('perolehan_suara/detail_perhitungan_suara'); ?>',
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

    $(document).on('click', '#kirimPerolehanSuara', function(e) {
        e.preventDefault();

        var kecamatan = $(this).data('kecamatan'); // get id
        var kelurahan = $(this).data('kelurahan'); // get id
        var tps = $(this).data('tps'); // get id

        $('#perhitungan-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('perolehan_suara/form_perolehan_suara'); ?>',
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

    // Preview Dokumen C1 Pop Up
    $(document).on('click', '#getDokumen', function(e) {
        e.preventDefault();

        var dokumen = $(this).data('dokumen'); // get nama dokumen

        $('#dokumen-content').html(''); // leave this div blank
        $('#download-dokumen').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('perolehan_suara/previewDokumen'); ?>',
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