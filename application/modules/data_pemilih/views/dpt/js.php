<script>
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


    $('#kecamatan').change(function() {
        var kecamatan = $('#kecamatan').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('data_pemilih/dpt/kelurahan') ?>",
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
            url: "<?php echo site_url('data_pemilih/dpt/tps') ?>",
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

    $('#personil_filter').ready(function() {
        var kecamatan = $('#kecamatan').val();
        var kelurahan = $('#kelurahan').val();
        // var tps = $('#tps').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('data_pemilih/dpt/personil') ?>",
            data: {
                kecamatan: kecamatan,
                kelurahan: kelurahan,
                // tps: tps,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {

                var html = '';
                html += '<option value="">Pilih Koordinator/Relawan</option>';
                if (data.length > 0) {
                    data.forEach(function(personil) {
                        html += '<option value="' + personil.id + '">' + personil.nama + ' (' + personil.nik + ') </option>';
                    });
                }


                $('#personil_filter').html(html);
            }
        });
    })

    $('#kecamatan, #kelurahan, #tps').change(function() {
        var kecamatan = $('#kecamatan').val();
        var kelurahan = $('#kelurahan').val();
        // var tps = $('#tps').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('data_pemilih/dpt/personil') ?>",
            data: {
                kecamatan: kecamatan,
                kelurahan: kelurahan,
                // tps: tps,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {

                var html = '';
                html += '<option value="">Pilih Koordinator/Relawan</option>';
                if (data.length > 0) {
                    data.forEach(function(personil) {
                        var tps = personil.tps ? personil.tps : '-';
                        html += '<option value="' + personil.id + '">' + personil.nama + ' (' + personil.nik + ') | TPS : ' + tps + '</option>';
                    });
                }


                $('#personil_filter').html(html);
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
                            const inputValue = '';
                            const {
                                value: nomor
                            } = await Swal.fire({
                                title: "EXPORT DATA",
                                text: "Maksimal hanya 50000 data yang dapat diexport ke format excel, silahkan lanjutkan nomor berikutnya jika ingin export lebih lanjut",
                                confirmButtonText: 'EXPORT',
                                confirmButtonColor: '#15DB81',
                                input: "number",
                                inputLabel: "INPUT NOMOR AWAL DATA",
                                inputValue,
                                showCancelButton: true,
                                inputValidator: (value) => {
                                    if (!value) {
                                        return "NOMOR TIDAK BOLEH KOSONG ";
                                    }
                                }
                            });
                            if (nomor) {
                                Swal.fire({
                                    icon: "info",
                                    title: "Export Data",
                                    color: "#555",
                                    showConfirmButton: false,
                                    allowOutsideClick: false,
                                    width: 400,
                                    text: `Export data dimulai dari data ke ${nomor}. Hanya 50000 total data yang dapat diexport.`,
                                    timer: 5000,
                                }).then(() => {
                                    redirectPost('<?php echo site_url('data_pemilih/dpt/export') ?>', null, {
                                        nomor: nomor,
                                        tokensys: key
                                    });
                                });
                            }
                        })()
                    },
                },
                {
                    text: '<i class="fa fa-file-pdf-o"></i> PDF',
                    className: 'button-pdf',
                    action: function(e, dt, node, config) {
                        (async () => {
                            const inputValue = '';
                            const {
                                value: nomor
                            } = await Swal.fire({
                                title: "EXPORT DATA",
                                text: "Maksimal hanya 50000 data yang dapat diexport ke format pdf, silahkan lanjutkan nomor berikutnya jika ingin export lebih lanjut",
                                confirmButtonText: 'EXPORT',
                                confirmButtonColor: '#15DB81',
                                input: "number",
                                inputLabel: "INPUT NOMOR AWAL DATA",
                                inputValue,
                                showCancelButton: true,
                                inputValidator: (value) => {
                                    if (!value) {
                                        return "NOMOR TIDAK BOLEH KOSONG ";
                                    }
                                }
                            });
                            if (nomor) {
                                Swal.fire({
                                    icon: "info",
                                    title: "Export Data",
                                    color: "#555",
                                    showConfirmButton: false,
                                    allowOutsideClick: false,
                                    width: 400,
                                    text: `Export data dimulai dari data ke ${nomor}. Hanya 50000 total data yang dapat diexport.`,
                                    timer: 5000,
                                }).then(() => {
                                    redirectPost('<?php echo site_url('data_pemilih/dpt/pdf') ?>', 'blank_', {
                                        nomor: nomor,
                                        tokensys: key
                                    });
                                });
                            }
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
        total_data();
        var process = window.location.href + '/ajax_list';

        $('#filter').click(function() {
            // e.preventDefault();

            var kecamatan = $('#kecamatan').val();
            var kelurahan = $('#kelurahan').val();
            var tps = $('#tps').val();
            var keterangan = $('#keterangan').val();
            if (kecamatan != '' || kelurahan != '' || tps != '') {
                $('#tableIDX').DataTable().destroy();
                fill_datatable(kecamatan, kelurahan, tps, keterangan);
                total_data(kecamatan, kelurahan, tps, keterangan);
            } else {
                $('#tableIDX').DataTable().destroy();
                fill_datatable();
            }
        });

        function total_data(kecamatan = '', kelurahan = '', tps = '', keterangan = '') {
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('data_pemilih/dpt/total_data') ?>",
                data: {
                    kecamatan: kecamatan,
                    kelurahan: kelurahan,
                    tps: tps,
                    keterangan: keterangan,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                success: function(data) {
                    $('#total_data').html(data);
                }
            });
        }

        function fill_datatable(kecamatan = '', kelurahan = '', tps = '', keterangan = '') {

            table = $('#tableIDX').DataTable({
                dom: 'Bfrtip', // Menambahkan elemen 'Buttons' pada DOM DataTables
                buttons: [{
                        text: '<i class="fa fa-file-excel-o"></i> EXPORT',
                        className: 'button-export',
                        action: function(e, dt, node, config) {
                            (async () => {
                                const inputValue = '';
                                const {
                                    value: nomor
                                } = await Swal.fire({
                                    title: "EXPORT DATA",
                                    text: "Maksimal hanya 50000 data yang dapat diexport ke format excel, silahkan lanjutkan nomor berikutnya jika ingin export lebih lanjut",
                                    confirmButtonText: 'EXPORT',
                                    confirmButtonColor: '#15DB81',
                                    input: "number",
                                    inputLabel: "INPUT NOMOR AWAL DATA",
                                    inputValue,
                                    showCancelButton: true,
                                    inputValidator: (value) => {
                                        if (!value) {
                                            return "NOMOR TIDAK BOLEH KOSONG ";
                                        }
                                    }
                                });
                                if (nomor) {
                                    Swal.fire({
                                        icon: "info",
                                        title: "Export Data",
                                        color: "#555",
                                        showConfirmButton: false,
                                        allowOutsideClick: false,
                                        width: 400,
                                        text: `Export data dimulai dari data ke ${nomor}. Hanya 50000 total data yang dapat diexport.`,
                                        timer: 5000,
                                    }).then(() => {
                                        redirectPost('<?php echo site_url('data_pemilih/dpt/export') ?>', null, {
                                            kecamatan: kecamatan,
                                            kelurahan: kelurahan,
                                            tps: tps,
                                            keterangan: keterangan,
                                            nomor: nomor,
                                            tokensys: key
                                        });
                                    });
                                }
                            })()
                        }
                    },
                    {
                        text: '<i class="fa fa-file-pdf-o"></i> PDF',
                        className: 'button-pdf',
                        action: function(e, dt, node, config) {
                            (async () => {
                                const inputValue = '';
                                const {
                                    value: nomor
                                } = await Swal.fire({
                                    title: "EXPORT DATA",
                                    text: "Maksimal hanya 50000 data yang dapat diexport ke format pdf, silahkan lanjutkan nomor berikutnya jika ingin export lebih lanjut",
                                    confirmButtonText: 'EXPORT',
                                    confirmButtonColor: '#15DB81',
                                    input: "number",
                                    inputLabel: "INPUT NOMOR AWAL DATA",
                                    inputValue,
                                    showCancelButton: true,
                                    inputValidator: (value) => {
                                        if (!value) {
                                            return "NOMOR TIDAK BOLEH KOSONG ";
                                        }
                                    }
                                });
                                if (nomor) {
                                    Swal.fire({
                                        icon: "info",
                                        title: "Export Data",
                                        color: "#555",
                                        showConfirmButton: false,
                                        allowOutsideClick: false,
                                        width: 400,
                                        text: `Export data dimulai dari data ke ${nomor}. Hanya 50000 total data yang dapat diexport.`,
                                        timer: 5000,
                                    }).then(() => {
                                        redirectPost('<?php echo site_url('data_pemilih/dpt/pdf') ?>', 'blank_', {
                                            kecamatan: kecamatan,
                                            kelurahan: kelurahan,
                                            tps: tps,
                                            keterangan: keterangan,
                                            nomor: nomor,
                                            tokensys: key
                                        });
                                    });
                                }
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
                        keterangan: keterangan,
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
    });


    // MODAL DAFTAR DTDC
    var modal = $('#modal-daftar').html();

    $(document).on('click', '#getDaftar', function(e) {
        e.preventDefault();
        var dpt_id   = $(this).data('dpt_id'); 
        var personil = $('#personil_filter').val(); 

        if (personil != '') {
            $('#daftar-content').html(''); // leave this div blank
            $('#modal-loader').show(); // load ajax loader on button click
            $('#modal-daftar').html(modal);

            $.ajax({
                    url: '<?php echo site_url('data_pemilih/dpt/form_daftar_dtdc'); ?>',
                    type: 'POST',
                    data: {
                        'dpt_id'     : dpt_id,
                        'personil'   : personil,
                        '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                    },
                    dataType: 'html'
                })
                .done(function(data) {
                    //console.log(data);
                    $('#daftar-content').html(''); // blank before load.
                    $('#daftar-content').html(data); // load here
                    $('#modal-loader').hide(); // hide loader  
                })
                .fail(function() {
                    $('#daftar-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                    $('#modal-loader').hide();
                });
        } else {
            $('#modal-daftar').html('');
            $('#modal-daftar').modal('hide');
            Swal.fire({
                icon: "info",
                title: "Peringatan",
                color: "#555",
                showConfirmButton: false,
                allowOutsideClick: false,
                width: 400,
                text: `Tim Koordinator/Relawan harus dipilih`,
                timer: 3000,
            })
        }
    });
</script>