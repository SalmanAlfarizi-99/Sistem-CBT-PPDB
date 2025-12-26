<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
	<meta name="author" content="">

	<title><?= $title;?> - PPDB Online</title>
	<link rel="shortcut icon" href="<?= base_url('./../media/favicon.ico');?>" />

	<!-- Bootstrap core CSS -->
	<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css');?>">

	<!-- Custom fonts for this template -->
	<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/bower_components/font-awesome/css/font-awesome.min.css');?>">
	<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/plugins/simple-line-icons/simple-line-icons.css');?>">
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">

	<!-- Custom styles for this template -->

	<!-- CSS -->
	<link rel="stylesheet" href="<?= base_url('./../assets/css/style-ppdb.css');?>">
	
	<!-- Jquery Load First -->
	<script src="<?= base_url('./../assets/adminlte/bower_components/jquery/dist/jquery.min.js');?>"></script>
	<script>
	$(window).scroll(function() {    
		var scroll = $(window).scrollTop();

		 //>=, not <=
		if (scroll >= 50) {
			$("#navigation .navbar").addClass("navbar-fixed-top");
		}else {
			$("#navigation .navbar").removeClass("navbar-fixed-top");
		}
	});
	$(window).on("load",function(){
			$(".loader-wrapper").fadeOut("slow");
	});
	</script>
</head>

<body>
<div class="loader-wrapper">
	<span class="loader"><span class="loader-inner"></span></span>
</div>
<div class="overlay"></div>
<header id="navigation">

	<nav class="navbar navbar-default">
	  <div class="container">
		<!-- Brand and toggle get grouped for better mobile display -->
		<div class="navbar-header">
		  <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
			<span class="sr-only">Toggle navigation</span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		  </button>
		  <a class="navbar-brand" href="<?= base_url();?>"><?= $judul;?></a>
		</div>

		<!-- Collect the nav links, forms, and other content for toggling -->
		<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
		  <ul class="nav navbar-nav navbar-right">
			<li><a href="<?= base_url();?>">Beranda</a></li>
			<li><a href="<?php if($this->session->status){ echo base_url('calon_data_siswa_login'); }else{ echo base_url('calon_data_siswa');}?>">Data Calon Siswa</a></li>
			<li class="dropdown">	
				<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Info PPDB <span class="caret"></span></a>
				<ul class="dropdown-menu">
					<li><a href="<?= base_url('FAQ');?>">FAQ</a></li>
					<!--li><a href="<?= base_url('info_pendaftaran');?>">Info Pendaftaran</a></li-->
				</ul>
			</li>
			<?php
			if($this->session->status){
				?>
			<li><a href="<?= base_url('pengumuman');?>">Pengumuman</a></li>
			<li><a href="<?= base_url('preview');?>">Lihat Data</a></li>
			<li><a href="<?= base_url('ppdb/logout');?>">Logout</a></li>
				<?php
			}else{
				?>
			<li><a href="<?= base_url('daftar');?>">Daftar</a></li>
			<li class="button"><a href="#" data-toggle="modal" data-target="#myModal"><span>Login</span></a></li>
				<?php
			}
			?>
		  </ul>
		</div><!-- /.navbar-collapse -->
	  </div><!-- /.container-fluid -->
	</nav>
</header>

<!-- Modal -->
<div class="modal fade" id="messageModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="myModalLabel"><i class="fa fa-info-circle"></i> Info</h4>
				<div class="garisbawah"></div>
			</div>
			<div id="modalpemberitahuan" class="modal-body">
				<?php echo $this->session->flashdata('msg'); ?>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
<?php if(!empty($this->session->flashdata('msg'))) { ?>
	<script>
		$(window).on('load',function(){
			$('#messageModal').modal('show');
		});
	</script>
<?php } ?>