<div class="row">
	<div class="col-lg-12">

		<?= $this->session->flashdata('pesan');
		?>

		<section class="card">
			<header class="card-header">
				<h2 class="card-title"><?= $title ?></h2>
				<br>
				<a href="<?= base_url('pinjaman/tambah') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah <?= $title ?></a>
			</header>
			<div class="card-body">

				<table class="table table-bordered table-striped mb-0" id="datatable-default">

					<thead>
						<tr><!-- class="text-center" -->
							<th>No</th>
							<th>Kode Pinjaman</th>
							<th>ID Anggota</th>
							<th>Nama</th>
							<th>Tanggal Pinjaman</th>
							<th>Nilai Pinjaman</th>
							<th>Jangka Waktu Pinjaman (bulan)</th>
							<th>Nilai Angsuran per Bulan</th>
							<th>Aksi</th>
							<!-- TEST -->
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
								<button href="#edit<?= '' //$key->id_siswa 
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