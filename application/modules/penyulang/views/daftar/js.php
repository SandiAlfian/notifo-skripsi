<script>
    // Button Load
    $("#simpan").click(function() {
        var button = $(this);

        button.attr('disabled', 'disabled');
        button.find('span').text('Loading...');

        setTimeout(function() {
            button.removeAttr('disabled');
            button.find('span').text('Simpan');
        }, 3000);
    });

    $("#simpan-keluar").click(function() {
        var button = $(this);

        button.attr('disabled', 'disabled');
        button.find('span').text('Loading...');

        setTimeout(function() {
            button.removeAttr('disabled');
            button.find('span').text('Simpan & Keluar');
        }, 3000);
    });

    var key = $("#key").text();
    $('#up3').change(function() {
        var up3 = $('#up3').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('penyulang/daftar/ulp') ?>",
            data: {
                up3: up3,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {
                $('#ulp').html(data).trigger('change');
            }
        });
    })

    var ulp_id = $("#ulp_id").val();
    $('#up3').ready(function() {
        var up3 = $('#up3').val();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: "<?php echo site_url('penyulang/daftar/ulp_update') ?>",
            data: {
                up3: up3,
                ulp_id: ulp_id,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(data) {
                $('#ulp').html(data);
            }
        });
    })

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
                            redirectPost('<?php echo site_url('penyulang/daftar/export') ?>', null, {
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
                            redirectPost('<?php echo site_url('penyulang/daftar/pdf') ?>', 'blank_', {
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

            var up3 = $('#filterUp3').val();
            var ulp = $('#filterUlp').val();
            if (up3 != '' || ulp != '') {
                $('#tableIDX').DataTable().destroy();
                fill_datatable(up3, ulp);
            } else {
                $('#tableIDX').DataTable().destroy();
                fill_datatable();
            }
        });

        function fill_datatable(up3 = '', ulp = '') {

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
                                redirectPost('<?php echo site_url('penyulang/daftar/export') ?>', null, {
                                    up3: up3,
                                    ulp: ulp,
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
                                redirectPost('<?php echo site_url('penyulang/daftar/pdf') ?>', 'blank_', {
                                    up3: up3,
                                    ulp: ulp,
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
                        up3: up3,
                        ulp: ulp,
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