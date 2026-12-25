<style>
    .toggle-password {
        position: absolute;
        top: -2px;
        right: 10px;
        height: 34px;
        /* tinggi input default Bootstrap 3 */
        width: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        color: #888;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="panel-body">
            <form id="formIDX" role="form" action="" method="post">
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group <?php echo form_error('password') ? 'has-error' : null; ?>">
                            <?php echo form_label('Password Lama', 'password_lama'); ?>
                            <div class="input-group" style="width: 100%;">
                                <?php
                                $data = array(
                                    'class' => 'form-control',
                                    'name'  => 'password_lama',
                                    'id'    => 'password_lama',
                                    'type'  => 'password',
                                    'style' => 'padding-right:"40px"'
                                );
                                echo form_input($data);
                                ?>
                                <span class="toggle-password" type="button" data-target="#password_lama">
                                    <span class="glyphicon glyphicon-eye-open"></span>
                                </span>
                            </div>
                            <?php echo form_error('password_lama') ? form_error('password_lama', '<p class="help-block">', '</p>') : ''; ?>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group <?php echo form_error('password') ? 'has-error' : null; ?>">
                            <?php echo form_label('Password Baru', 'password'); ?>
                            <div class="input-group" style="width: 100%;">
                                <?php
                                $data = array(
                                    'class' => 'form-control',
                                    'name'  => 'password',
                                    'id'    => 'password',
                                    'type'  => 'password',
                                    'style' => 'padding-right="40px"'
                                );
                                echo form_input($data);
                                ?>
                                <span class="toggle-password" type="button" data-target="#password">
                                    <span class="glyphicon glyphicon-eye-open"></span>
                                </span>
                            </div>
                            <?php echo form_error('password') ? form_error('password', '<p class="help-block">', '</p>') : ''; ?>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group <?php echo form_error('password') ? 'has-error' : null; ?>">
                            <?php echo form_label('Konfirmasi Password Baru', 'repassword'); ?>
                            <div class="input-group" style="width: 100%;">
                                <?php
                                $data = array(
                                    'class' => 'form-control',
                                    'name'  => 'repassword',
                                    'id'    => 'repassword',
                                    'type'  => 'password',
                                    'style' => 'padding-right="40px"'
                                );
                                echo form_input($data);
                                ?>
                                <span class="toggle-password" type="button" data-target="#repassword">
                                    <span class="glyphicon glyphicon-eye-open"></span>
                                </span>
                            </div>
                            <?php echo form_error('repassword') ? form_error('repassword', '<p class="help-block">', '</p>') : ''; ?>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="box-footer text-right">
                            <button type="button" id="ganti_password" class="btn btn-sm btn-flat btn-success" onclick="ubah_password()"><i class="fa fa-save"></i> <span>Ganti Password</span></button>
                            <button type="reset" class="btn btn-sm btn-flat btn-warning"><i class="fa fa-refresh"></i> Reset</button>
                            <button type="button" class="btn btn-sm btn-flat btn-danger" data-dismiss="modal">Keluar</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Button Load
        $("#ganti_password").click(function() {
            var button = $(this);

            button.attr('disabled', 'disabled');
            button.find('span').text('Loading...');

            setTimeout(function() {
                button.removeAttr('disabled');
                button.find('span').text('Ganti Password');
            }, 3000);
        });

        function ubah_password() {
            tinyMCE.triggerSave();

            $.ajax({
                url: '<?php echo site_url('users/daftar/ajax_ganti_password') ?>',
                type: "POST",
                data: $("#formIDX").serialize(),
                dataType: "JSON",
                success: function(data) {
                    if (data.success == true) {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil",
                            color: "#555",
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            width: 400,
                            text: "Password berhasil diubah",
                            timer: 3000,
                        }).then(() => {
                            $(".form-group").removeClass("has-error").removeClass("has-success");
                            $(".text-danger").remove();
                            $('#modal-ganti-password').modal('hide');
                        });

                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal",
                            color: "#555",
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            width: 400,
                            text: "Password gagal diubah",
                            timer: 3000,
                        });
                        $.each(data.messages, function(key, value) {
                            var element = $("#" + key);
                            element
                                .closest("div.form-group")
                                .removeClass("has-error")
                                .addClass(value.length > 0 ? "has-error" : "has-success")
                                .find(".text-danger")
                                .remove();
                            element.after(value);
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ada kesalahan dalam proses penyimpanan/pembaharuan data.");
                },
            });
        }

        $(document).on('click', '.toggle-password', function() {
            var targetInput = $($(this).data('target')); // ambil selector dari data-target
            var icon = $(this).find('span');

            if (targetInput.attr('type') === 'password') {
                targetInput.attr('type', 'text');
                icon.removeClass('glyphicon-eye-open').addClass('glyphicon-eye-close');
            } else {
                targetInput.attr('type', 'password');
                icon.removeClass('glyphicon-eye-close').addClass('glyphicon-eye-open');
            }
        });
    </script>