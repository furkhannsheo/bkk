<?php
$ceks  = $this->session->userdata('bkk@Bkk2025');
$level = $this->session->userdata('level@Bkk2025');

if ($level == 'admin') {
	$cek    = $this->db->get_where('tbl_user', "username='$ceks'")->row();
	$link_nilai = 'users/nilai_praktik';
}elseif ($level == 'pembimbing') {
	$cek    = $this->db->get_where('tbl_pemb', "username='$ceks'")->row();
	$link_nilai = 'users/nilai';
}else{
	$cek    = $this->db->get_where('tbl_siswa', "nis='$ceks'")->row();
	$link_nilai = 'users/nilai_prakerin';
}

$menu 		= strtolower($this->uri->segment(1));
$sub_menu = strtolower($this->uri->segment(2));
$sub_menu3 = strtolower($this->uri->segment(3));
?>

<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<base href="<?php echo base_url();?>"/>
	<title><?php echo $judul_web; ?></title>
	<link rel="apple-touch-icon" href="apple-touch-icon.png">

	<!--Google Font link-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Raleway:400,600,700" rel="stylesheet">

        <link rel="stylesheet" href="assets/assets/css/font-awesome.min.css">
        <link rel="stylesheet" href="assets/assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/assets/css/magnific-popup.css">

		    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />



        <!--For Plugins external css-->
        <link rel="stylesheet" href="assets/assets/css/plugins.css" />

        <!--Theme custom css -->
        <link rel="stylesheet" href="assets/assets/css/style.css">

        <!--Theme Responsive css-->
        <link rel="stylesheet" href="assets/assets/css/responsive.css" />

        <script src="assets/assets/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script>

</head>

<body data-spy="scroll" data-target=".navbar" data-offset="200" style="background-color: #999;">
	
        <div class="culmn">
            <header id="main_menu" class="header navbar-fixed-top">            
                <div class="main_menu_bg">
                    <div class="container">
                        <div class="row">
                            <div class="nave_menu">
                                <nav class="navbar navbar-default">
                                    <div class="container-fluid">
                                        <!-- Brand and toggle get grouped for better mobile display -->
                                        <div class="navbar-header">
                                            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                                                <span class="sr-only">Toggle navigation</span>
                                                <span class="icon-bar"></span>
                                                <span class="icon-bar"></span>
                                                <span class="icon-bar"></span>
                                            </button>
                                            <a class="navbar-brand" href="#home">
                                                <img width="75px" src="foto/logo_smk.png"/>
                                            </a>
                                        </div>

										<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

											<ul class="nav navbar-nav navbar-right">
												<li<?php if($sub_menu == ''){echo' class="active"';} ?>><a href="<?php echo base_url(); ?>">Beranda</a></li>
												<li<?php if($sub_menu == 'info'){echo' class="active"';} ?>><a href="web/info">Informasi</a></li>
												<li<?php if($sub_menu == 'industri'){echo' class="active"';} ?>><a href="web/industri">Industri</a></li>
												<!-- <li<?php if($sub_menu == 'pedoman'){echo' class="active"';} ?>><a href="web/pedoman">Pedoman</a></li> -->
												<?php if ($ceks == ''){ ?>
																<li<?php if($sub_menu == 'login'){echo' class="active"';} ?>><a href="web/login">Masuk</a></li>
												<?php }else{ ?>
																<li class="dropdown dropdown-user">
																	<a class="dropdown-toggle" data-toggle="dropdown">
																		<img src="foto/default.png" alt="">
																		<span><?php echo ucwords($cek->nama_lengkap); ?></span>
																		<i class="caret"></i>
																	</a>

																	<ul class="dropdown-menu dropdown-menu-right">
																		<li><a href="users/profile"><i class="icon-user-plus"></i> Profil</a></li>
																		<li><a href="<?php echo $link_nilai; ?>"><i class="icon-star-full2"></i> Nilai</a></li>
																		<li class="divider"></li>
																		<li><a href="web/logout"><i class="icon-switch2"></i> Keluar</a></li>
																	</ul>
																</li>
												<?php } ?>

											</ul>
										</div>
									</div>
                                </nav>
                            </div>	
                        </div>

                    </div>

                </div>
            </header>
	<!-- /main navbar -->


		<!-- Page container -->
		<div class="page-container">

			<!-- Page content -->
			<div class="page-content">

				<!-- Main content -->
				<div class="content-wrapper">

					<!-- Content area -->
					<div class="content">
