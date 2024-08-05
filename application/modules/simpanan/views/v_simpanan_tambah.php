<div class="row">
    <div class="col-lg-12">
        <form id="form" action="<?= base_url('anggota/tambah_aksi') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-featured card-featured-primary">
                <header class="card-header">
                    <h2 class="card-title"><?= $title ?></h2>
                </header>
                <div class="card-body">
                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2">Pilih Anggota <span class="required">*</span></label>
                        <div class="col-lg-5">
                            <select data-plugin-selectTwo class="form-control populate">
                                <option value="AK">ID111 - Toni</option>
                                <option value="HI">ID222 - Tina</option>
                                <option value="CT">ID333 - Tini</option>
                                <option value="DE">ID444 - Tino</option>
                                <option value="FL">ID555 - Tana</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2">Jenis Simpanan <span class="required">*</span></label>
                        <div class="col-lg-5">
                            <select class="form-control mb-3">
                                <option value="AK">Simpanan Pokok</option>
                                <option value="HI">Simpanan Wajib</option>
                                <option value="HI">Simpanan Sukarela</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Nilai Simpanan <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="number" min="0" name="nama_anggota" class="form-control" required>
                        </div>
                    </div>
                </div>
                <footer class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-default">Reset</button>
                </footer>
            </section>
        </form>
    </div>
</div>