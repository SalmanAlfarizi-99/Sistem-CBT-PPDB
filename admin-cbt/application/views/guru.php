    <div class="content-wrapper">

        <section class="content-header">
            <h1 class="text-center">
                Daftar Guru
            </h1>
        </section>

        <section class="content">
            <div class="box box-warning">
                <div class="box-header">
                    <button type="button" data-toggle="modal" data-target="#tambah-guru" class="btn btn-sm btn-flat btn-success"><i class="fa fa-user-plus"></i> Tambah Guru</button>
					<button class="btn btn-sm btn-flat btn-danger hapus_semua"><i></i> Hapus Terpilih</button>

                    <!-- Modal Tambah Guru -->
                    <div class="modal fade" id="tambah-guru">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title"><i class="fa fa-users"></i> Tambah Guru</h4>
                                </div>
                                <div class="modal-body">
                                    <form action="<?= base_url('admin/tambah_guru');?>" method="post" role="form">
                                        <div class="box-body">
                                            <div class="form-group">
                                                <label for="NamaGuru">Nama Guru :</label>
                                                <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Guru..." required>
                                            </div>
                                            <div class="form-group">
                                                <label for="NIP">NIP :</label>
                                                <input type="text" name="nip" class="form-control" maxlength="18" placeholder="Masukkan NIP...">
                                            </div>
                                            <div class="form-group">
                                                <label for="NUPTK">NUPTK :</label>
                                                <input type="text" name="nuptk" class="form-control" maxlength="18" placeholder="Masukkan NUPTK...">
                                            </div>
                                            <div class="form-group">
                                                <label for="MataPelajaran">Mata Pelajaran : </label>
                                                <select class="form-control" id="mapel" name="mapel[]" required>
                                                    <option selected>Pilih Mata Pelajaran...</option>
                                                    <?php foreach($listmapel as $lm){ ?>
                                                    <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                                                    <?php } ?>
                                                </select>
											</div>
											<div class="form-group">
                                                <select class="form-control" id="mapel" name="mapel[]" required>
                                                    <option selected>Pilih Mata Pelajaran...</option>
                                                    <?php foreach($listmapel as $lm){ ?>
                                                    <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                                                    <?php } ?>
                                                </select>
											</div>
											<div class="form-group">
                                                <select class="form-control" id="mapel" name="mapel[]" required>
                                                    <option selected>Pilih Mata Pelajaran...</option>
                                                    <?php foreach($listmapel as $lm){ ?>
                                                    <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                                                    <?php } ?>
                                                </select>
											</div>
											<div class="form-group">
                                                <select class="form-control" id="mapel" name="mapel[]" required>
                                                    <option selected>Pilih Mata Pelajaran...</option>
                                                    <?php foreach($listmapel as $lm){ ?>
                                                    <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                                                    <?php } ?>
                                                </select>
											</div>
											<div class="form-group">
                                                <select class="form-control" id="mapel" name="mapel[]" required>
                                                    <option selected>Pilih Mata Pelajaran...</option>
                                                    <?php foreach($listmapel as $lm){ ?>
                                                    <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="Alamat">Alamat :</label>
                                                <input type="text" name="alamat" class="form-control" placeholder="Masukkan Alamat...">
                                            </div>
                                            <div class="form-group">
                                                <label for="Telefon">Telefon :</label>
                                                <input type="text" name="tlfn" class="form-control" placeholder="Masukkan Nomor Telefon (Bisa di Kosongkan)...">
                                            </div>
                                            <div class="form-group">
                                                <label for="HP">Nomor HP :</label>
                                                <input type="text" name="hp" class="form-control" placeholder="Masukkan Nomor HP (Bisa di Kosongkan)...">
                                            </div>
                                            <div class="form-grou">
                                                <label for="Password">Password :</label>
                                                <input type="password" name="password" id="" class="form-control" placeholder="Masukkan Password Guru..." required>
                                            </div>
                                        </div>
                                        <div class="box-footer">
                                            <button type="submit" class="btn btn-success">Tambah</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div> <!-- End Modal Tambah Guru -->
                </div>

                <div class="box-body table-responsive">
                    <table id="tabelGuru" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th><input type="checkbox" class="selectAll"/></th>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>NUPTK</th>
                                <th>Mata Pelajaran</th>
                                <th>Alamat</th>
                                <th>Nomer HP</th>
                                <th>Login</th>
                                <th>#</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach($guru as $g){
								$id_mapel = explode(",", $g->mapel);
                            ?>
                            <tr>
                                <td><div class="hidden"><?= $g->id_guru;?></div></td>
                                <td><?= $no++;?>.</td>
                                <td><?= $g->nama;?></td>
                                <td><?= $g->nip;?></td>
                                <td><?= $g->nuptk;?></td>
                                <td><?= $g->nama_mapel;?></td>
                                <td><?= $g->alamat;?></td>
                                <td><?= $g->hp;?></td>
                                <td><button class="btn btn-xs btn-info" data-toggle="modal" data-target="#lihatLogin<?= $g->id_guru;?>"><i class="fa fa-eye"></i> Lihat</button></td>
                                <td>
                                    <button type="button" data-toggle="modal" data-target="#editGuru<?= $g->id_guru;?>" class="btn btn-xs btn-warning"><i class="fa fa-edit"></i> Edit</button> &nbsp;
                                    <button type="button" data-toggle="modal" data-target="#hapusGuru<?= $g->id_guru;?>" class="btn btn-xs btn-danger"><i class="fa fa-user-times"></i> Hapus</button>
                                </td>
                            </tr>
                                <!-- Modal Lihat Login Guru -->
                                <div class="modal fade" id="lihatLogin<?= $g->id_guru;?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button class="close" data-dismiss="modal">&times;</button>
                                                <h4 class="modal-title"><i class="fa fa-eye"></i> Informasi Login</h4>
                                            </div>
                                            <div class="modal-body">
												<div class="form-group">
													<label for="NIP">NIP :</label>
													<input type="text" name="nip" class="form-control" value="<?= $g->nip;?>" disabled>
												</div>
												<div class="form-group">
													<label for="NUPTK">NUPTK :</label>
													<input type="text" name="nuptk" class="form-control" value="<?= $g->nuptk;?>" disabled>
												</div>
                                                <div class="form-group">
                                                    <label for="Password">Password :</label>
                                                    <input type="text" value="<?= $g->password;?>" class="form-control" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal Edit Data Guru -->
                                <div id="editGuru<?= $g->id_guru;?>" class="modal fade">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h4 class="modal-title"><i class="fa fa-users"></i> Edit Data Guru</h4>
                                            </div>
                                            <div class="modal-body">
                                                <form action="<?= base_url('admin/edit_guru/'.$g->id_guru);?>" method="post" role="form">
                                                    <div class="box-body">
                                                        <div class="form-group">
                                                            <label for="NamaGuru">Nama :</label>
                                                            <input type="text" name="nama" id="" class="form-control" value="<?= $g->nama;?>" placeholder="Masukkan Nama Guru...">
                                                        </div>
														<div class="form-group">
															<label for="NIP">NIP :</label>
															<input type="text" name="nip" class="form-control" maxlength="18" value="<?= $g->nip;?>" placeholder="Masukkan NIP...">
														</div>
														<div class="form-group">
															<label for="NUPTK">NUPTK :</label>
															<input type="text" name="nuptk" class="form-control" maxlength="18" value="<?= $g->nuptk;?>" placeholder="Masukkan NUPTK...">
														</div>
                                                        <div class="form-group">
                                                            <label for="MataPelajaran">Mata Pelajaran :</label>
															<select class="form-control" name="mapel[]" required>
																<?php
																foreach($listmapel as $lm){
																?>
																<option value="<?= $lm->id_mapel;?>" <?php if($id_mapel[0] == $lm->id_mapel){echo "selected";}?>><?= $lm->mapel;?></option>
																<?php } ?>
															</select>
														</div>
                                                        <div class="form-group">
															<select class="form-control" name="mapel[]">
																<option>Pilih Mata Pelajaran...</option>
																<?php
																foreach($listmapel as $lm){
																?>
																<option value="<?= $lm->id_mapel;?>" <?php if($id_mapel[1] == $lm->id_mapel){echo "selected";}?>><?= $lm->mapel;?></option>
																<?php } ?>
															</select>
														</div>
                                                        <div class="form-group">
															<select class="form-control" name="mapel[]">
																<option>Pilih Mata Pelajaran...</option>
																<?php
																foreach($listmapel as $lm){
																?>
																<option value="<?= $lm->id_mapel;?>" <?php if($id_mapel[2] == $lm->id_mapel){echo "selected";}?>><?= $lm->mapel;?></option>
																<?php } ?>
															</select>
														</div>
                                                        <div class="form-group">
															<select class="form-control" name="mapel[]">
																<option>Pilih Mata Pelajaran...</option>
																<?php
																foreach($listmapel as $lm){
																?>
																<option value="<?= $lm->id_mapel;?>" <?php if($id_mapel[3] == $lm->id_mapel){echo "selected";}?>><?= $lm->mapel;?></option>
																<?php } ?>
															</select>
														</div>
                                                        <div class="form-group">
															<select class="form-control" name="mapel[]">
																<option>Pilih Mata Pelajaran...</option>
																<?php
																foreach($listmapel as $lm){
																?>
																<option value="<?= $lm->id_mapel;?>" <?php if($id_mapel[4] == $lm->id_mapel){echo "selected";}?>><?= $lm->mapel;?></option>
																<?php } ?>
															</select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="Alamat">Alamat :</label>
                                                            <input type="text" name="alamat" value="<?=$g->alamat;?>" class="form-control" placeholder="Masukkan Alamat...">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="Telefon">Telefon :</label>
                                                            <input type="text" name="tlfn" value="<?=$g->tlfn;?>" class="form-control" placeholder="Masukkan Nomor Telefon (Bisa di Kosongkan)...">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="HP">Nomor HP :</label>
                                                            <input type="text" name="hp" value="<?=$g->hp;?>" class="form-control" placeholder="Masukkan Nomor HP (Bisa di Kosongkan)...">
                                                        </div>
                                                        <div class="form-grou">
                                                            <label for="Password">Password :</label>
                                                            <input type="password" name="password" value="<?=$g->password;?>" class="form-control" placeholder="Masukkan Password Guru...">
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
                                <!-- Modal Hapus Data Guru -->
                                <div class="modal fade" id="hapusGuru<?= $g->id_guru;?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button class="close" data-dismiss="modal">&times;</button>
                                                <h4 class="modal-title"><i class="fa fa-trash"></i> Hapus Data Guru</h4>
                                            </div>
                                            <div class="modal-body">
                                                <div class="box-body">
                                                    <h4>Anda yakin akan menghapus <b><?= $g->nama;?></b> ?</h4>
                                                    <p class="text-danger">*Menghapus data terpilih dapat menghapus semua data yang terkait seperti soal dan lainnya...</p>
                                                </div>
                                                <div class="box-footer">
                                                    <a href="<?= base_url('admin/hapus_guru/'.$g->id_guru);?>" class="btn btn-danger">Ya</a> &nbsp;
                                                    <button class="btn btn-default" data-dismiss="modal">Tidak</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- End Modal-->
                            <?php } ?>
                        </tbody>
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
$(document).ready(function() {
   var tabelGuru = $('#tabelGuru').DataTable({  
	  'columnDefs': [
         {
            'targets': 0,
            'orderable': false,
			'className': 'select-checkbox',
            'checkboxes': {
               'selectRow': true
            }
         }
      ],
      'select': {
         'style': 'multi'
      },
      'order': [[1, 'asc']]
	});
	$(".selectAll").on( "click", function(e) {
		if ($(this).is( ":checked" )) {
			tabelGuru.rows(  ).select();        
		} else {
			tabelGuru.rows(  ).deselect(); 
		}
	});
	$('.hapus_semua').click(function(){
		var data = tabelGuru.rows( { selected: true } ).data().pluck(0).toArray();
		var status = [];
		for(var i=0; i < data.length; i++) {
		 data[i] = data[i].replace(/[^0-9]/g, '');
		 status[i] = 'Tolak Siswa';
		}

		if(data.length > 0){
			$.ajax({
				url : "<?= base_url('admin/hapus_bnyk_guru');?>",
				method : "POST",
				data : { id_guru: data , status: status },
				async : false,
				dataType : 'json',
				success: function(data){
					Swal.fire('Sukses!', 'Beberapa guru berhasil dihapus', 'success');
					location.reload();
				}
			});
		}else {
			Swal.fire('Error!', 'Silakkan pilih setidaknya 1 guru', 'warning');
		}
	});
});
</script>
    