<div class="content-wrapper">

    <section class="content-header">
        <h1 class="text-center">
            Sekolah
        </h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Sekolah</th>
                            <th>NPSN</th>
                            <th>Jenjang</th>
                            <th>Alamat Sekolah</th>
                            <th>Email</th>
                            <th>Telefon</th>
                            <th>Nomor Hp</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach($sekolah as $j){
                        ?>
                        <tr>
                            <td><?= $no++;?>.</td>
                            <td><?= $j->nama_sekolah;?></td>
                            <td><?= $j->npsn;?></td>
                            <td><?= $j->nama_jenjang;?></td>
                            <td><?= $j->alamat_sekolah;?></td>
                            <td><?= $j->email;?></td>
                            <td><?= $j->tlpn;?></td>
                            <td><?= $j->hp;?></td>
                            <td>
                                <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#editSekolah<?= $j->id_sekolah;?>"><i class="fa fa-edit"></i> Edit</button> &nbsp;
							</td>
                        </tr>
                        <!-- Modal Edit Sekolah -->
                        <div class="modal fade" id="editSekolah<?= $j->id_sekolah;?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Sekolah</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form action="<?= base_url('admin/edit_sekolah/'.$j->id_sekolah);?>" enctype="multipart/form-data" method="post" role="form">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="nama_sekolah">Nama Sekolah :</label>
                                                    <input type="text" name="nama_sekolah" class="form-control" value="<?= $j->nama_sekolah;?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="npsn">NPSN Sekolah :</label>
                                                    <input type="text" name="npsn" class="form-control" value="<?= $j->npsn;?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="alamat_sekolah">Alamat Sekolah :</label>
                                                    <input type="text" name="alamat_sekolah" class="form-control" value="<?= $j->alamat_sekolah;?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="email">Email :</label>
                                                    <input type="text" name="email" class="form-control" value="<?= $j->email;?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="tlpn">Telefon :</label>
                                                    <input type="text" name="tlpn" class="form-control" value="<?= $j->tlpn;?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="hp">Nomor Hp :</label>
                                                    <input type="text" name="hp" class="form-control" value="<?= $j->hp;?>">
                                                </div>
												<div class="form-group">
													<label for="Logo">Logo : <?= $j->logo;?></label>
													<input type="file" name="logo">
													<em>Untuk Kerapihan web, set resolusi foto di 400x400, Ukuran Foto yang di sarankan Max 1 MB</em>
												</div>
                                            </div>
                                            <div class="box-footer">
                                                <button type="submit" class="btn btn-success">Update</button>
                                            </div>
                                        </form>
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
    $('#tabelKelas').DataTable({
      'paging' : true,
      'lengthChange' : true,
      'searching' : true,
      'ordering' : true,
      'info' : true,
      'autoWidth' : false
    });
})
</script>