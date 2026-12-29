<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $this->load->view('mahasiswa_view');
    }

    // READ
    public function data()
    {
        $this->json(['data' => $this->Mahasiswa_model->semua()]);
    }

    // CREATE
    public function simpan()
    {
        $data = $this->validasi();
        $this->Mahasiswa_model->tambah($data);
        $this->json(['pesan' => 'Data berhasil ditambahkan']);
    }

    // UPDATE
    public function update()
    {
        $id = (int) $this->input->post('id');
        $data = $this->validasi($id);
        $this->Mahasiswa_model->ubah($id, $data);
        $this->json(['pesan' => 'Data berhasil diubah']);
    }

    // DELETE
    public function hapus()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
        $this->Mahasiswa_model->hapus((int) $this->input->post('id'));
        $this->json(['pesan' => 'Data berhasil dihapus']);
    }

    private function validasi($id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $data = [];
        foreach (['npm', 'nama', 'kelas', 'prodi'] as $kolom) {
            $data[$kolom] = trim((string) $this->input->post($kolom));
            if ($data[$kolom] === '') {
                $this->gagal('Semua kolom wajib diisi');
            }
        }

        if ($this->Mahasiswa_model->npm_ada($data['npm'], $id)) {
            $this->gagal('NPM sudah terdaftar');
        }
        return $data;
    }

    private function json($data, $kode = 200)
    {
        $this->output->set_status_header($kode)
                     ->set_content_type('application/json')
                     ->set_output(json_encode($data));
    }

    private function gagal($pesan)
    {
        $this->json(['pesan' => $pesan], 422);
        $this->output->_display();
        exit;
    }
}
