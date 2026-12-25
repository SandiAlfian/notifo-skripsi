<div class="row">
    <div class="col-md-12">
        <div class="panel-body">
            <div id="map-container" style="height: 400px; width: 100%;"></div>
            <div class="row mt-3">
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
</div>