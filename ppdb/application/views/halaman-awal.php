<!-- Owl Carousel 2 -->
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/plugins/OwlCarousel2/dist/assets/owl.carousel.min.css');?>">
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/plugins/OwlCarousel2/dist/assets/owl.theme.default.min.css');?>">
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/plugins/animate/animate.css');?>">

<script src="<?= base_url('./../assets/adminlte/plugins/OwlCarousel2/dist/owl.carousel.min.js');?>"></script>

<!-- Masthead -->
<section id="main-head">
	<div class="container">
		<div class="middle-carousel">
			<div class="row">
				<div class="col-sm-8">
					<div class="content head">
						<h1><?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?></h1>
						<h3><?php foreach($introppdb as $ip){ echo $ip->header_text; } ?></h3>
						<p><?php foreach($introppdb as $ip){ echo $ip->header_text2; } ?></p>
						<a href="<?= base_url('daftar');?>" class="btn btn-primary">Daftar</a>
					</div>
				</div>
				<div class="col-sm-4 hidden-xs">
					<div class="content login">	
						<div class="well well-lg">
							<div class="head">
								<h3>Login Ke PPDB</h3>
								<div class="garisbawah"></div>
							</div>
							<form class="form-signin" action="<?=base_url('login/actlogin');?>" method="post">
    							<div class="main">
    								<div class="form-group">
    									<label for="inputEmail" class="sr-only">NISN</label>
    									<input type="text" id="inputNISN" name="nisn" class="form-control" placeholder="00XXXXXXXX" maxlength="10" onkeypress="return isNumber(event)" required>
    								</div>
    								<div class="form-group">
    									<label for="inputPassword" class="sr-only">Password</label>
    									<input type="password" id="inputPassword" name="password" class="form-control" placeholder="Password" required>
    								</div>
    							</div>
    							<div class="foot text-center">
    								<button type="submit" class="btn btn-primary">Sign in</button>
    							</div>
    						</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Icons Grid -->
<section id="main-content" class="bg-light">
	<div class="container">
		<div class="row">
		<?php foreach($introppdb as $ip){ ?>
			<div class="col-lg-7">
				<div class="content head">
					<img class="img-responsive" src="<?= base_url('./../media/ppdb/depan/'.$ip->foto.'');?>" />
				</div>
			</div>
			<div class="col-lg-5">
				<div class="content main">
					<h3></i> Info PPDB Online</h3>
					<div class="garisbawah"></div>
					<p><?= $ip->intro;?></p>
				</div>
			</div>
		<?php
		}
		?>
		</div>
	</div>
</section>

