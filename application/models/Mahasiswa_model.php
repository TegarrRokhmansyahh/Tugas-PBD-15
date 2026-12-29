<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    private $tabel = 'mahasiswa';

    public function semua()
    {
        return $this->db->order_by('id', 'DESC')->get($this->tabel)->result_array();
    }

    // Cek NPM kembar (abaikan baris yang sedang diedit)
    public function npm_ada($npm, $id = 0)
    {
        return $this->db->where('npm', $npm)->where('id !=', $id)
                        ->count_all_results($this->tabel) > 0;
    }

    public function tambah($data)
    {
        return $this->db->insert($this->tabel, $data);
    }

    public function ubah($id, $data)
    {
        return $this->db->where('id', $id)->update($this->tabel, $data);
    }

    public function hapus($id)
    {
        return $this->db->where('id', $id)->delete($this->tabel);
    }
}
