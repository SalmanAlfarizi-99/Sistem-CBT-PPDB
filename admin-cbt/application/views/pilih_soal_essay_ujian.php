<div class="content-wrapper">

    <section class="content-header">
        <h1 class="text-center">
            Pilih Soal Essay
        </h1>
    </section>

    <section class="content">
        <div class="box box-warning">
            <div class="box-body table-responsive">
                <table id="tabelPilihSoal" class="dataTables_length table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th style="width:12px;"><input type="checkbox" class="selectAll"/></th>
                            <th>No.</th>
                            <th>Soal Dari</th>
                            <th>Soal</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($listsoal as $s){
                        ?>
                        <tr>
                            <td><div class="hidden"><?= $s->id_soal;?></div></td>
                            <td><?= $no++;?></td>
                            <td><?= $s->nama;?></td>
                            <td><?= $s->soal;?></td>
                            <td><?= $s->tanggal;?></td>
                            <td><?php
							$array_id_ujian = explode(",",$s->id_ujian);
							if (in_array($id_ujian, $array_id_ujian)){
								echo "Sudah Masuk";
							}else{
								echo "Belum Masuk";
							}
							?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

<script>
$(document).ready(function() {
   var tabelPilihSoal = $('#tabelPilihSoal').DataTable({  
	  'dom': 'l<"toolbar-datatables">frtip',
      'initComplete': function(){
          $("div.toolbar-datatables").html('&nbsp;&nbsp;<button type="button" class="btn btn-success" id="masukan_soal">Masukan Soal</button> <button type="button" class="btn btn-danger" id="batalkan_soal">Batalkan Soal</button>');
	   }, 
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
			tabelPilihSoal.rows(  ).select();        
		} else {
			tabelPilihSoal.rows(  ).deselect(); 
		}
	});
	$('#masukan_soal').click(function(){
		var data = tabelPilihSoal.rows( { selected: true } ).data().pluck(0).toArray();
		var id_ujian = [];
		var jenis_soal = [];
		for(var i=0; i < data.length; i++) {
		 data[i] = data[i].replace(/[^0-9]/g, '');
		 id_ujian[i] = '<?= $id_ujian;?>';
		 jenis_soal[i] = 'essay';
		}

		if(data.length > 0){
			$.ajax({
				url : "<?= base_url('admin/ubah_status_soal');?>",
				method : "POST",
				data : { id_soal: data , id_ujian: id_ujian, jenis_soal: jenis_soal },
				async : false,
				dataType : 'json',
				success: function(data){
					Swal.fire('Sukses!', 'Beberapa soal berhasil diregister', 'success');
					location.reload();
				}
			});
		}else {
			Swal.fire('Error!', 'Silakkan pilih setidaknya 1 siswa', 'warning');
		}
	});
	$('#batalkan_soal').click(function(){
		var data = tabelPilihSoal.rows( { selected: true } ).data().pluck(0).toArray();
		var id_ujian = [];
		var jenis_soal = [];
		for(var i=0; i < data.length; i++) {
		 data[i] = data[i].replace(/[^0-9]/g, '');
		 id_ujian[i] = '0,<?= $id_ujian;?>';
		 jenis_soal[i] = 'essay';
		}

		if(data.length > 0){
			$.ajax({
				url : "<?= base_url('admin/ubah_status_soal');?>",
				method : "POST",
				data : { id_soal: data , id_ujian: id_ujian, jenis_soal: jenis_soal },
				async : false,
				dataType : 'json',
				success: function(data){
					Swal.fire('Sukses!', 'Beberapa soal berhasil diunregister', 'success');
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