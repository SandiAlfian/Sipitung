<div class="row">
  <div class="col-md-12">
    <div class="well">Assalamuaikum, Selamat datang <b><?= $this->session->userdata('fullname'); ?></b> di sistem perhitungan suara pilkada pasangan H.Saidi Mansur - Habib Idrus. Mari kita menangkan bersama.</div>
  </div>
  <div class="col-md-4">
    <section class="panel bg-primary">
      <div class="panel-body ml10 mt25" style="height: 195px;">
        <a href="javascript:;" class="pull-left mt10 mr15">
          <img src="https://ui-avatars.com/api/?name=<?= $this->session->userdata('fullname') ?>" class="avatar avatar-lg img-circle" alt="">
        </a>
        <div class="mt25">
          <h5>
            <b><?= $personil->nama ?></b>
          </h5>
          <h5 class="show"><?= $personil->nik ?></h5>
          <h5 class="show"><?= $personil->sex == 1 ? 'Laki - Laki' : 'Perempuan' ?></h5>
          <h5 class="show">SAKSI TPS</h5>
        </div>
    </section>
  </div>
  <div class="col-md-8">
    <section class="panel panel-primary">
      <div class="panel-body" style="height: 220px;">
        <table class="table">
          <tr>
            <td width="10%"><b>Kecamatan</b></td>
            <td width="1px">:</td>
            <td><?= kecamatan($personil->kecamatan_id) ?></td>
          </tr>
          <tr>
            <td><b>Kelurahan/Desa</b></td>
            <td width="1px">:</td>
            <td><?= kelurahan($personil->kelurahan_id) ?></td>
          </tr>
          <tr>
            <td><b>TPS</b></td>
            <td width="1px">:</td>
            <td><?= $personil->tps ?></td>
          </tr>
          <tr>
            <td><b>Jumlah Pemilih</b></td>
            <td width="1px">:</td>
            <td><?= jumlah_pemilih($personil->kecamatan_id, $personil->kelurahan_id, $personil->tps) ?></td>
          </tr>
        </table>
        <div>
          <a data-toggle="modal" data-target="#modal-perhitungan" href="#" data-kecamatan="<?= $personil->kecamatan_id ?>" data-kelurahan="<?= $personil->kelurahan_id ?>" data-tps="<?= $personil->tps ?>" id="kirimPerolehanSuara" class="btn btn-sm btn-flat btn-success" title="Kirim/Update Data"><i class="fa fa-paper-plane"></i> &nbsp;Kirim/Update Data Perolehan Suara</a>
        </div>
      </div>
    </section>
  </div>
  <div class="col-md-12">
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
              <button class="mr5 btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
            </div>
            <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
            <div class="table-responsive">
              <table id="tableIDX" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th width="5px"><input type="checkbox" id="check-all"></th>
                    <th width="400px">Kecamatan</th>
                    <th width="400px">Kelurahan/Desa</th>
                    <th width="150px">TPS</th>
                    <th width="150px">Hasil Perhitungan</th>
                    <th width="150px">Dokumen C1</th>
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
          <h5><i class="fa fa-bar-chart mr5"></i> Grafik <b>Perhitungan Perolehan Suara</b></h5>
        </div>
      </header>
      <!-- box-body -->
      <div class="panel-body">
        <div class="row">
          <div class="col-md-12">
            <div class="row text-center info-grafik-layout" style="padding: 40px;">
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
                <span class="h4 show" data-from="0" id="jumlah_pemilih"><?= jumlah_pemilih($personil->kecamatan_id, $personil->kelurahan_id, $personil->tps) ?></span>
                <small class="text-uppercase">JUMLAH PEMILIH</small>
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

<div id="modal-perhitungan" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title">
          <i class="fa fa-line-chart"></i> Perhitungan Perolehan Suara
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
          <i class="fa fa-line-chart"></i> Hasil Perhitungan Perolehan Suara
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
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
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