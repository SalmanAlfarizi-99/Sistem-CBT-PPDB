    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0
    </div>
    <strong>Copyright &copy; <?=date('Y');?> <a href="https://www.facebook.com/tarim.hadramaut.39?locale=id_ID">SafariDev</a>.</strong> All rights
    reserved.
  </footer>
</div>
<!-- ./wrapper -->

<!-- Bootstrap 3.3.7 -->
<script src="<?=base_url('../assets/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js');?>"></script>
<!-- FastClick -->
<!-- <script src="<?=base_url('../assets/adminlte/bower_components/fastclick/lib/fastclick.js');?>"></script> -->
<!-- AdminLTE App -->
<script src="<?=base_url('../assets/adminlte/dist/js/adminlte.min.js');?>"></script>
<!-- SlimScroll -->
<!-- <script src="<?=base_url('../assets/adminlte/bower_components/jquery-slimscroll/jquery.slimscroll.min.js');?>"></script> -->

<script>
  $(document).ready(function(){
	function serverTime() { 
		var time = null; 
		$.ajax({
			url: '<?=base_url();?>user/waktu_server', 
			async: false, dataType: 'text', 
			success: function(text) { 
				time = new Date(text); 
			}, error: function(http, message, exc) { 
				time = new Date(); 
		}}); 
		return time; 
	}
	function time(jam) {
      var date = serverTime();
      var h = date.getHours(), m = date.getMinutes(), s = date.getSeconds();
      h = ("0" + h).slice(-2);
      m = ("0" + m).slice(-2);
      s = ("0" + s).slice(-2);

      jam = h + ":" + m + ":" + s ;
	  return jam;
	}
    setInterval(function() {
		var menit = document.getElementById("live-clock").innerHTML;
		var menit = "<?=date('Y-m-d');?> " + menit;
		<?php
		foreach($jdwlujian as $ja){			
			$times = strtotime($ja->tanggalmulai);
			$ja->tanggalmulai = date('Y-m-d H:i:s', $times);
		?>
		if(menit == '<?=$ja->tanggalmulai;?>') {
			$('#mulai-ujian<?=$ja->id_ujian;?>').removeClass("btn-danger");
			$('#mulai-ujian<?=$ja->id_ujian;?>').addClass("btn-info");
			$('#zzz<?=$ja->id_ujian;?>').html(' Ikuti Ujian');
			$('#mlai_ujian<?=$ja->id_ujian;?>').removeClass('fa-spin fa-spinner');
			$('#mlai_ujian<?=$ja->id_ujian;?>').addClass('fa-send');
			$('#mulai-ujian<?=$ja->id_ujian;?>').attr('data-target','#modalUjian<?=$ja->id_ujian;?>');
		}
		<?php }?>
		$('.live-clock').html(time);
    }, 1000);
  })
</script>
</body>
</html>
