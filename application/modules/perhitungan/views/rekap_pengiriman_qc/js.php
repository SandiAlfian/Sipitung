<script>
    $('#kecamatan').change(function() {
        var kecamatan = $('#kecamatan').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perhitungan/rekap_pengiriman_qc/kelurahan') ?>",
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
        jumlah_tps();

        var process = window.location.href + '/ajax_list';

        $('#filter').click(function() {
            // e.preventDefault();
            var kecamatan = $('#kecamatan').val();
            var kelurahan = $('#kelurahan').val();

            if (kecamatan != '' || kelurahan != '') {
                $('#tableIDX').DataTable().destroy();
                fill_datatable(kecamatan, kelurahan);
                jumlah_tps(kecamatan, kelurahan);
            } else {
                $('#tableIDX').DataTable().destroy();
                fill_datatable();
                jumlah_tps();
            }
        });

        function jumlah_tps(kecamatan = '', kelurahan = '', tps = '') {
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('perhitungan/rekap_pengiriman_qc/jumlah_tps') ?>",
                data: {
                    kecamatan: kecamatan,
                    kelurahan: kelurahan,
                    tps: tps,
                    tokensys: key
                },
                success: function(data) {
                    $('#jml_tps').html(data.jml_tps);
                    $('#jml_tps_sudah').html(data.jml_tps_sudah);
                    $('#jml_tps_belum').html(data.jml_tps_belum);
                }
            });
        };


        function fill_datatable(kecamatan = '', kelurahan = '') {

            table = $('#tableIDX').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: process,
                    type: "POST",
                    data: {
                        kecamatan: kecamatan,
                        kelurahan: kelurahan,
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