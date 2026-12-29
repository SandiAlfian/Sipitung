<script src="<?= base_url('assets/vendor/jquery-number/jquery.number.min.js'); ?>"></script>
<script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>

<script>
    $('.number').number(true);

    $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
    });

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

    $(document).ready(function() {
        $("#dokumen-upload").uploadFile({
            url: "<?= site_url('logistik/pemesanan/upload_file') ?>",
            fileName: "dokumen-upload",
            multiple: false,
            autoSubmit: true,
            dragDrop: true,
            sequential: true,
            sequentialCount: 1,
            maxFileCount: 1,
            showDelete: true,
            allowedTypes: "pdf,jpg,png",
            showProgress: true,
            showFileSize: true,
            showFileCounter: false,
            maxFileSize: 5120000,
            returnType: "json",
            formData: {
                <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            onSuccess: function(files, data, xhr, pd) {
                $('#dokumen').val(data.file_name);
            },
            deleteCallback: function(data, pd) {
                $.post('<?= site_url('logistik/pemesanan/delete_dokumen'); ?>', {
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

    // Total Harga Barang
    $(document).ready(function() {
        function hitungTotal() {
            var jumlah = $('#jumlah').val();
            var harga = $('#harga').val();
            var total = jumlah * harga;
            $('#total').val(total);
        }

        $('#jumlah, #harga').on('input', function() {
            hitungTotal();
        });
        // Hitung total saat halaman pertama kali dimuat
        hitungTotal();
    })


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

    $(document).on('click', '#getPreview', function(e) {
        e.preventDefault();

        var dokumen = $(this).data('dokumen'); // get nama dokumen

        $('#preview-content').html(''); // leave this div blank
        $('#download-dokumen').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('logistik/pemesanan/previewDokumen'); ?>',
                type: 'POST',
                data: {
                    'dokumen': dokumen,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                $('#kuitansi-content').html(''); // blank before load.
                $('#kuitansi-content').html(data); // load here
                if(dokumen){
                    $('#download-dokumen').html('<a href="<?= site_url('uploads/') ?>' + dokumen + '" download class="btn btn-flat btn-success" data-toggle="tooltip" title="Download"><i class="fa fa-download"></i> Download</a>');
                }
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#kuitansi-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });

    });
</script>