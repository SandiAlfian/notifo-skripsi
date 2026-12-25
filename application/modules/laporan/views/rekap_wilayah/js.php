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
                            redirectPost('<?php echo site_url('laporan/rekap_wilayah/export') ?>', null, {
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
                            redirectPost('<?php echo site_url('laporan/rekap_wilayah/pdf') ?>', 'blank_', {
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
            var provinsi = $('#filter-provinsi').val();
            var kab_kota = $('#filter-kab-kota').val();
            var kecamatan = $('#filter-kecamatan').val();

            if (provinsi != '' || kab_kota != '' || kecamatan != '') {
                $('#tableIDX').DataTable().destroy();
                fill_datatable(provinsi, kab_kota, kecamatan);
            } else {
                $('#tableIDX').DataTable().destroy();
                fill_datatable();
            }
        });

        function fill_datatable(provinsi = '', kab_kota = '', kecamatan = '') {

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
                                redirectPost('<?php echo site_url('laporan/rekap_wilayah/export') ?>', null, {
                                    provinsi: provinsi,
                                    kab_kota: kab_kota,
                                    kecamatan: kecamatan,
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
                                redirectPost('<?php echo site_url('laporan/rekap_wilayah/pdf') ?>', 'blank_', {
                                    provinsi: provinsi,
                                    kab_kota: kab_kota,
                                    kecamatan: kecamatan,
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
                        provinsi: provinsi,
                        kab_kota: kab_kota,
                        kecamatan: kecamatan,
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

<script>
    $('#filter-provinsi').change(function() {
        var selectedOption = $(this).find(':selected');
        var provinsi_id = selectedOption.attr('data-id');

        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('laporan/rekap_wilayah/kab_kota') ?>",
            data: {
                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>',
                provinsi_id: provinsi_id,
            },
            success: function(data) {
                console.log(data.length);

                var html = '';
                var i;

                html += '<option value="">Kabupaten/Kota</option>';
                for (i = 0; i < data.length; i++) {
                    if (data[i].id == 0) {
                        html += '<option value="">Kabupaten/Kota</option>';
                    } else {
                        html += '<option data-id="' + data[i].id + '" value="' + data[i].nama + '">' + data[i].nama + '</option>';
                    }
                }

                $('#filter-kab-kota').html(html).trigger('change');
            }
        });
    })

    $('#filter-kab-kota').change(function() {
        var selectedOption = $(this).find(':selected');
        var kab_kota_id = selectedOption.attr('data-id');

        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('laporan/rekap_wilayah/kecamatan') ?>",
            data: {
                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>',
                kab_kota_id: kab_kota_id,
            },
            success: function(data) {
                console.log(data);

                var html = '';
                var i;

                html += '<option value="">Kecamatan</option>';
                for (i = 0; i < data.length; i++) {
                    if (data[i].id == 0) {
                        html += '<option value="">Kecamatan</option>';
                    } else {
                        html += '<option data-id="' + data[i].id + '" value="' + data[i].nama + '">' + data[i].nama + '</option>';
                    }
                }

                $('#filter-kecamatan').html(html).trigger('change');

            }
        });
    })
</script>