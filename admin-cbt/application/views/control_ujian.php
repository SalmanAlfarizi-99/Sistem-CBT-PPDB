<div class="content-wrapper">
    <section class="content-header">
        <h1 class="text-center">Control Ujian | <small>Kelas <?=$kelas['kode_kelas'];?> | <?=$kelas['kelas'];?></small></h1>
    </section>

    <section class="content">
        <div class="box box-info box-solid">
			<?php
			if (!isset($id_ujian)) {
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
								<button class="btn btn-reset<?=$n->id_siswa;?> btn-xs btn-danger"><i class="fa fa-trash"></i> Reset Ujian</button>
							</td>
                            <script>
                                $(document).ready(function(){
                                    $('.btn-reset<?=$n->id_siswa;?>').on('click', function(){
                                        Swal.fire({
                                            title: 'Hapus Nilai',
                                            text: 'Anda yakin akan mereset peserta ujian tersebut ?',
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

});
</script>