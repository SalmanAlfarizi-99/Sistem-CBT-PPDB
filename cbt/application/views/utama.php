		<div class="row">
			
			<?php
			//if (($ar['password'] != $this->session->nis) && (!empty($ar['pertanyaan']) && !empty($ar['jawaban']))): ?>
			<!--div class="col-sm-12">
				<div class="alert alert-danger">
					<h4><i class="icon fa fa-warning"></i> Selamat Datang</h4>
					<ul>
						<li><h5>Ubah password default anda dengan yang baru !</h5></li>
						<li><h5>Atur pertanyaan dan jawaban untuk mereset password !</h5></li>
						<li><h5>Silahkan <a href="<?//=base_url('setting');?>">klik disini !</a></h5></li>
					</ul>
				</div>
			</div-->
			<?php //elseif (($ar['password'] != $this->session->nis) && (empty($ar['pertanyaan']) && empty($ar['jawaban']))): ?>
			<!--div class="col-sm-12">
				<div class="alert alert-danger">
					<h4><i class="icon fa fa-warning"></i> Selamat Datang</h4>
					<ul>
						<li><h5>Hai, anda belum mengatur reset password.</h5></li>
						<li><h5>Silakkan <a href="<?//=base_url('setting');?>">klik disini !</a> untuk Atur pertanyaan dan jawaban untuk mereset password !</h5></li>
						<li><h5>Untuk Reset Password isi hanya bagian kanan ya...</h5></li>
					</ul>
				</div>
			</div-->
			<?php //else: ?>

			<div class="col-sm-3">
				<div class="alert bg-green">
					<h4>Kelas <i class="pull-right fa fa-building-o"></i></h4>
					<span class="d-block"><?=$this->session->kelas;?></span>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="alert bg-blue">
					<h4>NIS <i class="pull-right fa fa-graduation-cap"></i></h4>
					<span class="d-block"><?=$this->session->nis;?></span>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="alert bg-yellow">
					<h4>Tanggal <i class="pull-right fa fa-calendar"></i></h4>
					<span class="d-block"><?=strftime('%A, %d %B %Y')?></span>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="alert bg-red">
					<h4>Jam <i class="pull-right fa fa-clock-o"></i></h4>
					<span class="d-block"> <span id="live-clock" class="live-clock"><?=date('H:i:s')?></span></span>
				</div>
			</div>

			<div class="col-sm-12">
				<div class="box box-solid">
					<div class="box-header bg-blue">
						<h3 class="box-title">Jadwal Ujian</h3>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
						</div>
					</div>
					<div class="box-body table-responsive">
							
						<?php if(count($jdwlujian) > 0) { ?>
						<table class="table table-table-bordered table-striped table-hover">
							<thead>
								<tr>
									<th>No.</th>
									<th>Nama Ujian</th>
									<th>Mata Pelajaran</th>
									<th>Pengerjaan</th>
									<th>Waktu Mulai</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1; 
								foreach($jdwlujian as $ju){ 
									if (($ju->sudah_ikut < 1) AND (strtotime(date('Y-m-d')) >= strtotime(date('Y-m-d', strtotime($ju->tanggalmulai))))) { 
								?>
								<tr>
									<td><?=$no++;?>.</td>
									<td><?=$ju->nama_ujian;?></td>
									<td><?=$ju->mapel;?></td>
									<td><?=$ju->waktu;?> Menit</td>
									<td><?=$ju->tanggalmulai;?></td>
									<?php if (strtotime($ju->tanggalmulai) > strtotime(date('Y-m-d H:i:s'))){?>
									<td><button id="mulai-ujian<?=$ju->id_ujian;?>" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#modal"><i id="mlai_ujian<?=$ju->id_ujian;?>" class="fa fa-spin fa-spinner"></i><em id="zzz<?=$ju->id_ujian;?>"> Belum Mulai</em></button></td>
									<?php }else if(strtotime($ju->tanggalberakhir) < strtotime(date('Y-m-d H:i:s'))) {?>
									<td><button id="mulai-ujian<?=$ju->id_ujian;?>" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#modal"><i id="mlai_ujian<?=$ju->id_ujian;?>" class="fa fa-times"></i><em id="zzz<?=$ju->id_ujian;?>"> Ujian Berakhir</em></button></td>
									<?php }else if (strtotime(date('Y-m-d H:i:s')) < strtotime('+ 10 minutes', strtotime($ju->tanggalmulai))){?>
										<td><button id="mulai-ujian<?=$ju->id_ujian;?>" class="btn btn-xs btn-info" data-toggle="modal" data-target="#modalUjian<?=$ju->id_ujian;?>"><i id="mlai_ujian<?=$ju->id_ujian;?>" class="fa fa-send"></i><em id="zzz<?=$ju->id_ujian;?>"> Ikuti Ujian</em></button></td>
									<?php }else {?>
										<?php if ($ju->blokir_ujian == '1') { ?>
										<td><button id="mulai-ujian<?=$ju->id_ujian;?>" class="btn btn-xs btn-info" data-toggle="modal" data-target="#modalUjian<?=$ju->id_ujian;?>"><i id="mlai_ujian<?=$ju->id_ujian;?>" class="fa fa-send"></i><em id="zzz<?=$ju->id_ujian;?>"> Ikuti Ujian</em></button></td>
										<?php }else if ($ju->blokir_ujian == '0') { ?>
										<td><button id="mulai-ujian<?=$ju->id_ujian;?>" class="btn btn-xs btn-danger"><i id="mlai_ujian<?=$ju->id_ujian;?>" class="fa fa-times"></i><em id="zzz<?=$ju->id_ujian;?>"> Ujian Di Blokir</em></button></td>
										<?php }?>
									<?php }?>
									
								</tr>
								<!-- Modal ujian -->
								<div class="modal fade" id="modalUjian<?=$ju->id_ujian;?>">
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-header">
												<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
												<h4 class="modal-title"><?=$ju->mapel;?></h4>
											</div>
											<div class="modal-body">
												<h4>Anda akan mengerjakan <?=$ju->nama_ujian;?> <?=$ju->mapel;?></h4>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
												<a href="<?=base_url($ju->id_ujian);?>" class="btn btn-success">Mulai Mengerjakan</a>
											</div>
										</div>
									</div>
								</div>
								<?php }									
								} ?>
							</tbody>
						</table>
						<?php }
							  else{ ?>
						<div>
							<h1 class="text-center text-red"><i class="fa fa-warning"></i></h1>
							<h4 class="text-center">Tidak Ada Ujian !</h4>
						</div>
							<?php } ?>
					</div>
				</div>
			</div>

			<div class="col-sm-12">
				<div class="box box-solid">
					<div class="box-header bg-red">
						<h4 class="box-title">Riwayat Ujian</h4>
						<div class="box-tools pull-right">
							<button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
						</div>
					</div>
					<div class="box-body table-responsive">
						<?php if(count($jdwlujian) > 0) { ?>
						<table class="table table-bordered table-striped table-hover">
							<thead>
								<tr>
									<th>No.</th>
									<th>Nama Ujian</th>
									<th>Mata Pelajaran</th>
									<th>Waktu</th>
									<th>Nilai</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1; 
								foreach($jdwlujian as $ju){ 
								if ($ju->sudah_ikut > 0) { ?>
								<tr>
									<td><?=$no++;?>.</td>
									<td><?=$ju->nama_ujian;?></td>
									<td><?=$ju->mapel;?></td>
									<td><?=$ju->waktu;?> Menit</td>
								<?php if ($ju->tampil_nilai == '1') { ?>
									<td><?=$ju->nilai;?></td>
								<?php }else { ?>
									<td>Tanyakan Pada Guru Masing-Masing</td>
								<?php } ?>
								<?php if ($ju->status == 'Y') { ?>
									<td><a href="<?=base_url($ju->id_ujian);?>" class="btn btn-xs btn-success"><i class="fa fa-spin fa-spinner"></i> Lanjut Ujian</a></td>
								<?php }
									if ($ju->status == 'N') { ?>
									<td><a href="<?=base_url($ju->id_ujian);?>" class="btn btn-xs btn-danger"><i class="fa fa-check"></i> Sudah Ujian</a></td>
								<?php } ?>
								</tr>
								<?php 
									}
								} ?>
							</tbody>
						</table>
						<?php }
							  else{ ?>
						<div>
							<h1 class="text-center text-red"><i class="fa fa-warning"></i></h1>
							<h4 class="text-center">Tidak Ada Ujian !</h4>
						</div>
							<?php } ?>
					</div>
				</div>
			</div>

		<?php //endif;?>

		</div>
		
		<!-- Modal pemberitahuan -->
		<div class="modal fade" id="modalPemberitahuan">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Perhatian !</h3>
					</div>
					<div class="modal-body">
						<h4>Tombol mulai ujian akan muncul ketika sudah waktunya</h4>
						<h4>Ketika selesai tombol harap cek kembali</h4>
						<h4>karena tombol selesai selama ujian akan di sembunyikan dan akan di tampilkan 5 Menit sebelum waktu selesai.</h4>
						<h4><b>Jika belum masuk ujian selama 10 menit setelah ujian mulai, maka ujian akan terblokir dan tidak bisa ujian.</b></h4>
						<h4><b>Jawaban Anda akan terhapus dan akan logout otomatis jika anda meninggalkan ujian selama 7 Menit</b></h4>
						<h4>Jika terindikasi menyontek, ujian akan ter-reset dan jawaban tidak tercatat pada server</h4>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Ok</button>
					</div>
				</div>
			</div>
		</div>
		<script>
			$(document).ready(function(){
				$('#modalPemberitahuan').modal('show');
			});
		</script>