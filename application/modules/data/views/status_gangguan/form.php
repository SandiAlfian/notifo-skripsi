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
              <div class="form-group <?php echo form_error('status') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Status Gangguan', 'status');
                $data = array('class' => 'form-control', 'name' => 'status', 'id' => 'status', 'type' => 'text', 'value' => set_value('status', $record->status));
                echo form_input($data);
                echo form_error('status') ? form_error('status', '<p class="help-block">', '</p>') : '';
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