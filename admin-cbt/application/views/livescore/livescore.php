<div class="content-wrapper">
    <section class="content-header">
        <h1 class="text-center"><?=$judul;?></h1>
    </section>

    <section class="content">
        <div class="box box-info box-solid">
			<div class="box-header with-border">
                <form class="form-inline">
                    <div class="form-group">
                        <label for="Ujian">Pilih Ujian :</label>
                        <select id="pilihujian" class="form-control">
                            <option selected>Pilih Ujian...</option>
                            <?php foreach($listujian as $lu){ ?>
                            <option value="<?= $lu->id_ujian;?>"><?= $lu->nama_ujian;?></option>
                            <?php } ?>
                        </select>
                    </div>
                </form>
				<button class="btn btn-sm btn-flat btn-warning" id="freeze"><i></i>Freeze</button>
				<?php 
				function get_client_ip() {
					$ipaddress = '';
					if (getenv('HTTP_CLIENT_IP'))
						$ipaddress = getenv('HTTP_CLIENT_IP');
					else if(getenv('HTTP_X_FORWARDED_FOR'))
						$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
					else if(getenv('HTTP_X_FORWARDED'))
						$ipaddress = getenv('HTTP_X_FORWARDED');
					else if(getenv('HTTP_FORWARDED_FOR'))
						$ipaddress = getenv('HTTP_FORWARDED_FOR');
					else if(getenv('HTTP_FORWARDED'))
					   $ipaddress = getenv('HTTP_FORWARDED');
					else if(getenv('REMOTE_ADDR'))
						$ipaddress = getenv('REMOTE_ADDR');
					else
						$ipaddress = 'UNKNOWN';
					return $ipaddress;
				}
				echo get_client_ip(); ?>
            </div>
			<div class="box-body">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>IP Address</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </section>
</div>

<script src="<?=base_url('./../assets/js/datatable/dataTables.buttons.min.js');?>"></script>
<script src="<?=base_url('./../assets/js/datatable/buttons.flash.min.js');?>"></script>
<script src="<?=base_url('./../assets/js/datatable/jszip.min.js');?>"></script>
<script src="<?=base_url('./../assets/js/datatable/pdfmake.min.js');?>"></script>
<script src="<?=base_url('./../assets/js/datatable/vfs_fonts.js');?>"></script>
<script src="<?=base_url('./../assets/js/datatable/buttons.html5.min.js');?>"></script>
<script src="<?=base_url('./../assets/js/datatable/buttons.print.min.js');?>"></script>

<script>
$(document).ready(function(){
	$(".content-wrapper").css("margin-left", "0");
	$(".main-footer").css("margin-left", "0");
    $('#pilihujian').on('change', function(){
		var id_mapel = $('#pilihujian').val();
        var id = $(this).val();
        location.href = '<?=base_url("livescore-new/");?>'+id_mapel;
    });

	var isPaused = false;

	//with jquery
	$('#freeze').on('click', function(e) {
		e.preventDefault();
		if(isPaused == false) {
			$("#freeze").text("Jalankan");
			isPaused = true;
			alert("Waktu refresh telah berhenti");
		}else {
			$("#freeze").text("Freeze");
			isPaused = false;
			alert("Waktu refresh telah berjalan lagi");
		}
	});
<?php
if($this->uri->segment(2) != null){
?>
	var t = window.setInterval(function() {
	  if(!isPaused) {
		$.ajax({
			url : "<?php echo base_url();?>liveupdatescore",
			method : "POST",
			data : { id_ujian: <?=$this->uri->segment(2);?> },
			async : false,
			dataType : 'json',
			success: function(data){
				$('.table').dataTable( {
					"bDestroy": true,
					"pageLength": 50,
					"aaData": data,
					"columns": [
						{ "data": "ip_address" },
						{ "data": "nama" },
						{ "data": "kelas" },
						{ "data": "nilai" }
					],
					 "order": [[ 3, "desc" ],[ 1, "desc" ]]
				})
			}
		});
	  }
	}, 3500);
<?php
}
?>
})
</script>