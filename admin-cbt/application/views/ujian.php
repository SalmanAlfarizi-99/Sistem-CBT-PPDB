<div class="content-wrapper">
    <section class="content-header">
        <h1 class="text-center">Ujian</h1>
    </section>
    <section class="content">
        <div class="box box-warning">
            <div class="box-header with-border">
                <button class="btn btn-sm btn-flat btn-success" data-toggle="modal" data-target="#tambahUjian"><i class="fa fa-plus"></i> Tambah Ujian</button>
                <button class="btn btn-sm btn-flat btn-danger hapus_semua"><i></i> Hapus Terpilih</button>
                <div class="modal fade" id="tambahUjian">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title"><i class="fa fa-list"></i> Tambah Ujian</h4>
                            </div>
                            <div class="modal-body">
                                <form action="admin/tambah_ujian" method="POST">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label for="NamaUjian">Nama Ujian :</label>
                                            <input type="text" name="nmujian" class="form-control" placeholder="Masukkan Nama Ujian" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="Kelas">Kelas : </label>
                                                <div class="input-group">
                                                <?php 
                                                $s = 0;
                                                foreach ($listkelas as $lk) { ?>
                                                  <span class="input-group-addon">
                                                    <input name="kelas[]" id="pilihkelas" type="checkbox" aria-label="..." value="<?= $lk->id_kelas;?>">
                                                    <?= $lk->kelas;?>
                                                  </span>
                                                  
                                                <?php
                                                $s++;
                                                if ($s == 7){
                                                    ?>
                                                    </div><!-- /input-group -->
                                                    <div class="input-group">
                                                    <?php
                                                    $s = 0;
                                                }
                                                } ?>
                                                </div><!-- /input-group -->
                                        </div>
                                        <div class="form-group">
                                            <label for="Mapel">Mata Pelajaran :</label>
                                            <select name="mapel" id="mapel" class="form-control" required>
                                                <option value="">Pilih Mapel...</option>
												<?php foreach($listmapel as $lm){ ?>
												<option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
												<?php } ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="Guru">Guru :</label>
                                            <select id="guru" name="guru" class="form-control" required>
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
                                        <div class="form-group">
                                            <label for="Waktu">Waktu :</label>
                                            <input type="text" name="waktu" class="form-control waktu_mode_nonujian" placeholder="Menit" required>
                                            <input type="text" name="waktu" class="form-control waktu_mode_ujian" placeholder="Waktu Nonaktif" value="0" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="Tanggal">Tanggal Mulai :</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                                <input type="text" name="tanggalmulai" class="form-control pull-right" id="tanggalmulaiujian" placeholder="Pilih Tanggal Mulai" required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="Tanggal">Tanggal Berakhir :</label>
                                            <div class="input-group date">
                                                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                                <input type="text" name="tanggalberakhir" class="form-control pull-right" id="tanggalberakhirujian" placeholder="Pilih Tanggal Berakhir" required>
                                            </div>
                                        </div>
										<br/><p>Rule Ujian :</p>
										<div class="form-group row">
											<label for="EnablingEssay" class="col-sm-4 control-label">Dengan Soal Essay :</label>
											<div class="col-sm-8">
												<label class="radio-inline">
													<input type="radio" name="enablingessay" value="1" checked> Ya
												</label>
												<label class="radio-inline">
													<input type="radio" name="enablingessay" value="0" checked> Tidak
												</label>
											</div>
										</div>
										<div class="form-group row">
											<label for="AcakSoal" class="col-sm-4 control-label">Acak Soal :</label>
											<div class="col-sm-8">
												<label class="radio-inline">
													<input type="radio" name="acaksoal" value="1" checked> Ya
												</label>
												<label class="radio-inline">
													<input type="radio" name="acaksoal" value="0"> Tidak
												</label>
											</div>
										</div>
										<div class="form-group row">
											<label for="AcakJawaban" class="col-sm-4 control-label">Acak Jawaban :</label>
											<div class="col-sm-8">
												<label class="radio-inline">
													<input type="radio" name="acakjawaban" value="1" checked> Ya
												</label>
												<label class="radio-inline">
													<input type="radio" name="acakjawaban" value="0"> Tidak
												</label>
											</div>
										</div>
										<div class="form-group row">
											<label for="TampilNilai" class="col-sm-4 control-label">Tampilkan Nilai di Akhir :</label>
											<div class="col-sm-8">
												<label class="radio-inline">
													<input type="radio" name="tampilnilai" value="1"> Ya
												</label>
												<label class="radio-inline">
													<input type="radio" name="tampilnilai" value="0" checked> Tidak
												</label>
											</div>
										</div>
										<div class="form-group row">
											<label for="ModeUjian" class="col-sm-4 control-label">Mode Ujian/Ulangan :</label>
											<div class="col-sm-8">
												<label class="radio-inline">
													<input class="mode_ujian" type="radio" name="modeujian" value="1"> Ya
												</label>
												<label class="radio-inline">
													<input class="mode_ujian" type="radio" name="modeujian" value="0" checked> Tidak
												</label>
											</div>
										</div>
										<div class="form-group row">
											<label for="BlokirUjian" class="col-sm-4 control-label">Blokir Telat Ujian :</label>
											<div class="col-sm-8">
												<label class="radio-inline">
													<input class="blokir_ujian" type="radio" name="blokirujian" value="0" checked> Ya
												</label>
												<label class="radio-inline">
													<input class="blokir_ujian" type="radio" name="blokirujian" value="1"> Tidak
												</label>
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
            <div class="box-body table-responsive">

                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
							<th><input type="checkbox" class="selectAll"/></th>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Mapel</th>
                            <th>Guru</th>
                            <th>Waktu</th>
                            <th>Mulai</th>
                            <th>Berakhir</th>
                            <th>Jumlah Soal</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
						$a = 0;
                        foreach ($listujian as $lu) {
							$id_kelas = explode(",", $lu->id_kelas);
							$count_idkel = count($id_kelas);
							sort($id_kelas);
						?>
                        <tr>
							<td><div class="hidden"><?=$lu->id_ujian;?></div></td>
                            <td><?=$no++;?>.</td>
                            <td><?=$lu->nama_ujian;?></td>
                            <td><?=$lu->kelas;?></td>
                            <td><?=$lu->mapel;?></td>
                            <td><?=$lu->nama;?></td>
                            <td><?=$lu->waktu;?> Menit</td>
                            <td><?=$lu->tanggalmulai;?></td>
                            <td><?=$lu->tanggalberakhir;?></td>
                            <td><?=$lu->jumlahsoal;?> Essay</td>
                            <td>
                                <a href="<?php echo base_url();?>pilihsoal/<?=$lu->kode_kelas;?>/<?=$lu->id_mapel;?>/<?=$lu->id_ujian;?>" class="btn btn-xs btn-success"><i class="fa fa-check"></i> Pilih Soal PG</a> &nbsp;
                                <?php if ($lu->enablingessay == 1) {?>
								<a href="<?php echo base_url();?>pilihsoalessay/<?=$lu->kode_kelas;?>/<?=$lu->id_mapel;?>/<?=$lu->id_ujian;?>" class="btn btn-xs btn-success"><i class="fa fa-check"></i> Pilih Soal Essay</a> &nbsp;
								<?php }?>
                                <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#edit<?=$lu->id_ujian;?>"><i class="fa fa-edit"></i> Edit</button> &nbsp;
                                <button class="btn btn-xs btn-danger" data-toggle="modal" data-target="#hapusujian<?=$lu->id_ujian;?>"><i class="fa fa-trash"></i> Hapus</button>
                                <a href="<?=base_url("cetak_nilai/".$lu->id_ujian);?>" class="btn btn-xs btn-success" data-toggle="modal"><i class="fa fa-print"></i> Cetak Nilai</button>
                                <a href="<?=base_url("cetak_analisis_butir_soal/".$lu->id_ujian);?>" class="btn btn-xs btn-danger" data-toggle="modal"><i class="fa fa-pie-chart"></i> Cetak Analisis</button>
                                <!--a href="<?//=base_url("control_ujian/".$lu->id_ujian."/".$lu->id_mapel."/".$lu->kode_kelas);?>" class="btn btn-xs btn-success" data-toggle="modal"><i class="fa fa-print"></i> Cetak Nilai</button-->
                            </td>
                        </tr>
                        <div class="modal fade" id="edit<?=$lu->id_ujian;?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title"><i class="fa fa-list"></i> Edit Ujian</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form action="admin/edit_ujian/<?=$lu->id_ujian;?>" method="POST">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="NamaUjian">Nama Ujian :</label>
                                                    <input type="text" name="nmujian" class="form-control" placeholder="Masukkan Nama Ujian" value="<?=$lu->nama_ujian;?>" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="Kelas">Kelas :</label>
                                                        <div class="input-group">
                                                        <?php 
                                                        $s = 0;
														$d = 0;
                                                        foreach ($listkelas as $lk) { ?>
                                                          <span class="input-group-addon">
                                                            <input name="kelas[]" id="pilihkelas" type="checkbox" aria-label="..." value="<?php
                                                            echo $lk->id_kelas;
                                                            if ($lk->id_kelas == $id_kelas[$d]) {
                                                                echo '" checked=""';
																$d++;
																if ($d == $count_idkel) {
																	$d = 0;
																}
                                                            }else {
                                                                echo '"';
                                                            }
															?>>
                                                            <?= $lk->kelas;?>
                                                          </span>
                                                            <?php
                                                            $s++;
                                                            if ($s == 7){
                                                                ?>
                                                                </div>
                                                                <div class="input-group">
                                                                <?php
                                                                $s = 0;
                                                            }
                                                        }
														?>
                                                        </div><!-- /input-group -->
                                                </div>
                                                <div class="form-group">
                                                    <label for="Mapel">Mata Pelajaran :</label>
                                                    <select name="mapel" id="mapeledit<?= $no;?>" class="form-control" required>
                                                        <option value="<?=$lu->id_mapel;?>"><?=$lu->mapel;?></option>
														<?php foreach($listmapel as $lm){ ?>
														<option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
														<?php } ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="Guru">Guru :</label>
                                                    <select id="guruedit<?= $no;?>" name="guru" class="form-control" required>
                                                        <option value="<?=$lu->id_guru;?>"><?=$lu->nama;?></option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="Waktu">Waktu :</label>
                                                    <input type="text" name="waktu" class="form-control waktu_mode_nonujian" placeholder="Menit" value="<?=$lu->waktu;?>" required>
                                                    <input type="text" name="waktu" class="form-control waktu_mode_ujian" placeholder="Waktu Nonaktif" value="0" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="Tanggal">Tanggal Mulai :</label>
                                                    <div class="input-group date">
                                                        <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                                        <input type="text" name="tanggalmulai" class="form-control pull-right" id="tanggalmulaiujianedit<?=$lu->id_ujian;?>" placeholder="Pilih Tanggal" value="<?=$lu->tanggalmulai;?>" required>
                                                    </div>
                                                    <script>
                                                        $(document).ready(function(){
                                                            $('#tanggalmulaiujianedit<?=$lu->id_ujian;?>').datetimepicker({
																format: 'YYYY-MM-DD HH:mm:ss'
                                                            });
                                                        });
                                                    </script>
                                                </div>
                                                <div class="form-group">
                                                    <label for="Tanggal">Tanggal Berakhir :</label>
                                                    <div class="input-group date">
                                                        <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                                                        <input type="text" name="tanggalberakhir" class="form-control pull-right" id="tanggalberakhirujianedit<?=$lu->id_ujian;?>" placeholder="Pilih Tanggal" value="<?=$lu->tanggalberakhir;?>" required>
                                                    </div>
                                                    <script>
                                                        $(document).ready(function(){
                                                            $('#tanggalberakhirujianedit<?=$lu->id_ujian;?>').datetimepicker({
																format: 'YYYY-MM-DD HH:mm:ss'
                                                            });
                                                        });
                                                    </script>
                                                </div>
												<br/><p>Rule Ujian :</p>
												<div class="form-group row">
													<label for="EnablingEssay" class="col-sm-4 control-label">Dengan Soal Essay :</label>
													<div class="col-sm-8">
														<label class="radio-inline">
															<input type="radio" name="enablingessay" value="1" <?php if ($lu->enablingessay == 1){echo 'checked';}?>> Ya
														</label>
														<label class="radio-inline">
															<input type="radio" name="enablingessay" value="0" <?php if ($lu->enablingessay != 1){echo 'checked';}?>> Tidak
														</label>
													</div>
												</div>
												<div class="form-group row">
													<label for="AcakSoal" class="col-sm-4 control-label">Acak Soal :</label>
													<div class="col-sm-8">
														<label class="radio-inline">
															<input type="radio" name="acaksoal" value="1" <?php if ($lu->acaksoal == 1){echo 'checked';}?>> Ya
														</label>
														<label class="radio-inline">
															<input type="radio" name="acaksoal" value="0" <?php if ($lu->acaksoal != 1){echo 'checked';}?>> Tidak
														</label>
													</div>
												</div>
												<div class="form-group row">
													<label for="AcakJawaban" class="col-sm-4 control-label">Acak Jawaban :</label>
													<div class="col-sm-8">
														<label class="radio-inline">
															<input type="radio" name="acakjawaban" value="1" <?php if ($lu->acakjawaban == 1){echo 'checked';}?>> Ya
														</label>
														<label class="radio-inline">
															<input type="radio" name="acakjawaban" value="0" <?php if ($lu->acakjawaban != 1){echo 'checked';}?>> Tidak
														</label>
													</div>
												</div>
												<div class="form-group row">
													<label for="TampilNilai" class="col-sm-4 control-label">Tampilkan Nilai di Akhir :</label>
													<div class="col-sm-8">
														<label class="radio-inline">
															<input type="radio" name="tampilnilai" value="1" <?php if ($lu->tampil_nilai == 1){echo 'checked';}?>> Ya
														</label>
														<label class="radio-inline">
															<input type="radio" name="tampilnilai" value="0" <?php if ($lu->tampil_nilai != 1){echo 'checked';}?>> Tidak
														</label>
													</div>
												</div>
												<div class="form-group row">
													<label for="ModeUjian" class="col-sm-4 control-label">Mode Ujian/Ulangan :</label>
													<div class="col-sm-8">
														<label class="radio-inline">
															<input class="mode_ujian" type="radio" name="modeujian" value="1" <?php if ($lu->mode_ujian == 1){echo 'checked';}?>> Ya
														</label>
														<label class="radio-inline">
															<input class="mode_ujian" type="radio" name="modeujian" value="0" <?php if ($lu->mode_ujian != 1){echo 'checked';}?>> Tidak
														</label>
													</div>
												</div>
												<div class="form-group row">
													<label for="BlokirUjian" class="col-sm-4 control-label">Blokir Telat Ujian :</label>
													<div class="col-sm-8">
														<label class="radio-inline">
															<input class="blokir_ujian" type="radio" name="blokirujian" value="0" <?php if ($lu->blokir_ujian != 1){echo 'checked';}?>> Ya
														</label>
														<label class="radio-inline">
															<input class="blokir_ujian" type="radio" name="blokirujian" value="1" <?php if ($lu->blokir_ujian == 1){echo 'checked';}?>> Tidak
														</label>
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
                        <div class="modal fade" id="hapusujian<?=$lu->id_ujian;?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title"><i class="fa fa-trash"></i> Hapus Ujian</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="box-body">
                                            <h4>Anda yakin akan menghapus ujian <?=$lu->nama_ujian;?>?</h4>
                                            <p class="text-danger">*Menghapus ujian terpilih akan menghapus semua data yang terkait seperti nilai dan yang lainnya...</p>
                                        </div>
                                        <div class="box-footer">
                                            <a href="<?= base_url('admin/hapus_ujian/'.$lu->id_ujian);?>" class="btn btn-danger">Ya</a> &nbsp;
                                            <button class="btn btn-default" data-dismiss="modal">Tidak</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
					<?php
						if($this->session->status != 'guru'){ ?>
					<script>
					$(document).ready(function(){

						$('#mapeledit<?= $no;?>').change(function(){
							var id_mapel=$(this).val();
							$("#guruedit<?= $no;?>").find('option').remove().end();
							$.ajax({
								url : "<?php echo base_url();?>admin/cari_guru",
								method : "POST",
								data : {id_mapel: id_mapel},
								async : false,
								dataType : 'json',
								success: function(data){
									var i;
									for(i=0; i<data.length; i++){
										$("#guruedit<?= $no;?>").append('<option value="'+data[i].id_guru+'">'+data[i].nama+'</option>');
									}
								}
							});
						});
					});
					<?php
					}
					?>
					</script>
                    <?php $a++;} ?>
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</div>

