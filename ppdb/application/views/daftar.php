<!-- Date Time Picker -->
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/plugins/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css');?>">
<!-- Select -->
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/plugins/bootstrap-select/bootstrap-select.min.css');?>">
<script>
$(function() {
	$('#datetimepicker1').datetimepicker({
        format: 'YYYY-MM-DD',
		ignoreReadonly: true
	});
	$('.tempat').selectpicker();
	$('.kotakab').selectpicker();
	$('.kec').selectpicker();
	$('.kel').selectpicker();
	$('.inputAgama').selectpicker();
});
</script>
<script src="<?= base_url('./../assets/adminlte/plugins/moment-with-locale/moment-with-locale.js');?>"></script>
<script src="<?= base_url('./../assets/adminlte/plugins/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js');?>"></script>
<script src="<?= base_url('./../assets/adminlte/plugins/bootstrap-select/bootstrap-select.min.js');?>"></script>
<section id="main-content">
	<div class="container">
		<div class="well well-lg">
			<div class="content head text-center">
			<h2>Pendaftaran Siswa Baru di <?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?></h2>
			<div class="garisbawah"></div>
			</div>
			<div class="content main">
				<div class="clearfix">
					<h3>A. Data Siswa</h3>
					<form class="form-signin form-horizontal" action="<?=base_url('daftar/0');?>" method="post">
						<div class="form-group row">
							<label for="inputNama" class="col-sm-2 control-label">Nama :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNama" name="inputNama" class="form-control" placeholder="Nama Lengkap" required autofocus>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNISN" class="col-sm-2 control-label">NISN :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNISN" name="inputNISN" class="form-control" placeholder="NISN" maxlength="10" onkeypress="return isNumber(event)" required>
								<em>Akan di gunakan untuk Username Saat Login</em>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNama" class="col-sm-2 control-label">Asal Sekolah :</label>
							<div class="col-sm-10">
								<input type="text" id="inputAsalSekolah" name="inputAsalSekolah" class="form-control" placeholder="Asal Sekolah" maxlength="30" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputJK" class="col-sm-2 control-label">Jenis Kelamin :</label>
							<div class="col-sm-10">
								<label class="radio-inline">
									<input type="radio" name="inputJK" id="inputJK" value="Laki-Laki"> Laki-Laki
								</label>
								<label class="radio-inline">
									<input type="radio" name="inputJK" id="inputJK" value="Perempuan"> Perempuan
								</label>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputTTL" class="col-sm-2 control-label">TTL :</label>
							<div class="col-sm-10">
								<div class="row">
									<div class="col-sm-3">
										<select class="form-control tempat" id="tempat" name="inputTempat" data-live-search="true">
											<?php foreach($kotakab as $kotka){ ?>
											<option data-tokens="<?= $kotka->nama_kota;?>" value="<?= $kotka->nama_kota;?>"><?= $kotka->nama_kota;?></option>
											<?php } ?>
										</select>
									</div>
									<div class="col-sm-5">
										<div class="input-group date" id="datetimepicker1">
											<input type="text" class="form-control" id="TTL" name="inputTanggalLahir"/>
											<span class="input-group-addon">
												<span class="glyphicon glyphicon-calendar"></span>
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputHobi" class="col-sm-2 control-label">Hobi :</label>
							<div class="col-sm-10">
								<input type="text" id="inputHobi" name="inputHobi" class="form-control" placeholder="Hobi" maxlength="50">
							</div>
						</div>
						<div class="form-group row">
							<label for="inputAgama" class="col-sm-2 control-label">Agama :</label>
							<div class="col-sm-2">						
								<select class="form-control inputAgama" name="inputAgama" data-live-search="false">
									<option value="Islam">Islam</option>
									<option value="Kristen Katolik">Kristen Katolik</option>
									<option value="Kristen Protestan">Kristen Protestan</option>
									<option value="Hindu">Hindu</option>
									<option value="Buddha">Buddha</option>
									<option value="Kong Hu Chu">Kong Hu Chu</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputAnakKe" class="col-sm-2 control-label">Anak Ke</label>
							<div class="col-sm-10">
								<div class="row">
									<div class="col-sm-3">
										<input type="text" class="form-control" name="inputAnakKe" id="inputAnakKe" maxlength="2" onkeypress="return isNumber(event)" required/>
									</div>
									<div class="col-sm-1">
										<label for="inputAnakKe" class="control-label">Dari</label>
									</div>
									<div class="col-sm-3">
										<input type="text" class="form-control" name="inputBersaudara" id="inputBersaudara" maxlength="2" onkeypress="return isNumber(event)" required/>
									</div>
									<div class="col-sm-1">
										<label for="inputBersaudara" class="control-label">Bersaudara</label>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputAlamat" class="col-sm-2 control-label">Alamat :</label>
							<div class="col-sm-10">
								<input type="text" id="inputAlamat" name="inputAlamat" class="form-control" placeholder="Alamat Lengkap" maxlength="200" required>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-offset-2 col-sm-10">
								<div class="row">
									<div class="col-sm-1">
										<label for="inputRT" class="control-label">RT :</label>
									</div>
									<div class="col-sm-2">
										<input type="text" class="form-control" name="inputRT" maxlength="3" onkeypress="return isNumber(event)" required/>
									</div>
									<div class="col-sm-1">
										<label for="inputRW" class="control-label">RW</label>
									</div>
									<div class="col-sm-2">
										<input type="text" class="form-control" name="inputRW" maxlength="3" onkeypress="return isNumber(event)" required/>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputKotaKab" class="col-sm-2 control-label">Kota/Kabupaten :</label>
							<div class="col-sm-3">						
								<select class="form-control kotakab" id="kotakab" name="inputKotaKab" data-live-search="true">
									<?php foreach($kotakab as $kotka){ ?>
									<option data-tokens="<?= $kotka->nama_kota;?>" value="<?= $kotka->id_kota;?>"><?= $kotka->nama_kota;?></option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputKecamatan" class="col-sm-2 control-label">Kecamatan :</label>
							<div class="col-sm-3">						
								<select class="form-control kec" id="kecamatan" name="inputKecamatan" data-live-search="true">
									<option data-tokens="0" value="0"> </option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputKelurahan" class="col-sm-2 control-label">Kelurahan :</label>
							<div class="col-sm-3">						
								<select class="form-control kel" id="kelurahan" name="inputKelurahan" data-live-search="true">
									<option data-tokens="0" value="0"> </option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNohp" class="col-sm-2 control-label">Nomor HP :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNohp" name="inputNohp" class="form-control" placeholder="08XXXXXXXXXX" maxlength="14" onkeypress="return isNumber(event)">
							</div>
						</div>
						<div class="form-group row">
							<label for="inputEmail" class="col-sm-2 control-label">Email :</label>
							<div class="col-sm-10">
								<input type="email" id="inputEmail" name="inputEmail" class="form-control" placeholder="Email" maxlength="30">
							</div>
						</div>
						<div class="form-group row">
							<label for="inputBertempatTinggal" class="col-sm-2 control-label">Bertempat Tinggal :</label>
							<div class="col-sm-10">
								<label class="radio-inline">
									<input type="radio" name="inputBertempatTinggal" id="inputBertempatTinggal" value="1"> Orang Tua
								</label>
								<label class="radio-inline">
									<input type="radio" name="inputBertempatTinggal" id="inputBertempatTinggal" value="2"> Wali
								</label>
							</div>
						</div>
						<div class="row">
							<div class="col-sm-offset-2 col-sm-2">
								<input class="btn btn-primary btn-block" name="next-daftar" id="next-daftar" type="submit" value="Ke Tahap Selanjutnya" />
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<script type="text/javascript">

    $(document).ready(function(){
		$('#next-daftar').click(function(){
			if ($('#inputAnakKe').val() > $('#inputBersaudara').val()){
				document.getElementById("modalpemberitahuan").innerHTML = '<div class="alert alert-danger text-center">Maaf, Jumlah Kolom Anak Ke Lebih besar dari Bersaudara<br/> Harap Perbaiki untuk melanjutkan.</div>';
				$('#messageModal').modal('show');
				return false;
			}
		});
        $('#kotakab').change(function(){
            var id=$(this).val();
            $.ajax({
                url : "<?php echo base_url();?>/login/get_kecamatan",
                method : "POST",
                data : {id: id},
                async : false,
                dataType : 'json',
                success: function(data){
                    var html = '';
                    var i;
                    for(i=0; i<data.length; i++){
                        html += '<option data-tokens="'+data[i].nama_kecamatan+'" value="'+data[i].id_kecamatan+'">'+data[i].nama_kecamatan+'</option>';
                    }
                    $('#kecamatan').html(html).selectpicker('refresh'); 
                }
            });
        });
        $('#kecamatan').change(function(){
            var id=$(this).val();
            $.ajax({
                url : "<?php echo base_url();?>/login/get_desa",
                method : "POST",
                data : {id: id},
                async : false,
                dataType : 'json',
                success: function(data){
                    var html = '';
                    var i;
                    for(i=0; i<data.length; i++){
                        html += '<option data-tokens="'+data[i].nama_desa+'" value="'+data[i].id_desa+'">'+data[i].nama_desa+'</option>';
                    }
                    $('#kelurahan').html(html).selectpicker('refresh'); 
                }
            });
        });
    });
</script>