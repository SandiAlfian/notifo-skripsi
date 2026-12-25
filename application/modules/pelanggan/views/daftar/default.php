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
        <div class="row">
          <div class="col-md-12">
            <div class="action-head">
              <button class="mr5 btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
              <a class="mr5 btn btn-sm btn-flat btn-success" onclick="add_data();" href="<?= site_url('pelanggan/daftar/created'); ?>"><i class="fa fa-plus-circle"></i> Tambah Data</a>
              <button class="mr5 btn btn-sm btn-flat btn-danger" onclick="deleted_all();"><i class="fa fa-trash"></i> Hapus</button>
              <div class="mr5 filter-action">
                <?= form_dropdown('up3', $up3, '', "class='form-control select2' name='up3' id='filterUp3'"); ?>
              </div>
              <div class="mr5 filter-action">
                <?= form_dropdown('ulp', $ulp, '', "class='form-control select2' name='ulp' id='filterUlp'"); ?>
              </div>
              <div class="mr5 filter-action">
                <?= form_dropdown('penyulang', $penyulang, '', "class='form-control select2' name='penyulang' id='filterPenyulang'"); ?>
              </div>
              <div class="mr5 filter-action" style="display: flex;">
                <?= form_dropdown('kategori_pelanggan', $kategori_pelanggan, '', "class='form-control select2' name='kategori_pelanggan' id='filterKatPelanggan'"); ?>
                <button class="ml5 btn btn-sm btn-flat btn-success" data-toggle="tooltip" title="Filter Data" id="filter" data-placement="top"><i class="fa fa-search"></i></button>
              </div>
            </div>
            <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
            <div class="table-responsive mt20">
              <table id="tableIDX" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th width="5px"><input type="checkbox" id="check-all"></th>
                    <th width="2px">NO</th>
                    <th>Identitas</th>
                    <th>Unit/Penyulang</th>
                    <th>Daya (KVA)</th>
                    <th>Zona Waktu</th>
                    <th>Kategori Pelanggan</th>
                    <th width="50px">Aksi</th>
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