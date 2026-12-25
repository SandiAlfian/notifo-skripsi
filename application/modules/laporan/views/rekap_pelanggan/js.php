<script>
    // Kirim Data Method POST
    function redirectPost(url, target, data, ) {
        var form = $('<form></form>');
        form.attr("method", "post");
        form.attr("action", url);
        form.attr("target", target);

        $.each(data, function(key, value) {
            var input = $('<input type="hidden" name="' + key + '" value="' + value + '">');
            form.append(input);
        });

        $(document.body).append(form);
        form.submit();
    }

    var table;

    $(function() {
        var process = window.location.href + "/ajax_list";
        table = $("#tableIDX").DataTable({
            dom: 'Bfrtip', // Menambahkan elemen 'Buttons' pada DOM DataTables
            buttons: [{
                    text: '<i class="fa fa-file-excel-o"></i> EXPORT',
                    className: 'button-export',
                    action: function(e, dt, node, config) {
                        Swal.fire({
                            icon: "info",
                            title: "Export Data",
                            color: "#555",
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            width: 400,
                            text: 'Export data untuk format excel',
                            timer: 5000,
                        }).then(() => {
                            redirectPost('<?php echo site_url('laporan/rekap_pelanggan/export') ?>', null, {
                                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                            });
                        });
                    },
                },
                {
                    text: '<i class="fa fa-file-pdf-o"></i> PDF',
                    className: 'button-pdf',
                    action: function(e, dt, node, config) {
                        Swal.fire({
                            icon: "info",
                            title: "Export Data",
                            color: "#555",
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            width: 400,
                            text: 'Export data untuk format pdf',
                            timer: 5000,
                        }).then(() => {
                            redirectPost('<?php echo site_url('laporan/rekap_pelanggan/pdf') ?>', 'blank_', {
                                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                            });
                        });
                    },
                },
            ],
            processing: true,
            serverSide: true,
            ajax: {
                url: process,
                type: "POST",
                data: {
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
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
                    previous: "Sebelum",
                },
                search: "Pencarian:",
            },
            responsive: true,
            columnDefs: [{
                    targets: [0],
                    orderable: false,
                    responsivePriority: 1,
                },
                {
                    targets: [-1],
                    orderable: false,
                    responsivePriority: 2,
                },
            ],
        });
    });

    // Filter
    $(document).ready(function() {
        var process = window.location.href + '/ajax_list';

        $('#filter').click(function() {
            // e.preventDefault();
            var bulan = $('#filter-bulan').val();
            var tahun = $('#filter-tahun').val();
            var kategori_pelanggan = $('#filterKatPelanggan').val();

            if (bulan != '' || tahun != '' || kategori_pelanggan != '') {
                $('#tableIDX').DataTable().destroy();
                fill_datatable(bulan, tahun, kategori_pelanggan);
            } else {
                $('#tableIDX').DataTable().destroy();
                fill_datatable();
            }
        });

        function fill_datatable(bulan = '', tahun = '', kategori_pelanggan = '') {

            table = $('#tableIDX').DataTable({
                dom: 'Bfrtip', // Menambahkan elemen 'Buttons' pada DOM DataTables
                buttons: [{
                        text: '<i class="fa fa-file-excel-o"></i> EXPORT',
                        className: 'button-export',
                        action: function(e, dt, node, config) {
                            Swal.fire({
                                icon: "info",
                                title: "Export Data",
                                color: "#555",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                width: 400,
                                text: 'Export data untuk format excel',
                                timer: 5000,
                            }).then(() => {
                                redirectPost('<?php echo site_url('laporan/rekap_pelanggan/export') ?>', null, {
                                    bulan: bulan,
                                    tahun: tahun,
                                    kategori_pelanggan: kategori_pelanggan,
                                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                                });
                            });
                        },
                    },
                    {
                        text: '<i class="fa fa-file-pdf-o"></i> PDF',
                        className: 'button-pdf',
                        action: function(e, dt, node, config) {
                            Swal.fire({
                                icon: "info",
                                title: "Export Data",
                                color: "#555",
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                width: 400,
                                text: 'Export data untuk format pdf',
                                timer: 5000,
                            }).then(() => {
                                redirectPost('<?php echo site_url('laporan/rekap_pelanggan/pdf') ?>', 'blank_', {
                                    bulan: bulan,
                                    tahun: tahun,
                                    kategori_pelanggan: kategori_pelanggan,
                                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                                });
                            });
                        },
                    },
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: process,
                    type: "POST",
                    data: {
                        bulan: bulan,
                        tahun: tahun,
                        kategori_pelanggan: kategori_pelanggan,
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
                    info: "Lihat Halaman _PAGE_ Dari _PAGES_",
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
        }
    })
</script>