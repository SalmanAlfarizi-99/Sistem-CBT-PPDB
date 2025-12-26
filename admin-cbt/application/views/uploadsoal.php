<div class="content-wrapper">
    <section class="content-header">
		<?php foreach($sekolah as $ls){ ?>
		<?php $jenjang = $ls->nama_jenjang; ?>
        <h1 class="text-center">Upload Soal Jenjang <?php echo $jenjang;?></h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-header">
                <a href="<?= site_url('');?>" class="btn btn-sm btn-warning"><i class="fa fa-angle-left"></i>  Kembali</a>
            </div>
            <div class="box-body">
                <form action="admin/act_usoal" enctype="multipart/form-data" method="POST">
                    <div class="col-md-4 form-group">
                        <label for="MataPelajaran">Mata Pelajaran :</label>
                        <select id="mapel" name="mapel" class="form-control" required="">
                            <option value="">Pilih Mata Pelajaran...</option>
                            <?php foreach($listmapel as $lm){ ?>
                            <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="MataPelajaran">Kelas :</label>
                        <select name="kelas" class="form-control" required="">
                            <?php foreach($listkelas as $lk){ ?>
                            <option value="<?= $lk->kode_kelas;?>"><?= $lk->kode_kelas;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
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
                        <label for="UploadSoal">Upload Soal :</label>
                        <input type="file" name="uploadsoal">
                        <input type="hidden" name="jenjang" value="<?= $jenjang;?>">
                        <input type="hidden" name="tanggal" value="<?= date("Y-m-d");?>">
                    </div>
                    <div class="col-md-12 form-group">
					<?php
						if ($jenjang != 'SMP/MTs'){
					?>
						<a href="<?php echo base_url().'download/formatsoalsmasmk' ?>">Download Format Upload Soal</a>
					<?php }else{ ?>
						<a href="<?php echo base_url().'download/formatsoalsmpmts' ?>">Download Format Upload Soal</a>
					<?php }?>
						<p><em>*Save As Web Page Filtered jika soal sudah siap di upload dan compress dengan extensi zip, file yang benar akan berekstensi .zip</em></p>
						<!--p><em>**saat ini upload file belum mendukung karakter Bahasa Arab, silakkan tambahkan satu persatu di menu Tambah soal.</em></p-->
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
	<?php } ?>
    </section>
</div>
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
$sssssss = $this->session->flashdata('usoal');
if ($sssssss) { ?>
  <script>
    alert('<?=$sssssss;?>');
  </script>
<?php
}
?>

<!-- CK Editor -->
<script src="<?= base_url('./../assets/adminlte/bower_components/ckeditor/ckeditor.js');?>"></script>