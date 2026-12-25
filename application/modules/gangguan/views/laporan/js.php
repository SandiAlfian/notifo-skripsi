<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    // MODAL LAPORAN GANGGUAN
    // Buat Laporan
    $(document).on('click', '#getAddLaporan', function(e) {
        e.preventDefault();

        $('#laporan-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('gangguan/laporan/form_buat_laporan'); ?>',
                type: 'POST',
                data: {
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                //console.log(data);
                $('#laporan-content').html(''); // blank before load.
                $('#laporan-content').html(data); // load here
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#laporan-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });
    });

    // Ubah Laporan
    $(document).on('click', '#getEditLaporan', function(e) {
        e.preventDefault();

        var id = $(this).data('id');
        

        $('#laporan-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('gangguan/laporan/form_ubah_laporan'); ?>',
                type: 'POST',
                data: {
                    id: id,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                //console.log(data);
                $('#laporan-content').html(''); // blank before load.
                $('#laporan-content').html(data); // load here
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#laporan-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });
    });
    
    // Update Progress
    $(document).on('click', '#getProgress', function(e) {
        e.preventDefault();

        var id = $(this).data('id');
        

        $('#progress-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('gangguan/laporan/form_progress'); ?>',
                type: 'POST',
                data: {
                    id: id,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                //console.log(data);
                $('#progress-content').html(''); // blank before load.
                $('#progress-content').html(data); // load here
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#progress-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });
    });

    
</script>