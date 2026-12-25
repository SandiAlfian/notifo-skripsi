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
                        <div>
                            <div>
                                <div class="logo-dashboard">
                                    <div>
                                        <img width="250px" src="<?= base_url('assets/images/logo-bumn.png') ?>" alt="BUMN">
                                    </div>
                                    <div>
                                        <img width="150px" src="<?= base_url('assets/images/logo-pln.png') ?>" alt="BUMN">
                                    </div>
                                </div>
                                <hr>
                                <div class="data">
                                    <div class="data-item">
                                        <div>
                                            <img class="mb20" width="100px" src="<?= base_url('assets/images/beban.png') ?>">
                                            <p style="font-weight: bold">BEBAN SISTEM (MW)</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="beban_jumlah">0</h1>
                                            <p>Jumlah</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="beban_padam">0</h1>
                                            <p>Padam</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="beban_nyala">0</h1>
                                            <p>Nyala</p>
                                        </div>
                                        <div id="beban-data-persen" class="data-persen bg-primary">
                                            <h1 id="beban_nyala_persen">0%</h1>
                                            <p>Persentase</p>
                                        </div>
                                    </div>

                                    <div class="data-item">
                                        <div>
                                            <img class="mb20" width="100px" src="<?= base_url('assets/images/penyulang.png') ?>">
                                            <p style="font-weight: bold">PENYULANG</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="penyulang_jumlah">0</h1>
                                            <p>Jumlah</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="penyulang_padam">0</h1>
                                            <p>Padam</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="penyulang_nyala">0</h1>
                                            <p>Nyala</p>
                                        </div>
                                        <div id="penyulang-data-persen" class="data-persen bg-primary">
                                            <h1 id="penyulang_nyala_persen">0%</h1>
                                            <p>Persentase</p>
                                        </div>
                                    </div>

                                    <div class="data-item">
                                        <div>
                                            <img class="mb20" width="100px" src="<?= base_url('assets/images/pelanggan.png') ?>">
                                            <p style="font-weight: bold">PELANGGAN</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="pelanggan_jumlah">0</h1>
                                            <p>Jumlah</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="pelanggan_padam">0</h1>
                                            <p>Padam</p>
                                        </div>
                                        <div class="data-count">
                                            <h1 id="pelanggan_nyala">0</h1>
                                            <p>Nyala</p>
                                        </div>
                                        <div id="pelanggan-data-persen" class="data-persen bg-primary">
                                            <h1 id="pelanggan_nyala_persen">0%</h1>
                                            <p>Persentase</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ./box-body -->