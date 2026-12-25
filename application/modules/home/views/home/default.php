<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Gangguan Listrik | PLN Kalselteng</title>
  <!-- /page level plugin styles -->
  <link rel="apple-touch-icon" sizes="57x57" href="<?= base_url('assets/favicon') ?>/apple-icon-57x57.png">
  <link rel="apple-touch-icon" sizes="60x60" href="<?= base_url('assets/favicon') ?>/apple-icon-60x60.png">
  <link rel="apple-touch-icon" sizes="72x72" href="<?= base_url('assets/favicon') ?>/apple-icon-72x72.png">
  <link rel="apple-touch-icon" sizes="76x76" href="<?= base_url('assets/favicon') ?>/apple-icon-76x76.png">
  <link rel="apple-touch-icon" sizes="114x114" href="<?= base_url('assets/favicon') ?>/apple-icon-114x114.png">
  <link rel="apple-touch-icon" sizes="120x120" href="<?= base_url('assets/favicon') ?>/apple-icon-120x120.png">
  <link rel="apple-touch-icon" sizes="144x144" href="<?= base_url('assets/favicon') ?>/apple-icon-144x144.png">
  <link rel="apple-touch-icon" sizes="152x152" href="<?= base_url('assets/favicon') ?>/apple-icon-152x152.png">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/favicon') ?>/apple-icon-180x180.png">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= base_url('assets/favicon') ?>/android-icon-192x192.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/favicon') ?>/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="96x96" href="<?= base_url('assets/favicon') ?>/favicon-96x96.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/favicon') ?>/favicon-16x16.png">
  <link rel="manifest" href="<?= base_url('assets/favicon') ?>/manifest.json">
  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="msapplication-TileImage" content="<?= base_url('assets/favicon') ?>/ms-icon-144x144.png">
  <meta name="theme-color" content="#ffffff">

  <?= isset($style) ? $this->load->view($style) : ''; ?>

