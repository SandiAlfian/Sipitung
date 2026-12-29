<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-group mr5"></i>Manajemen Tim</a>
      </li>
      <li class="active"><?= $head ?></li>
    </ol>
    <div id="message"></div>
    <div class="panel panel-primary">
      <header class="panel-heading">
        <div class="h5">
          <i class="fa fa-user mr5"></i>
          <b><?= isset($head) ? $head : ''; ?></b>
        </div>
      </header>

      <!-- box-body -->
      <div class="panel-body">
        <form id="formID" role="form" action="" method="post">
          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
          <div class="row">
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('kategori') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kategori', 'kategori');
                $data = array('class' => 'form-control', 'name' => 'kategori', 'id' => 'kategori', 'type' => 'text', 'value' => set_value('kategori', $record->kategori));
                echo form_input($data);
                echo form_error('kategori') ? form_error('kategori', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('target') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Target Suara', 'target');
                $data = array('class' => 'form-control', 'name' => 'target', 'id' => 'target', 'type' => 'number', 'value' => set_value('target', $record->target));
                echo form_input($data);
                echo form_error('target') ? form_error('target', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('group_id') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Group TIM', 'group_id');
                $selected = set_value('group_id', $record->group_id);
                echo form_dropdown('group_id', $group, $selected, "class='form-control select2' name='group_id' id='group_id'");
                echo form_error('group_id') ? form_error('group_id', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('warna') ? 'has-error' : null; ?>">
                <div class="color-picker input-group">
                  <?php
                  echo form_label('Warna', 'warna');
                  $data = array('class' => 'form-control', 'name' => 'warna', 'id' => 'warna', 'type' => 'text', 'value' => set_value('warna', $record->warna));
                  echo form_input($data);
                  echo form_error('warna') ? form_error('warna', '<p class="help-block">', '</p>') : '';
                  ?>
                  <span class="input-group-btn add-on">
                    <button class="btn" type="button" style="margin-top: 24px;">
                      <i style="background-color: #000000"></i>
                    </button>
                  </span>
                </div>
              </div>
            </div>
            <div class="box-footer">
              <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save()"><i class="fa fa-save"></i> <span>Simpan</span></button>
              <button type="button" id="simpan-keluar" class="btn btn-sm btn-flat btn-info" onclick="saveout();"><i class="fa fa-save"></i> <span>Simpan & Keluar</span></button>
              <button type="reset" class="btn btn-sm btn-flat btn-warning"><i class="fa fa-refresh"></i> Reset</button>
              <button type="button" class="btn btn-sm btn-flat btn-danger" onclick="back();"><i class="fa fa-close"></i> Keluar</button>
            </div>
        </form>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>