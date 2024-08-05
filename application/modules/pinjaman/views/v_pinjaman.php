<div class="row">
	<div class="col-lg-12">

		<?= $this->session->flashdata('pesan');
		?>

		<section class="card card-featured card-featured-primary">
			<header class="card-header">
				<h2 class="card-title"><?= $title ?></h2>
				<br>
				<a href="<?= base_url('pinjaman/tambah') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah <?= $title ?></a>
			</header>
			<div class="card-body">

				<table class="table table-bordered table-striped mb-0" id="datatable-default">

					<thead>
						<tr>
							<th>No</th>
							<th>Kode Pinjaman</th>
							<th>ID Anggota</th>
							<th>Nama</th>
							<th>Tanggal Pinjaman</th>
							<th>Nilai Pinjaman</th>
							<th>Jangka Waktu Pinjaman (bulan)</th>
							<th>Nilai Angsuran per Bulan</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 1;
						//foreach ($anggota as $key) : 
						?>
						<tr>
							<td><?= "" //$no++ 
								?></td>
							<td><?= "" //$key->nama_siswa 
								?></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td>
								<button href="#DETAIL" class="mb-1 mt-1 me-1 modal-basic btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class=" fas fa-eye"></i></button>
								<button href="#EDIT<?= '' //$key->id_siswa 
													?>" class="mb-1 mt-1 me-1 modal-basic btn btn-warning btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="fas fa-edit"></i></button>
								<button href="#DELETE<?= '' //$key->id_siswa 
														?>" class="mb-1 mt-1 me-1 modal-basic btn btn-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus"><i class="fas fa-trash"></i></button>
							</td>
						</tr>
						<?php //endforeach 
						?>
					</tbody>
				</table>
			</div>
		</section>
	</div>
</div>

<!-- DETAIL DATA -->

<?php //foreach ($siswa as $key) : 
?>
<div id="DETAIL" class="modal-block modal-header-color modal-block-primary mfp-hide">
	<form class="form-horizontal">
		<section class="card">
			<header class="card-header">
				<h2 class="card-title">Detail Data</h2>
			</header>
			<div class="card-body">
				<div class="modal-wrapper">
					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Kode Pinjaman</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="PNJM1234">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">ID Anggota</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="ID1234">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Nama Anggota</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Anonim">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Tanggal Pinjaman</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="01/01/2024">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Jenis Pinjaman</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Bulanan">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Nilai Pinjaman (Rp)</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="1000000">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Jasa Pinjaman per Bulan (%)</label>
						<div class="col-sm-9">
							<input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="1,5 %">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Jangka Waktu Pinjaman (bulan)</label>
						<div class="col-sm-9">
							<input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="8">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Periode Angsuran</label>
						<div class="col-sm-4">
							<input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="01/01/2024">
						</div>
						<div class="col-sm-5">
							<input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="30/12/2024">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Sistem Pembayaran Angsuran</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Gaji">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Angsuran Pokok (Rp)</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="125000">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Angsuran Jasa (Rp)</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="15000">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Nilai Angsuran per Bulan (Rp)</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="140000">
						</div>
					</div>

				</div>
			</div>
			<footer class="card-footer">
				<div class="row">
					<div class="col-md-12 text-end">
						<button type="reset" class="btn btn-default modal-dismiss">Tutup</button>
					</div>
				</div>
			</footer>
		</section>
	</form>
</div>
<?php //endforeach 
?>


<!-- EDIT DATA -->

<?php //foreach ($siswa as $key) : 
?>
<div id="EDIT" class="modal-block modal-header-color modal-block-warning mfp-hide">
	<form class="form-horizontal">
		<section class="card">
			<header class="card-header">
				<h2 class="card-title">Edit Data</h2>
			</header>
			<div class="card-body">
				<div class="modal-wrapper">
					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Kode Pinjaman</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="PNJM1234">
						</div>
					</div>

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
                        <label class="col-sm-3 control-label text-sm-end pt-2">Tanggal Pinjaman <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="text" name="tgl_pinjaman" data-plugin-datepicker class="form-control" required placeholder="00/00/0000" value="01/01/2024">
                        </div>
                    </div>
					<div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Nilai Pinjaman (Rp) <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="number" min="0" name="nilai_pinjaman" class="form-control" required placeholder="Contoh : 1000000" value="1000000">
                        </div>
                    </div>
					<div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2">Jangka Waktu Pinjaman (bulan) <span class="required">*</span></label>
                        <div class="col-sm-5">
                            <input type="number" min="0" name="jangka_waktu_pinjaman" class="form-control" required placeholder="Contoh : 12" value="8">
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
			</div>
			<footer class="card-footer">
				<div class="row">
					<div class="col-md-12 text-end">
						<button type="submit" class="btn btn-warning">Edit & Simpan</button>
						<button type="reset" class="btn btn-default modal-dismiss">Tutup</button>
					</div>
				</div>
			</footer>
		</section>
	</form>
</div>
<?php //endforeach 
?>


<!-- DELETE DATA -->

<?php //foreach ($siswa as $key) : 
?>
<div id="DELETE" class="modal-block modal-header-color modal-block-danger mfp-hide">
	<form class="form-horizontal">
		<section class="card">
			<header class="card-header">
				<h2 class="card-title">Hapus Data</h2>
			</header>
			<div class="card-body">
				<div class="modal-wrapper">
					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Kode Pinjaman</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="PNJM1234">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">ID Anggota</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="ID1234">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Nama Anggota</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Anonim">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Tanggal Pinjaman</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="01/01/2024">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Jenis Pinjaman</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Bulanan">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Nilai Pinjaman (Rp)</label>
						<div class="col-sm-9">
							<input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="1000000">
						</div>
					</div>

					<div class="form-group row pb-3">
						<label class="col-sm-3 control-label text-sm-end pt-2">Jangka Waktu Pinjaman (bulan)</label>
						<div class="col-sm-9">
							<input type="text" name="jasa_pinjaman" class="form-control" readonly="readonly" value="8">
						</div>
					</div>

				</div>
			</div>
			<footer class="card-footer">
				<div class="row">
					<div class="col-md-12 text-end">
						<button type="submit" class="btn btn-danger">Hapus</button>
						<button type="reset" class="btn btn-default modal-dismiss">Tutup</button>
					</div>
				</div>
			</footer>
		</section>
	</form>
</div>
<?php //endforeach 
?>