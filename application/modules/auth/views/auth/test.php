<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Laporan Gangguan Listrik</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: #111827;
      color: #fff;
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    h1 {
      font-weight: 600;
      margin-bottom: 20px;
    }

    form {
      background-color: #1f2937;
      padding: 30px;
      border-radius: 16px;
      max-width: 900px;
      width: 100%;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
    }

    input[type="text"] {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #374151;
      background-color: #111827;
      color: white;
      font-size: 14px;
    }

    input[readonly] {
      background-color: #1f2937;
      color: #9ca3af;
    }

    .camera-section {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: space-between;
      margin: 20px 0;
    }

    .camera-left,
    .camera-right {
      flex: 1 1 45%;
    }

    video {
      width: 100%;
      border-radius: 12px;
    }

    img#photo-preview {
      width: 100%;
      border-radius: 12px;
      display: none;
    }

    .camera-buttons {
      margin-top: 10px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .btn {
      border: none;
      padding: 10px 16px;
      font-weight: 600;
      cursor: pointer;
      border-radius: 999px;
      font-family: 'Inter', sans-serif;
      transition: background-color 0.2s;
    }

    .btn-primary {
      background-color: #ef4444;
      color: white;
    }

    .btn-primary:hover {
      background-color: #dc2626;
    }

    .btn-secondary {
      background-color: #f3f4f6;
      color: #111827;
    }

    .btn-secondary:hover {
      background-color: #e5e7eb;
    }

    .btn-submit {
      width: 100%;
      margin-top: 20px;
    }

    #map-container {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
      border-radius: 12px;
    }
  </style>
</head>

<body>

  <h1>Laporan Gangguan Listrik</h1>

  <form method="post" action="upload_laporan.php">
    <div class="form-group">
      <label for="idpel">ID Pelanggan</label>
      <input type="text" name="idpel" id="idpel" required>
    </div>
    <div class="form-group">
      <label for="nohp">No Handphone</label>
      <input type="text" name="nohp" id="nohp" required>
    </div>

    <div class="camera-section">
      <div class="camera-left">
        <div id="camera-container" style="display: none;">
          <video id="video" autoplay playsinline></video>
        </div>
        <div class="camera-buttons">
          <button type="button" class="btn btn-secondary" onclick="openCamera()">Buka Kamera</button>
          <button type="button" class="btn btn-secondary" onclick="switchCamera()">Ganti Kamera</button>
          <button type="button" class="btn btn-primary" onclick="takePhoto()">Ambil Foto</button>
          <button type="button" class="btn btn-secondary" onclick="closeCamera()">Tutup Kamera</button>
        </div>
      </div>

      <div class="camera-right">
        <label>Preview Foto</label>
        <img id="photo-preview" src="" alt="Hasil Foto">
      </div>
    </div>

    <!-- Input Tersembunyi -->
    <input type="hidden" name="foto_base64" id="foto_base64">
    <input type="text" name="latitude" id="latitude" readonly placeholder="Latitude">
    <input type="text" name="longitude" id="longitude" readonly placeholder="Longitude">

    <!-- koordinat -->
    <div id="map-container" style="margin-top: 20px; display: none;">
      <label><strong>Lokasi pada Peta</strong></label>
      <iframe
        id="map-iframe"
        width="100%"
        height="300"
        style="border:0; border-radius: 12px;"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>


    <button type="submit" class="btn btn-primary btn-submit">Kirim Laporan</button>
  </form>

  <!-- Canvas disembunyikan -->
  <canvas id="canvas" style="display:none;"></canvas>


  <script>
    let video = document.getElementById('video');
    let canvas = document.getElementById('canvas');
    let fotoInput = document.getElementById('foto_base64');
    let cameraContainer = document.getElementById('camera-container');
    let previewImage = document.getElementById('photo-preview');
    let facingMode = "environment";
    let stream = null;

    async function openCamera() {
      cameraContainer.style.display = "block";
      try {
        stream = await navigator.mediaDevices.getUserMedia({
          video: {
            facingMode: facingMode
          }
        });
        video.srcObject = stream;
      } catch (err) {
        alert("Gagal membuka kamera: " + err.message);
      }
    }

    function switchCamera() {
      facingMode = (facingMode === "user") ? "environment" : "user";
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
      }
      openCamera();
    }

    function takePhoto() {
      if (!stream) return alert("Kamera belum dibuka!");

      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      canvas.getContext('2d').drawImage(video, 0, 0);
      let dataURL = canvas.toDataURL("image/jpeg");
      fotoInput.value = dataURL;

      // Tampilkan hasil foto
      previewImage.src = dataURL;
      previewImage.style.display = "block";

      // Ambil lokasi
      // Ambil lokasi
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
          let lat = position.coords.latitude;
          let lon = position.coords.longitude;

          document.getElementById('latitude').value = lat;
          document.getElementById('longitude').value = lon;

          // Tampilkan Google Maps
          let iframe = document.getElementById('map-iframe');
          let mapContainer = document.getElementById('map-container');
          iframe.src = `https://www.google.com/maps?q=${lat},${lon}&hl=es;z=16&output=embed`;
          mapContainer.style.display = "block";

        }, function(err) {
          alert("Gagal ambil lokasi: " + err.message);
        });
      } else {
        alert("Browser tidak mendukung geolokasi.");
      }
    }

    function closeCamera() {
      cameraContainer.style.display = "none";
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
      }
    }
  </script>

</body>

</html>