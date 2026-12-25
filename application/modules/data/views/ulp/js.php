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

    // MODAL DAFTAR AKSES USER
    $(document).on('click', '#getCreateUser', function(e) {
        e.preventDefault();
        var id = $(this).data('id');

        $('#daftar-content').html(''); // leave this div blank
        $('#modal-loader').show(); // load ajax loader on button click

        $.ajax({
                url: '<?php echo site_url('data/ulp/form_create_user'); ?>',
                type: 'POST',
                data: {
                    'id': id,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'html'
            })
            .done(function(data) {
                //console.log(data);
                $('#daftar-content').html(''); // blank before load.
                $('#daftar-content').html(data); // load here
                $('#modal-loader').hide(); // hide loader  
            })
            .fail(function() {
                $('#daftar-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                $('#modal-loader').hide();
            });
    });
</script>