<script src="<?= base_url('assets/vendor/jquery-number/jquery.number.min.js'); ?>"></script>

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
</script>