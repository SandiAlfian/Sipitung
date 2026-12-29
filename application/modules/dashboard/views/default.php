<div class="row">
	<div class="col-md-12">
		<h1>DASHBOARD</h1>
	</div>
	<div class="col-md-12">
		<div class="well">Assalamuaikum, Anda berada pada dashboard sistem informasi pilkada pasangan H.Saidi Mansur - Habib Idrus. Mari kita menangkan bersama.</div>
	</div>
	<div class="col-md-12 col-lg-4">
		<section class="widget">
			<div class="widget-header bg-info text-center">
				<span class="h3"><?= dotnumber(jumlah_dtdc()) ?></span>
				<span class="small show text-uppercase">Pendukung</span>
			</div>
			<footer class="widget-footer text-center">
				<div class="row">
					<div class="col-xs-6">
						<div class="small show text-uppercase text-muted">Laki-Laki</div>
						<div class="h4 no-m"><b><?= dotnumber(jumlah_dtdc_laki()) ?></b>
						</div>
					</div>
					<div class="col-xs-6">
						<div class="small show text-uppercase text-muted">Perempuan</div>
						<div class="h4 no-m"><b><?= dotnumber(jumlah_dtdc_wanita()) ?></b>
						</div>
					</div>
				</div>
			</footer>
		</section>
	</div>
	<div class="col-md-12 col-lg-4">
		<section class="widget">
			<div class="widget-header bg-danger text-center">
				<span class="h3"><?= /*dotnumber(jumlah_dpt())*/ dotnumber(425594) ?></span>
				<span class="small show text-uppercase">DPT</span>
			</div>
			<footer class="widget-footer text-center">
				<div class="row">
					<div class="col-xs-4">
						<div class="small show text-uppercase text-muted">TPS</div>
						<div class="h4 no-m"><b><?= dotnumber(jumlah_tps()) ?></b>
						</div>
					</div>
					<div class="col-xs-4">
						<div class="small show text-uppercase text-muted">Kecamatan</div>
						<div class="h4 no-m"><b><?= dotnumber(jumlah_kecamatan()) ?></b>
						</div>
					</div>
					<div class="col-xs-4">
						<div class="small show text-uppercase text-muted">Kelurahan</div>
						<div class="h4 no-m"><b><?= dotnumber(jumlah_kelurahan()) ?></b>
						</div>
					</div>
				</div>
			</footer>
		</section>
	</div>
	<div class="col-md-12 col-lg-4">
		<section class="widget">
			<div class="widget-header bg-primary text-center">
				<span class="h3"><?= dotnumber(jumlah_personil()) ?></span>
				<span class="small show text-uppercase">Tim dan Relawan</span>
			</div>
			<footer class="widget-footer text-center">
				<div class="row">
					<div class="col-xs-6">
						<div class="small show text-uppercase text-muted">Laki-Laki</div>
						<div class="h4 no-m"><b><?= dotnumber(jumlah_personil_laki()) ?></b>
						</div>
					</div>
					<div class="col-xs-4">
						<div class="small show text-uppercase text-muted">Perempuan</div>
						<div class="h4 no-m"><b><?= dotnumber(jumlah_personil_wanita()) ?></b>
						</div>
					</div>
				</div>
			</footer>
		</section>
	</div>
	<div class="col-sm-12">
		<section class="panel">
			<header class="panel-heading no-b">
				<h5>Pendukung <b>Per Kecamatan</b></h5>
			</header>
			<div class="panel-body">
				<div id="chartContainer" style="height: 300px; width: 100%;"></div>
			</div>
		</section>
	</div>
	<div class="col-md-6 col-sm-12">
		<section class="panel">
			<header class="panel-heading no-b">
				<h5>Pendukung <b>Berdasarkan Jenis Kelamin</b></h5>
			</header>
			<div class="panel-body">
				<div id="chartJK" style="height: 300px; width: 100%;"></div>
			</div>
		</section>
	</div>
	<div class="col-md-6 col-sm-12">
		<section class="panel">
			<header class="panel-heading no-b">
				<h5>Pendukung <b>Berdasarkan Generasi</b></h5>
			</header>
			<div class="panel-body">
				<div id="chartGenerasi" style="height: 300px; width: 100%;"></div>
			</div>
		</section>
	</div>
</div>
</section>
</div>
</div>