<div class="content-wrapper">
    <section class="content-header">
        <h1 class="text-center"><?=$judul;?> | <small>Kelas <?=$kelas['kode_kelas'];?> | <?=$kelas['kelas'];?></small></h1>
    </section>

    <section class="content">
        <div class="box box-info box-solid">
			<?php
			if (!isset($id_ujian)) {
			?>
            <div class="box-header with-border">
                <form class="form-inline">
                    <div class="form-group">
                        <label for="MataPelajaran">Mata Pelajaran :</label>
                        <select id="pilihmapel" class="form-control">
                            <option selected>Pilih Mata Pelajaran...</option>
                            <?php foreach($listmapel as $lm){ ?>
                            <option value="<?= $lm->id_mapel;?>"><?= $lm->mapel;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="Guru">Guru :</label>
                        <select id="pilihguru" class="form-control">
                            <option selected>Pilih Guru...</option>
							<?php
								if($this->session->status == 'guru'){ ?>
							<option value="<?= $this->session->id;?>"><?= $this->session->nama;?></option>
								<?php
								}
							?>
                        </select>
                    </div>
                </form>
            </div>
			<div class="box-body">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Ujian</th>
                            <!--th>Rata-Rata</th-->
                            <th>Tanggal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="datanilai">
                        <?php
                        $no = 1;
                        if (!empty($listujian_by)) {
                        foreach($listujian_by as $lub){ ?>
                        <tr>
                            <td><?=$no++;?></td>
                            <td><?=$lub->nama_ujian;?></td>
                            <!--td><?//=$lub->rata2;?></td-->
                            <td><?=date('Y-m-d', strtotime($lub->tanggalmulai));?></td>
                            <td>
								<a href="<?=base_url("nilai/".$kelas['id_kelas']."/".$mapel."/".$id_guru."/".$lub->id_ujian);?>" class="btn btn-hapus<?=$lub->id_ujian;?> btn-xs btn-warning"><i class="fa fa-users"></i></button></a>
								&nbsp;
								<a href="<?=base_url("hapus_banyak_nilai/".$kelas['id_kelas']."/".$lub->id_ujian);?>" class="btn btn-hapus<?=$lub->id_ujian;?> btn-xs btn-danger"><i class="fa fa-trash"></i></button></a>
								&nbsp;
								<a href="<?=base_url("cetak_nilai/".$lub->id_ujian);?>" class="btn btn-print<?=$lub->id_ujian;?> btn-xs btn-success"><i class="fa fa-print"></i></button></a>
								&nbsp;
								<a href="<?=base_url("cetak_analisis_butir_soal/".$lub->id_ujian);?>" class="btn btn-print<?=$lub->id_ujian;?> btn-xs btn-default"><i class="fa fa-pie-chart"></i></button></a>
							</td>
                        </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
			<?php
			}else {
			?>
            <div class="box-body">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Mapel</th>
                            <th>Nilai</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="datanilai">
                        <?php
                        $no = 1;
                        if (!empty($nilai)) {
                        foreach($nilai as $n){ ?>
                        <tr>
                            <td><?=$no++;?></td>
                            <td><?=$n->nis;?></td>
                            <td><?=$n->nama;?></td>
                            <td><?=$n->mapel;?></td>
                            <td><?=$n->nilai;?></td>
                            <td>
								<button class="btn btn-cetak<?=$n->id_siswa;?> btn-xs btn-success"><i class="fa fa-print"></i></button>
								<button class="btn btn-hapus<?=$n->id_siswa;?> btn-xs btn-danger"><i class="fa fa-trash"></i></button>
							</td>
                            <script>
                                $(document).ready(function(){
                                    $('.btn-cetak<?=$n->id_siswa;?>').on('click', function(){
                                        Swal.fire({
                                            title: 'Cetak Nilai',
                                            text: 'Cetak Nilai <?=$n->nama;?> Sekarang ?',
                                            type: 'question',
                                            showCancelButton: true,
                                            confirmButtonText: 'Cetak'
                                        }).then((result) => {
                                            if (result.value) {
                                            location.href='<?=base_url("admin/cetak_nilai/".$n->id_ujian."/".$n->id_siswa);?>';
                                            }
                                        })
                                    })
                                    $('.btn-hapus<?=$n->id_siswa;?>').on('click', function(){
                                        Swal.fire({
                                            title: 'Hapus Nilai',
                                            text: 'Anda yakin akan menghapus nilai tersebut ?',
                                            type: 'question',
                                            showCancelButton: true,
                                            confirmButtonText: 'Hapus'
                                        }).then((result) => {
                                            if (result.value) {
                                            location.href='<?=base_url("admin/hapus_nilai/".$n->id_ujian."/".$n->id_siswa);?>';
                                            }
                                        })
                                    })
                                })
                            </script>
                        </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
			<?php
			}
			?>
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
$(document).ready(function(){
    $('#pilihguru').on('change', function(){
		var id_mapel = $('#pilihmapel').val();
        var id = $(this).val();
        location.href = '<?=base_url("nilai/".$kelas['id_kelas']."/");?>'+id_mapel+'/'+id;
    });
    $('.table').DataTable({
        dom: 'Bfrtip',
        buttons: ['csv', 'excel', 'pdf']
    });
<?php
if($this->session->status != 'guru'){
?>
	$('#pilihmapel').change(function(){
		var id_mapel=$(this).val();
		$("#pilihguru").find('option').remove().end();
		$.ajax({
			url : "<?php echo base_url();?>admin/cari_guru",
			method : "POST",
			data : {id_mapel: id_mapel},
			async : false,
			dataType : 'json',
			success: function(data){
				var i;
				$("#pilihguru").append('<option value="">Pilih Guru...</option>');
				for(i=0; i<data.length; i++){
					$("#pilihguru").append('<option value="'+data[i].id_guru+'">'+data[i].nama+'</option>');
				}
			}
		});
	});
<?php
}
?>
})
</script>