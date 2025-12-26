<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * 
 */
class M_Ppdb extends CI_Model{
	
	function __construct()
    {
        parent::__construct();

    }
	
	function login_csiswa($where){
        $this->db->select('*');
        $this->db->from('siswa');
		$this->db->where($where);
        return $this->db->get();
    }
	
	function introppdb(){
		$this->db->select('*');
		$this->db->from('depan_ppdb');
		return $this->db->get();
	}
	
	function FAQ(){
		$this->db->select('depan_ppdb.FAQ');
		$this->db->from('depan_ppdb');
		return $this->db->get();
	}
	
	function insert_csiswa($table, $data){
        $this->db->insert($table, $data);
    }
	
	function last_siswa_id(){
		return $this->db->query("SELECT `AUTO_INCREMENT` AS id_siswa FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '".$this->db->database."' AND TABLE_NAME = 'siswa'");
	}

	function lihat_data($where){
		$this->db->select('siswa.nama, siswa.nis, siswa.email, siswa.password, siswa.nohp, siswa.id_terima, keterangan_siswa.jk, keterangan_siswa.agama, keterangan_siswa.nama_asalsekolah, keterangan_siswa.anak_ke, keterangan_siswa.bersaudara, keterangan_siswa.alamat, keterangan_siswa.tempat, keterangan_siswa.tanggal_lahir, keterangan_siswa.rt, keterangan_siswa.rw, keterangan_siswa.hobi, desa.nama_desa, kecamatan.nama_kecamatan, kota.nama_kota, keterangan_siswa_ortu.nama_ayah, keterangan_siswa_ortu.pendidikan_terakhir_ayah, keterangan_siswa_ortu.status_ayah, keterangan_siswa_ortu.pekerjaan_ayah, keterangan_siswa_ortu.no_hp_ayah, keterangan_siswa_ortu.penghasilan_ayah, keterangan_siswa_ortu.nama_ibu, keterangan_siswa_ortu.pendidikan_terakhir_ibu, keterangan_siswa_ortu.status_ibu, keterangan_siswa_ortu.pekerjaan_ibu, keterangan_siswa_ortu.no_hp_ibu, keterangan_siswa_ortu.penghasilan_ibu, keterangan_siswa_ortu.nama_wali, keterangan_siswa_ortu.pendidikan_terakhir_wali, keterangan_siswa_ortu.pekerjaan_wali, keterangan_siswa_ortu.no_hp_wali, keterangan_siswa_ortu.penghasilan_wali, file_siswa.ijazah, file_siswa.skhun, file_siswa.ktpayah, file_siswa.ktpibu, file_siswa.kk, file_siswa.sktm, file_siswa.pasphoto, keterangan_siswa_daftar.tanggal_daftar, keterangan_siswa_daftar.tanggal_terima');
        $this->db->from('siswa');
		$this->db->join('keterangan_siswa', 'siswa.id_siswa=keterangan_siswa.id_siswa');
		$this->db->join('keterangan_siswa_ortu', 'siswa.id_siswa=keterangan_siswa_ortu.id_siswa');
		$this->db->join('keterangan_siswa_daftar', 'siswa.id_siswa=keterangan_siswa_daftar.id_siswa');
		$this->db->join('file_siswa', 'siswa.id_siswa=file_siswa.id_siswa');
		$this->db->join('kota', 'keterangan_siswa.id_kota=kota.id_kota');
		$this->db->join('kecamatan', 'keterangan_siswa.id_kecamatan=kecamatan.id_kecamatan');
		$this->db->join('desa', 'keterangan_siswa.id_desa=desa.id_desa');
		$this->db->where('siswa.id_siswa', $where);
        return $this->db->get();
	}
	
