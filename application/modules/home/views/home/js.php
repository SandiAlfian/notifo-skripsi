<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Select2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>


<script>
    $(document).ready(function() {
        $('#kategori').select2({
            width: '100%',
            placeholder: '-- Kategori Gangguan --',
            allowClear: true,
            theme: 'bootstrap-5'
        })

        $('#select-provinsi').select2({
            width: '100%',
            placeholder: '-- Provinsi --',
            allowClear: true,
            theme: 'bootstrap-5'
        })

        $('#select-kab-kota').select2({
            width: '100%',
            placeholder: '-- Kabupaten/Kota --',
            allowClear: true,
            theme: 'bootstrap-5'
        })

        $('#select-kecamatan').select2({
            width: '100%',
            placeholder: '-- Kecamatan --',
            allowClear: true,
            theme: 'bootstrap-5'
        })


        kab_kota();
        kecamatan();

    });

    function kab_kota() {
        $('#select-provinsi').change(function() {
            var selectedOption = $(this).find(':selected');
            var provinsi_id = selectedOption.attr('data-id');

            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('home/home/kab_kota') ?>",
                data: {
                    '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>',
                    provinsi_id: provinsi_id,
                },
                success: function(data) {
                    console.log(data.length);

                    var html = '';
                    var i;

                    for (i = 0; i < data.length; i++) {
                        html += '<option value=""></option>';
                        if (data[i].id == 0) {
                            html += '<option value="-" readonly selected>-</option>';
                        } else {
                            html += '<option data-id="' + data[i].id + '" value="' + data[i].nama + '">' + data[i].nama + '</option>';
                        }
                    }

                    $('#select-kab-kota').html(html).trigger('change');
                }
            });
        })
    }

    function kecamatan() {
        $('#select-kab-kota').change(function() {
            var selectedOption = $(this).find(':selected');
            var kab_kota_id = selectedOption.attr('data-id');

            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('home/home/kecamatan') ?>",
                data: {
                    '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>',
                    kab_kota_id: kab_kota_id,
                },
                success: function(data) {
                    console.log(data);

                    var html = '';
                    if (data.length == 0) {
                        html = '<option value="-" readonly selected>-</option>';
                    } else {
                        var i;
                        for (i = 0; i < data.length; i++) {
                            html += '<option value=""></option>';
                            html += '<option value="' + data[i].nama + '">' + data[i].nama + '</option>';
                        }
                    }
                    $('#select-kecamatan').html(html).trigger('change');

                }
            });
        })
    }

    // Global variables
    let stream = null;
    let currentPhoto = null;


    // Initialize form
    $(document).ready(function() {
        // Initialize first step
        updateStepIndicator(1);

        // Set up form submission
        $('#wizardForm').on('submit', function(e) {
            e.preventDefault();
            submitReport();
        });
    });

    // Navigation between steps
    function goToStep(stepNumber) {
        // Validasi khusus saat dari step 2 ke step 3
        if (stepNumber === 3 && !validateStep2()) {
            return;
        }

        // Lanjutkan ke step berikutnya jika validasi lolos
        $('.step-content').addClass('d-none');
        $('#step' + stepNumber).removeClass('d-none');
        updateStepIndicator(stepNumber);
        $('.card-body').get(0).scrollIntoView({
            behavior: 'smooth'
        });

        // Inisialisasi map jika ke step 3
        if (stepNumber === 3) {
            initGeolocation();
        }
    }


    // Update step indicator
    function updateStepIndicator(currentStep) {
        // Reset all steps
        $('.step').removeClass('active completed');

        // Mark previous steps as completed
        for (let i = 1; i < currentStep; i++) {
            $('#step-indicator-' + i).addClass('completed');
        }

        // Mark current step as active
        $('#step-indicator-' + currentStep).addClass('active');
    }

    function validateStep2() {
        const fields = {
            kategori: $('select[name="kategori"]').val(),
            alamat: $('textarea[name="alamat"]').val().trim(),
            provinsi: $('select[name="provinsi"]').val(),
            kab_kota: $('select[name="kab_kota"]').val(),
            kecamatan: $('select[name="kecamatan"]').val()
        };

        const errors = [];

        if (!fields.kategori) errors.push("Kategori gangguan harus dipilih");
        if (!fields.alamat) errors.push("Alamat gangguan harus diisi");
        if (!fields.provinsi) errors.push("Provinsi harus diisi");
        if (!fields.kab_kota) errors.push("Kabupaten/Kota harus diisi");
        if (!fields.kecamatan) errors.push("Kecamatan harus diisi");


        if (errors.length > 0) {
            Swal.fire({
                title: 'Perhatian',
                html: errors.join('<br>'),
                icon: 'warning',
                timer: 3000,
                showConfirmButton: false
            });
            return false;
        }

        return true;
    }


    // Check customer data
    function cekPelanggan() {
        let idpel = $('#idpel').val().trim();
        let nama = $('#nama').val().trim();
        let hp = $('#hp').val().trim();

        if (idpel === '' || nama === '' || hp === '') {
            Swal.fire({
                title: 'Perhatian',
                text: 'ID Pelanggan, Nama dan Nomor Handphone harus diisi!',
                icon: 'warning',
                showConfirmButton: false,
                timer: 3000
            });
            return;
        }

        let postData = {
            idpel: idpel,
            nama: nama,
            '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
        };

        $.post("<?= site_url('home/home/cek_pelanggan') ?>", postData)
            .done(function(res) {
                let result = JSON.parse(res);

                // Update CSRF token if available
                if (result.csrf_token) {
                    $('input[name="<?= $this->security->get_csrf_token_name(); ?>"]').val(result.csrf_token);
                }

                if (result.valid) {
                    Swal.fire({
                        title: 'Valid',
                        text: 'Data pelanggan ditemukan.',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 3000
                    }).then(() => {
                        goToStep(2);
                    });
                } else {
                    Swal.fire({
                        title: 'Tidak Ditemukan',
                        text: 'ID Pelanggan atau Nama tidak cocok.',
                        icon: 'error',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            })
            .fail(function() {
                Swal.fire({
                    title: 'Error',
                    text: 'Gagal memverifikasi data pelanggan.',
                    icon: 'error',
                    showConfirmButton: false,
                    timer: 3000
                });
            });
    }

    // Camera functions
    async function openCamera() {
        try {
            // Close camera if already open
            if (stream) {
                closeCamera();
            }

            // Open camera
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: "environment",
                    width: {
                        ideal: 1280
                    },
                    height: {
                        ideal: 720
                    }
                }
            });

            const video = $('#video').get(0);
            video.srcObject = stream;
            video.style.display = 'block';
            $('#photo-preview').hide();
        } catch (err) {
            Swal.fire({
                title: 'Error',
                text: 'Kamera tidak tersedia: ' + err.message,
                icon: 'error',
                showConfirmButton: false,
                timer: 3000
            });
        }
    }

    function takePhoto() {
        if (!stream) {
            Swal.fire({
                title: 'Error',
                text: 'Kamera belum dibuka!',
                icon: 'error',
                showConfirmButton: false,
                timer: 3000
            });
            return;
        }

        const video = $('#video').get(0);
        const canvas = $('#canvas').get(0);
        const photoPreview = $('#photo-preview').get(0);

        // Set canvas size to match video
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        // Draw video frame to canvas
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Convert to data URL and display
        currentPhoto = canvas.toDataURL('image/jpeg', 0.8);
        photoPreview.src = currentPhoto;
        $('#foto_base64').val(currentPhoto);

        // Show photo and hide video
        $(photoPreview).show();
        $(video).hide();

        // Get location
        initGeolocation();
    }

    // Variabel global
    let map;
    let marker;
    let accuracyCircle;
    let watchId;
    let geocoder;

    // Fungsi untuk mendapatkan nama lokasi (reverse geocoding)
    async function getLocationName(lat, lng) {
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=15&addressdetails=1`);
            const data = await response.json();

            if (data.address) {
                const address = data.address;
                let locationName = '';

                // Bangun nama lokasi dari komponen alamat
                if (address.road) locationName += address.road + ', ';
                if (address.village) locationName += address.village + ', ';
                if (address.suburb) locationName += address.suburb + ', ';
                if (address.city_district) locationName += address.city_district + ', ';
                if (address.city) locationName += address.city;

                return locationName || 'Lokasi tidak diketahui';
            }
            return 'Lokasi tidak diketahui';
        } catch (error) {
            console.error('Error reverse geocoding:', error);
            return 'Lokasi tidak diketahui';
        }
    }

    // Fungsi init geolocation dengan Leaflet
    async function initGeolocation() {
        if (!map) {
            map = L.map('map-container', {
                zoomControl: true,
                preferCanvas: true
            }).setView([-2.5489, 115.3931], 15);

            L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                attribution: 'Map data &copy; Google'
            }).addTo(map);

        }

        if (navigator.geolocation) {
            if (watchId) navigator.geolocation.clearWatch(watchId);

            watchId = navigator.geolocation.watchPosition(
                async function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        const accuracy = '100';

                        $('#latitude').val(lat.toFixed(6));
                        $('#longitude').val(lng.toFixed(6));

                        // const locationName = await getLocationName(lat, lng);
                        const pos = L.latLng(lat, lng);

                        // Create or update marker
                        if (!marker) {
                            marker = L.marker([lat, lng]).addTo(map);
                        } else {
                            marker.setLatLng(pos);
                        }

                        // Bind tooltip
                        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`)
                            .then(response => response.json())
                            .then(data => {
                                const alamat = data.display_name || 'Alamat tidak ditemukan';
                                marker.bindTooltip(alamat, {
                                    permanent: true,
                                    direction: 'top',
                                    className: 'leaflet-tooltip pln-tooltip',
                                    offset: [0, -10]
                                }).openTooltip();
                            })
                            .catch(error => {
                                console.error('Gagal mengambil alamat:', error);
                                marker.bindTooltip("Alamat tidak tersedia", {
                                    permanent: true,
                                    direction: 'top',
                                    className: 'leaflet-tooltip pln-tooltip',
                                    offset: [0, -10]
                                }).openTooltip();
                            });

                        // Create or update accuracy circle
                        if (!accuracyCircle) {
                            accuracyCircle = L.circle(pos, {
                                radius: accuracy,
                                className: 'accuracy-circle'
                            }).addTo(map);
                        } else {
                            accuracyCircle.setLatLng(pos).setRadius(accuracy);
                        }

                        // Fly ke posisi
                        map.flyTo(pos, 17, {
                            duration: 1.5
                        });
                    },
                    function(error) {
                        console.error("Lokasi gagal:", error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: error.message,
                            timer: 3000
                        });
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
            );
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Didukung',
                text: 'Browser tidak mendukung geolokasi.',
                timer: 3000
            });
        }
    }

    // Fungsi untuk membersihkan map
    function cleanUpMap() {
        if (watchId) navigator.geolocation.clearWatch(watchId);
        if (map) {
            if (marker) map.removeLayer(marker);
            if (accuracyCircle) map.removeLayer(accuracyCircle);
            marker = null;
            accuracyCircle = null;
        }
    }

    // Tambahkan fungsi untuk membersihkan map ketika form ditutup
    function closeCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }

        const video = $('#video').get(0);
        video.srcObject = null;
        video.style.display = 'none';

        // Hentikan geolocation watch
        if (watchId) navigator.geolocation.clearWatch(watchId);
    }

    // Submit report
    function submitReport() {
        console.log($('#wizardForm').serialize());
        // Validate photo
        if (!$('#foto_base64').val()) {
            Swal.fire({
                title: 'Perhatian',
                text: 'Anda belum mengambil foto gangguan.',
                icon: 'warning',
                showConfirmButton: false,
                timer: 3000
            });
            return;
        }

        // Validate location
        if (!$('#latitude').val() || !$('#longitude').val()) {
            Swal.fire({
                title: 'Perhatian',
                text: 'Lokasi gangguan belum terdeteksi.',
                icon: 'warning',
                showConfirmButton: false,
                timer: 3000
            });
            return;
        }


        Swal.fire({
            title: 'Kirim Laporan?',
            text: 'Pastikan data yang Anda masukkan sudah benar.',
            icon: 'question',
            showCancelButton: true,
            showConfirmButton: true,
            cancelButtonColor: '#6c757d',
            confirmButtonColor: '#0056b3',
            confirmButtonText: 'Ya, Kirim',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= site_url('home/home/kirim_laporan') ?>',
                    method: 'POST',
                    data: $('#wizardForm').serialize(),
                    beforeSend: function() {
                        Swal.showLoading();
                    },
                    success: function(res) {
                        let result = JSON.parse(res);

                        if (result.success) {
                            Swal.fire({
                                title: 'Laporan Berhasil Dikirim!',
                                html: `<div style="text-align:center;">
                                        <p style="font-size:1.1em; margin-bottom:1.5em;">
                                            Terima kasih telah meluangkan waktu untuk melaporkan gangguan listrik ini. 
                                            Laporan Anda sangat berharga bagi kami untuk meningkatkan pelayanan.
                                        </p>
                                        <div style="background:#f0f8ff; border-left:4px solid #0056b3; padding:1em; margin-bottom:1.5em; text-align:left;">
                                            <p style="margin:0; font-weight:500; color:#0056b3;">Status Laporan:</p>
                                            <p style="margin:0.5em 0 0 0;">
                                                • Akan segera diperiksa validasi datanya<br>
                                                • Tim teknis akan meninjau lebih lanjut<br>
                                                • Proses penanganan maksimal 2x24 jam
                                            </p>
                                        </div>
                                        <p style="font-size:0.9em; color:#666;">
                                            Kami akan kirimkan informasi lanjutan terkait laporan anda melalui pesan whatsapp. </strong>
                                        </p>
                                    </div>`,

                                icon: 'success',
                                confirmButtonText: 'Mengerti',
                                confirmButtonColor: '#0056b3',
                                allowOutsideClick: false,
                                width: '600px'
                            }).then(() => {
                                // Optional: Redirect or reload
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal',
                                text: result.message || 'Terjadi kesalahan saat mengirim laporan.',
                                icon: 'error',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error',
                            text: 'Server tidak merespons.',
                            icon: 'error',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                });
            }
        });
    }
</script>