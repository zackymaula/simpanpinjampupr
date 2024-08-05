<div class="row">
    <div class="col-lg-12">
        <form id="form" action="<?= base_url('angsuran/tambah_aksi') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">Detail Pinjaman</h2>
                </header>
                <div class="card-body">
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Kode Pinjaman</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="PNJM1234">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">ID Anggota</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="ID1234">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Nama Anggota</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Anonim">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Tanggal Pinjaman</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="01/01/2024">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Jenis Pinjaman</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Bulanan">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Nilai Pinjaman (Rp)</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="1000000">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Jasa Pinjaman per Bulan (%)</label>
                        <div class="col-sm-6">
                            <input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="1,5 %">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Jangka Waktu Pinjaman (bulan)</label>
                        <div class="col-sm-6">
                            <input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="8">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Periode Angsuran</label>
                        <div class="col-sm-3">
                            <input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="01/01/2024">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="30/12/2024">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Sistem Pembayaran Angsuran</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Gaji">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Angsuran Jasa (Rp)</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="15000">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Angsuran Pokok (Rp)</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="125000">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Nilai Angsuran per Bulan (Rp)</label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="140000">
                        </div>
                    </div>
                </div>
                <footer class="card-footer text-end">
                </footer>
            </section>
        </form>
    </div>

    <div class="col-lg-12">
        <section class="card card-primary">
            <header class="card-header">
                <div class="card-actions">
                </div>

                <h2 class="card-title">Detail Angsuran</h2>
            </header>
            <div class="card-body">
                <table class="table table-responsive-md table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Angsuran ke-</th>
                            <th>Tanggal Angsuran</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>01/01/2024</td>
                            <td><button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-success" disabled><i class="fas fa-check"></i> Sudah Bayar</button></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>01/02/2024</td>
                            <td><button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-success" disabled><i class="fas fa-check"></i> Sudah Bayar</button></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>01/03/2024</td>
                            <td><button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-success" disabled><i class="fas fa-check"></i> Sudah Bayar</button></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>
                                <div class="col-lg-4">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                        <input type="text" name="tgl_angsuran" data-plugin-datepicker class="form-control" required placeholder="00/00/0000">
                                    </div>
                                </div>
                            </td>
                            <td><a href="<?= base_url('angsuran/detail') ?>" class="btn btn-primary btn-sm"> Bayar Sekarang</a></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <footer class="card-footer text-end">
            </footer>
        </section>
    </div>

    <div class="col-lg-12">
        <section class="card">
            <div class="card-body">
                <table class="table table-responsive-md table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Angsuran Pokok</th>
                            <th>Angsuran Jasa</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><b>Nilai Angsuran per bulan</b></td>
                            <td>125000</td>
                            <td>15000</td>
                            <td>140000</td>
                        </tr>
                        <tr>
                            <td><b>Jumlah Angsuran</b></td>
                            <td>375000</td>
                            <td>15000</td>
                            <td>390000</td>
                        </tr>
                        <tr>
                            <td><b>Sisa Angsuran</b></td>
                            <td>625000</td>
                            <td>15000</td>
                            <td>640000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <footer class="card-footer text-end">
            </footer>
        </section>
    </div>

</div>