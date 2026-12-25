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
                            <div class="mr5 filter-action" style="display: flex;">
                                <select name="provinsi" class="form-control select2" id="filter-provinsi" data-placeholder="-- Provinsi --" required>
                                    <option value="">Provinsi</option>
                                    <?php foreach ($provinsi as $val) : ?>
                                        <option data-id="<?= $val['id'] ?>" value="<?= $val['nama'] ?>"><?= $val['nama'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mr5 filter-action" style="display: flex;">
                                <select name="kab_kota" data-placeholder="-- Kabupaten/Kota --" class="form-control select2" id="filter-kab-kota" required>
                                    <option value="">Kabupaten/Kota</option>
                                </select>
                            </div>
                            <div class="mr5 filter-action" style="display: flex;">
                                <select name="kecamatan" data-placeholder="-- Kecamatan --" class="form-control select2" id="filter-kecamatan" required>
                                    <option value="">Kecamatan</option>
                                </select>
                            </div>
                            <button class="ml5 btn btn-sm btn-flat btn-success" data-toggle="tooltip" title="Filter Data" id="filter" data-placement="bottom"><i class="fa fa-search"></i></button>
                        </div>
                        <span id="key" style="display: none;"><?= $this->security->get_csrf_hash(); ?></span>
                        <div class="table-responsive mt20">
                            <table id="tableIDX" class="table table-striped table-bordered responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th width="2%">No</th>
                                        <th>Provinsi</th>
                                        <th>Kabupaten/Kota</th>
                                        <th>Kecamatan</th>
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