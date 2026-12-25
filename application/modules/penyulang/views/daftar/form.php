<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-plug mr5"></i>Penyulang</a>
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
              <div class="form-group <?php echo form_error('penyulang') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Penyulang', 'penyulang');
                $data = array('class' => 'form-control', 'name' => 'penyulang', 'id' => 'penyulang', 'type' => 'text', 'value' => set_value('penyulang', $record->penyulang));
                echo form_input($data);
                echo form_error('penyulang') ? form_error('penyulang', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('beban') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Beban (MW)', 'beban');
                $data = array('class' => 'form-control', 'name' => 'beban', 'id' => 'beban', 'type' => 'number', 'step' => '0.01', 'value' => set_value('beban', $record->beban));
                echo form_input($data);
                echo form_error('beban') ? form_error('beban', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('up3') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Unit UP3', 'up3');
                $selected = set_value('up3', $record->up3);
                echo form_dropdown('up3', $unit_up3, $selected, "class='form-control select2' id='up3' style='width: 100%;'");
                echo form_error('up3') ? form_error('up3', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('ulp') ? 'has-error' : null; ?>">
                <label for="ulp">Unit ULP</label>
                <select class="form-control select2" name="ulp" id="ulp">
                  <option value="">Unit ULP</option>
                </select>
              </div>
              <input type="hidden" name="ulp_id" id="ulp_id" value="<?= $record->ulp ?>" />
              <?php echo form_error('ulp') ? form_error('ulp', '<p class="help-block">', '</p>') : '';  ?>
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