<!-- Icons Grid -->
<section id="main-content" class="bg-dark">
<div class="container">
	<div class="content main">
		<h2>Program Keunggulan</h2>
		<div class="garisbawah"></div>
		<h5>Berikut yang di terapkan di <?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?></h5>
	</div>
	<div class="content main">
		<div class="owl-carousel owl-theme">
			<?php foreach($carousel as $c){ ?>
			<div class="keunggulan row clearfix">
				<div class="col-sm-6">
					<p><?= $c->text_carousel;?></p>
				</div>
				<div class="col-sm-6">
					<img src="<?= base_url('./../media/carousel/ppdb/'.$c->gambar_carousel);?>" class="img-responsive" height="603">
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
</section>

<!-- Icons Grid -->
<section id="main-content" class="bg-light">
<div class="container">
	<div class="content head text-center">
		<h2>Alur Pendaftaran PPDB</h2>
		<div class="garisbawah"></div>
	</div>
	<div class="content main">
		<div class="row clearfix">
		    <div class="col-lg-12">
		        <img src="<?= base_url('./../media/ppdb/depan/alur.jpg');?>" class="img-responsive" height="603" style="margin: auto;">
		    </div>
			<!--div class="col-lg-4">
				<div class="features-icons-item text-center">
					<div class="features-icons">
						<i class="icon-angka">1</i>
					</div>
					<h3>Daftar Online</h3>
					<p>Calon Siswa melakukan pendaftaran saat pendaftaran dibuka melalui Web PPDB Secara Online, dan Menunggu masa Pengumuman untuk melihat status calon siswa.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="features-icons-item text-center">
					<div class="features-icons">
						<i class="icon-angka">2</i>
					</div>
					<h3>Print Out</h3>
					<p>Pada masa Pengumuman Penerimaan, Calon Siswa dapat melakukan Print Out Pendaftaran di menu pengumuman dengan melakukan Login ke Menu PPDB dan gunakan NISN & Password saat daftar, lalu pilih menu Pengumuman.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="features-icons-item text-center">
					<div class="features-icons">
						<i class="icon-angka">3</i>
					</div>
					<h3>Verifikasi</h3>
					<p>Datang ke sekolah dengan membawa hasil Print Out dari PPDB Online serta membawa kelengkapan berkas pada waktu yang di tentukan untuk Daftar Ulang</p>
				</div>
			</div>
		</div>
		<div class="row clearfix">
			<div class="col-lg-4">
				<div class="features-icons-item text-center">
					<div class="features-icons">
						<i class="icon-angka">4</i>
					</div>
					<h3>Validasi</h3>
					<p>Berkas yang sudah di serahkan, akan di validasi oleh Panitia PPDB di Sekolah</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="features-icons-item text-center">
					<div class="features-icons">
						<i class="icon-angka">5</i>
					</div>
					<h3>Bukti Validasi</h3>
					<p>Calon siswa akan menerima tanda bukti validasi, yang menyatakan bahwa Calon siswa resmi di terima di <?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?>.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="features-icons-item text-center">
					<div class="features-icons">
						<i class="icon-angka">6</i>
					</div>
					<h3>MPLS</h3>
					<p>Siswa resmi di terima dan dapat mengikuti kegiatan MPLS</p>
				</div>
			</div-->
		</div>
	</div>
</div>
</section>

<section id="main-content" class="bg-transparent">
<div class="container">
	<div class="content head text-center">
		<h2>Jumlah Calon Peserta Didik</h2>
		<div class="garisbawah"></div>
	</div>
	<div class="content main text-center">
		<div class="row clearfix">
			<div class="col-sm-4">
				<h1><?= $jmlcowo;?></h1>
				<h4>Laki-laki</h4>
			</div>
			<div class="col-sm-4">
				<h1><?= $jumlahcsiswa;?></h1>
				<h4>Total</h4>
			</div>
			<div class="col-sm-4">
				<h1><?= $jmlcewe;?></h1>
				<h4>Perempuan</h4>
			</div>
		</div>
	</div>
</div>
</section>


<section id="main-content" class="bg-light">
<div class="container">
	<div class="content head text-center">
		<h2>Info</h2>
		<div class="garisbawah"></div>
	</div>
	<div class="content main info">
		<div class="row clearfix">
			<div class="col-lg-6">
				<div class="tab-content" id="myTabContent">
					<div class="tab-pane fade active in" id="home" role="tabpanel" aria-labelledby="home-tab">
						<div class="description">
							<h3 class="title"><a href="">Panduan Pendaftaran </a></h3>
							<p>
								Mengisi Formulir Pendaftaran Secara Online<br>
								Upload Surat Keterangan Kelulusan SMP/MTs Asli <span class="text-warning">Tidak Wajib</span><br>
								Upload Kartu NISN Asli <span class="text-warning">Tidak Wajib</span><br>
								Upload Akta Lahir Asli <span class="text-warning">Tidak Wajib</span><br>
								Upload Kartu Keluarga Asli <span class="text-warning">Tidak Wajib</span><br>
								Pass Photo 3x4 (Background Merah) <br>
							</p>
						</div>
					</div>
					<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">					
						<div class="description">
							<h3 class="title"><a href="">Persyaratan Umum </a></h3>
							<p>
								Beragama Islam <br>
								Usia Minimal 15 Tahun Maksimal 17 Tahun <span class="text-danger"> (Per 1 Juli <?= date("Y");?>) </span><br>
								Lulus SMP/MTs <br>
								Tidak Terlibat Kenakalan Remaja, Narkoba, dll.
							</p>
						</div>
					</div>
				</div>
				<ul class="nav nav-tabs nav-justified">
					<li class="nav-item active">
						<a role="presentation" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-expanded="true"><i class="fa fa-book"></i></a>
					</li>
					<li class="nav-item">
						<a role="presentation" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-expanded="false"><i class="fa fa-files-o"></i></a>
					</li>
				</ul>
			</div>
			<div class="col-lg-6">
				<div class="well well-lg">
					<div class="maps">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.596903302746!2d108.39351951400107!3d-6.572449953075143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6edd1d3f419305%3A0xca289b6c2a127664!2sSMK%20NU%20Wargabinangun!5e0!3m2!1sid!2sid!4v1669613417718!5m2!1sid!2sid" width="100%" height="200" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
					</div>
					<div class="deskription">
						<div> <i class="fa  fa-automobile"></i> Sekretariat : 
						  <address>
							<?php foreach($sekolah as $sk){ echo $sk->alamat_sekolah; } ?><br/>
							<i class="fa fa-phone"></i> <abbr title="Phone">P:</abbr> <?php foreach($sekolah as $sk){ echo $sk->tlpn; } ?>
							<i class="fa fa-mobile-phone"></i> <?php foreach($sekolah as $sk){ echo $sk->hp; } ?>
						  </address>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</section>


<script>
$(document).ready(function(){
  $(".owl-carousel").owlCarousel({
		animateIn:'slideInLeft',
		autoplay:true,
		dots: false,
		loop:true,
		nav:false,
		autoplayHoverPause:true,
		items:1
  });
});
</script>