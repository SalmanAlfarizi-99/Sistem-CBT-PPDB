<div class="content-wrapper">
    <section class="content-header">
        <h1 class="text-center"><?=$title;?></h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-header">
                <a href="javascript:window.history.go(-1)" class="btn btn-sm btn-warning"><i class="fa fa-angle-left"></i>  Kembali</a>                
            </div>
            <div class="box-body">
                <form action="<?=base_url('admin/act_esoal/'.$soal->id_soal);?>" enctype="multipart/form-data" method="POST">
                    <div class="col-md-4 form-group">
                        <label for="MataPelajaran">Mata Pelajaran :</label>
                        <select id="mapel" name="mapel" class="form-control" required="">
                            <option value="<?=$soal->id_mapel;?>"><?=$soal->mapel;?></option>
                            <?php foreach($listmapel as $lm){ ?>
                            <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="MataPelajaran">Kelas :</label>
                        <select name="kelas" class="form-control" required="">
                            <option value="<?=$soal->kode_kelas;?>"><?=$soal->kode_kelas;?></option>
                            <?php foreach($listkelas as $lk){ ?>
                            <option value="<?= $lk->kode_kelas;?>"><?= $lk->kode_kelas;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="MataPelajaran">Guru :</label>
                        <select id="guru" name="guru" class="form-control" required="">
                            <option value="<?=$soal->id_guru;?>"><?=$soal->nama;?></option>
                        </select>
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="Soal">Soal :</label>
                        <textarea id="fieldSoal" name="soal" required=""><?=$soal->soal;?></textarea>
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="Media">Media :</label>
                        <input type="file" name="media">
                        <?php
                        $ex = explode(".", $soal->media);
                        $ex = strtolower(end($ex));
                        if ($ex == 'jpg' || $ex == 'png') { ?>
                            <img src="<?=base_url('./../media/'.$soal->media);?>" class="img-esoal">
                        <?php }
                        if($ex == 'mp3' || $ex == 'wav'){?>
                            <audio src="<?=base_url('./../media/'.$soal->media);?>" controls></audio>
                        <?php } ?>
						<p><em>*Untuk media support file untuk Gambar (.jpg, .png) dan untuk suara (.mp3, .wav)</em></p>
                    </div>
					<?php
					if (isset($soal->opsi_a)) {
					?>
                    <div class="col-md-6 form-group">
                        <label for="A">Opsi A</label>
                        <textarea id="fieldA" name="a" required=""><?=$soal->opsi_a;?></textarea>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="B">Opsi B</label>
                        <textarea id="fieldB" name="b" required=""><?=$soal->opsi_b;?></textarea>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="C">Opsi C</label>
                        <textarea id="fieldC" name="c" required=""><?=$soal->opsi_c;?></textarea>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="D">Opsi D</label>
                        <textarea id="fieldD" name="d" required=""><?=$soal->opsi_d;?></textarea>
                    </div>
					<?php 
					if ($jenjang != 'SMP/MTs'){
					?>
                    <div class="col-md-6 form-group">
                        <label for="E">Opsi E</label>
                        <textarea id="fieldE" name="e" required=""><?=$soal->opsi_e;?></textarea>
                    </div>
					<?php
					}
					?>
                    <div class="col-md-6 form-group">
                        <label for="Jawaban">Jawaban</label>
                        <select name="jawaban" id="" class="form-control" required="">
                            <option value="<?=$soal->jawaban;?>"><?=$soal->jawaban;?></option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
							<?php 
							if ($jenjang != 'SMP/MTs'){
							?>
                            <option value="E">E</option>
							<?php
							}
							?>
                        </select>
                    </div>
					<?php
					}
					?>
					<input type="hidden" name="typesoal" value='<?=$typesoal;?>'>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success">Simpan</button>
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
                    for(i=0; i<data.length; i++){
						$("#guru").append('<option value="'+data[i].id_guru+'">'+data[i].nama+'</option>');
                    }
                }
            });
        });
    });
</script>

<?php
if ($this->session->flashdata('soal')) { ?>
  <script>
    Swal.fire('Sukses!', 'Soal berhasil ditambahkan', 'success');
  </script>  
<?php
}
?>

<!-- CK Editor -->
<script src="<?= base_url('./../assets/adminlte/bower_components/ckeditor/ckeditor.js');?>"></script>