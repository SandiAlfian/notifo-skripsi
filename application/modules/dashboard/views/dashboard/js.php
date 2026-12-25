<script>
    $(document).ready(function() {

        var gangguan_id = $('#gangguan_id').text();

        function dataBeban() {
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('dashboard/dashboard/data_beban') ?>",
                data: {
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                success: function(data) {
                    $('#beban_jumlah').text(data.jumlah);
                    $('#beban_padam').text(data.padam);
                    $('#beban_nyala').text(data.nyala);
                    $('#beban_nyala_persen').text(data.persen_nyala);
                    if (data.persen_nyala == '0%') {
                        $('#beban-data-persen').removeClass('bg-primary')
                        $('#beban-data-persen').removeClass('bg-warning')
                        $('#beban-data-persen').addClass('bg-danger')
                    } else if (data.persen_nyala == '100%') {
                        $('#beban-data-persen').removeClass('bg-danger')
                        $('#beban-data-persen').removeClass('bg-warning')
                        $('#beban-data-persen').addClass('bg-primary')
                    } else {
                        $('#beban-data-persen').removeClass('bg-danger')
                        $('#beban-data-persen').removeClass('bg-primary')
                        $('#beban-data-persen').addClass('bg-warning')
                    }
                }
            });
        }

        function dataPenyulang() {
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('dashboard/dashboard/data_penyulang') ?>",
                data: {
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                success: function(data) {
                    $('#penyulang_jumlah').text(data.jumlah);
                    $('#penyulang_padam').text(data.padam);
                    $('#penyulang_nyala').text(data.nyala);
                    $('#penyulang_nyala_persen').text(data.persen_nyala);
                    if (data.persen_nyala == '0%') {
                        $('#penyulang-data-persen').removeClass('bg-primary')
                        $('#penyulang-data-persen').removeClass('bg-warning')
                        $('#penyulang-data-persen').addClass('bg-danger')
                    } else if (data.persen_nyala == '100%') {
                        $('#penyulang-data-persen').removeClass('bg-danger')
                        $('#penyulang-data-persen').removeClass('bg-warning')
                        $('#penyulang-data-persen').addClass('bg-primary')
                    } else {
                        $('#penyulang-data-persen').removeClass('bg-danger')
                        $('#penyulang-data-persen').removeClass('bg-primary')
                        $('#penyulang-data-persen').addClass('bg-warning')
                    }
                }
            });
        }

        function dataPelanggan() {
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "<?php echo site_url('dashboard/dashboard/data_pelanggan') ?>",
                data: {
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                success: function(data) {
                    $('#pelanggan_jumlah').text(data.jumlah);
                    $('#pelanggan_padam').text(data.padam);
                    $('#pelanggan_nyala').text(data.nyala);
                    $('#pelanggan_nyala_persen').text(data.persen_nyala);
                    if (data.persen_nyala == '0%') {
                        $('#pelanggan-data-persen').removeClass('bg-primary')
                        $('#pelanggan-data-persen').removeClass('bg-warning')
                        $('#pelanggan-data-persen').addClass('bg-danger')
                    } else if (data.persen_nyala == '100%') {
                        $('#pelanggan-data-persen').removeClass('bg-danger')
                        $('#pelanggan-data-persen').removeClass('bg-warning')
                        $('#pelanggan-data-persen').addClass('bg-primary')
                    } else {
                        $('#pelanggan-data-persen').removeClass('bg-danger')
                        $('#pelanggan-data-persen').removeClass('bg-primary')
                        $('#pelanggan-data-persen').addClass('bg-warning')
                    }
                }
            });
        }

        function loadData() {
            dataBeban();
            dataPenyulang();
            dataPelanggan();
        }

        loadData();

        // Auto-refresh setiap 1 detik (1000 ms)
        setInterval(loadData, 1000);

    });
</script>
