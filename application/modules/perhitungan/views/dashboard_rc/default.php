<span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb">
            <li>
                <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
            </li>
            <li>
                <a href="javascript:;"><i class="fa fa-line-chart mr5"></i>Perhitungan</a>
            </li>
            <li class="active"><?= $head ?></li>
        </ol>
    </div>
    <div class="col-md-12">
        <section class="widget">
            <header class="panel-heading no-b">
                <h5><i class="fa fa-filter"></i> Filter <b>Real Count Perolehan Suara</b></h5>
                <hr>
            </header>
            <div class="action-head widget-body" style="margin-top:-25px;">
                <div class="mr5 filter-action">
                    <?= form_dropdown('kecamatan', $kecamatan, '', "class='form-control select2' name='kecamatan' id='kecamatan'"); ?>
                </div>
                <div class="mr5 filter-action">
                    <select class="form-control select2" name="kelurahan" id="kelurahan">
                        <option value="">Pilih Kelurahan/Desa</option>
                    </select>
                </div>
                <div class="mr5 filter-action" style='display: flex;'>
                    <select class="form-control select2" name="tps" id="tps">
                        <option value="">Pilih TPS</option>
                    </select>
                    <button class="ml5 btn btn-sm btn-flat btn-success" data-toggle="tooltip" title="Filter Data" id="filter" data-placement="bottom"><i class="fa fa-search"></i></button>
                </div>
            </div>
            <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
        </section>
    </div>
    <div class="col-md-12 col-lg-4">
        <section class="widget">
            <header class="panel-heading" style="display: flex;justify-content: space-between;">
                <h5><b>#</b> Jumlah <b>TPS</b></h5>
                <div class="h4 show"><b id="jml_tps">0</b></div>
            </header>
        </section>
    </div>
    <div class="col-md-12 col-lg-4">
        <section class="widget">
            <header class="panel-heading" style="display: flex;justify-content: space-between;">
                <h5><b>#</b> Jumlah <b>TPS Sudah Kirim Data</b></h5>
                <div class="h4 show"><b id="jml_tps_sudah">0</b></div>
            </header>
        </section>
    </div>
    <div class="col-md-12 col-lg-4">
        <section class="widget">
            <header class="panel-heading" style="display: flex;justify-content: space-between;">
                <h5><b>#</b> Jumlah <b>TPS Belum Kirim Data</b></h5>
                <div class="h4 show"><b id="jml_tps_belum">0</b></div>
            </header>
        </section>
    </div>
    <div class="col-md-12 col-lg-6">
        <section class="widget">
            <header class="panel-heading no-b">
                <h5><b>#</b> Hasil <b>Real Count Perolehan Suara</b></h5>
                <hr>
            </header>
            <footer class="widget-footer text-center">
                <div class="row">
                    <div class="col-xs-6">
                        <div class="small show text-uppercase text-muted"><?= strtoupper(paslon('01')->nama) ?></div>
                        <div class="h4" id="hasil_paslon1"></div>
                    </div>
                    <div class="col-xs-6">
                        <div class="small show text-uppercase text-muted"><?= strtoupper(paslon('02')->nama) ?></div>
                        <div class="h4" id="hasil_paslon2"></div>
                    </div>
                </div>
            </footer>
        </section>
    </div>
    <div class="col-md-12 col-lg-6">
        <section class="widget">
            <header class="panel-heading no-b">
                <h5><b>%</b> Persentase <b>Real Count Perolehan Suara</b></h5>
                <hr>
            </header>
            <footer class="widget-footer text-center">
                <div class="row">
                    <div class="col-xs-6">
                        <div class="small show text-uppercase text-muted"><?= strtoupper(paslon('01')->nama) ?></div>
                        <div class="h4" id="persen_paslon1"></div>
                    </div>
                    <div class="col-xs-6">
                        <div class="small show text-uppercase text-muted"><?= strtoupper(paslon('02')->nama) ?></div>
                        <div class="h4" id="persen_paslon2"></div>
                    </div>
                </div>
            </footer>
        </section>
    </div>

    <!-- CHART PERHITUNGAN -->
    <div class="col-md-12">
        <div class="panel">
            <header class="panel-heading no-b">
                <h5><i class="fa fa-pie-chart mr5"></i> Grafik <b>Real Count Perolehan Suara</b></h5>
                <hr>
            </header>
            <!-- box-body -->
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row text-center info-grafik-layout" style="padding: 40px">
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="hitung_paslon1">0</span>
                                <small class="text-uppercase"><?= paslon('01')->nama ?></small>
                            </div>
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="hitung_paslon2">0</span>
                                <small class="text-uppercase"><?= paslon('02')->nama ?></small>
                            </div>
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="hitung_suara_sah">0</span>
                                <small class="text-uppercase">SUARA SAH</small>
                            </div>
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="hitung_tidak_sah">0</span>
                                <small class="text-uppercase">TIDAK SAH</small>
                            </div>
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="hitung_total_suara">0</span>
                                <small class="text-uppercase">TOTAL SUARA</small>
                            </div>
                        </div>
                        <hr>
                        <div id="chartContainerPie" style="height: 600px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="panel">
            <header class="panel-heading no-b">
                <h5><i class="fa fa-bar-chart mr5"></i> Grafik <b>Real Count Perolehan Suara</b></h5>
                <hr>
            </header>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="chartContainer" style="height: 300px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>