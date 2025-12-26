<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use \Mpdf\Mpdf;

date_default_timezone_set("Asia/Jakarta");

class Ppdb extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	function __construct(){
		parent::__construct();
		$this->db->query('SET time_zone="+7:00"');
		if(!$this->session->status){
			redirect('halaman-awal');
		}
		$this->load->model('M_Ppdb', 'm_ppdb');

	}
	
	//Header
	private function header($data){
		$this->load->view('_template/header', $data);
	}

	//404
	function notfound(){
		redirect('');
	}

	//Index
	public function index(){
		$data['title'] = 'Dashboard';
		$data['judul'] = 'PPDB Online Menu';
		$data['sekolah'] = $this->m_ppdb->list_sekolah()->result();
		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
		$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
		$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
		$this->header($data);
		$this->load->view('utama');
		$this->load->view('_template/footer');
	}
	
	public function calon_data_siswa(){
		$data['title'] = 'Calon Data Siswa';
		$data['judul'] = 'PPDB Online Pendaftar';
		$data['calon_data_siswa'] = $this->m_ppdb->calon_data_siswa()->result();
		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
		$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
		$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
		
		$this->header($data);
        $this->load->view('calon_data_siswa');
		$this->load->view('_template/footer');
	}
	
	//Lihat Data
	public function lihat_data(){
		$data['id_siswa'] = $this->session->id;
		
		$data['datasiswa'] = $this->m_ppdb->lihat_data($data['id_siswa'])->result();
		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
		$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
		$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
		
		$data['title'] = 'Lihat Data';
		$data['judul'] = 'PPDB Online Data Calon Siswa';
		
		$this->header($data);
		$this->load->view('lihat_data');
		$this->load->view('_template/footer');
	}
	
	public function edit_data_file(){
		$data = $this->input->post();
		$id_siswa = "id_siswa='".$data['inputID']."'";
		$config['upload_path'] = './../media/siswa/'.$data['inputNISN'];
		$config['allowed_types'] = 'png|jpg|jpeg|pdf';
		$config['max_size'] = '1024';

		//load library upload
		if (!empty($_FILES['kk']['name'])) {
			$name = $_FILES["kk"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'kk-'.$data['inputNISN'].'';
			if (file_exists('./../media/siswa/'.$data['inputNISN'].'/kk-'.$data['inputNISN'].'.'.$ext.'')) {   
				$s = $this->db->query("select kk from file_siswa where id_siswa='".$data['inputID']."'")->row();;
				unlink('./../media/siswa/'.$data['inputNISN'].'/'.$s->kk);
			}
			$data_foto['kk'] = 'kk-'.$data['inputNISN'].'.'.$ext.'';
			$this->load->library('upload', $config, 'kkupload');
			if ($this->kkupload->do_upload('kk')){
				$this->session->set_flashdata('msg','<div class="alert alert-success text-center">Upload Berhasil.<br/> Data Kartu Keluarga Sudah Tersimpan</div>');
				$this->m_ppdb->update_data('file_siswa', $data_foto, $id_siswa);		
				redirect('preview');
			}else{
				$this->session->set_flashdata('msg','<div class="alert alert-warning text-center">Upload Gagal<br/> '.$this->kkupload->display_errors().'</div>');
				redirect('preview');
			}
		}
		if (!empty($_FILES['skhun']['name'])) {
			$name = $_FILES["skhun"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'skhun-'.$data['inputNISN'].'';
			if (file_exists('./../media/siswa/'.$data['inputNISN'].'/skhun-'.$data['inputNISN'].'.'.$ext.'')) {  
				$s = $this->db->query("select skhun from file_siswa where id_siswa='".$data['inputID']."'")->row();;
				unlink('./../media/siswa/'.$data['inputNISN'].'/'.$s->skhun);
			}
			$data_foto['skhun'] = 'skhun-'.$data['inputNISN'].'.'.$ext.'';
			$this->load->library('upload', $config, 'skhunupload');
			if ($this->skhunupload->do_upload('skhun')){
				$this->session->set_flashdata('msg','<div class="alert alert-success text-center">Upload Berhasil.<br/> Data SKHUN Sudah Tersimpan</div>');
				$this->m_ppdb->update_data('file_siswa', $data_foto, $id_siswa);		
				redirect('preview');
			}else{
				$this->session->set_flashdata('msg','<div class="alert alert-warning text-center">Upload Gagal<br/> '.$this->skhunupload->display_errors().'</div>');
				redirect('preview');
			}
		}
		if (!empty($_FILES['ktpayah']['name'])) {
			$name = $_FILES["ktpayah"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'ktpayah-'.$data['inputNISN'].'';
			if (file_exists('./../media/siswa/'.$data['inputNISN'].'/ktpayah-'.$data['inputNISN'].'.'.$ext.'')) {  
				$s = $this->db->query("select ktpayah from file_siswa where id_siswa='".$data['inputID']."'")->row();;
				unlink('./../media/siswa/'.$data['inputNISN'].'/'.$s->ktpayah);
			}
			$data_foto['ktpayah'] = 'ktpayah-'.$data['inputNISN'].'.'.$ext.'';
			$this->load->library('upload', $config, 'ktpayahupload');
			if ($this->ktpayahupload->do_upload('ktpayah')){
				$this->session->set_flashdata('msg','<div class="alert alert-success text-center">Upload Berhasil.<br/> Data KTP Ayah Sudah Tersimpan</div>');
				$this->m_ppdb->update_data('file_siswa', $data_foto, $id_siswa);		
				redirect('preview');
			}else{
				$this->session->set_flashdata('msg','<div class="alert alert-warning text-center">Upload Gagal<br/> '.$this->ktpayahupload->display_errors().'</div>');
				redirect('preview');
			}
		}
		if (!empty($_FILES['ktpibu']['name'])) {
			$name = $_FILES["ktpibu"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'ktpibu-'.$data['inputNISN'].'';
			if (file_exists('./../media/siswa/'.$data['inputNISN'].'/ktpibu-'.$data['inputNISN'].'.'.$ext.'')) {  
				$s = $this->db->query("select ktpibu from file_siswa where id_siswa='".$data['inputID']."'")->row();;
				unlink('./../media/siswa/'.$data['inputNISN'].'/'.$s->ktpibu);
			}
			$data_foto['ktpibu'] = 'ktpibu-'.$data['inputNISN'].'.'.$ext.'';
			$this->load->library('upload', $config, 'ktpibuupload');
			if ($this->ktpibuupload->do_upload('ktpibu')){
				$this->session->set_flashdata('msg','<div class="alert alert-success text-center">Upload Berhasil.<br/> Data KTP Ibu Sudah Tersimpan</div>');
				$this->m_ppdb->update_data('file_siswa', $data_foto, $id_siswa);		
				redirect('preview');
			}else{
				$this->session->set_flashdata('msg','<div class="alert alert-warning text-center">Upload Gagal<br/> '.$this->ktpibuupload->display_errors().'</div>');
				redirect('preview');
			}
		}
		if (!empty($_FILES['ijazah']['name'])) {
			$name = $_FILES["ijazah"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'ijazah-'.$data['inputNISN'].'';
			if (file_exists('./../media/siswa/'.$data['inputNISN'].'/ijazah-'.$data['inputNISN'].'.'.$ext.'')) {  
				$s = $this->db->query("select ijazah from file_siswa where id_siswa='".$data['inputID']."'")->row();;
				unlink('./../media/siswa/'.$data['inputNISN'].'/'.$s->ijazah);
			}
			$data_foto['ijazah'] = 'ijazah-'.$data['inputNISN'].'.'.$ext.'';
			$this->load->library('upload', $config, 'ijazahupload');
			if ($this->ijazahupload->do_upload('ijazah')){
				$this->session->set_flashdata('msg','<div class="alert alert-success text-center">Upload Berhasil.<br/> Data Ijazah Sudah Tersimpan</div>');
				$this->m_ppdb->update_data('file_siswa', $data_foto, $id_siswa);		
				redirect('preview');
			}else{
				$this->session->set_flashdata('msg','<div class="alert alert-warning text-center">Upload Gagal<br/> '.$this->ijazahupload->display_errors().'</div>');
				redirect('preview');
			}
		}
		if (!empty($_FILES['sktm']['name'])) {
			$name = $_FILES["sktm"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'sktm-'.$data['inputNISN'].'';
			if (file_exists('./../media/siswa/'.$data['inputNISN'].'/sktm-'.$data['inputNISN'].'.'.$ext.'')) {  
				$s = $this->db->query("select sktm from file_siswa where id_siswa='".$data['inputID']."'")->row();;
				unlink('./../media/siswa/'.$data['inputNISN'].'/'.$s->sktm);
			}
			$data_foto['sktm'] = 'sktm-'.$data['inputNISN'].'.'.$ext.'';
			$this->load->library('upload', $config, 'sktmupload');
			if ($this->sktmupload->do_upload('sktm')){
				$this->session->set_flashdata('msg','<div class="alert alert-success text-center">Upload Berhasil.<br/> Data SKTM Sudah Tersimpan</div>');
				$this->m_ppdb->update_data('file_siswa', $data_foto, $id_siswa);		
				redirect('preview');
			}else{
				$this->session->set_flashdata('msg','<div class="alert alert-warning text-center">Upload Gagal<br/> '.$this->sktmupload->display_errors().'</div>');
				redirect('preview');
			}
		}
		if (!empty($_FILES['pasphoto']['name'])) {
			$name = $_FILES["pasphoto"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'pasphoto-'.$data['inputNISN'].'';
			if (file_exists('./../media/siswa/'.$data['inputNISN'].'/pasphoto-'.$data['inputNISN'].'.'.$ext.'')) {  
				$s = $this->db->query("select pasphoto from file_siswa where id_siswa='".$data['inputID']."'")->row();;
				unlink('./../media/siswa/'.$data['inputNISN'].'/'.$s->pasphoto);
			}
			$data_foto['pasphoto'] = 'pasphoto-'.$data['inputNISN'].'.'.$ext.'';
			$this->load->library('upload', $config, 'pasphotoupload');
			if ($this->pasphotoupload->do_upload('pasphoto')){
				$this->session->set_flashdata('msg','<div class="alert alert-success text-center">Upload Berhasil.<br/> Data Pas Photo Sudah Tersimpan</div>');
				$this->m_ppdb->update_data('file_siswa', $data_foto, $id_siswa);		
				redirect('preview');
			}else{
				$this->session->set_flashdata('msg','<div class="alert alert-warning text-center">Upload Gagal<br/> '.$this->pasphotoupload->display_errors().'</div>');
				redirect('preview');
			}
		}
	}
	
	public function edit_data(){
		$data = $this->input->post();
		
		$data_thp_1['nama'] = $data['nama'];
		$data_thp_1['nis'] = $data['nis'];
		$data_thp_1['kelas'] = '0';
		$data_thp_1['id_terima'] = '1';
		$data_thp_1['email'] = $data['email'];
		$data_thp_1['password'] = $data['password'];
		$data_thp_1['nohp'] = $data['nohp'];
		
		$data_thp_2['jk'] = $data['jk'];
		$data_thp_2['agama'] = $data['agama'];
		$data_thp_2['nama_asalsekolah'] = $data['nama_asalsekolah'];
		$data_thp_2['anak_ke'] = $data['anak_ke'];
		$data_thp_2['bersaudara'] = $data['bersaudara'];
		$data_thp_2['alamat'] = $data['alamat'];
		$data_thp_2['tempat'] = $data['tempat'];
		$data_thp_2['tanggal_lahir'] = $data['tanggal_lahir'];
		$data_thp_2['rt'] = $data['rt'];
		$data_thp_2['rw'] = $data['rw'];
		$data_thp_2['goldar'] = $data['goldar'];
		$data_thp_2['hobi'] = $data['hobi'];
		
		$data_thp_3['nama_ayah'] = $data['nama_ayah'];
		$data_thp_3['status_ayah'] = $data['status_ayah'];
		$data_thp_3['pendidikan_terakhir_ayah'] = $data['pendidikan_terakhir_ayah'];
		$data_thp_3['pekerjaan_ayah'] = $data['pekerjaan_ayah'];
		$data_thp_3['penghasilan_ayah'] = $data['penghasilan_ayah'];
		$data_thp_3['no_hp_ayah'] = $data['no_hp_ayah'];
		$data_thp_3['nama_ibu'] = $data['nama_ibu'];
		$data_thp_3['status_ibu'] = $data['status_ibu'];
		$data_thp_3['pendidikan_terakhir_ibu'] = $data['pendidikan_terakhir_ibu'];
		$data_thp_3['pekerjaan_ibu'] = $data['pekerjaan_ibu'];
		$data_thp_3['penghasilan_ibu'] = $data['penghasilan_ibu'];
		$data_thp_3['no_hp_ibu'] = $data['no_hp_ibu'];
		if ($data['ada_wali'] == '1') {
			$data_thp_3['nama_wali'] = $data['nama_wali'];
			$data_thp_3['pendidikan_terakhir_wali'] = $data['pendidikan_terakhir_wali'];
			$data_thp_3['pekerjaan_wali'] = $data['pekerjaan_wali'];
			$data_thp_3['penghasilan_wali'] = $data['penghasilan_wali'];
			$data_thp_3['no_hp_wali'] = $data['no_hp_wali'];
		}
		
		$where = "id_siswa='".$data['id_siswa']."'";
		$this->m_ppdb->update_data('keterangan_siswa_ortu', $data_thp_3, $where);
		$this->m_ppdb->update_data('keterangan_siswa', $data_thp_2, $where);
		$this->m_ppdb->update_data('siswa', $data_thp_1, $where);
	}
	
	public function pengumuman(){
		if(!$this->session->status){
			redirect('login');
		}
		if ($this->uri->segment('2') == "cetak") {
			$datasiswa = $this->m_ppdb->lihat_data($this->session->id)->row();
			if ($datasiswa->id_terima != '2') {
				redirect('pengumuman');
			}
			$datasekolah = $this->m_ppdb->list_sekolah()->row();
			$ketuapanitia = $this->m_ppdb->ketua_panitia()->row();
		    $waktu_daftarulang = $this->m_ppdb->waktu_daftarulang()->row();
		    $waktu_mpls = $this->m_ppdb->waktu_mpls()->row();
			
			$mpdf = new Mpdf(['mode' => 'utf-8', 'format' => [210, 155]]);
			function hariIndo ($hariInggris) {
			  switch ($hariInggris) {
				case 'Sunday':
				  return 'Minggu';
				case 'Monday':
				  return 'Senin';
				case 'Tuesday':
				  return 'Selasa';
				case 'Wednesday':
				  return 'Rabu';
				case 'Thursday':
				  return 'Kamis';
				case 'Friday':
				  return 'Jumat';
				case 'Saturday':
				  return 'Sabtu';
				default:
				  return 'hari tidak valid';
			  }
			}
			function bulanIndo ($bulanInggris) {
			  switch ($bulanInggris) {
				case 'January':
				  return 'Januari';
				case 'February':
				  return 'Februari';
				case 'March':
				  return 'Maret';
				case 'April':
				  return 'April';
				case 'May':
				  return 'Mei';
				case 'June':
				  return 'Juni';
				case 'July':
				  return 'Juli';
				case 'August':
				  return 'Agustus';
				case 'September':
				  return 'September';
				case 'October':
				  return 'Oktober';
				case 'November':
				  return 'November';
				case 'December':
				  return 'Desember';
				default:
				  return 'bulan tidak valid';
			  }
			}
			$html='
			<!DOCTYPE html>
			<html>
			<head>
			<style>
			body {
				font-family: "Times New Roman", Times, serif;
			}
			h1,h2,h3,h4,h5 {
				margin:0;
			}
			table, thead {
				border: 1px solid black;
				
			}
			th, td {
			  border: 1px solid #fff;
			  border-collapse: collapse;
			  padding: 5px;
			  text-align: left;    
			}
			p {
				font-size: 10px;
				margin:0;
			}
			</style>
			</head>
			<body>
			
			<table style="width:100%">
				<tbody>
					<tr>
						<td rowspan="6" style="padding-left: 10px;"><img src="'.base_url("./../media/index.png").'" width="95" /></td>
					</tr>
					<tr>
						<td style="font-size: 13px; text-align:center; padding:0;"><h3>DINAS PENDIDIKAN PROVINSI JAWA BARAT</h3></td>
					</tr>
					<tr>
						<td style="text-align:center; padding:0;"><h4>'.$datasekolah->nama_sekolah.'</h4></td>
					</tr>
					<tr>
						<td style="text-align:center; padding:0;"><p>'.$datasekolah->alamat_sekolah.'</p></td>
					</tr>
					<tr>
						<td style="text-align:center; padding:0;"><p>Telepon  '.$datasekolah->tlpn.' Email: '.$datasekolah->email.'</p></td>
					</tr>
				<tbody>
			</table>
			
			<table style="width:100%">
			  <thead>
				<tr>
					<th style="width: 120px; text-align: center;font-size: 9px; padding: 0;">Nomor Registrasi</th>
					<th rowspan="2" style="text-align: center;font-size: 11px; padding: 0; padding-right: 120px">KARTU BUKTI PENDAFTARAN CALON PESERTA DIDIK BARU</th>
				</tr>
				<tr>
					<th style="width: 120px; text-align: center;font-size: 11px; padding: 0;">'.date("Ymd", strtotime($datasiswa->tanggal_daftar)).$this->session->id.'</th>
				</tr>
			  </thead>
			</table>
			<table style="width:100%">
			  <thead>
				<tr>
				  <td colspan="2" style="text-align:center; padding: 0; font-size: 12px;">Selamat Anda telah terdaftar sebagai Calon Siswa di '.$datasekolah->nama_sekolah.'</td>
				</tr>
			  </thead>
			  <tbody>
					<tr>
						<td colspan="2" style="padding: 0;">
							<table style="width:100%; border-radius: 10%; margin: 0 50px;">
								<tr>
									<td style="padding: 0; font-size: 10px;">Nama Lengkap</td>
									<td style="padding: 0; font-size: 10px;">:</td>
									<td style="padding: 0; font-size: 10px;">'.$datasiswa->nama.'</td>
								</tr>
								<tr>
									<td style="padding: 0; font-size: 10px;">NISN</td>
									<td style="padding: 0; font-size: 10px;">:</td>
									<td style="padding: 0; font-size: 10px;">'.$datasiswa->nis.'</td>
								</tr>
								<tr>
									<td style="padding: 0; font-size: 10px;">Tempat, Tanggal Lahir</td>
									<td style="padding: 0; font-size: 10px;">:</td>
									<td style="padding: 0; font-size: 10px;">'.$datasiswa->tempat.', '.date("d-m-Y", strtotime($datasiswa->tanggal_lahir)).'</td>
								</tr>
								<tr>
									<td style="padding: 0; font-size: 10px;">Asal Sekolah</td>
									<td style="padding: 0; font-size: 10px;">:</td>
									<td style="padding: 0; font-size: 10px;">'.$datasiswa->nama_asalsekolah.'</td>
								</tr>
								<tr>
									<td style="padding: 0; font-size: 10px;">Tanggal Daftar</td>
									<td style="padding: 0; font-size: 10px;">:</td>
									<td style="padding: 0; font-size: 10px;">'.date("d-m-Y", strtotime($datasiswa->tanggal_daftar)).'</td>
								</tr>
								<tr>
									<td style="padding: 0; font-size: 10px;">Tanggal Diterima</td>
									<td style="padding: 0; font-size: 10px;">:</td>
									<td style="padding: 0; font-size: 10px;">'.date("d-m-Y", strtotime($datasiswa->tanggal_terima)).'</td>
								</tr>
							</table>
					   </td>
				  </tr>
				  <tr>
						<td colspan="2" style="text-align:center; padding:0; font-size: 12px;">
							<b>Panitia Penerimaan Peserta Didik Baru</b>
						</td>
				  </tr>
				  <tr>
						<td colspan="2" style="text-align:center; padding:0; font-size: 12px;">
							<b>'.$datasekolah->nama_sekolah.'</b>
						</td>
				  </tr>
				  <tr>
						<td colspan="2" style="text-align:center; padding:0; font-size: 12px;">
							<b>Tahun Ajaran '.date("Y").'/'.date('Y', strtotime('+1 year')).'</b>
						</td>
				  </tr>
                	<tr>
                    	<td style="padding:0; font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                    	<td style="padding:0; font-size: 11px;">Cirebon, '.hariIndo(date('l')).' '.date('d').' '.bulanIndo(date('F')).' '.date('Y').'</td>
                   	</tr>
                	<tr>
                    	<td style="padding:0; font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Jadwal :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                    	<td style="padding:0; font-size: 11px;">Ketua PPDB '.$datasekolah->nama_sekolah.'</td>
                   	</tr>
                	<tr>
                    	<td style="padding:0; font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Daftar Ulang : '.date("d-m-Y", strtotime($waktu_daftarulang->dibuka)).'</td>
                    	<td style="padding:0; font-size: 11px;">&nbsp;</td>
                   	</tr>
                	<tr>
                    	<td style="padding:0; font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PLS &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: '.date("d-m-Y", strtotime($waktu_mpls->ditutup)).'</td>
                    	<td style="padding:0; font-size: 11px;">&nbsp;</td>
                   	</tr>
                	<tr>
                    	<td style="padding:0; font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Berkas yang dibawa saat Daftar Ulang:</td>
                    	<td style="padding:0; font-size: 11px;">'.$ketuapanitia->nama.'</td>
                   	</tr>
                	<tr>
                    	<td style="padding:0; font-size: 9px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<em>FC NISN, FC KK, FC KTP Bapak & Ibu, Surat Kelulusan <strong>Asli</strong> dan, Pas Foto 2x3 & 3x4 2 Buah</em></td>
                    	<td style="padding:0; font-size: 11px;">NIP. '.$ketuapanitia->nip.'</td>
                   	</tr>
                </tbody>
            </table>
			<table style="width:100%; border: 1px solid #fff">
				<tbody>
					<tr>
						<td style="font-size: 9px;"><em>* Simpan bukti pendaftaran dan serahkan pada saat Daftar Ulang berikut dengan Berkas yang diperlukan</em></td>
						<td style="float: right; font-size: 9px;">Tanggal Cetak : '.date("d-m-Y").'</td>
					</tr>
				</tbody>
			</table>

			</body>
			</html>';
			// echo $html;
			$mpdf->WriteHTML(utf8_encode($html));
			$mpdf->Output('bukti_pendaftaran-'.$datasiswa->nis.'.pdf', 'I');
		}
		$data['title'] = 'Pengumuman';
		$data['judul'] = 'PPDB Online Menu';
		
		$data['status_pengumuman'] = $this->m_ppdb->pengumuman($this->session->id)->result();
		$data['sekolah'] = $this->m_ppdb->list_sekolah()->result();
		$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
		$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
		$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
		
		$this->header($data);
		$this->load->view('pengumuman');
		$this->load->view('_template/footer');
	}
	//Logout
	public function logout(){
		$this->session->sess_destroy();
		redirect('daftar');
	}
}
?>