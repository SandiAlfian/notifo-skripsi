<form id="formID" role="form" action="" method="post">
    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="id" id="id" value="<?= $record->id ?>" />
    <div class="row">
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('tanggal') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tanggal Gangguan', 'tanggal');
                $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'tanggal', 'id' => 'tanggal', 'type' => 'text', 'value' => set_value('tanggal', tgl_indo($record->tanggal)));
                echo form_input($data);
                echo form_error('tanggal') ? form_error('tanggal', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('buka') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Waktu Gangguan', 'buka');
                $data = array('class' => 'form-control', 'name' => 'buka', 'id' => 'buka', 'type' => 'time', 'value' => set_value('buka', time_only($record->buka)));
                echo form_input($data);
                echo form_error('buka') ? form_error('buka', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('gangguan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Penyebab Gangguan', 'gangguan');
                $data = array('class' => 'form-control', 'name' => 'gangguan', 'id' => 'gangguan', 'type' => 'text', 'value' => set_value('buka', $record->gangguan));
                echo form_input($data);
                echo form_error('gangguan') ? form_error('gangguan', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('kategori_gangguan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Kategori Gangguan', 'kategori_gangguan_id');
                $selected = set_value('kategori_gangguan_id', $record->kategori_gangguan_id);
                echo form_dropdown('kategori_gangguan_id', $kategori_gangguan, $selected, "class='form-control select2' name='kategori_gangguan_id' id='kategori_gangguan_id'");
                echo form_error('kategori_gangguan_id') ? form_error('kategori_gangguan_id', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
        <div class="col-md-12">
            <?php if ($penyulang) : ?>
                <div class="col-md-12">
                    <label>
                        <input type="checkbox" id="check-all-penyulang" onclick="toggleCheckboxes(this)">
                        Pilih Semua - Penyulang yang terdampak gangguan
                    </label>
                    <br><br>
                </div>

                <div class="col-md-12">
                    <div class="row">
                        <?php foreach ($penyulang as $index => $row): ?>
                            <?php $disabled = in_array($row->id, $penyulang_terdampak) ? 'disabled' : ''; ?>
                            <?php $nama_penyulang = in_array($row->id, $penyulang_terdampak) ? '<s class="text-danger">' . $row->penyulang . '</s>' : $row->penyulang; ?>
                            <div class="col-md-2">
                                <label>
                                    <input required type="checkbox" name="penyulang[]" <?= $disabled ?> value="<?= $row->id ?>" class="item-checkbox" onclick="updateCheckAllPenyulang()" <?= (!empty($penyulang_data) && in_array($row->id, $penyulang_data)) ? 'checked' : '' ?>>
                                    <?= $nama_penyulang ?>
                                </label>
                            </div>
                            <?php if (($index + 1) % 6 == 0): ?>
                    </div>
                    <div class="row">
                    <?php endif; ?>
                <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <h4><i>Tidak ada data</i></h4>
            <?php endif; ?>
        </div>
    </div>
    <hr>
    <div class="box-footer">
        <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="update_laporan()"><i class="fa fa-save"></i> <span>Update Laporan Gangguan</span></button>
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
            button.find('span').text('Buat Laporan Gangguan');
        }, 3000);
    });

    $(".select2").select2({
        width: '100%',
        theme: 'bootstrap',
    });


    // Simpan
    function update_laporan() {
        $.ajax({
            url: '<?php echo site_url('gangguan/laporan/ajax_update/') ?>',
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
                        $('#modal-laporan').modal('hide');
                        location.reload();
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