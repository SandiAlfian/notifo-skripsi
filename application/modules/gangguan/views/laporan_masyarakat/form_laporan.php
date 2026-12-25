<form id="formID" role="form" action="" method="post">
    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="pelapor_id" value="<?= $id ?>" />
    <div class="row">
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('tanggal') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Tanggal Gangguan', 'tanggal');
                $data = array('class' => 'form-control', 'readonly' => true, 'name' => 'tanggal', 'id' => 'tanggal', 'type' => 'text', 'value' => set_value('tanggal', date('d-m-Y')));
                echo form_input($data);
                echo form_error('tanggal') ? form_error('tanggal', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('buka') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Waktu Gangguan', 'buka');
                $data = array('class' => 'form-control', 'placeholder' => 'HH:MM', 'name' => 'buka', 'id' => 'buka', 'type' => 'time');
                echo form_input($data);
                echo form_error('buka') ? form_error('buka', '<p class="help-block">', '</p>') : '';
                ?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group <?php echo form_error('gangguan') ? 'has-error' : null; ?>">
                <?php
                echo form_label('Penyebab Gangguan', 'gangguan');
                $data = array('class' => 'form-control', 'name' => 'gangguan', 'id' => 'gangguan', 'type' => 'text');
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
                                    <input required type="checkbox" name="penyulang[]" <?= $disabled ?> value="<?= $row->id ?>" class="item-checkbox" onclick="updateCheckAllPenyulang()">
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
        <button type="button" id="simpan" class="btn btn-sm btn-flat btn-success" onclick="save_laporan()"><i class="fa fa-save"></i> <span>Buat Laporan Gangguan</span></button>
        <button type="button" onclick="batalkan_validasi(<?= $id ?>)" class="btn btn-sm btn-flat btn-danger"><i class="fa fa-close"></i> Batalkan Validasi Laporan</button>
    </div>
</form>

<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    $('#buka').flatpickr({
        enableTime: true,
        noCalendar: true,
        allowInput: true,
        dateFormat: "H:i",
        time_24hr: true,
    });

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

    // FORM CHECKED
    // Fungsi untuk check/uncheck semua checkbox
    function toggleCheckboxes(source) {
        const checkboxes = document.querySelectorAll('.item-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = source.checked;
        });
    }

    // Fungsi untuk update "Check All" jika ada perubahan individual
    function updateCheckAllPenyulang() {
        const checkboxes = document.querySelectorAll('.item-checkbox');
        const checkAll = document.getElementById('check-all-pegawai');
        checkAll.checked = [...checkboxes].every(cb => cb.checked);
    }

    // Simpan
    function save_laporan() {
        tinyMCE.triggerSave();

        // Cek apakah ada penyulang yang dicentang
        const checkedPenyulang = document.querySelectorAll('input[name="penyulang[]"]:checked');
        if (checkedPenyulang.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "Peringatan",
                text: "Minimal satu penyulang harus dipilih!",
                confirmButtonColor: "#3085d6",
                confirmButtonText: "OK",
                width: 400,
            });
            return; // hentikan proses
        }

        $.ajax({
            url: '<?php echo site_url('gangguan/laporan_masyarakat/ajax_save') ?>',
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
                        window.isModalLaporanSubmitted = false;
                        window.isModalOpen = false;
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