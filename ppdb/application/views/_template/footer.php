<?php
if(!$this->session->status){
	?>
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<form class="form-signin" action="<?=base_url('login/actlogin');?>" method="post">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="myModalLabel"><i class="fa fa-sign-in"></i> Login</h4>
					<div class="garisbawah"></div>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label for="inputEmail" class="sr-only">NISN</label>
						<input type="text" id="inputNISN" name="nisn" class="form-control" placeholder="00XXXXXXXX" maxlength="10" onkeypress="return isNumber(event)" required autofocus>
					</div>
					<div class="form-group">
						<label for="inputPassword" class="sr-only">Password</label>
						<input type="password" id="inputPassword" name="password" class="form-control" placeholder="Password" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Sign in</button>
				</div>
			</form>
		</div>
	</div>
</div>
	<?php
}
?>
 <!-- Footer -->
<footer id="footer">
	<div class="container">
		<div class="content">
			<div class="main">
				<div class="row">
					<div class="col-sm-8">
						<div class="head">
					    	<h3>Info Pendaftaran</h3>
						    <div class="garisbawah"></div>
							<div class="row">
								<div class="col-xs-5">
									<p>Pendaftaran</p>
								</div>
								<div class="col-xs-7">
									<p>: Tanggal <?= date('d M Y', strtotime("$waktu_pendaftaran->dibuka"));?> Pukul <?= date('H:i:s', strtotime("$waktu_pendaftaran->dibuka"));?></p>
								</div>
								<div class="col-xs-5">
									<p>Penutupan</p>
								</div>
								<div class="col-xs-7">
									<p>: Tanggal <?= date('d M Y', strtotime("$waktu_pendaftaran->ditutup"));?> Pukul <?= date('H:i:s', strtotime("$waktu_pendaftaran->ditutup"));?></p>
								</div>
								<div class="col-xs-5">
									<p>Pengumuman Hasil</p>
								</div>
								<div class="col-xs-7">
									<!--p>: Tanggal <?//= date('d M Y', strtotime("$waktu_pengumuman->dibuka"));?> s/d Tanggal <?//= date('d M Y', strtotime("$waktu_pengumuman->ditutup"));?></p-->
									<p>: Tanggal <?= date('d M Y', strtotime("$waktu_pengumuman->dibuka"));?></p>
								</div>
								<div class="col-xs-5">
									<p>Daftar Ulang</p>
								</div>
								<div class="col-xs-7">
									<p>: Tanggal <?= date('d M Y', strtotime("$waktu_daftarulang->dibuka"));?> s/d Tanggal  <?= date('d M Y', strtotime("$waktu_daftarulang->ditutup"));?></p>
								</div>
								<div class="col-xs-5">
									<p>PLS</p>
								</div>
								<div class="col-xs-7">
									<p>: Tanggal <?= date('d M Y', strtotime("$waktu_mpls->dibuka"));?> s/d Tanggal  <?= date('d M Y', strtotime("$waktu_mpls->ditutup"));?></p>
								</div>
							</div>
                        </div>
					</div>
					<div class="col-sm-4">
						<div class="head">
							<h3>Kontak Panitia</h3>
							<div class="garisbawah"></div>
							<?php foreach($list_panitia as $lp){ ?>
							<p><?= $lp->nama;?> : <?= $lp->hp;?></p>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
			<div class="foot">
				<p>Aplikasi SISelEB(PPDB) Copyright &copy;<?= date("Y");?> By <a href="https://www.facebook.com/tarim.hadramaut.39?locale=id_ID">SafariDev</a></p>
			</div>
		</div>
	</div>
<!-- /.container -->
</footer>

  <!-- Bootstrap core JavaScript -->
  <script src="<?= base_url('./../assets/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js');?>"></script>
  <script> 
	function isNumber(evt) {
		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;
		if (charCode > 31 && (charCode < 48 || charCode > 57)) {
			return false;
		}
		return true;
	}
	AOS.init();
  </script>

</body>

</html>