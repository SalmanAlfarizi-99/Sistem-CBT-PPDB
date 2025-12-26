
<!-- DataTable -->
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css');?>">
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/bower_components/datatables.net-bs/css/fixedHeader.bootstrap.min.css');?>">

<script src="<?= base_url('./../assets/adminlte/bower_components/datatables.net/js/jquery.dataTables.min.js');?>"></script>
<script src="<?= base_url('./../assets/adminlte/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js');?>"></script>

<section id="main-content">
	<div class="container">
		<div class="well">
			<div class="content head text-center">
			<h2>Calon Siswa Yang Sudah Mendaftar</h2>
			<div class="garisbawah"></div>
			<h3>Pada hari ini <?php
			$count = '0';
			$count2 = '0';
			foreach($calon_data_siswa as $cds){
				$count2++;
				if($cds->tanggal_daftar == date('Y-m-d')){
					$count++;
				}
			} echo $count.' dari total '.$count2.' Pendaftar';?></h3>
			</div>
			<div class="content main">
				<div class="clearfix">
					<div class="table-responsive">
						<table id="calon_data_siswa" class="table table-striped table-bordered nowrap" style="width:100%">
							<thead>
								<tr>
									<th>No.</th>
									<th>NISN</th>
									<th>Nama Siswa</th>
									<th>Jenis Kelamin</th>
									<th>Asal Sekolah</th>
									<th>Pilihan Jurusan</th>
									<th>Tanggal Daftar</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$no = 1;
								foreach($calon_data_siswa as $cds){
								?>
								<tr>
									<td><?= $no++;?></td>
									<td><?= $cds->nis;?></td>
									<td><?= $cds->nama;?></td>
									<td><?= $cds->jk;?></td>
									<td><?= $cds->nama_asalsekolah;?></td>
									<td><? if ($cds->jurpil == 0){
										echo "Teknik Komputer dan Jaringan";
									}else if($cds->jurpil == 1){
										echo "Teknik Sepeda Motor";
									}else if($cds->jurpil == 2){
										echo "Teknik Kendaraan Ringan";
									}?></td>
									<td><?= $cds->tanggal_daftar;?></td>
								</tr>
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script>
$(document).ready(function() {
    var table = $('#calon_data_siswa').DataTable({
		'paging' : true,
		'lengthChange' : true,
		'searching' : true,
		'ordering' : true,
		'info' : true
	});
} );
</script>