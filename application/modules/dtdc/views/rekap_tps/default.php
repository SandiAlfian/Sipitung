<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb">
            <li>
                <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
            </li>
            <li>
                <a href="javascript:;"><i class="fa fa-flag mr5"></i>DTDC</a>
            </li>
            <li class="active"><?= $head ?></li>
        </ol>
        <div id="message"></div>
        <div class="panel panel-primary">
            <header class="panel-heading">
                <div class="h5">
                    <i class="fa fa-flag mr5"></i>
                    <b><?= isset($head) ? $head : ''; ?></b>
                </div>
            </header>
            <!-- box-body -->
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="action-head">
                            <button class="mr5 btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
                            <div class="mr5 filter-action">
                                <?= form_dropdown('kecamatan', $kecamatan, '', "class='form-control select2' name='kecamatan' id='kecamatan'"); ?>
                            </div>
                            <div class="mr5 filter-action" style="display: flex;">
                                <select class="form-control select2" name="kelurahan" id="kelurahan">
                                    <option value="">Pilih Kelurahan/Desa</option>
                                </select>
                                <button class="ml5 btn btn-sm btn-flat btn-success" data-toggle="tooltip" title="Filter Data" id="filter" data-placement="right"><i class="fa fa-search"></i></button>
                            </div>
                        </div>
                        <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
                        <div class="table-responsive mt20">
                            <table id="tableIDX" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th width="2%">No</th>
                                        <th width="25%">Kecamatan</th>
                                        <th width="25%">Kelurahan/Desa</th>
                                        <th width="25%">TPS</th>
                                        <th>Jumlah Pendukung</th>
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
    </div>
</div>