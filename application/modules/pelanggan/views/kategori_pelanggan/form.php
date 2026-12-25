<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-phone mr5"></i>Pelanggan</a>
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
              <div class="form-group <?php echo form_error('segmen_id') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Segmen', 'segmen_id');
                $selected = set_value('segmen_id', $record->segmen_id);
                echo form_dropdown('segmen_id', $segmen, $selected, "class='form-control select2' id='segmen_id' style='width: 100%;'");
                echo form_error('segmen_id') ? form_error('segmen_id', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('kategori') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kategori Pelanggan', 'kategori');
                $data = array('class' => 'form-control', 'name' => 'kategori', 'id' => 'kategori', 'type' => 'text', 'value' => set_value('kategori', $record->kategori));
                echo form_input($data);
                echo form_error('kategori') ? form_error('kategori', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('detail') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Detail Pelanggan', 'detail');
                $data = array('class' => 'form-control', 'name' => 'detail', 'id' => 'detail', 'type' => 'text', 'value' => set_value('detail', $record->detail));
                echo form_input($data);
                echo form_error('detail') ? form_error('detail', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group <?php echo form_error('kategori_unit_id') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kategori Unit', 'kategori_unit_id');
                $selected = set_value('kategori_unit_id', $record->kategori_unit_id);
                echo form_dropdown('kategori_unit_id', $kategori_unit, $selected, "class='form-control select2' id='kategori_unit_id' style='width: 100%;'");
                echo form_error('kategori_unit_id') ? form_error('kategori_unit_id', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>
          </div>
          <div class="box-footer">
            <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save_kategori_pelanggan()"><i class="fa fa-save"></i> <span>Simpan</span></button>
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