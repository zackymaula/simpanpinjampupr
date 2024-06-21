<div class="inner-wrapper">
	<!-- start: sidebar -->
	<aside id="sidebar-left" class="sidebar-left">

		<div class="sidebar-header">
			<div class="sidebar-title">
				Navigation
			</div>
			<div class="sidebar-toggle d-none d-md-block" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
				<i class="fas fa-bars" aria-label="Toggle sidebar"></i>
			</div>
		</div>

		<div class="nano">
			<div class="nano-content">
				<nav id="menu" class="nav-main" role="navigation">

					<ul class="nav nav-main">
						<li>
							<a class="nav-link" href="<?= base_url('beranda') ?>">
								<i class="bx bx-home-alt" aria-hidden="true"></i>
								<span>Beranda</span>
							</a>
						</li>

						<li>
							<a class="nav-link" href="<?= base_url('anggota') ?>">
								<i class="bx bx-user" aria-hidden="true"></i>
								<span>Anggota</span>
							</a>
						</li>

						<li>
							<a class="nav-link" href="<?= base_url('pinjaman') ?>">
								<i class="bx bx-money-withdraw" aria-hidden="true"></i>
								<span>Pinjaman</span>
							</a>
						</li>

						<li>
							<a class="nav-link" href="<?= base_url('angsuran') ?>">
								<i class="bx bx-credit-card" aria-hidden="true"></i>
								<span>Angsuran</span>
							</a>
						</li>

						<li>
							<a class="nav-link" href="<?= base_url('simpanan') ?>">
								<i class="bx bx-wallet" aria-hidden="true"></i>
								<span>Simpanan</span>
							</a>
						</li>

					</ul>
				</nav>


			</div>

			<script>
				// Maintain Scroll Position
				if (typeof localStorage !== 'undefined') {
					if (localStorage.getItem('sidebar-left-position') !== null) {
						var initialPosition = localStorage.getItem('sidebar-left-position'),
							sidebarLeft = document.querySelector('#sidebar-left .nano-content');

						sidebarLeft.scrollTop = initialPosition;
					}
				}
			</script>

		</div>

	</aside>
	<!-- end: sidebar -->

	<section role="main" class="content-body">
		<header class="page-header">
			<h2><?= $title ?></h2>

			<div class="right-wrapper text-end">
				<ol class="breadcrumbs">
					<li>
						<a href="#">
							<i class="bx bx-home-alt"></i>
						</a>
					</li>

					<li><span><?= $title ?></span></li>
					<li><span></span></li>

				</ol>

				<!-- <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a> -->
			</div>
		</header>

		<!-- start: page -->

		<!-- end: page -->