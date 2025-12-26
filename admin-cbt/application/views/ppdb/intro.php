<div class="content-wrapper">
    <section class="content-header">
        <h1 class="text-center">Intro PPDB</h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-header">
                <a href="<?= site_url('');?>" class="btn btn-sm btn-warning"><i class="fa fa-angle-left"></i>  Kembali</a>
            </div>
            <div class="box-body">
                <form action="admin/act_ppdb_intro" enctype="multipart/form-data" method="POST">
				<?php
				foreach($intro_ppdb as $ip){
				?>
                    <div class="col-md-6 form-group">
                        <label for="Header1">Header 1</label>
                        <input type="text" name="header_text1" class="form-control" placeholder="Tulis Disini" required="" value="<?= $ip->header_text;?>">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="Header2">Header 2</label>
                        <input type="text" name="header_text2" class="form-control" placeholder="Tulis Disini" required="" value="<?= $ip->header_text2;?>">
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="Intro">Intro :</label>
                        <textarea id="fieldintro" name="intro" required=""><?= $ip->intro;?></textarea>
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="Foto">Foto : <?= $ip->foto;?></label>
                        <input type="file" name="foto">
						<em>Untuk Kerapihan web, set resolusi foto di 1280x654, Ukuran Foto yang di sarankan Max 1 MB</em>
                    </div>
				<?php
				}
				?>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script async="defer">
$(function(){
    CKEDITOR.replace('fieldintro')
})
</script>

<?php
if ($this->session->flashdata('intro')) { ?>
  <script>
    Swal.fire('Sukses!', 'Intro berhasil diupdate', 'success');
  </script>  
<?php
}else if ($this->session->flashdata('gagal')){
?>
  <script>
    Swal.fire('Gagal!', 'File bukan termasuk File Photo', 'warning');
  </script>  
<?php
}
?>

<!-- CK Editor -->
<script src="<?= base_url('./../assets/adminlte/bower_components/ckeditor/ckeditor.js');?>"></script>