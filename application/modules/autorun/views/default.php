<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-users mr5"></i>Users</a>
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
        <div class="row">
          <div class="col-md-12">
            <a class="btn btn-sm btn-flat btn-success" onclick="add_data();" href="<?= site_url('users/daftar/created'); ?>"><i class="fa fa-plus-circle"></i> Tambah Data</a>
            <button class="btn btn-sm btn-flat btn-danger" onclick="deleted_all();"><i class="fa fa-trash"></i> Hapus</button>
            <button class="btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
            <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
            <div class="table-responsive mt20">
              <table id="tableID" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th width="5px"><input type="checkbox" id="check-all"></th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Alamat Email</th>
                    <th>Tingkat Pengguna</th>
                    <th>Status</th>
                    <th width="30px">Aksi</th>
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