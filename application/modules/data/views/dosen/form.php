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
              <div class="form-group <?php echo form_error('nik') ? 'has-error' : null; ?>">
                <?php
                echo form_label('NIK', 'nik');
                $data = array('class' => 'form-control', 'name' => 'nik', 'id' => 'nik', 'type' => 'text', 'value' => set_value('nik', $record->nik));
                echo form_input($data);
                echo form_error('nik') ? form_error('nik', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
              <div class="form-group <?php echo form_error('nama') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Lengkap', 'nama');
                $data = array('class' => 'form-control', 'name' => 'nama', 'id' => 'nama', 'type' => 'text', 'value' => set_value('nama', $record->nama));
                echo form_input($data);
                echo form_error('nama') ? form_error('nama', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
              <div class="form-group <?php echo form_error('no_hp') ? 'has-error' : null; ?>">
                <?php
                echo form_label('No. Handphone', 'no_hp');
                $data = array('class' => 'form-control', 'name' => 'no_hp', 'id' => 'no_hp', 'type' => 'text', 'value' => set_value('no_hp', $record->no_hp));
                echo form_input($data);
                echo form_error('no_hp') ? form_error('no_hp', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
              <div class="form-group <?php echo form_error('alamat') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Alamat', 'alamat');
                $data = array('class' => 'form-control', 'name' => 'alamat', 'id' => 'alamat', 'rows' => '5', 'value' => set_value('alamat', $record->alamat));
                echo form_textarea($data);
                echo form_error('alamat') ? form_error('alamat', '<p class="help-block">', '</p>') : '';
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