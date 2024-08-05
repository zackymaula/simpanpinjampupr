<div class="row">
	<div class="col-lg-12">

		<?= $this->session->flashdata('pesan');
		?>

		<section class="card card-featured card-featured-primary">
			<header class="card-header">
				<h2 class="card-title"><?= $title ?></h2>
				<br>
				<a href="<?= base_url('anggota/tambah') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah <?= $title ?></a>
			</header>
			<div class="card-body">

				<table class="table table-bordered table-striped mb-0" id="datatable-default">

					<thead>
						<tr>
							<th>No</th>
							<th>ID Anggota</th>
							<th>Nama</th>
							<th>Alamat</th>
							<th>No WA</th>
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
							<td><?= "" //$key->kelas_siswa 
								?></td>
							<td><?= "" //$key->alamat_siswa 
								?></td>
							<td><?= "" //$key->nomor_telepon 
								?></td>
							<td>
								<button href="#DETAIL<?= '' //$key->id_siswa 
														?>" class="mb-1 mt-1 me-1 modal-basic btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class=" fas fa-eye"></i></button>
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

<?php //foreach ($siswa as $key) : ?>
	<div id="DETAIL" class="modal-block modal-header-color modal-block-primary mfp-hide">
		<form class="form-horizontal">
			<section class="card">
				<header class="card-header">
					<h2 class="card-title">Detail Data</h2>
				</header>
				<div class="card-body">
					<div class="modal-wrapper">
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">ID Anggota</label>
							<div class="col-sm-9">
								<input type="text" name="nama_anggota" class="form-control" readonly="readonly" value="ID1234">
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Nama Anggota</label>
							<div class="col-sm-9">
								<input type="text" name="nama_anggota" class="form-control" readonly="readonly" value="Anonim">
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Alamat</label>
							<div class="col-sm-9">
								<input type="text" name="alamat_anggota" class="form-control" readonly="readonly" value="Kediri">
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Nomor HP / WhatsApp</label>
							<div class="col-sm-9">
								<input type="number" min="0" name="no_hp_anggota" class="form-control" readonly="readonly" value="082212341234">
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
<?php //endforeach ?>


<!-- EDIT DATA -->

<?php //foreach ($siswa as $key) : ?>
	<div id="EDIT" class="modal-block modal-header-color modal-block-warning mfp-hide">
		<form class="form-horizontal">
			<section class="card">
				<header class="card-header">
					<h2 class="card-title">Edit Data</h2>
				</header>
				<div class="card-body">
					<div class="modal-wrapper">
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">ID Anggota</label>
							<div class="col-sm-9">
								<input type="text" name="nama_anggota" class="form-control" readonly="readonly" value="ID1234">
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Nama Anggota <span class="required">*</span></label>
							<div class="col-sm-9">
								<input type="text" name="nama_anggota" class="form-control" value="Anonim" required>
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Alamat</label>
							<div class="col-sm-9">
								<input type="text" name="alamat_anggota" class="form-control" value="Kediri">
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Nomor HP / WhatsApp <span class="required">*</span></label>
							<div class="col-sm-9">
								<input type="number" min="0" name="no_hp_anggota" class="form-control" value="082212341234" required>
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
<?php //endforeach ?>


<!-- DELETE DATA -->

<?php //foreach ($siswa as $key) : ?>
	<div id="DELETE" class="modal-block modal-header-color modal-block-danger mfp-hide">
		<form class="form-horizontal">
			<section class="card">
				<header class="card-header">
					<h2 class="card-title">Hapus Data</h2>
				</header>
				<div class="card-body">
					<div class="modal-wrapper">
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">ID Anggota</label>
							<div class="col-sm-9">
								<input type="text" name="nama_anggota" class="form-control" readonly="readonly" value="ID1234">
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Nama Anggota</label>
							<div class="col-sm-9">
								<input type="text" name="nama_anggota" class="form-control" readonly="readonly" value="Anonim">
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Alamat</label>
							<div class="col-sm-9">
								<input type="text" name="alamat_anggota" class="form-control" readonly="readonly" value="Kediri">
							</div>
						</div>
						<div class="form-group row pb-3">
							<label class="col-sm-3 control-label text-sm-end pt-2">Nomor HP / WhatsApp</label>
							<div class="col-sm-9">
								<input type="number" min="0" name="no_hp_anggota" class="form-control" readonly="readonly" value="082212341234">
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
<?php //endforeach ?>