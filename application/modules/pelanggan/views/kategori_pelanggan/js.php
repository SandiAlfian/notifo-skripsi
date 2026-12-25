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

    // Save Kategori Pelanggan
    function save_kategori_pelanggan() {
        var location = window.location.href;
        var process = location.substring(location.lastIndexOf("/") + 1);

        if (process == "created") {
            var current = window.location.toString();
            var url = current.replace(/created/, "ajax_save");
        } else {
            var current = window.location.toString();
            var url = current.replace(/updated/, "ajax_update");
        }

        tinyMCE.triggerSave();

        $.ajax({
            url: url,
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
                    });
                    <?php if ($record->id == '') : ?>
                        $('#segmen_id').val(null).trigger('change');
                        $('#kategori_unit_id').val(null).trigger('change');
                        $('#jabatan_id').val(null).trigger('change');
                    <?php endif; ?>

                    $(".form-group").removeClass("has-error").removeClass("has-success");
                    $(".text-danger").remove();
                    $("#formID")[0].reset();

                    // tutup pesan
                    $(".alert-success")
                        .delay(250)
                        .show(10, function() {
                            $(this)
                                .delay(1000)
                                .hide(10, function() {
                                    $(this).remove();
                                });
                        });
                    reload_table();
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