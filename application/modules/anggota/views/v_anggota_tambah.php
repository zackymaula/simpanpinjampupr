<div class="row">
    <div class="col-lg-12">
        <form id="form" action="<?= base_url('anggota/tambah_aksi') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-featured card-featured-primary">
                <header class="card-header">
                    <h2 class="card-title"><?= $title ?></h2>
                </header>
                <div class="card-body">
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Nama Anggota <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="text" name="nama_anggota" class="form-control" required autofocus>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Alamat</label>
                        <div class="col-sm-5">
                            <input type="text" name="alamat_anggota" class="form-control">
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Nomor HP / WhatsApp <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="number" min="0" name="no_hp_anggota" class="form-control" required>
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