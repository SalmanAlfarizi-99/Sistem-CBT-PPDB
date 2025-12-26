<?php
$jam_mulai_pc = explode(" ", $detil_tes->tgl_mulai);
$jam_selesai_pc = explode(" ", $detil_tes->tgl_selesai);
?>

		<div class="row">
			
			<div class="col-sm-9">
				<div class="box box-primary">
					<form name="_form_pg" method="post" id="_form_pg">
						<input type="hidden" name="type_ujian" value="0">
						<?php
						$no = 1;
						if (true) {
							$jawaban = array('A','B','C','D','E');
						}else {
							if ($sekolah->nama_jenjang != 'SMP/MTs'){
								$jawaban = array('A','B','C','D','E');
							}else{
								$jawaban = array('A','B','C','D');
							}
						}
						if (isset($data['PG'][0]->id_soal)) {
							# code...
							if($acaksoal == '1'){
								shuffle($data['PG']);
							}
							if($acakjawaban == '1'){
								shuffle($jawaban);
							}
							foreach ($data['PG'] as $d) {
								echo '<input type="hidden" name="id_soal_'.$no.'" value="'.$d->id_soal.'">';
						?>
						<div class="box-body box-ujian step">
							<div style="margin-bottom: 20px;">
								<h4 class="label bg-blue" style="font-size: 15px;">Soal PG nomor <?=$no;?></h4>
							</div>
							<?php
								$exmedia = explode(".", $d->media);
								$exmedia = strtolower(end($exmedia));
								if ($exmedia == 'jpg') {
									echo '<img src="'.base_url('./../media/'.$d->media).'" alt="" class="img-responsive img-ujian">';
								}
								if ($exmedia == 'mp3') {
									echo '<audio src="'.base_url('./../media/'.$d->media).'" class="" controls=""></audio>';
								}
							?>

							<div><?=$d->soal;?></div>
							<div class="row">
							<?php
								$abcan = array('A','B','C','D','E');
								for ($j=0; $j < sizeof($jawaban); $j++) { 
									# jawaban
									$kecil_jawaban = strtolower($jawaban[$j]);
									$opsijwb = 'opsi_'.$kecil_jawaban;
									$opsi = $d->$opsijwb;

									if ($jawaban[$j] == $d->jawaban) { ?>
										<div class="col-sm-6">
											<div class="radio">
												<label><input checked type="radio" id="opsi_<?=$jawaban[$j].'_'.$d->id_soal;?>" name="opsi_<?=$no;?>" value="<?=$jawaban[$j];?>"> <span><?=strtoupper($abcan[$j]);?>. <?=$opsi;?></span></label>
											</div>
										</div>
							<?php }
								else{ ?>
										<div class="col-sm-6">
											<div class="radio">
												<label><input type="radio" id="opsi_<?=$jawaban[$j].'_'.$d->id_soal;?>" name="opsi_<?=$no;?>" value="<?=$jawaban[$j];?>"> <span><?=strtoupper($abcan[$j]);?>. <?=$opsi;?></span></label>
											</div>
										</div>
							<?php
									}
								}			
							?>
							</div>
						</div>
						<?php
							$no++;
							}
						}
						?>
						<input type="hidden" name="jml_soal" value="<?=$no;?>">
					</form>
					<?php
					$no = 1;
					if (isset($data['Essay'][0]->id_soal)) {
					?>
					<form name="_form_essay" method="post" id="_form_essay">
						<input type="hidden" name="type_ujian" value="1">
					<?php
						# code...
						if($acaksoal == '1'){
							shuffle($data['Essay']);
						}
						foreach ($data['Essay'] as $d_essay) {
							echo '<input type="hidden" name="id_soal_'.$no.'" value="'.$d_essay->id_soal.'">';
							?>
						<div class="box-body box-ujian step">
							<div style="margin-bottom: 20px;">
								<h4 class="label bg-blue" style="font-size: 15px;">Soal Essay nomor <?=$no;?></h4>
							</div>
							<?php
								$exmedia_essay = explode(".", $d_essay->media);
								$exmedia_essay = strtolower(end($exmedia_essay));
								if ($exmedia_essay == 'jpg') {
									echo '<img src="'.base_url('./../media/'.$d_essay->media).'" alt="" class="img-responsive img-ujian">';
								}
								if ($exmedia_essay == 'mp3') {
									echo '<audio src="'.base_url('./../media/'.$d_essay->media).'" class="" controls=""></audio>';
								}
							?>

							<div><?=$d_essay->soal;?></div><br/>
							<div class="row">
							<div class="col-md-12 form-group">
								<label for="JawabanEssay">Jawaban</label><br/>
								<textarea id="jawaban_<?=$no;?>" name="opsi_<?=$no;?>" rows="5" cols="50"><?=$d_essay->jawaban;?></textarea>
							</div>
							</div>
							<?php
							$no++;
						?>
						</div>
						<?php
						}
					
					?>
						<input type="hidden" name="jml_soal" value="<?=$no;?>">
					</form>
					<?php
					}
						
						if (!isset($data['PG'][0]->id_soal)) {
							?>
					<div class="box-body box-ujian step">
						<div style="margin-bottom: 20px;">
							<h4 class="label bg-blue" style="font-size: 15px;">Soal belum di masukkan, mohon hubungi Admin.</h4>
						</div>
					</div>
							<?php
						}else{
						?>
					<div class="box-footer">
						<div class="col-xs-6 bf-kiri">
							<a class="action btn back btn-warning"><i class="fa fa-chevron-left"></i> SEBELUMNYA</a>
						</div>
						<div class="col-xs-6 bf-kanan">
							<a class="action btn next btn-warning">SELANJUTNYA <i class="fa fa-chevron-right"></i></a>
						</div>
					</div>
						<?php
						}
						?>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h4 class="box-title">Sisa Waktu</h4>
					</div>
					<div class="box-body">
						<div class="waktu bg-blue" id="sisawaktu"></div>
					</div>
					<?php
					if (isset($data['Essay'][0]->id_soal)) {
					?>
					<div class="box-body">
						<a class="btn btn-typeujian btn-block btn-warning"></a>
					</div>
					<?php
					}
					?>
					<div class="box-footer">
						<a class="btn btn-selesai btn-block btn-danger">SELESAI UJIAN</a>
					</div>
				</div>
			</div>

		</div>

		<script>
			$(document).ready(function(){
				// alert(serverTime());
				function serverTime() { 
					var time = null; 
					$.ajax({
						url: base_url+'user/waktu_server', 
						async: false, dataType: 'text', 
						success: function(text) { 
							time = new Date(text); 
						}, error: function(http, message, exc) { 
							time = new Date(); 
					}}); 
					return time; 
				}
				var jam_selesai = '<?=$detil_tes->tgl_selesai;?>';
				widget = $('.step');
				btnback = $('.back');
				btnnext = $('.next');
				btnselesai = $('.btn-selesai');
				<?php
				if($mode_ujian == '1') {
				?>
				btnselesai.css("display", "none");
				<?php
				}
				?>
				function pad(d) {
					return (d < 10) ? '0' + d.toString() : d.toString();
				}
				
				var jam_mulai = new Date(serverTime());
				var jam_slese = new Date(Date.parse(jam_selesai.replace(/-/g, '/')))
				var hasil = Math.floor(jam_slese-jam_mulai)/1000;
				var kk = 1;
				setInterval(function () {
					<?php
					if($mode_ujian == '1') {
					?>
					if(hasil < 300){
						btnselesai.css("display", "block");
					}
					if(hasil < 1){
						simpan_pg(<?=$detil_tes->id_ujian;?>);
						if(kk == 2){
							alert('Waktu telah selesai !, Anda yakin akan mengakhiri ujian ini ?');
							simpan_akhir(<?=$detil_tes->id_ujian;?>);
						}
						if(kk > 2){
							kk = 1;
						}
						kk++;
					}
					<?php
					}
					?>
					
					var convert = hasil;
					
					var hours = Math.floor(convert / 3600);
					convert -= hours * 3600
					var minutes = Math.floor(convert / 60);
					convert -= minutes * 60;
					var seconds = convert % 60;
					
					var remaining = pad(hours) + ":" + pad(minutes) + ":" + pad(seconds);
					document.getElementById("sisawaktu").innerText = remaining;
					// $('div#sisawaktu').html(remaining).toString();
					
					hasil = hasil - 1;
				}, 1000);

					var current = 1;
					var f_asalpg = $('#_form_pg');
					var form_pg = getFormData(f_asalpg);
					<?php
					if (isset($data['Essay'][0]->id_soal)) {
					?>
					btntypeujian = $('.btn-typeujian');
					<?php
					}
					?>

					//Init button and UI
					widget.not(':eq(0)').hide();
					hideButtons(current);

					//Next button click action
					btnnext.click(function(){
						if (current < widget.length) {
							widget.show();
							widget.not(':eq('+(current++)+')').hide();
							console.log(current);
							if (current <= form_pg['jml_soal']) {
								simpan_pg(<?=$detil_tes->id_ujian;?>);
							}else if (current => form_pg['jml_soal']) {
								simpan_essay(<?=$detil_tes->id_ujian;?>);
							}
							//simpan(<?=$detil_tes->id_tes;?>);
						}
						hideButtons(current);
					});

					//Back button click action
					btnback.click(function(){
						if (current > 1) {
							current = current - 2;
							if (current < widget.length) {
								widget.show();
								widget.not(':eq('+(current++)+')').hide();
								console.log(current);
								if (current < form_pg['jml_soal'] - 1) {
									simpan_pg(<?=$detil_tes->id_ujian;?>);
								}else if (current => form_pg['jml_soal'] - 1) {
									simpan_essay(<?=$detil_tes->id_ujian;?>);
								}
							}
							hideButtons(current);
						}
						hideButtons(current);
					});

					btnselesai.click(function(){
						if (confirm('Anda yakin akan mengakhiri ujian ini ?')) {
							simpan_akhir(<?=$detil_tes->id_ujian;?>);
						}
					});
					<?php
					if (isset($data['Essay'][0]->id_soal)) {
					?>
					btntypeujian.text('KE ESSAY/PG');
					btntypeujian.click(function(){
						if (current < form_pg['jml_soal'] - 1) {
							current = form_pg['jml_soal'] - 1;
							widget.show();
							widget.not(':eq('+(current++)+')').hide();
							btntypeujian.text('KE PG');
						}else if (current => form_pg['jml_soal'] - 1) {
							current = 0;
							widget.show();
							widget.not(':eq('+(current++)+')').hide();
							btntypeujian.text('KE ESSAY');
						}
					});
					<?php
					}
					?>

			});
			simpan_pg = function(id){
				var f_asal = $('#_form_pg');
				var form = getFormData(f_asal);
				
				$.ajax({
					type: 'POST',
					url: base_url+'user/ujian_simpan/'+id,
					data: JSON.stringify(form),
					dataType: 'json',
					contentType: 'application/json; charset=utf-8'
				}).done(function(response){ });
				return false;
			}
			simpan_essay = function(id){
				var f_asal = $('#_form_essay');
				var form = getFormData(f_asal);

				$.ajax({
					type: 'POST',
					url: base_url+'user/ujian_simpan/'+id,
					data: JSON.stringify(form),
					dataType: 'json',
					contentType: 'application/json; charset=utf-8'
				}).done(function(response){ });
				return false;
			}

			<?php
			if (isset($data['PG'][0]->id_soal)) {
			?>
			simpan_akhir = function(id){
				var f_asal = $('#_form_pg');
				var form = getFormData(f_asal);
				var f_asalessay = $('#_form_essay');
				var form2 = getFormData(f_asalessay);
				$.ajax({
					type: 'POST',
					url: base_url+'user/ujian_akhir/'+id,
					data: JSON.stringify(form),
					dataType: 'json',
					contentType: 'application/json; charset=utf-8'
				}).done(function(response){
					if (response.status == 'ok') {
						if (typeof form2.type_ujian !== 'undefined'){
							$.ajax({
								type: 'POST',
								url: base_url+'user/ujian_akhir/'+id,
								data: JSON.stringify(form2),
								dataType: 'json',
								contentType: 'application/json; charset=utf-8'
							}).done(function(response){
								if (response.status == 'ok') {
									window.location.assign("<?=base_url();?>selesai/<?=$detil_tes->id_tes;?>");
								}
							});
						}else {
							window.location.assign("<?=base_url();?>selesai/<?=$detil_tes->id_tes;?>");
						}
					}
				});
				return false;
			}
			<?php
			}else {
			?>
			simpan_akhir = function(id){
				var f_asal = $('#_form_pg');
				var form = getFormData(f_asal);

				$.ajax({
					type: 'POST',
					url: base_url+'user/nilai_delete/'+id,
					data: JSON.stringify(form),
					dataType: 'json',
					contentType: 'application/json; charset=utf-8'
				}).done(function(response){
					if (response.status == 'ok') {
						window.location.assign("<?=base_url();?>");
					}
				});
				return false;
			}
			<?php
			}
			?>

			//Hide buttons according to the curent step
			hideButtons = function(current){
				var limit = parseInt(widget.length);
				$('.action').hide();

				if (current < limit) btnnext.show();
				if (current > 1) btnback.show();
			}
		</script>