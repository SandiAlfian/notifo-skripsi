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
                        <div class="row">
                            <div class="col-md-4">
                                <div class="panel panel-default" style="border-top: 2px solid #5bc0de;">
                                    <div class="panel-heading" style="background-color: #f8f9fa; border-bottom: 1px solid #eee;">
                                        <i class="fa fa-info-circle text-primary"></i><span style="font-weight: 600;"> Informasi Laporan </span>
                                    </div>
                                    <div class="panel-body">
                                        <div class="detail-label mb5">ID Pelanggan</div>
                                        <div class="detail-value"><?= $record->idpel ?></div>

                                        <div class="detail-label mb5">Nama Pelanggan</div>
                                        <div class="detail-value"><?= $record->nama ?></div>

                                        <div class="detail-label mb5">Waktu Lapor</div>
                                        <div class="detail-value"><?= ddMMMyyyy($record->waktu_lapor) . '<br> Jam : ' . time_only($record->waktu_lapor) ?></div>

                                        <div class="detail-label mb5">NO. Handphone</div>
                                        <div class="detail-value"><?= $record->no_hp ?></div>

                                        <div class="detail-label mb5">Status Laporan</div>
                                        <div class="detail-value"><?= status_laporan($record->status) ?></div>

                                    </div>
                                </div>

                                <div class="panel panel-default" style="border-top: 2px solid #5bc0de;">
                                    <div class="panel-heading" style="background-color: #f8f9fa; border-bottom: 1px solid #eee;">
                                        <i class="fa fa-camera text-primary"></i><span style="font-weight: 600;"> Foto Laporan </span>
                                    </div>
                                    <div class="panel-body">
                                        <div class="photo-container">
                                            <img src="<?= site_url('uploads/laporan/' . $record->foto) ?>" alt="Foto Laporan" class="img-responsive">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="panel panel-default" style="border-top: 2px solid #5bc0de;">
                                    <div class="panel-heading" style="background-color: #f8f9fa; border-bottom: 1px solid #eee;">
                                        <i class="fa fa-map-marker text-primary"></i><span style="font-weight: 600;"> Lokasi Gangguan </span>
                                    </div>
                                    <div class="panel-body">
                                        <div id="map-container"></div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="detail-label">Latitude</div>
                                                <div class="detail-value" id="latitude-value"><?= $record->latitude ?></div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="detail-label">Longitude</div>
                                                <div class="detail-value" id="longitude-value"><?= $record->longitude ?></div>
                                            </div>
                                        </div>
                                        <div class="detail-label">Alamat Lengkap</div>
                                        <hr>
                                        <div class="detail-value"><b> Provinsi : </b> <?= $record->provinsi ?></div>
                                        <div class="detail-value"><b> Kabupaten/Kota : </b> <?= $record->kab_kota ?></div>
                                        <div class="detail-value"><b> Kecamatan : </b> <?= $record->kecamatan ?></div>
                                        <div class="detail-value"><b> Alamat : </b> <?= $record->alamat ?></div>
                                    </div>
                                </div>
                                <hr>
                                <div class="box-footer text-right">
                                    <button class="btn btn-sm btn-warning" onclick="history.back()"> <i class="fa fa-backward"></i> Kembali Halaman Sebelumnya</button>
                                    <?= $record->status == '0' || $record->status == '1' ? '' : '<button type="button" class="btn btn-sm btn-flat btn-danger"  onclick="batalkan_validasi(' . $id . ')" ><i class="fa fa-close"></i> Batalkan Validasi Laporan</button>' ?>
                                    <?= $record->status == '1' ? '' : '<button class="btn btn-sm btn-info" onclick="validasi_gangguan(' . $id . ')"> <i class="fa fa-check-square-o"></i> Validasi Laporan Gangguan</button>' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ./box-body -->
            </div>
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