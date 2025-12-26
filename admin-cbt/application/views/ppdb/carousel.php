<div class="content-wrapper">

    <section class="content-header">
        <h1 class="text-center">
            Carousel
        </h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-header with-border">
                <button type="button" data-toggle="modal" data-target="#tambahCarousel" class="btn btn-sm btn-flat btn-success"><i class="fa fa-file-image-o"></i> Tambah Carousel</button>
                <!-- Modal Tambah Carousel -->
                <div class="modal fade" id="tambahCarousel">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title"><i class="fa fa-picture-o"></i> Tambah Data Carousel</h4>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('admin/tambah_carousel');?>" method="post" role="form" enctype="multipart/form-data">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label for="TextCarousel">Text Carousel :</label>
                                            <input type="text" name="text_carousel" class="form-control" placeholder="Masukkan Text Carousel...">
                                        </div>
										<div class="box-body">
											<div class="form-group">
												<label for="gambar_carousel">Gambar Carousel :</label>
												<input type="file" name="gambar_carousel">
												<em>Untuk Kerapihan web, set resolusi foto di 1280x654, Ukuran Foto yang di sarankan Max 1 MB</em>
											</div>
										</div>
                                    </div>
                                    <div class="box-footer">
                                        <button type="submit" class="btn btn-success">Tambah</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <table id="tabelCarousel" class="table table-bordered table-striped table-hover" id="tabelSiswa">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Text Carousel</th>
                            <th>Foto</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($carousel as $c){
                        ?>
                        <tr>
                            <td><?= $no++;?></td>
                            <td><?= $c->text_carousel;?></td>
                            <td><img class="img-responsive" width="150" src="<?= base_url('./../media/carousel/ppdb/'.$c->gambar_carousel);?>"></td>
                            <td>
                                <button type="button" data-toggle="modal" data-target="#editCarousel<?= $c->id_carousel;?>" class="btn btn-xs btn-warning" href="#"><i class="fa fa-edit"></i> Edit</button> &nbsp;
                                <button type="button" data-toggle="modal" data-target="#hapusCarousel<?= $c->id_carousel;?>" class="btn btn-xs btn-danger" href="#"><i class="fa fa-user-times"></i> Hapus</button> 
                            </td>
                        </tr>
                        <!-- Modal Edit Carousel -->
                        <div class="modal fade" id="editCarousel<?= $c->id_carousel;?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title"><i class="fa fa-user"></i> Edit Carousel</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form action="<?= base_url('admin/edit_carousel/'.$c->id_carousel);?>" method="post" enctype="multipart/form-data">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="TextCarousel">Text Carousel :</label>
                                                    <input type="text" name="text_carousel" value="<?=$c->text_carousel;?>" class="form-control">
                                                </div>
												<div class="box-body">
													<div class="form-group">
														<label for="gambar_carousel">Gambar Carousel : </label>
														<input type="file" name="gambar_carousel">
														<em>Gambar Saat ini :</em>
														<img class="img-responsive" width="150" src="<?= base_url('./../media/carousel/ppdb/'.$c->gambar_carousel);?>">
														<em>Untuk Kerapihan web, set resolusi foto di 1280x654, Ukuran Foto yang di sarankan Max 1 MB</em>
													</div>
												</div>
                                            </div>
                                            <div class="box-footer">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Hapus Carousel -->
                        <div class="modal fade" id="hapusCarousel<?= $c->id_carousel;?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title"><i class="fa fa-trash"></i> Hapus Carousel</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="box-body">
                                            <h4>Anda yakin untuk menghapus Carousel ini ?</h4>
                                        </div>
                                        <div class="box-footer">
                                            <a href="<?=base_url('admin/hapus_carousel/'.$c->id_carousel);?>" class="btn btn-danger">Ya</a> &nbsp;
                                            <button class="btn btn-default" data-dismiss="modal">Tidak</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- End Modal -->
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

<script>
$(function(){
    $('#tabelCarousel').DataTable({
      'paging' : true,
      'lengthChange' : true,
      'searching' : true,
      'ordering' : true,
      'info' : true,
      'autoWidth' : false
    });
})
</script>
<?php
if ($this->session->flashdata('carousel')) { ?>
  <script>
    Swal.fire(<?php echo $this->session->flashdata('carousel');?>);
  </script>  
<?php
}
?>