<div class="content-wrapper">

    <section class="content-header">
        <h1 class="text-center">
            Lihat Calon Siswa
        </h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-body table-responsive">
                <table id="tabelSiswa" class="dataTables_length table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th><input type="checkbox" class="selectAll"/></th>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>NIS</th>
                            <th>Jenis Kelamin</th>
                            <th>Asal Sekolah</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($data_csiswa as $s){
                        ?>
                        <tr>
                            <td><div class="hidden"><?= $s->id_siswa;?></div></td>
                            <td><?= $no++;?></td>
                            <td><?= $s->nama;?></td>
                            <td><?= $s->nis;?></td>
                            <td><?= $s->jk;?></td>
                            <td><?= $s->nama_asalsekolah;?></td>
                            <td><?= $s->tanggal_daftar;?></td>
                            <td><?= $s->status;?></td>
                            <td><div id="id_siswa" class="hidden"><?= $s->id_siswa;?></div>
                                <form action="<?= base_url('admin/terima_csiswa/'.$s->id_siswa);?>" method="post">
									<input type="hidden" class="hidden" name="nis" value="<?= $s->nis;?>">
									<input type="submit" name="status" class="btn btn-xs btn-success" value="Terima Siswa" />
									&nbsp;
									<input type="submit" name="status" class="btn btn-xs btn-danger" value="Tolak Siswa" />
									&nbsp;
									<input type="submit" name="download_file" class="btn btn-xs btn-default" value="Download File" />
									&nbsp;
									<input type="submit" name="download_data" class="btn btn-xs btn-warning" value="Download Data" />
								</form>
                            </td>
                        </tr>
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
   var tabelSiswa = $('#tabelSiswa').DataTable({  
	  'dom': 'Bfrtip',
      'buttons': [{
					extend: 'excelHtml5',
					exportOptions: {
						columns: [ 1, 2, 3, 4, 5, 6 ]
					}
				},
				{
					extend: 'pdfHtml5',
					exportOptions: {
						columns: [ 1, 2, 3, 4, 5, 6 ]
					}
				},
				{
					text: 'Tolak Semua',
					className: 'btn btn-danger pull-right tolak_semua',
					action: function ( e, dt, node, config ) {
						console.log( 'Button activated' );
					}
				},
				{
					text: 'Terima Semua',
					className: 'btn btn-success pull-right terima_semua',
					action: function ( e, dt, node, config ) {
						console.log( 'Button activated' );
					}
				}],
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
			tabelSiswa.rows(  ).select();        
		} else {
			tabelSiswa.rows(  ).deselect(); 
		}
	});
	$('.terima_semua').click(function(){
		var data = tabelSiswa.rows( { selected: true } ).data().pluck(0).toArray();
		var status = [];
		for(var i=0; i < data.length; i++) {
		 data[i] = data[i].replace(/[^0-9]/g, '');
		 status[i] = 'Terima Siswa';
		}

		if(data.length > 0){
			$.ajax({
				url : "<?= base_url('admin/terima_bnyksiswa');?>",
				method : "POST",
				data : { id_siswa: data , status: status },
				async : false,
				dataType : 'json',
				success: function(data){
					Swal.fire('Sukses!', 'Beberapa siswa berhasil diterima', 'success');
					location.reload();
				}
			});
		}else {
			Swal.fire('Error!', 'Silakkan pilih setidaknya 1 siswa', 'warning');
		}
	});
	$('.tolak_semua').click(function(){
		var data = tabelSiswa.rows( { selected: true } ).data().pluck(0).toArray();
		var status = [];
		for(var i=0; i < data.length; i++) {
		 data[i] = data[i].replace(/[^0-9]/g, '');
		 status[i] = 'Tolak Siswa';
		}

		if(data.length > 0){
			$.ajax({
				url : "<?= base_url('admin/terima_bnyksiswa');?>",
				method : "POST",
				data : { id_siswa: data , status: status },
				async : false,
				dataType : 'json',
				success: function(data){
					Swal.fire('Sukses!', 'Beberapa siswa berhasil ditolak', 'success');
					location.reload();
				}
			});
		}else {
			Swal.fire('Error!', 'Silakkan pilih setidaknya 1 siswa', 'warning');
		}
	});
});
</script>
<?php
if ($this->session->flashdata('csiswa_terima')) { ?>
  <script>
    Swal.fire('Sukses!', 'Siswa berhasil diterima', 'success');
  </script>  
<?php
}else if ($this->session->flashdata('csiswa_tolak')) { ?>
  <script>
    Swal.fire('Sukses!', 'Siswa berhasil ditolak', 'success');
  </script> 
<?php
}
?>