<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <!-- Header Card -->
        <div class="card gradient-bg mb-4">
          <div class="card-body text-center py-4">
            <img src="<?= base_url('assets/images/logo-pln.png') ?>" alt="PLN Logo" height="50" class="mb-3">
            <h2 class="mb-3">Laporan Gangguan Listrik</h2>
            <p class="mb-0">UID Kalimantan Selatan dan Tengah</p>
          </div>
        </div>

        <!-- Main Form Card -->
        <div class="card mb-4">
          <div class="card-body p-4">
            <!-- Step Indicator -->
            <div class="step-indicator">
              <div class="step active" id="step-indicator-1">
                <div class="step-number">1</div>
                <div class="step-label">Data Pelanggan</div>
              </div>
              <div class="step" id="step-indicator-2">
                <div class="step-number">2</div>
                <div class="step-label">Rincian Gangguan</div>
              </div>
              <div class="step" id="step-indicator-3">
                <div class="step-number">3</div>
                <div class="step-label">Foto & Lokasi</div>
              </div>
            </div>

            <!-- Form -->
            <form id="wizardForm">
              <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />

              <!-- STEP 1 -->
              <div class="step-content" id="step1">
                <h4 class="mb-4">Validasi Data Pelanggan</h4>
                <div class="mb-3">
                  <label class="form-label">ID Pelanggan</label>
                  <input type="text" class="form-control" name="idpel" id="idpel" required placeholder="Masukkan ID Pelanggan Anda">
                </div>
                <div class="mb-4">
                  <label class="form-label">Nama Pelanggan</label>
                  <input type="text" class="form-control" name="nama" id="nama" required placeholder="Masukkan Nama Sesuai Kartu ID Pelanggan">
                </div>
                <div class="mb-4">
                  <label class="form-label">No. Handphone (Whatsapp)</label>
                  <input class="form-control" name="hp" id="hp" type="text" required placeholder="No. Handphone (Pastikan Nomor Aktif Terdaftar Whatsapp)"></textarea>
                </div>
                <div class="d-grid">
                  <button type="button" class="btn btn-pln pulse-animation" onclick="cekPelanggan()">
                    <i class="bi bi-check-circle me-2"></i> Cek dan Lanjut
                  </button>
                </div>
              </div>

              <!-- STEP 2 -->
              <div class="step-content d-none" id="step2">
                <h4 class="mb-4">Rincian Gangguan</h4>
                <div class="mb-3">
                  <label class="form-label">Kategori Gangguan</label>
                  <?php echo form_dropdown('kategori', $kategori_gangguan, '', "class='form-control select2' name='kategori' id='kategori'"); ?>
                </div>
                <div class="mb4">
                  <label for="provinsi">Provinsi</label>
                  <select name="provinsi" class="form-control select2" id="select-provinsi" data-placeholder="-- Provinsi --" required>
                    <option value=""></option>
                    <?php foreach ($provinsi as $val) : ?>
                      <option data-id="<?= $val['id'] ?>" value="<?= $val['nama'] ?>"><?= $val['nama'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="mb4">
                  <label class="form-label" for="kab_kota">Kabupaten/Kota</label>
                  <select name="kab_kota" data-placeholder="-- Kabupaten/Kota --" class="form-control select2" id="select-kab-kota" required>
                  </select>
                </div>
                <div class="mb4">
                  <label class="form-label" for="kecamatan">Kecamatan</label>
                  <select name="kecamatan" data-placeholder="-- Kecamatan --" class="form-control select2" id="select-kecamatan" required>
                  </select>
                </div>
                <div class="mb-4">
                  <label class="form-label">Alamat Gangguan</label>
                  <textarea class="form-control" name="alamat" rows="3" required placeholder="Deskripsikan lokasi gangguan secara detail"></textarea>
                </div>
                <div class="d-flex justify-content-between">
                  <button type="button" class="btn btn-pln-secondary" onclick="goToStep(1)">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                  </button>
                  <button type="button" class="btn btn-pln" onclick="goToStep(3)">
                    Lanjut <i class="bi bi-arrow-right ms-2"></i>
                  </button>
                </div>
              </div>

              <!-- STEP 3 -->
              <div class="step-content d-none" id="step3">
                <h4 class="mb-4">Foto & Lokasi Gangguan</h4>

                <div class="alert alert-info mb-4">
                  <i class="bi bi-info-circle-fill me-2"></i> Mohon lampirkan foto dan lokasi gangguan untuk membantu tim PLN menangani lebih cepat.
                </div>

                <div class="mb-4 text-center">
                  <div class="btn-group mb-3" role="group">
                    <button type="button" class="btn btn-pln-secondary" onclick="openCamera()">
                      <i class="bi bi-camera-video me-2"></i> Buka Kamera
                    </button>
                    <button type="button" class="btn btn-pln" onclick="takePhoto()">
                      <i class="fa fa-camera me-2"></i> Ambil Foto
                    </button>
                    <button type="button" class="btn btn-pln-secondary" onclick="closeCamera()">
                      <i class="bi bi-x-circle me-2"></i> Tutup
                    </button>
                  </div>

                  <video id="video" class="w-100 rounded mb-3" autoplay playsinline style="display: none;"></video>
                  <img id="photo-preview" class="w-100 rounded mb-3" style="display:none; max-height: 300px; object-fit: contain;">
                  <input type="hidden" name="foto_base64" id="foto_base64">
                </div>

                <div class="mb-4">
                  <label class="form-label">Koordinat Lokasi</label>
                  <div class="row g-2">
                    <div class="col-md-6">
                      <input type="text" name="latitude" id="latitude" class="form-control" placeholder="Latitude" readonly>
                    </div>
                    <div class="col-md-6">
                      <input type="text" name="longitude" id="longitude" class="form-control" placeholder="Longitude" readonly>
                    </div>
                  </div>
                  <small class="text-muted">Pastikan GPS aktif untuk mendapatkan koordinat yang akurat</small>
                </div>

                <div class="mb-4">
                  <label class="form-label">Peta Lokasi</label>
                  <div class="map-container">
                    <!-- Ganti iframe dengan div ini -->
                    <div id="map-container">
                      <div id="leaflet-map" style="height: 100%;"></div>
                    </div>
                  </div>
                </div>

                <div class="d-flex justify-content-between">
                  <button type="button" class="btn btn-pln-secondary" onclick="goToStep(2)">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                  </button>
                  <button type="submit" class="btn btn-success">
                    <i class="bi bi-send-fill me-2"></i> Kirim Laporan
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <div class="text-center text-white small">
          <p>© <?= date('Y') ?> PT PLN (Persero) Unit Induk Distribusi Kalimantan Selatan dan Tengah</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Hidden elements for camera -->
  <canvas id="canvas" style="display: none;"></canvas>

  <?= isset($js) ? $this->load->view($js) : ''; ?>

</body>

</html>