<script>
    $('#kecamatan').change(function() {
        var kecamatan = $('#kecamatan').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perhitungan/rekap_perhitungan_rc/kelurahan') ?>",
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
            url: "<?php echo site_url('perhitungan/rekap_perhitungan_rc/tps') ?>",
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

    // Kirim Data Method POST
    function redirectPost(url, target, data, ) {
        var form = $('<form></form>');
        form.attr("method", "post");
        form.attr("action", url);
        form.attr("target", target);

        $.each(data, function(key, value) {
            var input = $('<input type="hidden" name="' + key + '" value="' + value + '">');
            form.append(input);
        });

        $(document.body).append(form);
        form.submit();
    }

    var table;

    $(function() {
        var process = window.location.href + "/ajax_list";
        table = $("#tableIDX").DataTable({
            dom: 'Bfrtip', // Menambahkan elemen 'Buttons' pada DOM DataTables
            buttons: [{
                    text: '<i class="fa fa-file-excel-o"></i> EXPORT',
                    className: 'button-export',
                    action: function(e, dt, node, config) {
                        (async () => {
                            Swal.fire({
                                icon: "info",
                                title: "Export Data",
                                color: "#555",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                width: 400,
                                text: `Tunggu hingga proses export data selesai`,
                                timer: 5000,
                            }).then(() => {
                                redirectPost('<?php echo site_url('perhitungan/rekap_perhitungan_rc/export') ?>', null, {
                                    tokensys: key
                                });
                            });
                        })()
                    },
                },
                {
                    text: '<i class="fa fa-file-pdf-o"></i> PDF',
                    className: 'button-pdf',
                    action: function(e, dt, node, config) {
                        (async () => {
                            Swal.fire({
                                icon: "info",
                                title: "Export Data",
                                color: "#555",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                width: 400,
                                text: `Tunggu hingga proses export data selesai`,
                                timer: 5000,
                            }).then(() => {
                                redirectPost('<?php echo site_url('perhitungan/rekap_perhitungan_rc/pdf') ?>', 'blank_', {
                                    tokensys: key
                                });
                            });
                        })()
                    },
                },
            ],
            processing: true,
            serverSide: true,
            ajax: {
                url: process,
                type: "POST",
                data: {
                    tokensys: key
                },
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
                info: "Lihat Halaman _PAGE_ Dari _PAGES_ Total _MAX_ Data",
                infoEmpty: "Tidak Ada Data Tersedia",
                infoFiltered: "(filtered from _MAX_ total records)",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Lanjut",
                    previous: "Sebelum",
                },
                search: "Pencarian:",
            },
            responsive: true,
            columnDefs: [{
                    targets: [0],
                    orderable: false,
                    responsivePriority: 1,
                },
                {
                    targets: [-1],
                    orderable: false,
                    responsivePriority: 2,
                },
            ],
        });
    });

    // Filter
    $(document).ready(function() {
        var process = window.location.href + '/ajax_list';

        $('#filter').click(function() {
            // e.preventDefault();

            var kecamatan = $('#kecamatan').val();
            var kelurahan = $('#kelurahan').val();
            var tps = $('#tps').val();
            if (kecamatan != '' || kelurahan != '' || tps != '') {
                $('#tableIDX').DataTable().destroy();
                fill_datatable(kecamatan, kelurahan, tps);
            } else {
                $('#tableIDX').DataTable().destroy();
                fill_datatable();
            }
        });

        function fill_datatable(kecamatan = '', kelurahan = '', tps = '') {

            table = $('#tableIDX').DataTable({
                dom: 'Bfrtip', // Menambahkan elemen 'Buttons' pada DOM DataTables
                buttons: [{
                        text: '<i class="fa fa-file-excel-o"></i> EXPORT',
                        className: 'button-export',
                        action: function(e, dt, node, config) {
                            (async () => {
                                Swal.fire({
                                    icon: "info",
                                    title: "Export Data",
                                    color: "#555",
                                    showConfirmButton: false,
                                    allowOutsideClick: false,
                                    width: 400,
                                    text: `Tunggu hingga proses export data selesai`,
                                    timer: 5000,
                                }).then(() => {
                                    redirectPost('<?php echo site_url('perhitungan/rekap_perhitungan_rc/export') ?>', null, {
                                        kecamatan: kecamatan,
                                        kelurahan: kelurahan,
                                        tps: tps,
                                        tokensys: key
                                    });
                                });
                            })()
                        }
                    },
                    {
                        text: '<i class="fa fa-file-pdf-o"></i> PDF',
                        className: 'button-pdf',
                        action: function(e, dt, node, config) {
                            (async () => {
                                Swal.fire({
                                    icon: "info",
                                    title: "Export Data",
                                    color: "#555",
                                    showConfirmButton: false,
                                    allowOutsideClick: false,
                                    width: 400,
                                    text: `Tunggu hingga proses export data selesai`,
                                    timer: 5000,
                                }).then(() => {
                                    redirectPost('<?php echo site_url('perhitungan/rekap_perhitungan_rc/pdf') ?>', 'blank_', {
                                        kecamatan: kecamatan,
                                        kelurahan: kelurahan,
                                        tps: tps,
                                        tokensys: key
                                    });
                                });
                            })()
                        }
                    },
                ],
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
                ]
            });
        }
    })
</script>