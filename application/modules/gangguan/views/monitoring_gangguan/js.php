<script>
    var gangguan_id = $('#gangguan_id').text();
    console.log(gangguan_id);

    $(document).ready(function() {
        table = $('#tablePelanggan').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "<?= site_url('gangguan/monitoring_gangguan/ajax_list'); ?>",
                type: "POST",
                data: {
                    gangguan_id: gangguan_id,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                }
            },
            paging: true,
            lengthChange: false,
            searching: true,
            ordering: true,
            info: true,
            autoWidth: true,
            language: {
                lengthMenu: "Tampilkan _MENU_ Baris",
                zeroRecords: "Maaf - Data Tidak Ditemukan",
                info: "Lihat Halaman _PAGE_ Dari _PAGES_ Total _MAX_ Data",
                infoEmpty: "Tidak Ada Data Tersedia",
                infoFiltered: "(filtered from _MAX_ total records)",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Lanjut",
                    previous: "Sebelum"
                },
                search: "Pencarian:",
            },
            responsive: true,
            columnDefs: [{
                    targets: [0],
                    orderable: false,
                    responsivePriority: 1
                },
                {
                    targets: [-1],
                    orderable: false,
                    responsivePriority: 2
                },
            ]
        });
    });

    function verifikasi_penyelesaian(id) {
        Swal.fire({
            title: 'Verifikasi Penyelesaian Gangguan ini?',
            icon: 'question',
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonText: 'Ya, Verifikasi',
            confirmButtonColor: '#15db81',
            cancelButtonText: 'Cancel',
            allowOutsideClick: false,
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo site_url('gangguan/monitoring_gangguan/verifikasi_penyelesaian') ?>',
                    type: "POST",
                    data: {
                        id: id,
                        <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>'
                    },
                    dataType: "JSON",
                    success: function(data) {
                        if (data.success == true) {
                            Swal.fire({
                                icon: "success",
                                title: "Verifikasi Pemulihan Gangguan",
                                text: "Pemulihan Gangguan Berhasil",
                                color: "#555",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                width: 400,
                                timer: 3000,
                            }).then(() => {
                                history.back();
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