<!-- Include di halaman utama -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>


<script>
    initMapDetail();
    
    $(document).on('click', '#getLokasi', function(e) {
        e.preventDefault();

        var id = $(this).data('id');

        $('#lokasi-content').html('');
        $('#modal-loader').show();

        $.ajax({
                url: '<?= site_url('gangguan/laporan_masyarakat/titik_lokasi'); ?>',
                type: 'POST',
                data: {
                    id: id,
                    '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                $('#lokasi-content').html(data);
                $('#modal-loader').hide();

                // Tunggu render selesai, lalu inisialisasi peta
                setTimeout(function() {
                    initMapDetail();
                }, 100);

                $('#modal-lokasi').modal('show');
            })
            .fail(function() {
                $('#lokasi-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan, coba lagi...');
                $('#modal-loader').hide();
            });
    });

    // Inisialisasi peta
    function initMapDetail() {
        const lat = parseFloat($('#latitude-value').text());
        const lng = parseFloat($('#longitude-value').text());

        if (isNaN(lat) || isNaN(lng)) {
            console.warn('Latitude/Longitude tidak valid');
            return;
        }

        // Hindari error: "Map container is already initialized"
        if (L.DomUtil.get('map-container') !== null && L.DomUtil.get('map-container')._leaflet_id) {
            L.DomUtil.get('map-container')._leaflet_id = null;
        }

        const map = L.map('map-container').setView([lat, lng], 17);

        L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: 'Map data &copy; Google'
        }).addTo(map);

        const marker = L.marker([lat, lng]).addTo(map);

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`)
            .then(res => res.json())
            .then(data => {
                const alamat = data.display_name || 'Alamat tidak ditemukan';
                marker.bindTooltip(alamat, {
                    permanent: true,
                    direction: 'top',
                    className: 'leaflet-tooltip pln-tooltip',
                    offset: [0, -10]
                }).openTooltip();
            })
            .catch(err => {
                console.error('Gagal ambil alamat:', err);
                marker.bindTooltip("Alamat tidak tersedia", {
                    permanent: true,
                    direction: 'top',
                    className: 'leaflet-tooltip pln-tooltip',
                    offset: [0, -10]
                }).openTooltip();
            });

        L.circle([lat, lng], {
            radius: 80,
            className: 'accuracy-circle'
        }).addTo(map);
    }
</script>


<script>
    function validasi_gangguan(id) {

        Swal.fire({
            title: 'Apakah Laporan gangguan ini valid?',
            icon: 'question',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Ya, Laporan Valid',
            confirmButtonColor: '#15db81',
            denyButtonText: 'Laporan Tidak Valid',
            cancelButtonText: 'Cancel',
            allowOutsideClick: false,
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed || result.isDenied) {
                const status = result.isConfirmed ? '1' : '2';
                const statusText = status === '1' ? 'Valid' : 'Tidak Valid';

                $.ajax({
                    url: '<?= site_url("gangguan/laporan_masyarakat/update_validasi") ?>',
                    type: 'POST',
                    data: {
                        id: id,
                        status: status,
                        <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>'
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.success && res.status === '1') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: `Laporan berhasil ditandai sebagai ${statusText}.`,
                                timer: 3000,
                                showConfirmButton: false
                            }).then(() => {
                                $("#modal-laporan").modal({
                                    backdrop: 'static',
                                    keyboard: false
                                });

                                $('#laporan-content').html('');
                                $('#modal-loader').show();
                                $('#modal-content').hide();

                                $.ajax({
                                        url: '<?php echo site_url('gangguan/laporan_masyarakat/form_buat_laporan'); ?>',
                                        type: 'POST',
                                        data: {
                                            id: id,
                                            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                                        },
                                        dataType: 'html'
                                    })
                                    .done(function(response) {
                                        $('#laporan-content').html(response);
                                        $('#modal-loader').hide();
                                        $('#modal-content').show();
                                        window.isModalOpen = true;
                                        window.isModalLaporanSubmitted = false;
                                    })
                                    .fail(function() {
                                        $('#laporan-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                                        $('#modal-loader').hide();
                                    });
                            });
                        } else if (res.success && res.status === '2') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: `Laporan berhasil ditandai sebagai ${statusText}.`,
                                timer: 3000,
                                showConfirmButton: false
                            }).then(() => {
                                window.isModalOpen = false;
                                window.isModalLaporanSubmitted = false;
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: res.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat memperoses data',
                            timer: 3000,
                            showConfirmButton: false
                        })
                    }
                });
            }
        });
    }

    window.isModalLaporanSubmitted = false;
    window.isModalOpen = false;


    $(document).ready(function() {

        // Tangkap event saat modal pegawai dibuka
        $('#modal-laporan').on('shown.bs.modal', function() {
            isModalOpen = true;
            isModalLaporanSubmitted = false;
        });

        // Tangkap event simpan pada modal pegawai
        $('#simpan').on('click', function() {
            // Validasi jika perlu, lalu:
            isModalLaporanSubmitted = true;
            isModalOpen = false;
            $('#modal-laporan').modal('hide');
        });

        // Cegah user refresh halaman jika modal belum disimpan
        window.addEventListener('beforeunload', function(e) {
            if (isModalOpen && !isModalLaporanSubmitted) {
                e.preventDefault();
                e.returnValue = 'Data Laporan Gangguan Belum diBuat. Selesaikan laporan terlebih dahulu !';
            }
        });

        // Cegah refresh manual via keyboard
        $(document).keydown(function(e) {
            if (isModalOpen && !isModalLaporanSubmitted) {
                // F5
                if (e.which === 116) {
                    e.preventDefault();
                    alert('Buat Laporan Gangguan terlebih dahulu sebelum refresh!');
                }
                // Ctrl + R
                if (e.which === 82 && e.ctrlKey) {
                    e.preventDefault();
                    alert('Buat Laporan Gangguan terlebih dahulu sebelum refresh!');
                }
            }
        });
    });

    function batalkan_validasi(id) {
        Swal.fire({
            title: 'Batalkan validasi laporan ini?',
            icon: 'question',
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonText: 'Ya, Batalkan',
            confirmButtonColor: '#15db81',
            cancelButtonText: 'Cancel',
            allowOutsideClick: false,
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo site_url('gangguan/laporan_masyarakat/batalkan_validasi') ?>',
                    type: "POST",
                    data: {
                        id: id,
                        <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>'
                    },
                    dataType: "JSON",
                    success: function(data) {
                        if (data.success == true) {
                            Swal.fire({
                                icon: "info",
                                title: "Validasi Batal",
                                text: "Batalkan Validasi Laporan Berhasil",
                                color: "#555",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                width: 400,
                                timer: 3000,
                            }).then(() => {
                                window.isModalLaporanSubmitted = false;
                                window.isModalOpen = false;
                                $('#modal-laporan').modal('hide');
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Gagal",
                                color: "#555",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                width: 400,
                                timer: 3000,
                            });
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert("Ada kesalahan dalam proses penyimpanan/pembaharuan data.");
                    },
                });
            }
        });
    }
</script>