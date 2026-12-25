<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb">
      <li>
        <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
      </li>
      <li>
        <a href="javascript:;"><i class="fa fa-warning mr5"></i>Gangguan</a>
      </li>
      <li class="active"><?= $head ?></li>
    </ol>
    <div class="panel panel-primary">
      <header class="panel-heading">
        <div class="h5">
          <i class="fa fa-warning mr5"></i>
          <b><?= isset($head) ? $head : ''; ?></b>
        </div>
      </header>

      <!-- box-body -->
      <!-- Panel body with improved spacing -->
      <div class="panel-body" style="padding: 20px;">
        <div class="row">
          <div class="col-md-12">
            <!-- Disturbance Detail Header -->
            <div class="panel panel-default" style="border-top: 3px solid #428bca; margin-bottom: 20px;">
              <div class="panel-body" style="padding: 15px 20px;">
                <div class="row">
                  <div class="col-md-12">
                    <h4 style="margin-top: 0; color: #555; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">
                      <i class="fa fa-info-circle text-primary"></i> Detail Gangguan
                    </h4>
                  </div>
                </div>

                <div class="row">
                  <!-- Left Column -->
                  <div class="col-md-6">
                    <div class="form-horizontal">
                      <div class="form-group" style="margin-bottom: 10px;">
                        <label class="col-sm-4 control-label text-muted">Tanggal Gangguan</label>
                        <div class="col-sm-8">
                          <p class="form-control-static" style="font-weight: 500;"><?= ddMMMyyyy($record->tanggal) ?></p>
                        </div>
                      </div>
                      <div class="form-group" style="margin-bottom: 10px;">
                        <label class="col-sm-4 control-label text-muted">Jam Gangguan</label>
                        <div class="col-sm-8">
                          <p class="form-control-static" style="font-weight: 500;"><?= time_only($record->buka) ?></p>
                        </div>
                      </div>
                      <div class="form-group" style="margin-bottom: 10px;">
                        <label class="col-sm-4 control-label text-muted">Durasi Pemulihan</label>
                        <div class="col-sm-8">
                          <p class="form-control-static" style="font-weight: 500;"><?= $record->tutup == NULL ? '<span class="text-danger">-</span>' : '<span class="text-danger">' . durasi_berlalu($record->buka, $record->tutup, $record->tutup) . '</span>' ?></p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Right Column -->
                  <div class="col-md-6">
                    <div class="form-horizontal">
                      <div class="form-group" style="margin-bottom: 10px;">
                        <label class="col-sm-4 control-label text-muted">Penyebab Gangguan</label>
                        <div class="col-sm-8">
                          <p class="form-control-static" style="font-weight: 500;"><?= $record->gangguan ?></p>
                        </div>
                      </div>
                      <div class="form-group" style="margin-bottom: 10px;">
                        <label class="col-sm-4 control-label text-muted">Kategori Gangguan</label>
                        <div class="col-sm-8">
                          <p class="form-control-static" style="font-weight: 500;"><?= kategori_gangguan($record->kategori_gangguan_id)->kategori ?></p>
                        </div>
                      </div>
                      <div class="form-group" style="margin-bottom: 10px;">
                        <label class="col-sm-4 control-label text-muted">Tipe Gangguan</label>
                        <div class="col-sm-8">
                          <p class="form-control-static" style="font-weight: 500;"><?= $record->tipe == 1 ? 'Gangguan Internal' : 'Gangguan Eksternal' ?></p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Action Button -->
                <div class="row">
                  <div class="col-md-12 text-right">
                    <button class="btn btn-sm btn-warning" onclick="history.back()"> <i class="fa fa-backward"></i> Kembali Halaman Sebelumnya</button>
                    <?php if (cek_penyulang_tidak_nyala($record->id) == 0 && cek_status_gangguan($record->id)) : ?>
                      <button type="button" onclick="verifikasi_penyelesaian(<?= $id ?>)" class="btn btn-primary btn-sm">
                        <i class="fa fa-check-square-o mr5"></i> Verifikasi Pemulihan
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Your existing two-column layout would go here -->
            <!-- ... -->
          </div>

          <div class="col-md-4">
            <div class="panel panel-default" style="border-top: 2px solid #5bc0de;">
              <div class="panel-heading" style="background-color: #f8f9fa; border-bottom: 1px solid #eee;">
                <i class="fa fa-plug text-primary"></i>
                <span style="font-weight: 600;">Status Penyulang Terdampak Gangguan</span>
              </div>
              <div class="panel-body" style="padding: 15px;">
                <table class="table table-condensed" style="margin-bottom: 0;">
                  <thead>
                    <tr style="background-color: #f5f5f5;">
                      <th width="30%">Penyulang</th>
                      <th width="30%">UP3</th>
                      <th width="30%">ULP</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <?php if ($penyulang) : ?>
                    <tbody>
                      <?php foreach ($penyulang as $row) : ?>
                        <tr>
                          <td><?= $row->penyulang ?></td>
                          <td><?= up3($row->up3) ?></td>
                          <td><?= ulp($row->ulp) ?></td>
                          <td><?= $row->progress == 1 ? '<span class="btn btn-sm btn btn btn-sm btn-danger" style="width:80px">PADAM</span>' : '<span class="btn btn-sm btn btn btn-sm btn-success" style="width:80px">NYALA</span>' ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  <?php else : ?>
                    <tbody>
                      <tr>
                        <td colspan="3">Tidak ada data tersedia</td>
                      </tr>
                    </tbody>
                  <?php endif; ?>
                </table>
              </div>
            </div>
          </div>

          <div class="col-md-8">
            <div class="panel panel-default" style="border-top: 2px solid #5bc0de;">
              <div class="panel-heading" style="background-color: #f8f9fa; border-bottom: 1px solid #eee;">
                <i class="fa fa-group text-primary"></i>
                <span style="font-weight: 600;">Status Pelanggan Terdampak Gangguan</span>
              </div>
              <div class="panel-body" style="padding: 15px;">
                <span id="gangguan_id" style="display: none;"><?= $id ?></span>
                <div class="table-responsive">
                  <table id="tablePelanggan" class="table table-striped table-hover" style="margin-bottom: 0; font-size: 13px;">
                    <thead>
                      <tr style="background-color: #f5f5f5;">
                        <th width="5%" class="text-center">No</th>
                        <th>Identitas</th>
                        <th>Unit/Penyulang</th>
                        <th width="10%">Daya (KVA)</th>
                        <th width="12%">Zona Waktu</th>
                        <th width="15%">Kategori</th>
                        <th width="10%" class="text-center">Status</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- ./box-body -->
    </div>
  </div>
</div>