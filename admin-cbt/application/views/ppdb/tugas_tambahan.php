<div class="content-wrapper">

    <section class="content-header">
        <h1 class="text-center">
            Pengurus PPDB
        </h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-header with-border">
                
            </div>
            <div class="box-body">
                <table id="tabelGuru" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Guru</th>
                            <th>Tugas Tambahan</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($guru as $g){
                        ?>
                        <tr>
                            <td><?= $no++;?></td>
                            <td><?= $g->nama;?></td>
                            <td><?php if (!isset($g->tugas_tambahan)){ echo "Tidak Ada Tugas Tambahan"; }else{ echo $g->tugas_tambahan; }?></td>
                            <td>
                                <button type="button" data-toggle="modal" data-target="#pengurusguru<?= $g->id_guru;?>" class="btn btn-xs btn-warning" href="#"><i class="fa fa-edit"></i> Jadikan Pengurus</button> &nbsp;
                                <form action="<?= base_url('admin/beri_tugas_tambahan/'.$g->id_guru);?>" method="post"><input type="hidden" class="hidden" name="id_tugas_tambahan" value="0" /><input type="submit" class="btn btn-xs btn-danger" value="Batalkan Pengurus" /></form>
                            </td>
                        </tr>
                        <!-- Modal Edit Carousel -->
                        <div class="modal fade" id="pengurusguru<?= $g->id_guru;?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title"><i class="fa fa-user"></i> Jadikan Pengurus</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form action="<?= base_url('admin/beri_tugas_tambahan/'.$g->id_guru);?>" method="post" enctype="multipart/form-data">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="NamaGuru">Nama Guru :</label>
                                                    <input type="text" value="<?=$g->nama;?>" class="form-control" readonly>
                                                </div>
												<div class="form-group">
													<label for="TugasTambahan">Tugas Tambahan :</label>
													<select class="form-control" name="id_tugas_tambahan" required>
														<?php
														foreach($tugas_tambahan as $tt){
														?>
														<option value="<?= $tt->id_tugas_tambahan;?>"><?= $tt->tugas_tambahan;?></option>
														<?php } ?>
													</select>
												</div>
                                            </div>
                                            <div class="box-footer">
                                                <button type="submit" class="btn btn-success">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

<script>
$(function(){
    $('#tabelGuru').DataTable({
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
if ($this->session->flashdata('tugas_tambahan')) { ?>
  <script>
    Swal.fire(<?php echo $this->session->flashdata('tugas_tambahan');?>);
  </script>  
<?php
}
?>