	function calon_data_siswa(){
		$this->db->select('siswa.id_siswa, siswa.nis, siswa.nama, keterangan_siswa.jk, keterangan_siswa.nama_asalsekolah, keterangan_siswa.jurpil, keterangan_siswa.jurpilalt, keterangan_siswa_daftar.tanggal_daftar, status_siswa.status');
        $this->db->from('siswa');
		$this->db->join('keterangan_siswa', 'siswa.id_siswa=keterangan_siswa.id_siswa');
		$this->db->join('keterangan_siswa_daftar', 'siswa.id_siswa=keterangan_siswa_daftar.id_siswa');
		$this->db->join('status_siswa', 'siswa.id_terima=status_siswa.id_terima');
		$this->db->where('year(keterangan_siswa_daftar.tanggal_daftar)', date('Y'));
		$this->db->order_by('siswa.id_siswa', 'DESC');
        return $this->db->get();
	}
	function list_total_cowo(){
		$this->db->select('*');
        $this->db->from('siswa');
		$this->db->join('keterangan_siswa_daftar', 'siswa.id_siswa=keterangan_siswa_daftar.id_siswa');
		$this->db->join('keterangan_siswa', 'siswa.id_siswa=keterangan_siswa.id_siswa');
		$this->db->where('keterangan_siswa.jk', 'Laki-Laki');
		$this->db->where('year(keterangan_siswa_daftar.tanggal_daftar)', '2020');
        return $this->db->get();
	}
	function list_total_cewe(){
		$this->db->select('keterangan_siswa.jk');
        $this->db->from('siswa');
		$this->db->join('keterangan_siswa_daftar', 'siswa.id_siswa=keterangan_siswa_daftar.id_siswa');
		$this->db->join('keterangan_siswa', 'siswa.id_siswa=keterangan_siswa.id_siswa');
		$this->db->where('keterangan_siswa.jk', 'Perempuan');
		$this->db->where('year(keterangan_siswa_daftar.tanggal_daftar)', '2020');
        return $this->db->get();
	}
	function update_data($table, $data, $where){
        $this->db->where($where);
        $this->db->update($table, $data);
    }

	function pengumuman($where){
		$this->db->select('siswa.nama, siswa.id_terima, status_siswa.status');
        $this->db->from('siswa');
		$this->db->join('status_siswa', 'siswa.id_terima=status_siswa.id_terima');
		$this->db->where('id_siswa', $where);
        return $this->db->get();
	}
	function waktu_pengumuman(){
		$this->db->select('pengumuman.dibuka');
        $this->db->from('pengumuman');
        $this->db->where('id_pengumuman', '1');
        return $this->db->get();
    }
	function waktu_pendaftaran(){
		$this->db->select('*');
		$this->db->from('pengumuman');
        $this->db->where('id_pengumuman', '2');
		return $this->db->get();
	}
	function waktu_daftarulang(){
		$this->db->select('*');
		$this->db->from('pengumuman');
        $this->db->where('id_pengumuman', '3');
		return $this->db->get();
	}
	function waktu_mpls(){
		$this->db->select('*');
		$this->db->from('pengumuman');
        $this->db->where('id_pengumuman', '4');
		return $this->db->get();
	}
	function carousel(){
		$this->db->select('*');
		$this->db->from('depan_ppdb_carousel');
		return $this->db->get();
	}
	function kotakab(){
		$this->db->select('*');
        $this->db->from('kota');
		$this->db->where('id_provinsi', '32');
        return $this->db->get();
    }
	function kecamatan($where){
		$this->db->select('*');
        $this->db->from('kecamatan');
		$this->db->where('id_kota', $where);
        return $this->db->get();
    }
	function desa($where){
		$this->db->select('*');
        $this->db->from('desa');
		$this->db->where('id_kecamatan', $where);
        return $this->db->get();
    }
	
	function list_sekolah(){
		$this->db->select('sekolah.id_sekolah, sekolah.nama_sekolah, sekolah.npsn, sekolah.alamat_sekolah, sekolah.email, jenjang.nama_jenjang, sekolah.tlpn, sekolah.hp');
        $this->db->from('sekolah');
		$this->db->join('jenjang', 'sekolah.id_jenjang=jenjang.id_jenjang');
        return $this->db->get();
    }
	
	function list_panitia(){
		$this->db->select('guru.nama, guru.hp');
        $this->db->from('guru');
		$this->db->where('id_tugas_tambahan', '1');
		$this->db->or_where('id_tugas_tambahan', '2');
        return $this->db->get();
	}
	
	function ketua_panitia(){
		$this->db->select('guru.nama, guru.nip');
        $this->db->from('guru');
		$this->db->where('id_tugas_tambahan', '1');
        return $this->db->get();
	}
}
?>