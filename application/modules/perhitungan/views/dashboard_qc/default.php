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
                <h5><i class="fa fa-filter"></i> Filter <b>Quick Count Perolehan Suara</b></h5>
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

    <!-- CHART PERHITUNGAN -->
    <div class="col-md-12">
        <div class="panel">
            <header class="panel-heading no-b">
                <h5><i class="fa fa-pie-chart mr5"></i> Grafik <b>Quick Count Perolehan Suara</b></h5>
                <hr>
            </header>
            <!-- box-body -->
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row text-center info-grafik-layout" style="padding: 40px">
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="persen_paslon1">0%</span>
                                <small class="text-uppercase"><?= paslon('01')->nama ?></small>
                            </div>
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="persen_paslon2">0%</span>
                                <small class="text-uppercase"><?= paslon('02')->nama ?></small>
                            </div>
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="tps_qc">0</span>
                                <small class="text-uppercase">JUMLAH TPS QUICK COUNT</small>
                            </div>
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="tps_sudah">0%</span>
                                <small class="text-uppercase">TPS SUDAH KIRIM</small>
                            </div>
                            <div class="info-grafik">
                                <span class="h4 show" data-from="0" id="tps_belum">0%</span>
                                <small class="text-uppercase">TPS BELUM KIRIM</small>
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