<script src="<?= base_url('assets/vendor/jquery-number/jquery.number.min.js'); ?>"></script>
<script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>
<script src="https://cdn.canvasjs.com/ga/canvasjs.min.js"></script>

<script>
    var key = $("#key").text();
    $('#kecamatan').change(function() {
        var kecamatan = $('#kecamatan').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('perhitungan/dashboard_qc/kelurahan') ?>",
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
            url: "<?php echo site_url('perhitungan/dashboard_qc/tps') ?>",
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

    $(document).ready(function() {
        function loadData() {
            perhitungan_suara();
            grafik_perhitungan_suara();
            grafik_perhitungan_suara_pie();
        }

        // Panggilan pertama saat halaman dimuat
        loadData();

        // Auto-refresh setiap 10 menit (600000 ms)
        setInterval(loadData, 600000);

        $('#filter').click(function() {
            // e.preventDefault();

            var kecamatan = $('#kecamatan').val();
            var kelurahan = $('#kelurahan').val();
            var tps = $('#tps').val();

            if (kecamatan != '' || kelurahan != '' || tps != '') {
                perhitungan_suara(kecamatan, kelurahan, tps);
                grafik_perhitungan_suara(kecamatan, kelurahan, tps);
                grafik_perhitungan_suara_pie(kecamatan, kelurahan, tps);
            } else {
                perhitungan_suara();
                grafik_perhitungan_suara();
                grafik_perhitungan_suara_pie();
            }
        });

        function perhitungan_suara(kecamatan = '', kelurahan = '', tps = '') {
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('perhitungan/dashboard_qc/perhitungan_suara') ?>",
                data: {
                    kecamatan: kecamatan,
                    kelurahan: kelurahan,
                    tps: tps,
                    tokensys: key
                },
                success: function(data) {
                    $('#persen_paslon1').html(data.paslon1 + "%");
                    $('#persen_paslon2').html(data.paslon2 + "%");
                    $('#tps_qc').html(data.jml_tps_qc);
                    $('#tps_sudah').html(data.jml_tps_sudah + "%");
                    $('#tps_belum').html(data.jml_tps_belum + "%");
                }
            });
        };

        function grafik_perhitungan_suara(kecamatan = '', kelurahan = '', tps = '') {
            return $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('perhitungan/dashboard_qc/grafik_perhitungan') ?>",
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
                            valueFormatString: "#,00 %", // Mengatur agar hanya menampilkan angka bulat
                        },
                        data: [{
                            type: "column",
                            yValueFormatString: "#,00 %",
                            showInLegend: true,
                            legendMarkerColor: "grey",
                            legendText: "HASIL QUICK COUNT PEROLEHAN SUARA",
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

        function grafik_perhitungan_suara_pie(kecamatan = '', kelurahan = '', tps = '') {
            return $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('perhitungan/dashboard_qc/grafik_perhitungan_pie') ?>",
                data: {
                    kecamatan: kecamatan,
                    kelurahan: kelurahan,
                    tps: tps,
                    tokensys: key
                },
                success: function(data) {
                    var chartPie = new CanvasJS.Chart("chartContainerPie", {
                        theme: "light2",
                        animationEnabled: true,
                        data: [{
                            type: "pie",
                            startAngle: 25,
                            yValueFormatString: "#,00 %",
                            toolTipContent: "<b>{label}</b>: {y}",
                            showInLegend: "true",
                            legendText: "{label}",
                            indexLabelFontSize: 12,
                            indexLabel: "{label} - {y}",
                            dataPoints: data,
                        }]
                    });
                    chartPie.render();
                },
                error: function(xhr, status, error) {
                    console.log("Error:", error);
                }
            });
        }
    });
</script>