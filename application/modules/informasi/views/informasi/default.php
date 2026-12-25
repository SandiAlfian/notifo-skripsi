<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-warning mr5"></i>Informasi</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-yelp mr5"></i>ULP - Informasi</a>
      </li>
      <li class="active"><?= $head ?></li>
    </ol>
    <div id="message"></div>
    <div class="panel panel-primary">
      <header class="panel-heading">
        <div class="h5">
          <i class="fa fa-warning mr5"></i>
          <b><?= isset($head) ? $head : ''; ?></b>
        </div>
      </header>
      <!-- box-body -->
      <div class="panel-body">
        <div class="action-head">
          <button class="mr5 btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
        </div>
        <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
        <div>
          <hr>
          <table id="tablePenyulang" class="table table-striped table-bordered responsive" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th width="2%">No</th>
                <th>Penyulang</th>
                <th>UP3</th>
                <th>ULP</th>
                <th>Beban (MW)</th>
                <th>Tanggal Gangguan</th>
                <th>Buka</th>
                <th width="15%">Tutup</th>
                <th>Tanggal Tutup</th>
                <th>Durasi</th>
                <th>Progress</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>