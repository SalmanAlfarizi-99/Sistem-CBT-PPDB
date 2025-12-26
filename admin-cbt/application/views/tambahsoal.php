<div class="content-wrapper">
    <section class="content-header">
		<?php foreach($sekolah as $ls){ ?>
		<?php $jenjang = $ls->nama_jenjang; ?>
        <h1 class="text-center">Tambah Soal Jenjang <?php echo $jenjang;?></h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-header">
                <a href="<?= site_url('');?>" class="btn btn-sm btn-warning"><i class="fa fa-angle-left"></i>  Kembali</a>
            </div>
            <div class="box-body">
                <form action="admin/act_tsoal" enctype="multipart/form-data" method="POST">
                    <div class="col-md-3 form-group">
                        <label for="MataPelajaran">Type Soal :</label>
                        <select id="typesoal" name="typesoal" class="form-control" required="">
                            <option value="">Pilih Type Soal...</option>
                            <option value="PG">Pilihan Ganda</option>
                            <option value="Essay">Essay</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="MataPelajaran">Mata Pelajaran :</label>
                        <select id="mapel" name="mapel" class="form-control" required="">
                            <option value="">Pilih Mata Pelajaran...</option>
                            <?php foreach($listmapel as $lm){ ?>
                            <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="MataPelajaran">Kelas :</label>
                        <select name="kelas" class="form-control" required="">
                            <?php foreach($listkelas as $lk){ ?>
                            <option value="<?= $lk->kode_kelas;?>"><?= $lk->kode_kelas;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="MataPelajaran">Guru :</label>
                        <select id="guru" name="guru" class="form-control" required="">
							<?php
								if($this->session->status == 'guru'){ ?>
							<option value="<?= $this->session->id;?>"><?= $this->session->nama;?></option>
								<?php
								}else {
								?>
							<option value="">Pilih Guru...</option>
								<?php
								}
							?>
                        </select>
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="Soal">Soal :</label>
                        <textarea id="fieldSoal" name="soal" required=""></textarea>
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="Media">Media :</label>
                        <input type="file" name="media">
						<p><em>*Untuk media support file untuk Gambar (.jpg, .png) dan untuk suara (.mp3, .wav)</em></p>
                    </div>
					<div id="pg">
						<div class="col-md-6 form-group">
							<label for="A">Opsi A</label>
							<textarea id="fieldA" name="a" required=""></textarea>
						</div>
						<div class="col-md-6 form-group">
							<label for="B">Opsi B</label>
							<textarea id="fieldB" name="b" required=""></textarea>
						</div>
						<div class="col-md-6 form-group">
							<label for="C">Opsi C</label>
							<textarea id="fieldC" name="c" required=""></textarea>
						</div>
						<div class="col-md-6 form-group">
							<label for="D">Opsi D</label>
							<textarea id="fieldD" name="d" required=""></textarea>
							<input type="hidden" name="jenjang" value="<?= $jenjang;?>">
							<input type="hidden" name="tanggal" value="<?= date("Y-m-d");?>">
						</div>
						<?php
							if ($jenjang != 'SMP/MTs'){
						?>
						<div class="col-md-6 form-group">
							<label for="E">Opsi E</label>
							<textarea id="fieldE" name="e" required=""></textarea>
						</div>
							<?php } ?>
						<div class="col-md-6 form-group">
							<label for="Jawaban">Jawaban</label>
							<select name="jawaban" id="jawaban" class="form-control" required="">
								<option value="">Pilih Jawaban...</option>
								<option value="A">A</option>
								<option value="B">B</option>
								<option value="C">C</option>
								<option value="D">D</option>
								<?php
									if ($jenjang != 'SMP/MTs'){
								?>
								<option value="E">E</option>
								<?php }} ?>
							</select>
							<input type="hidden" class="form-control">
						</div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script async="defer">
$(function(){
    CKEDITOR.replace('fieldSoal', {
		filebrowserImageBrowseUrl : "<?php echo base_url();?>./../filemanager/dialog.php?type=1&editor=ckeditor&fldr=",
	})
    CKEDITOR.replace('fieldA', {
		filebrowserImageBrowseUrl : "<?php echo base_url();?>./../filemanager/dialog.php?type=1&editor=ckeditor&fldr=",
	})
    CKEDITOR.replace('fieldB', {
		filebrowserImageBrowseUrl : "<?php echo base_url();?>./../filemanager/dialog.php?type=1&editor=ckeditor&fldr=",
	})
    CKEDITOR.replace('fieldC', {
		filebrowserImageBrowseUrl : "<?php echo base_url();?>./../filemanager/dialog.php?type=1&editor=ckeditor&fldr=",
	})
    CKEDITOR.replace('fieldD', {
		filebrowserImageBrowseUrl : "<?php echo base_url();?>./../filemanager/dialog.php?type=1&editor=ckeditor&fldr=",
	})
	<?php
		if ($jenjang != 'SMP/MTs'){
	?>
    CKEDITOR.replace('fieldE', {
		filebrowserImageBrowseUrl : "<?php echo base_url();?>./../filemanager/dialog.php?type=1&editor=ckeditor&fldr=",
	})
	<?php } ?>
})
</script>

<script>
	$(document).ready(function(){
		$('#typesoal').on('change', function() {
			if($(this).val() == "PG"){
				$('#pg').css({"display": "block"});
				$("#fieldA").removeAttr('disabled');
				$("#fieldB").removeAttr('disabled');
				$("#fieldC").removeAttr('disabled');
				$("#fieldD").removeAttr('disabled');
				<?php
					if ($jenjang != 'SMP/MTs'){
				?>
				$("#fieldE").removeAttr('disabled');				
				<?php
					}
				?>
				$("#jawaban").removeAttr('disabled');
			} else if($(this).val() == "Essay"){
				$('#pg').css({"display": "none"});
				$("#fieldA").attr('disabled','disabled');
				$("#fieldB").attr('disabled','disabled');
				$("#fieldC").attr('disabled','disabled');
				$("#fieldD").attr('disabled','disabled');
				<?php
					if ($jenjang != 'SMP/MTs'){
				?>
				$("#fieldE").attr('disabled','disabled');
				<?php
					}
				?>
				$("#jawaban").attr('disabled','disabled');
			}
		});
	});
</script>

<?php
if($this->session->status != 'guru'){
?>
<script type="text/javascript">
    $(document).ready(function(){
        $('#mapel').change(function(){
            var id_mapel=$(this).val();
			$("#guru").find('option').remove().end();
            $.ajax({
                url : "<?php echo base_url();?>admin/cari_guru",
                method : "POST",
                data : {id_mapel: id_mapel},
                async : false,
                dataType : 'json',
                success: function(data){
                    var i;
					$("#guru").append('<option value="">Pilih Guru...</option>');
                    for(i=0; i<data.length; i++){
						$("#guru").append('<option value="'+data[i].id_guru+'">'+data[i].nama+'</option>');
                    }
                }
            });
        });
    });
</script>
<?php
}
if ($this->session->flashdata('soal')) { ?>
  <script>
    Swal.fire('Sukses!', 'Soal berhasil ditambahkan', 'success');
  </script>  
<?php
}
?>

<!-- CK Editor -->
<script src="<?= base_url('./../assets/adminlte/bower_components/ckeditor/ckeditor.js');?>"></script>