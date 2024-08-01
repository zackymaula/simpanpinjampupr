<div class="row">
    <div class="col-lg-12">
        <form id="form" action="<?= base_url('pinjaman/tambah_aksi') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Tambah Pinjaman</h2>
                </header>
                <div class="card-body">
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Tanggal Pinjaman <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="text" name="tgl_pinjaman" class="form-control" required autofocus>
                        </div>
                    </div>
                    <!-- <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Pilih Data Anggota <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="text" name="data_anggota" class="form-control" required>
                        </div>
                    </div> -->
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
                        <label class="col-lg-3 control-label text-lg-end pt-2">Jenis Pinjaman <span class="required">*</span></label>
                        <div class="col-lg-5">
                            <select class="form-control mb-3">
                                <option value="AK">Bulanan</option>
                                <option value="HI">Sebrakan</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Nilai Pinjaman (Rp) <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="text" name="nilai_pinjaman" class="form-control" required placeholder="Contoh : 1000000">
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Jasa Pinjaman per Bulan (%)</label>
                        <div class="col-sm-5">
                            <input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="1,5 %">
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Jangka Waktu Pinjaman (bulan) <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="text" name="jangka_waktu_pinjaman" class="form-control" required placeholder="Contoh : 12">
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2">Sistem Pembayaran Angsuran <span class="required">*</span></label>
                        <div class="col-lg-5">
                            <select class="form-control mb-3">
                                <option value="AK">Gaji</option>
                                <option value="HI">TPP</option>
                                <option value="HI">Sendiri</option>
                            </select>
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