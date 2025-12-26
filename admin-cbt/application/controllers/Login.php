<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Admin', 'm_admin');
    }	//Header
	private function header($data){
		//admin
		// if ($this->session->status == 'admin') {
			# code...
			$data['perkelas'] = $this->m_admin->perkelas()->result();
		// }
		// Guru
		// if ($this->session->status == 'guru') {
			// # code...
			// $guru = $this->session->id;
			// $data['perkelas'] = $this->m_admin->perkelas_g($guru)->result();
		// }
		//$data['perkelas'] = $this->m_admin->perkelas()->result();

		$this->load->view('template/header-skor', $data);
	}

    //index
    public function index(){
        if($this->session->status){
            redirect('');
        }
        $this->load->view('template/login');
    }
	public function livescore(){
	
		$data['judul'] = '';
		$data['title'] = 'Live Skor';
		$data['listujian'] = $this->m_admin->list_ujian()->result();
		$id_ujian = $this->uri->segment(2);
		
		if ($id_ujian != '') {
			$data_ujian = $this->db->query('SELECT ujian.id_guru, guru.nama, ujian.id_mapel, mapel.mapel, ujian.id_kelas, (SELECT GROUP_CONCAT(kelas.kelas) FROM kelas WHERE FIND_IN_SET( kelas.id_kelas, ujian.id_kelas)) AS kelas FROM ujian INNER JOIN guru ON ujian.id_guru=guru.id_guru INNER JOIN mapel ON ujian.id_mapel=mapel.id_mapel WHERE ujian.id_ujian='.$id_ujian.'')->result();
			$data['judul'] = '<small>Kelas '.$data_ujian[0]->kelas.' | Nilai '.$data_ujian[0]->mapel.'</small>';
			$data['title'] = 'Skor '.$data_ujian[0]->mapel.' '.$data_ujian[0]->kelas;
			$data['nilai'] = $this->nilai_by_mapel($data_ujian[0]->id_kelas, $data_ujian[0]->id_mapel, $data_ujian[0]->id_guru, $id_ujian)->result();
			$data['id_ujian'] = $id_ujian;		
		}
		$this->header($data);
		$this->load->view('livescore/livescore');
		$this->load->view('template/footer');
	}
	
	public function liveupdatescore(){	
		$id_ujian = $this->input->post('id_ujian');
		
		if ($id_ujian != '') {
			$data_ujian = $this->db->query('SELECT ujian.id_guru, guru.nama, ujian.id_mapel, mapel.mapel, ujian.id_kelas, kelas.kelas FROM ujian INNER JOIN guru ON ujian.id_guru=guru.id_guru INNER JOIN mapel ON ujian.id_mapel=mapel.id_mapel INNER JOIN kelas ON ujian.id_kelas=kelas.id_kelas WHERE ujian.id_ujian='.$id_ujian.'')->result();
			$data['nilai'] = $this->nilai_by_mapel($id_ujian)->result();
			// for ($i=0; $i < count($data['nilai']); $i++) {
				// $data['nilai'][$i]->persentase = '100';
			// }
			$data['id_ujian'] = $id_ujian;		
		}
		echo json_encode($data['nilai']);
	}
	
	public function liveperolehan(){
		// $kelas = '9';
		// $mapel = '30';
		// $id_guru = '20';
		// $id_ujian = '296';
	
		$data['judul'] = '';
		$data['title'] = 'Live Skor';
		$data['listujian'] = $this->m_admin->list_ujian()->result();
		$id_ujian = $this->uri->segment(2);
		
		if ($id_ujian != '') {
			$data_ujian = $this->db->query('SELECT ujian.id_guru, guru.nama, ujian.id_mapel, mapel.mapel, ujian.id_kelas, (SELECT GROUP_CONCAT(kelas.kelas) FROM kelas WHERE FIND_IN_SET( kelas.id_kelas, ujian.id_kelas)) AS kelas FROM ujian INNER JOIN guru ON ujian.id_guru=guru.id_guru INNER JOIN mapel ON ujian.id_mapel=mapel.id_mapel WHERE ujian.id_ujian='.$id_ujian.'')->result();
			$data['judul'] = '<small>Kelas '.$data_ujian[0]->kelas.' | Nilai '.$data_ujian[0]->mapel.'</small>';
			$data['title'] = 'Skor '.$data_ujian[0]->mapel.' '.$data_ujian[0]->kelas;
			$data['nilai'] = $this->nilai_by_mapel($data_ujian[0]->id_kelas, $data_ujian[0]->id_mapel, $data_ujian[0]->id_guru, $id_ujian)->result();
			$data['id_ujian'] = $id_ujian;	
			// $data['dataperolehan'] = $this->liveperolehaneksekusi($id_ujian)->result();
			// foreach($data['dataperolehan'] as $lus){
				// $data['datadoang'][] = $lus->jawaban;
			// }
			// $data['datadoangs'] = array_count_values($data['datadoang']);
		}
		$this->header($data);
		$this->load->view('livescore/liveperolehan');
		$this->load->view('template/footer');
	}
	
	public function liveperolehanscore(){	
		$id_ujian = $this->input->post('id_ujian');
		
		if ($id_ujian != '') {
			$data_ujian = $this->db->query('SELECT ujian.id_guru, guru.nama, ujian.id_mapel, mapel.mapel, ujian.id_kelas, kelas.kelas FROM ujian INNER JOIN guru ON ujian.id_guru=guru.id_guru INNER JOIN mapel ON ujian.id_mapel=mapel.id_mapel INNER JOIN kelas ON ujian.id_kelas=kelas.id_kelas WHERE ujian.id_ujian='.$id_ujian.'')->result();
			$data['nilai'] = $this->liveperolehaneksekusi($id_ujian)->result();
			// for ($i=0; $i < count($data['nilai']); $i++) {
				// $data['nilai'][$i]->persentase = '100';
			// }
			$data['id_ujian'] = $id_ujian;	
			foreach($data['nilai'] as $lus){
				$data['datadoang'][] = $lus->jawaban;
			}
			$data['datadoangs'] = array_count_values($data['datadoang']);
		}
		echo json_encode($data['datadoangs']);
	}
	
	function liveperolehaneksekusi($id_ujian){
		return $this->db->query('SELECT siswa.id_siswa, kelas.kelas, siswa.nis, siswa.nama, mapel.mapel, mapel.id_mapel, ikut_ujian.id_tes, ikut_ujian.id_ujian, ikut_ujian.type_ujian, (SELECT SUBSTRING_INDEX(ikut_ujian.list_jawaban, ":", -1))As jawaban, ikut_ujian.nilai, ikut_ujian.ip_address, ujian.id_kelas, ujian.id_mapel FROM siswa INNER JOIN kelas ON siswa.kelas=kelas.id_kelas, ikut_ujian, ujian, mapel WHERE ikut_ujian.id_siswa=siswa.id_siswa AND ujian.id_mapel=mapel.id_mapel AND ikut_ujian.id_ujian="'.$id_ujian.'" GROUP BY ikut_ujian.id_tes ORDER BY jawaban ASC');
	}
	
	function nilai_by_mapel($id_ujian){
		// return $this->db->query('SELECT siswa.id_siswa, siswa.nis, siswa.nama, mapel.mapel, ikut_ujian.id_tes, ikut_ujian.id_ujian, ikut_ujian.type_ujian, ikut_ujian.nilai, ujian.id_kelas, ujian.id_mapel FROM siswa, ikut_ujian, ujian, mapel WHERE ikut_ujian.id_siswa=siswa.id_siswa AND ujian.id_mapel=mapel.id_mapel AND ikut_ujian.id_ujian='.$id_ujian.' AND ikut_ujian.id_kelas='.$kelas.' AND ujian.id_mapel='.$mapel.' AND ujian.id_guru='.$guru.' GROUP BY ikut_ujian.id_tes');
		// return $this->db->query('SELECT siswa.id_siswa, kelas.kelas, siswa.nis, siswa.nama, mapel.mapel, mapel.id_mapel, ikut_ujian.id_tes, ikut_ujian.id_ujian, ikut_ujian.type_ujian, ikut_ujian.nilai, ikut_ujian.list_jawaban, ujian.id_kelas, ujian.id_mapel FROM siswa INNER JOIN kelas ON siswa.kelas=kelas.id_kelas, ikut_ujian, ujian, mapel WHERE ikut_ujian.id_siswa=siswa.id_siswa AND ujian.id_mapel=mapel.id_mapel AND ikut_ujian.id_ujian='.$id_ujian.' GROUP BY ikut_ujian.id_tes ORDER BY ikut_ujian.nilai DESC');
		return $this->db->query('SELECT siswa.id_siswa, kelas.kelas, siswa.nis, siswa.nama, mapel.mapel, mapel.id_mapel, ikut_ujian.id_tes, ikut_ujian.id_ujian, ikut_ujian.type_ujian, ikut_ujian.nilai, ikut_ujian.ip_address, ujian.id_kelas, ujian.id_mapel FROM siswa INNER JOIN kelas ON siswa.kelas=kelas.id_kelas, ikut_ujian, ujian, mapel WHERE ikut_ujian.id_siswa=siswa.id_siswa AND ujian.id_mapel=mapel.id_mapel AND ikut_ujian.id_ujian="'.$id_ujian.'" GROUP BY ikut_ujian.id_tes ORDER BY ikut_ujian.nilai DESC');
	}
	public function actlogin(){
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$hak = $this->input->post('akses');
		$whereadmin = array('username' => $username);
		if($hak == 'admin'){
			$cek = $this->m_admin->login_admin($whereadmin);
			// if($cek->num_rows() > 0){
			// 	$d = $cek->row_array();
			// 	$data = array(
			// 		'id' => $d['id_admin'],
			// 		'nama' => $d['nama'],
			// 		'username' => $d['username'],
			// 		'status' => 'admin'
			// 	);
			// 	$this->session->set_userdata($data);
			// 	redirect('');
			// }
			// else{
			// 	$this->session->set_flashdata('gagal', 'Username / Password salah');
			// 	redirect('login');
			// }
			if ($cek->num_rows() > 0) {
				$d = $cek->row_array();
				if (password_verify($password, $d['password'])) {
					# data session
					$data = [
						'id' => $d['id_admin'],
						'nama' => $d['nama'],
						'username' => $d['username'],
						'status' => 'admin'
					];
					$this->session->set_userdata($data);
					redirect('');
				}
				else{
					$this->session->set_flashdata('gagal', 'Username / Password salah');
					redirect('login');
				}
			}
			else{
				$this->session->set_flashdata('gagal', 'Username / Password salah');
				redirect('login');
			}
		}
		if ($hak == 'guru') {
			# code...
			$cek = $this->m_admin->login_guru($username, $password);
			if ($cek->num_rows() > 0) {
				# code...
				$d = $cek->row_array();
				if (!empty($d['nip'])) {
					$d['username'] = $d['nip'];
				}else if(!empty($d['nuptk'])) {
					$d['username'] = $d['nuptk'];
				}else if(!empty($d['nuptk']) && !empty($d['nip'])) {
					$d['username'] = $d['nip'];
				}
				$data = array(
					'id' => $d['id_guru'],
					'nama' => $d['nama'],
					'username' => $d['username'],
					'mapel' => $d['mapel'],
					'id_tugas_tambahan' => $d['id_tugas_tambahan'],
					'status' => 'guru'
				);
				$this->session->set_userdata($data);
				redirect('');
            }
            else{
				$this->session->set_flashdata('gagal', 'Username / Password salah');
                redirect('login');
            }
		}
	}
}