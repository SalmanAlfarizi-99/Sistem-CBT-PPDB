			</section>
			<!-- /.content -->
		</div>
		<!-- /.container -->
	</div>
	<!-- /.content-wrapper -->
<footer class="main-footer">
	<div class="container">
		<div class="pull-left">
			<strong>Copyright &copy; <?=date('Y');?> <a href="https://www.facebook.com/andri.gothic">Andri Rochman</a>.</strong> All rights
    reserved.<br /><?=strftime('%A, %d %B %Y')?>, <span class="live-clock"><?=date('H:i:s')?></span>
		</div>
		<div class="pull-right">
			<b><?= $sekolah->nama_sekolah;?> | NPSN : <?= $sekolah->npsn;?>| Ujian Online</b> v2.0
		</div>
	</div>
	<!-- /.container -->
</footer>
</div>
<!-- ./wrapper -->

<!-- Bootstrap 3.3.7 -->
<script src="<?=base_url('../assets/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js');?>"></script>
<!-- AdminLTE App -->
<script src="<?=base_url('../assets/adminlte/dist/js/adminlte.min.js');?>"></script>

<script>
	var koki = 1;
	$(document).ready(function(){
		$('body').bind('touchstart',function() {
			koki = 1;
		});
		setInterval(function() {
			var date = new Date();
			var h = date.getHours(), m = date.getMinutes(), s = date.getSeconds();
			h = ("0" + h).slice(-2);
			m = ("0" + m).slice(-2);
			s = ("0" + s).slice(-2);

			var time = h + ":" + m + ":" + s ;
			$('.live-clock').html(time);
			if(koki == 302){
				alert("Anda terdeteksi meninggalkan ujian atau ruangan selama 5 menit secara ilegal");
			}
			if(koki > 422){
				alert("Anda mengabaikan peringatan sebelumnya, sistem secara otomatis mengunci jawaban anda, silakan hubungi panitia.");
			}
			if(koki > 424){
				koki = 1;
				hapus_jawaban();
				window.location = "<?=base_url();?>";
			}
			koki++;
		}, 1000);		
	});
</script>
<script>
	$(document).ready(function(){
		addEventListener('offline', function(){
		  alert("Ujian Terputus, harap cek Koneksi");
		});
		var kiki = 1;
		setInterval(function() {
			const controller = new AbortController()
			const timeoutId = setTimeout(() => controller.abort(), 500)
			fetch('https://www.google.com', {
				method: 'HEAD',
				signal: controller.signal,
				mode: 'no-cors'
			})
			.then(function (response) {
				if(kiki == 2){
					alert("Internet Anda Aktif, harap matikan internet dan lakukan login ulang !");
				}
				if(kiki > 2){
					hapus_jawaban();
				}
				if(kiki > 3){
					kiki = 1;
					window.location = "<?=base_url();?>";
				}
			}).catch(err => { const mute = err })
			kiki++;
		}, 1000);
	});
	hapus_jawaban = function(){
		$.ajax({
			type: 'POST',
			url: base_url+'user/nilai_delete/<?=$detil_tes->id_tes;?>'
		}).done(function(response){ });
		return false;
	}
</script>
<script>
$(document).keydown(function (event) {
    if (event.keyCode == 123) { // Prevent F12
        return false;
    } else if (event.ctrlKey && event.shiftKey && event.keyCode == 73) { // Prevent Ctrl+Shift+I        
        return false;
    }
});
</script>
</body>
</html>