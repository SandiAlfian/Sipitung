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
    <div id="message"></div>
    <div class="panel panel-primary">
      <header class="panel-heading">
        <div class="h5">
          <i class="fa fa-paper-plane mr5"></i>
          <b><?= isset($head) ? $head : ''; ?></b>
        </div>
      </header>
      <!-- box-body -->
      <div class="panel-body">
        <div class="row">
          <div class="col-md-12">
            <div class="mb10 action-head">
              <button class="mr5 btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="bottom" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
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
            <div class="table-responsive mt20">
              <table id="tableIDX" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th width="5px"><input type="checkbox" id="check-all"></th>
                    <th width="400px">Kecamatan</th>
                    <th width="400px">Kelurahan/Desa</th>
                    <th width="150px">TPS</th>
                    <th width="150px">Hasil Perhitungan</th>
                    <th width="150px">Dokumen C1</th>
                    <th width="30px">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- ./box-body -->
    </div>

    <!-- CHART PERHITUNGAN -->
    <div class="panel">
      <header class="panel-heading no-b">
        <div class="h5">
          <h5><i class="fa fa-bar-chart mr5"></i> Grafik <b>Perhitungan Real Count Perolehan Suara</b></h5>
        </div>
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
                <span class="h4 show" data-from="0" id="hitung_tidak_sah">0</span>
                <small class="text-uppercase">TIDAK SAH</small>
              </div>
              <div class="info-grafik">
                <span class="h4 show" data-from="0" id="hitung_total_suara">0</span>
                <small class="text-uppercase">TOTAL SUARA</small>
              </div>
              <div class="info-grafik">
                <span class="h4 show" data-from="0" id="jumlah_pemilih">0</span>
                <small class="text-uppercase">Jumlah Pemilih</small>
              </div>
            </div>
            <hr>
            <div id="chartContainer" style="height: 300px; width: 100%;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<div id="modal-perhitungan" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog">
    <div class="modal-content modal-lg">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title">
          <i class="fa fa-line-chart"></i> Perhitungan Real Count Perolehan Suara
        </h4>
      </div>
      <div class="modal-body">
        <div id="modal-loader" style="display: none; text-align: center;">
          <!-- ajax loader -->
          <p>Loading...</p>
        </div>
        <div id="perhitungan-content"></div>
      </div>
    </div>
  </div>
</div>

<div id="modal-hasil" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title">
          <i class="fa fa-line-chart"></i> Hasil Perhitungan Real Count Perolehan Suara
        </h4>
      </div>
      <div class="modal-body">
        <div id="modal-loader" style="display: none; text-align: center;">
          <!-- ajax loader -->
          <p>Loading...</p>
        </div>
        <div id="hasil-content"></div>
      </div>
    </div>
  </div>
</div>

<div id="modal-dokumen" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog">
    <div class="modal-content modal-lg">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title">
          <i class="fa fa-file-text"></i> Dokumen C1 Perolehan Suara
        </h4>
      </div>
      <div class="modal-body">
        <div id="modal-loader" style="display: none; text-align: center;">
          <!-- ajax loader -->
          <p>Loading...</p>
        </div>
        <div id="dokumen-content"></div>
      </div>
      <div class="modal-footer">
        <div id="download-dokumen"></div>
      </div>
    </div>
  </div>
</div>