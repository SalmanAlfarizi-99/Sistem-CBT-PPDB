<section id="main-content">
	<div class="container">
		<div class="well well-lg">
			<div class="content head text-center">
			<h2>Pengumuman</h2>
			<div class="garisbawah"></div>
			</div>
			<div class="content main">
				<div class="clearfix">
					<div class="verifikasi">
						<?php
						$waktu_sekarang = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s')));
						$waktu_buka = date('Y-m-d H:i:s', strtotime($waktu_pengumuman->dibuka));
						if ($waktu_sekarang >= $waktu_buka){
							foreach($status_pengumuman as $sp){
								if($sp->id_terima == '1') {
									?>
									<div class="text-center alert alert-warning" role="alert">
										<h3><strong><i class="fa fa-window-close"></i></strong> <?= $sp->status;?></h3>
										<p>Maaf <?= $this->session->nama;?>, status anda belum di tetapkan.</p>
									</div>
									<?php
								}else if($sp->id_terima == '2') {
									?>
									<div class="text-center alert alert-success" role="alert">
										<h3><strong><i class="fa fa-check-square"></i></strong> <?= $sp->status;?></h3>
										<p>Selamat, <?= $this->session->nama;?> Anda sudah di terima di <?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?>. Siapkan berkas-berkas yang di perlukan dan jangan lupa cetak dan bawa bukti registrasi melalui tombol Cetak di Bawah ini</p>
										<br />
										<a href="<?=base_url('pengumuman/cetak');?>" class="btn btn-success">Cetak</a>
									</div>
									<?php
								}else if($sp->id_terima == '3') {
									?>
									<div class="text-center alert alert-danger" role="alert">
										<h3><strong><i class="fa fa-check-square"></i></strong> <?= $sp->status;?></h3>
										<p>Maaf, <?= $this->session->nama;?> Anda tidak di terima di <?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?></p>
									</div>
									<?php
								}
							}
						}else if($waktu_sekarang <= $waktu_buka){
							?>
							<div class="alert alert-info" role="alert">
								<h3 class="text-center" id="countdown"></h3>
								<h3 class="text-center"><strong><i class="fa fa-window-close"></i></strong> Maaf, pengumuman belum di buka.</h3>
								<h4 class="text-center">Pengumuman di buka tanggal <?=$waktu_buka;?></h4>
							</div>
							<?php
						}
						?>
					</div>
					<div class="alert alert-warning ">
						<div><i class="fa fa-warning"></i>  JIKA DALAM BATAS WAKTU YANG TELAH DITENTUKAN PESERTA DINYATAKAN <strong> DITERIMA TIDAK MELAKUKAN DAFTAR ULANG, </strong> MAKA DIANGGAP MENGUNDURKAN DIRI! </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<script>

    CountDownTimer('<?=$waktu_buka;?>', 'countdown');

    function CountDownTimer(dt, id)
    {
        var end = new Date(dt);

        var _second = 1000;
        var _minute = _second * 60;
        var _hour = _minute * 60;
        var _day = _hour * 24;
        var timer;

        function showRemaining() {
            var now = new Date();
            var distance = end - now;
            if (distance < 0) {

                clearInterval(timer);
                document.getElementById(id).innerHTML = 'Pengumuman telah di buka, browser akan merefresh';
				setTimeout(function(){ 
					location.reload();
				}, 3000);  
                return;
            }
            var days = Math.floor(distance / _day);
            var hours = Math.floor((distance % _day) / _hour);
            var minutes = Math.floor((distance % _hour) / _minute);
            var seconds = Math.floor((distance % _minute) / _second);

            document.getElementById(id).innerHTML = days + ' Hari ';
            document.getElementById(id).innerHTML += hours + ':';
            document.getElementById(id).innerHTML += minutes + ':';
            document.getElementById(id).innerHTML += seconds + ' WIB';
        }

        timer = setInterval(showRemaining, 1000);
    }

</script>