<link rel="stylesheet" href="<?= base_url('assets/styles/print_page.css'); ?>" />

<!-- CSS untuk SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/2.3.4/purify.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<!-- Script untuk SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    table {
        font-size: 12px !important;
    }

    #download {
        padding: 20px;
        background-color: #dA3E16 !important;
        background-image: none !important;
        color: #FFF !important;
        border: none !important;
        font-size: 12px !important;
        cursor: pointer;
    }
</style>

<div>
    <button id="download">DOWNLOAD PDF</button>
</div>

<div id="table-print">
    <div class="title">
        <div class="judul">
            <h3>REKAP DATA PERSONIL<br>SIPITUNG<br></h3>
            <span><?= ddMMMyyyy(date('Y-m-d')) ?></span>
        </div>
    </div>

    <div class="keterangan">
        <table width="100%">
            <tr>
                <td width="100px">
                    <h4>Kecamatan</h4>
                </td>
                <td width="2px">
                    <h4>: </h4>
                </td>
                <td>
                    <h4><?= $kecamatan ? $kecamatan : '-' ?></h4>
                </td>
            </tr>
            <tr>
                <td>
                    <h4>Kelurahan</h4>
                </td>
                <td>
                    <h4>: </h4>
                </td>
                <td>
                    <h4><?= $kelurahan ? $kelurahan : '-' ?></h4>
                </td>
            </tr>
            <tr>
                <td>
                    <h4>TPS</h4>
                </td>
                <td>
                    <h4>: </h4>
                </td>
                <td>
                    <h4><?= $tps ? $tps : '-' ?></h4>
                </td>
            </tr>
            <tr>
                <td>
                    <h4>Tim</h4>
                </td>
                <td>
                    <h4>: </h4>
                </td>
                <td>
                    <h4><?= $kategori ? $kategori : '-' ?></h4>
                </td>
            </tr>
        </table>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-striped table-bordered print" cellspacing="0" width="100%" border="1px">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>Panggilan</th>
                            <th>No Handphone</th>
                            <th>Alamat Lengkap</th>
                            <th>Kecamatan</th>
                            <th>Kelurahan</th>
                            <th>TPS</th>
                            <th>Tim</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($record) : ?>
                            <?php $no = 1 ?>
                            <?php foreach ($record as $row) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="text"><?= $row->nik ?></td>
                                    <td><?= $row->nama ?></td>
                                    <td><?= $row->panggilan ?></td>
                                    <td class="text"><?= $row->hp ?></td>
                                    <td><?= $row->alamat ?></td>
                                    <td><?= kecamatan($row->kecamatan_id) ?></td>
                                    <td><?= kelurahan($row->kelurahan_id) ?></td>
                                    <td><?= $row->tps ?></td>
                                    <td><?= tim_personil_group($row->id) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $('#download').click(function() {
        // Memanggil konten HTML dari div dengan id #content
        var content = $('#table-print').html();

        // Menggunakan jsPDF untuk membuat dokumen PDF
        var {
            jsPDF
        } = window.jspdf;
        var doc = new jsPDF({
            orientation: 'portrait', // atau 'landscape'
            unit: 'mm', // unit pengukuran (mm, cm, in, px)
            format: 'a4'
        });

        var filename = '<?= $filename ?>';

        Swal.fire({
            icon: "info",
            title: "Download",
            color: "#555",
            showConfirmButton: false,
            allowOutsideClick: false,
            width: 400,
            text: "Tunggu proses download",
            timer: 5000,
        }).then(() => {
            // Menambahkan konten ke dalam PDF
            doc.html(content, {
                callback: function(doc) {
                    // Simpan file PDF dengan nama tertentu
                    doc.save(filename + '.pdf');
                },
                x: 5,
                y: 5,
                width: 200, // Atur lebar halaman (defaultnya sekitar 210mm untuk A4)
                windowWidth: 1000, // Set windowWidth lebih besar jika konten melebihi lebar layar
            });
        });
    });
</script>