<script>
$(document).ready(function(){

<?php
	if($this->session->status != 'guru'){ ?>
	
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
	$('#mapeledit').change(function(){
		var id_mapel=$(this).val();
		$("#guruedit").find('option').remove().end();
		$.ajax({
			url : "<?php echo base_url();?>admin/cari_guru",
			method : "POST",
			data : {id_mapel: id_mapel},
			async : false,
			dataType : 'json',
			success: function(data){
				var i;
				for(i=0; i<data.length; i++){
					$("#guruedit").append('<option value="'+data[i].id_guru+'">'+data[i].nama+'</option>');
				}
			}
		});
	});
<?php
}
?>
    $('#pilihkelas').on('change', function(){
        var id = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?=base_url("admin/mapel_by_kelas/");?>'+id,
            dataType: 'json',
            success: function(data){
                var html = '';
                for (var i = 0; i < data.length; i++) {
                    html += '<option value="'+data[i].id_mapel+'">'+data[i].mapel+'</option>';
                }
                if (data) {
                    $('#mapel').html(html);
                }
                 if (data == '') {
                     var html = '<option>-- Belum Ada Soal --</option>';
                     $('#mapel').html(html);
                 }
            }
        })
    });
    $('#editkelas').on('change', function(){
        var id = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?=base_url("admin/mapel_by_kelas/");?>'+id,
            dataType: 'json',
            success: function(data){
                var html = '';
                for (var i = 0; i < data.length; i++) {
                    html += '<option value="'+data[i].id_mapel+'">'+data[i].mapel+'</option>';
                }
                if (data) {
                    $('#mapeledit').html(html);
                }
                 if (data == '') {
                     var html = '<option>-- Belum Ada Soal --</option>';
                     $('#mapeledit').html(html);
                 }
            }
        })
    });
    $('#tanggalmulaiujian').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss'
    });
    $('#tanggalberakhirujian').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss'
    });
    $('#datepicker_from').datetimepicker({
		format: 'YYYY-MM-DD'
    });
    $('#datepicker_to').datetimepicker({
		format: 'YYYY-MM-DD'
    });
    var Table = $('.table').DataTable({  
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
			Table.rows(  ).select();        
		} else {
			Table.rows(  ).deselect(); 
		}
	});
	$('.hapus_semua').click(function(){
		var data = Table.rows( { selected: true } ).data().pluck(0).toArray();
		var status = [];
		for(var i=0; i < data.length; i++) {
		 data[i] = data[i].replace(/[^0-9]/g, '');
		 status[i] = 'Tolak Ujian';
		}

		if(data.length > 0){
			$.ajax({
				url : "<?= base_url('admin/hapus_bnyk_ujian');?>",
				method : "POST",
				data : { id_ujian: data , status: status },
				async : false,
				dataType : 'json',
				success: function(data){
					Swal.fire('Sukses!', 'Beberapa ujian berhasil dihapus', 'success');
					location.reload();
				}
			});
		}else {
			Swal.fire('Error!', 'Silakkan pilih setidaknya 1 ujian', 'warning');
		}
		
	});
	
	$('.waktu_mode_ujian').css({"display": "none"});
	$(".waktu_mode_ujian").attr('disabled','disabled');
	$('.mode_ujian').on('change', function () {
        var radiosSmoking = document.getElementsByName('modeujian');
        if (radiosSmoking[0].checked) {
			$(".waktu_mode_nonujian").attr('disabled','disabled');
			// $(".waktu_mode_ujian").removeAttr('disabled');			
			$('.waktu_mode_ujian').css({"display": "block"});
			$('.waktu_mode_nonujian').css({"display": "none"});
        } else if (radiosSmoking[1].checked) {
			$(".waktu_mode_ujian").attr('disabled','disabled');
			$(".waktu_mode_nonujian").removeAttr('disabled');			
			$('.waktu_mode_ujian').css({"display": "none"});
			$('.waktu_mode_nonujian').css({"display": "block"});
        }
    });
	
	
	// $.fn.dataTable.ext.search.push(
    // function (settings, data, dataIndex) {
        // var FilterStart = $('#date-label-from').val();
        // var FilterEnd = $('#date-label-to').val();
        // var DataTableStart = data[7].trim();
        // var DataTableEnd = data[8].trim();
        // if (FilterStart == '' || FilterEnd == '') {
            // return true;
        // }
        // if (DataTableStart >= FilterStart && DataTableEnd <= FilterEnd){
            // return true;
        // }
        // else {
            // return false;
        // }
        
    // });
 // $('#datepicker_from').change(function (e) {
        // Table.draw();

    // });
    // $('#datepicker_to').change(function (e) {
          // Table.draw();

    // });
})
</script>