<div class="row">
	<div class="col-lg-12">

		<?= $this->session->flashdata('pesan');
		?>

		<section class="card card-featured card-featured-primary">
			<header class="card-header">
				<h2 class="card-title"><?= $title ?></h2>
				<br>
				<a href="<?= base_url('simpanan/tambah') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah <?= $title ?></a>
			</header>
			<div class="card-body">
				<table class="table table-bordered table-striped mb-0" id="datatable-default">
					<thead>
						<tr>
							<th>No</th>
							<th>ID Anggota</th>
							<th>Nama</th>
							<th>Jenis Simpanan</th>
							<th>Nilai Simpanan</th>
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
							<td><?= "" //$key->alamat_siswa 
								?></td>
							<td>
								<button href="#DETAIL<?= '' //$key->id_siswa 
														?>" class="mb-1 mt-1 me-1 modal-basic btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class=" fas fa-eye"></i></button>
								<button href="#edit<?= '' //$key->id_siswa 
													?>" class="mb-1 mt-1 me-1 modal-basic btn btn-warning btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="fas fa-edit"></i></button>
								<button href="#delete<?= '' //$key->id_siswa 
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