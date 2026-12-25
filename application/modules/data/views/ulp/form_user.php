<form id="formID" role="form" action="" method="post">
    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="id" value="<?= $record->id ?>" />
    <div class="row">
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('fullname') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Nama Lengkap <i class="text-danger">*</i>', 'fullname');
                $data = array('class' => 'form-control', 'name' => 'fullname', 'readonly' => true, 'id' => 'fullname', 'type' => 'text', 'value' => set_value('fullname', 'ULP - ' . $record->ulp ));
                echo form_input($data);
                echo form_error('fullname') ? form_error('fullname', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('username') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Username <i class="text-danger">*</i>', 'username');
                $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'username', 'id' => 'username', 'type' => 'text', 'value' => set_value('username',  $record->kode));
                echo form_input($data);
                echo form_error('username') ? form_error('username', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('telpon') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Telpon', 'telpon');
                $data = array('class' => 'form-control', 'name' => 'telpon', 'id' => 'telpon', 'type' => 'text');
                echo form_input($data);
                echo form_error('telpon') ? form_error('telpon', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group <?php echo form_error('active') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Status <i class="text-danger">*</i>', 'active');
                $status = array('0' => 'Tidak Aktif', '1' => 'Aktif');
                echo form_dropdown('active', $status, '1', "class='form-control select2' name='active' id='active'");
                echo form_error('active') ? form_error('active', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
    </div>
    <div class="box-footer">
        <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save_users()"><i class="fa fa-save"></i> <span>Simpan</span></button>
        <button type="reset" class="btn btn-sm btn-flat btn-warning"><i class="fa fa-refresh"></i> Reset</button>
        <button type="button" class="btn btn-sm btn-flat btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Keluar</button>
    </div>
</form>

<script>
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

    $(".select2").select2({
        width: '100%',
        theme: 'bootstrap',
    });

    // Simpan
    function save_users() {
        tinyMCE.triggerSave();

        $.ajax({
            url: '<?php echo site_url('data/ulp/create_user') ?>',
            type: "POST",
            data: $("#formID").serialize(),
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
                        text: "Data berhasil disimpan",
                        timer: 3000,
                    }).then(() => {
                        $(".form-group").removeClass("has-error").removeClass("has-success");
                        $(".text-danger").remove();
                        $('#modal-create-user').modal('hide');
                        reload_table();
                    });

                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Gagal",
                        color: "#555",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        width: 400,
                        text: "Data gagal disimpan",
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
</script>