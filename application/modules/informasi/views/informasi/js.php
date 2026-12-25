<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    $(document).ready(function() {
        table = $('#tablePenyulang').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "<?= site_url('informasi/informasi/ajax_list'); ?>",
                type: "POST",
                data: {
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
            "drawCallback": function(settings) {
                $('input.update-tutup').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    allowInput: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                    onClose: function(selectedDates, dateStr, instance) {
                        $(instance.input).trigger("flatpickr:close", [dateStr, instance]);
                    }
                });


                // UPDATE WAKTU TUTUP PENYULANG
                $(document).on("flatpickr:close", ".update-tutup", function(e, dateStr, instance) {
                    $(document).on("keydown", ".update-tutup", function(e) {
                        // Periksa jika tombol Enter ditekan
                        if (e.keyCode === 13) {
                            e.preventDefault(); // Mencegah default Enter behavior (seperti form submit)

                            let id = $(this).data("id");
                            let penyulang_id = $(this).data("penyulang_id");
                            let column = $(this).data("column");
                            let value = $(this).val(); // Ambil nilai input Flatpickr

                            if (value != '') {
                                $.ajax({
                                    url: '<?= site_url('informasi/informasi/update_tutup_penyulang') ?>',
                                    method: 'POST',
                                    data: {
                                        id: id,
                                        penyulang_id: penyulang_id,
                                        column: column,
                                        value: value,
                                        '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                                    },
                                    success: function(response) {
                                        Swal.fire({
                                            icon: "success",
                                            title: "Berhasil",
                                            color: "#555",
                                            showConfirmButton: false,
                                            allowOutsideClick: false,
                                            width: 400,
                                            text: "Data berhasil disimpan",
                                            timer: 3000,
                                        }).then(() => {
                                            location.reload();
                                        });
                                    },
                                    error: function(xhr) {
                                        Swal.fire({
                                            icon: "error",
                                            title: "Gagal",
                                            color: "#555",
                                            showConfirmButton: false,
                                            allowOutsideClick: false,
                                            width: 400,
                                            text: xhr.responseText,
                                            timer: 3000,
                                        });
                                    }
                                });
                            }
                        }
                    });

                });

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
</script>