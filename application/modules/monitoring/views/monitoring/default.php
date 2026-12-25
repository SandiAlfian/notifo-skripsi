<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb">
            <li>
                <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
            </li>
            <li class="active"><?= $head ?></li>
        </ol>
        <div id="message"></div>
        <div class="panel panel-primary">
            <header class="panel-heading">
                <div class="h5">
                    <i class="fa fa-dashboard mr5"></i>
                    <b><?= isset($head) ? $head : ''; ?></b>
                </div>
            </header>
            <!-- box-body -->
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
                        <div class="row">
                            <div class="col-md-3 col-sm-6">
                                <div class="dash-tile bg-primary">
                                    <div class="tile-title">Total Gangguan</div>
                                    <div class="tile-stats"><?= get_total_gangguan() ?></div>
                                    <div class="tile-footer">12 Bulan Terakhir</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="dash-tile bg-success">
                                    <div class="tile-title">Rata-rata Pemulihan</div>
                                    <div class="tile-stats"><?= get_rata_pemulihan() ?> Jam</div>
                                    <div class="tile-footer">12 Bulan Terakhir</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="dash-tile bg-warning">
                                    <div class="tile-title">Gangguan Tertinggi</div>
                                    <div class="tile-stats"><?= get_gangguan_tertinggi()->jumlah ?></div>
                                    <div class="tile-footer"><?= bulan(mm(get_gangguan_tertinggi()->bulan)) . ' ' . yyyy(get_gangguan_tertinggi()->bulan) ?></div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="dash-tile bg-danger">
                                    <div class="tile-title">Gangguan Terlama</div>
                                    <div class="tile-stats"><?= get_gangguan_terlama()->durasi ?> Jam</div>
                                    <div class="tile-footer"><?= ddMMMyyyy(get_gangguan_terlama()->tanggal) ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Baris Konten Utama -->
                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-8">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <i class="fa fa-line-chart"></i> Tren Waktu Pemulihan (12 Bulan Terakhir)
                                    </div>
                                    <div class="panel-body">
                                        <div class="chart-container">
                                            <canvas id="recoveryTrendChart"></canvas>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <i class="fa fa-bar-chart"></i> Frekuensi Gangguan per Kategori
                                    </div>
                                    <div class="panel-body">
                                        <div class="chart-container">
                                            <canvas id="outageTypeChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-4">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <i class="fa fa-list"></i> Daftar Kategori Gangguan
                                    </div>
                                    <div class="panel-body">
                                        <ul class="list-group">
                                            <?php foreach ($kategori_gangguan as $row) : ?>
                                                <li class="list-group-item"><?= $row->kategori ?> <span class="badge bg-info no-radius" style="padding: 5px;width:20px"><?= $row->jumlah  ?></span></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>

                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <i class="fa fa-pie-chart"></i> Distribusi Penyebab Gangguan
                                    </div>
                                    <div class="panel-body">
                                        <div class="chart-container">
                                            <canvas id="outageCauseChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Baris Bawah - Data Detail -->
                         <hr>
                        <div class="card">
                            <div class="card-header bg-white border-bottom-0 pb-0">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-4">
                                        <input type="date" id="startDate" class="form-control" placeholder="Tanggal Mulai">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="date" id="endDate" class="form-control" placeholder="Tanggal Selesai">
                                    </div>
                                    <div class="col-md-4">
                                        <button id="filterBtn" class="btn btn-primary w-100">Tampilkan</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <canvas id="tipeGangguanChart" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ./box-body -->