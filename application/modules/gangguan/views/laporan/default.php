<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-warning mr5"></i>Laporan Informasi Gangguan</a>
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
        <div class="row">
          <div class="col-md-12">
            <a class="mr5 btn btn btn-flat btn-success" data-toggle="modal" data-target="#modal-laporan" id="getAddLaporan" title="Buat Laporan Gangguan"><i class="fa fa-warning"></i> Buat Laporan Gangguan</a>
            <button class="btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
            <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
            <div class="table-responsive mt20">
              <table id="tableID" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th>No</th> 
                    <th>Waktu Gangguan</th>
                    <th>Penyebab Gangguan</th>
                    <th>Kategori Gangguan</th>
                    <th>Tipe Gangguan</th>
                    <th>Waktu Penyelesaian</th>
                    <th>Durasi Pemulihan</th>
                    <th>Progress</th>
                    <th>Monitoring</th>
                    <!-- <th>Pelanggan Terdampak</th> -->
                    <th width="80px"></th>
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

<div id="modal-laporan" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title">
          <i class="fa fa-warning"></i> Laporan Terjadi Gangguan
        </h4>
      </div>
      <div class="modal-body">
        <div id="modal-loader" style="display: none; text-align: center;">
          <!-- ajax loader -->
          <p>Loading...</p>
        </div>
        <div id="laporan-content"></div>
      </div>
    </div>
  </div>
</div>