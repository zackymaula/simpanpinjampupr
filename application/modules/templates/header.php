<!doctype html>
<html class="fixed">

<head>

	<!-- Basic -->
	<meta charset="UTF-8">

	<title>Simpan Pinjam DPUPR | <?= $title ?></title>
	<link rel="icon" type="image/x-icon" href="<?= base_url('assets/template') ?>/img/logo-dinas/Logo_Kota_Kediri.png">

	<meta name="keywords" content="Aplikasi Simpan Pinjam DPUPR" />
	<meta name="description" content="Aplikasi Simpan Pinjam DPUPR">
	<meta name="author" content="zackymaula.net">

	<!-- Mobile Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

	<!-- Web Fonts  -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

	<!-- Vendor CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap/css/bootstrap.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/animate/animate.compat.css">
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/font-awesome/css/all.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/boxicons/css/boxicons.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/magnific-popup/magnific-popup.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/select2/css/select2.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/select2-bootstrap-theme/select2-bootstrap.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/pnotify/pnotify.custom.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/datatables/media/css/dataTables.bootstrap5.css" />


	<!-- Theme CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/css/theme.css" />

	<!-- Skin CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/css/skins/default.css" />

	<!-- Theme Custom CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/css/custom.css">

	<!-- Head Libs -->
	<script src="<?= base_url('assets/template') ?>/vendor/modernizr/modernizr.js"></script>

</head>

<body>
	<section class="body">

		<!-- start: header -->
		<header class="header">
			<div class="logo-container">
				<a href="#" class="logo">
					<img src="<?= base_url('assets/template') ?>/img/logo-dinas/Logo_DPUPR_Kota_Kediri.png" width="75" height="35" alt="Porto Admin" /> APLIKASI SIMPAN PINJAM DPUPR
				</a>

				<div class="d-md-none toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
					<i class="fas fa-bars" aria-label="Toggle sidebar"></i>
				</div>

			</div>

			<!-- start: search & user box -->
			<div class="header-right">

				<span class="separator"></span>

				<div id="userbox" class="userbox">
					<a href="#" data-bs-toggle="dropdown">
						<figure class="profile-picture">
							<img src="<?= base_url('assets/template') ?>/img/logo-dinas/Logo_Kota_Kediri.png" alt="Admin DPUPR" class="rounded-circle" data-lock-picture="<?= base_url('assets/template') ?>/img/logo-dinas/Logo_Kota_Kediri.png" />
						</figure>
						<div class="profile-info" data-lock-name="John Doe" data-lock-email="johndoe@okler.com">
							<span class="name">Admin DPUPR</span>
							<span class="role">Administrator</span>
						</div>

						<i class="fa custom-caret"></i>
					</a>

					<div class="dropdown-menu">
						<ul class="list-unstyled mb-2">
							<li class="divider"></li>
							<!-- <li>
								<a role="menuitem" tabindex="-1" href="pages-user-profile.html"><i class="bx bx-user-circle"></i> My Profile</a>
							</li>
							<li>
								<a role="menuitem" tabindex="-1" href="#" data-lock-screen="true"><i class="bx bx-lock"></i> Lock Screen</a>
							</li> -->
							<li>
								<a role="menuitem" tabindex="-1" href="<?= base_url() ?>"><i class="bx bx-power-off"></i> Logout</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<!-- end: search & user box -->
		</header>
		<!-- end: header -->