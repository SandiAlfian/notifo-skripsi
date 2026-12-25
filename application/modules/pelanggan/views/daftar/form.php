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
              <div class="form-group <?php echo form_error('idpel') ? 'has-error' : null; ?>">
                <?php
                echo form_label('IDPEL', 'idpel');
                $data = array('class' => 'form-control', 'name' => 'idpel', 'id' => 'idpel', 'type' => 'text', 'value' => set_value('idpel', $record->idpel));
                echo form_input($data);
                echo form_error('idpel') ? form_error('idpel', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('nama') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Pelanggan', 'nama');
                $data = array('class' => 'form-control', 'name' => 'nama', 'id' => 'nama', 'type' => 'text', 'value' => set_value('nama', $record->nama));
                echo form_input($data);
                echo form_error('nama') ? form_error('nama', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <!-- PILIHAN UNIT -->
            <div class="col-md-4">
              <div class="form-group <?php echo form_error('up3') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Unit UP3', 'up3');
                $selected = set_value('up3', $record->up3);
                echo form_dropdown('up3', $up3, $selected, "class='form-control select2' id='up3' style='width: 100%;'");
                echo form_error('up3') ? form_error('up3', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group <?php echo form_error('ulp') ? 'has-error' : null; ?>">
                <label for="ulp">Unit ULP</label>
                <select class="form-control select2" name="ulp" id="ulp">
                  <option value="">Unit ULP</option>
                </select>
              </div>
              <input type="hidden" name="ulp_id" id="ulp_id" value="<?= $record->ulp ?>" />
              <?php echo form_error('ulp') ? form_error('ulp', '<p class="help-block">', '</p>') : '';  ?>
            </div>

            <div class="col-md-4">
              <div class="form-group <?php echo form_error('penyulang') ? 'has-error' : null; ?>">
                <label for="penyulang">Penyulang</label>
                <select class="form-control select2" name="penyulang" id="penyulang">
                  <option value="">Penyulang</option>
                </select>
              </div>
              <input type="hidden" name="penyulang_id" id="penyulang_id" value="<?= $record->penyulang_id ?>" />
              <?php echo form_error('penyulang') ? form_error('penyulang', '<p class="help-block">', '</p>') : '';  ?>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('tarif') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tarif', 'tarif');
                $selected = set_value('tarif', $record->tarif);
                echo form_dropdown('tarif', $tarif, $selected, "class='form-control select2' id='tarif' style='width: 100%;'");
                echo form_error('tarif') ? form_error('tarif', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('daya') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Daya (KVA)', 'daya');
                $data = array('class' => 'form-control number typeahead', 'placeholder' => 'Pilih atau ketik angka daya (KVA)', 'name' => 'daya', 'id' => 'daya', 'step' => '0.01', 'type' => 'text', 'value' => set_value('daya', $record->daya));
                echo form_input($data);
                echo form_error('daya') ? form_error('daya', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('segmen_id') ? 'has-error' : null; ?>">
                <label for="segmen_id">Segmen</label>
                <select class="form-control select2" name="segmen_id" id="segmen_id">
                  <option value="">Segmen</option>
                </select>
              </div>
              <?php echo form_error('segmen_id') ? form_error('segmen_id', '<p class="help-block">', '</p>') : '';  ?>
              <input type="hidden" name="segmen_id_record" id="segmen_id_record" value="<?= $record->segmen_id ?>" />
            </div>

            <div class="col-md-12">
              <div class="form-group <?php echo form_error('kategori_pelanggan_id') ? 'has-error' : null; ?>">
                <label for="kategori_pelanggan_id">Kategori Pelanggan</label>
                <select class="form-control select2" name="kategori_pelanggan_id" id="kategori_pelanggan_id">
                  <option value="">Kategori Pelanggan</option>
                </select>
              </div>
              <?php echo form_error('kategori_pelanggan_id') ? form_error('kategori_pelanggan_id', '<p class="help-block">', '</p>') : '';  ?>
              <input type="hidden" name="kategori_pelanggan_id_record" id="kategori_pelanggan_id_record" value="<?= $record->kategori_pelanggan_id ?>" />
            </div>

            <div class="col-md-6">
              <div class="form-group <?php echo form_error('hp') ? 'has-error' : null; ?>">
                <?php
                echo form_label('No HP', 'hp');
                $data = array('class' => 'form-control', 'name' => 'hp', 'id' => 'hp', 'type' => 'text', 'value' => set_value('hp', $record->hp));
                echo form_input($data);
                echo form_error('hp') ? form_error('hp', '<p class="help-block">', '</p>') : '';
                ?>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group <?php echo form_error('zona') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Zona Waktu', 'zona');
                $selected = set_value('level', $record->zona);
                $status = array('WITA' => 'WITA', 'WIB' => 'WIB');
                echo form_dropdown('zona', $status, $selected, "class='form-control select2' name='zona' id='zona'");
                echo form_error('zona') ? form_error('zona', '<p class="help-block">', '</p>') : '';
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