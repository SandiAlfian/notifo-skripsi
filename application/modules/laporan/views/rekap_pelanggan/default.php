<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb">
            <li>
                <a href="javascript:;"><i class="fa fa-home mr5"></i>Dashboard</a>
            </li>
            <li>
                <a href="javascript:;"><i class="fa fa-folder mr5"></i>History Gangguan</a>
            </li>
            <li class="active"><?= $head ?></li>
        </ol>
        <div id="message"></div>
        <div class="panel panel-primary">
            <header class="panel-heading">
                <div class="h5">
                    <i class="fa fa-folder mr5"></i>
                    <b><?= isset($head) ? $head : ''; ?></b>
                </div>
            </header>
            <!-- box-body -->
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="action-head">
                            <button class="mr5 btn btn-sm btn-flat btn-default" data-toggle="tooltip" title="Reload Data" data-placement="right" onclick="reload_table()"><i class="fa fa-refresh"></i></button>
                            <div class="mr5 filter-action">
                                <div>
                                    <select name="bulan" class="form-control select2" id="filter-bulan">
                                        <option value="">Bulan</option>
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mr5 filter-action">
                                <select name="tahun" id="filter-tahun" class="form-control select2">
                                    <option value="">Tahun</option>
                                    <?php foreach ($filter_tahun as $row) : ?>
                                        <option value="<?= $row->tahun ?>"><?= $row->tahun ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mr5 filter-action" style="display: flex;">
                                <?= form_dropdown('kategori_pelanggan', $kategori_pelanggan, '', "class='form-control select2' name='kategori_pelanggan' id='filterKatPelanggan'"); ?>
                            </div>
                            <button class="ml5 btn btn-sm btn-flat btn-success" data-toggle="tooltip" title="Filter Data" id="filter" data-placement="bottom"><i class="fa fa-search"></i></button>
                        </div>
                        <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
                        <div class="table-responsive mt20">
                            <table id="tableIDX" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th width="2%">No</th>
                                        <th>Nama Pelanggan</th>
                                        <th>IDPEL</th>
                                        <th>No. HP</th>
                                        <th>Penyulang</th>
                                        <th>Kategori Pelanggan</th>
                                        <th>Jumlah Terdampak</th>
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