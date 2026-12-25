<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-dropbox mr5"></i>Master Data</a>
      </li>
      <li class="active"><?= $head ?></li>
    </ol>
    <div id="message"></div>
    <div class="panel panel-primary">
      <header class="panel-heading">
        <div class="h5">
          <i class="fa fa-bookmark mr5"></i>
          <b><?= isset($head) ? $head : ''; ?></b>
        </div>
      </header>

      <!-- box-body -->
      <div class="panel-body">
        <form id="formID" role="form" action="" method="post">
          <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
          <div class="row">
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('kode') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kode ULP', 'kode');
                $data = array('class' => 'form-control', 'name' => 'kode', 'id' => 'kode', 'type' => 'text', 'value' => set_value('kode', $record->kode));
                echo form_input($data);
                echo form_error('kode') ? form_error('kode', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('ulp') ? 'has-error' : null; ?>">
                <?php
                echo form_label('ULP', 'ulp');
                $data = array('class' => 'form-control', 'name' => 'ulp', 'id' => 'ulp', 'type' => 'text', 'value' => set_value('ulp', $record->ulp));
                echo form_input($data);
                echo form_error('ulp') ? form_error('ulp', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('up3_id') ? 'has-error' : null; ?>">
                <?php
                echo form_label('UP3', 'up3_id');
                $selected = set_value('up3_id', $record->up3_id);
                echo form_dropdown('up3_id', $up3, $selected, "class='form-control select2' name='up3_id' id='up3_id'");
                echo form_error('up3_id') ? form_error('up3_id', '<p class="help-block">', '</p>') : '';
                ?>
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