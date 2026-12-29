<script src="<?= base_url('assets/vendor/jquery-number/jquery.number.min.js'); ?>"></script>
<script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>

<script>
    // Filter
    var key = $("#key").text();
    var table;

    $(document).ready(function() {
        var process = window.location.href + '/ajax_list';

        $('#filter').click(function() {
            // e.preventDefault();

            var kategori = $('#filterKategori').val();
            if (kategori != '') {
                $('#tableID').DataTable().destroy();
                fill_datatable(kategori);
            } else {
                $('#tableID').DataTable().destroy();
                fill_datatable();
            }
        });

        function fill_datatable(kategori) {
            console.log(kategori);

            table = $('#tableID').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: process,
                    type: "POST",
                    data: {
                        kategori: kategori,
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

    $(document).on('click', '#getDistribusi', function(e) {
        e.preventDefault();

        var barang_id = $(this).data('barang_id'); // get nama dokumen
        var kategori_id = $(this).data('kategori_id'); // get nama dokumen
        var jumlah_masuk = $(this).data('jumlah_masuk'); // get nama dokumen

        $('#distribusi-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('logistik/persediaan/distribusiForm'); ?>',
                type: 'POST',
                data: {
                    'barang_id': barang_id,
                    'kategori_id': kategori_id,
                    'jumlah_masuk': jumlah_masuk,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                //console.log(data); 
                $('#distribusi-content').html(''); // blank before load.
                $('#distribusi-content').html(data); // load here
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#distribusi-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });

    });
</script>