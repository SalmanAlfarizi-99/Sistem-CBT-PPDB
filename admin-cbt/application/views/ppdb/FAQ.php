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
                <form action="admin/act_ppdb_FAQ" enctype="multipart/form-data" method="POST">
				<?php
				foreach($FAQ as $F){
				?>
                    <div class="col-md-12 form-group">
                        <label for="Intro">Intro :</label>
                        <textarea id="fieldFAQ" name="FAQ" required=""><?= $F->FAQ;?></textarea>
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
    CKEDITOR.replace('fieldFAQ')
})
</script>

<?php
if ($this->session->flashdata('FAQ')) { ?>
  <script>
    Swal.fire('Sukses!', 'FAQ berhasil diupdate', 'success');
  </script>  
<?php
}
?>

<!-- CK Editor -->
<script src="<?= base_url('./../assets/adminlte/bower_components/ckeditor/ckeditor.js');?>"></script>