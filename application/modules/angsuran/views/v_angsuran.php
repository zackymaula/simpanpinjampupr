<div class="row">
	<div class="col-lg-12">

		<?= $this->session->flashdata('pesan');
		?>

		<section class="card">
			<header class="card-header">
				<h2 class="card-title"><?= $title ?></h2>
			</header>
			<div class="card-body">
				<table class="table table-bordered table-striped mb-0" id="datatable-default">
					<thead>
						<tr>
							<th>No</th>
							<th>Kode Pinjaman</th>
							<th>ID Anggota</th>
							<th>Nama</th>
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
							<td>
								<button href="#DETAIL<?= '' //$key->id_siswa 
													?>" class="mb-1 mt-1 me-1 modal-basic btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class=" fas fa-eye"></i></button>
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