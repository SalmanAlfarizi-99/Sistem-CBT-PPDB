<section id="main-content">
	<div class="container">
		<div class="content main">
			<div class="clearfix">
				<div class="row">
					<div class="col-sm-8">
						<div class="well">
							<div class="content head2">
							<h4>Selamat Datang di Halaman PPDB Online <?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?></h4>
							<div class="garisbawah"></div>
							</div>
							<p>Halo peserta didik baru, Anda telah login</p>
							<p>Dengan melalui pengisian PPDB secara Online Anda akan sangat dimudahkan untuk elektifitas penggunaan waktu dan biaya.</p>
							<p>Jangan lupa untuk melihat Prosedur PPDB Online ini di Halaman Awal, atau kamu bisa baca - baca di menu FAQ</p>
						</div>
					</div>
					<div class="col-sm-4">
						<div class="panel panel-default">
							<div class="panel-heading">
								Halo, <?= $this->session->nama;?> 
							</div>
							<div class="panel-body">
								<?php
								$waktu_sekarang = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s')));
								$waktu_buka = date('Y-m-d H:i:s', strtotime($waktu_pengumuman->dibuka));
								if ($waktu_sekarang >= $waktu_buka){?>
									<p>Saat ini pengumuman <b>SEDANG DIBUKA</b>, Anda melihat status penerimaan siswa di menu pengumuman, jangan lupa untuk melengkapi persyaratan jika belum lengkap, di menu Persyaratan.</p>
								<?php
								}else if($waktu_sekarang <= $waktu_buka){
									?>
									<p>Saat ini pengumuman <b>BELUM DIBUKA</b>, Pengumuman di buka tanggal <strong><?=$waktu_buka;?></strong>. Anda bisa melengkapi persyaratan jika belum lengkap, di menu Persyaratan.</p>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>