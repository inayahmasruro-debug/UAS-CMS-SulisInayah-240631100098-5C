<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Alumni_model');
    }

    public function index() {
        $data['judul']  = 'Daftar Alumni';
        $data['alumni'] = $this->Alumni_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('alumni/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        $data['judul'] = 'Tambah Data Alumni';
        $data['aksi']  = base_url('alumni/simpan');
        $data['row']   = null;
        $this->load->view('templates/header', $data);
        $this->load->view('alumni/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        $this->_rules();
        if ($this->form_validation->run() == FALSE) {
            $this->tambah();
            return;
        }
        $data = [
            'nama'         => $this->input->post('nama'),
            'tahun_masuk'  => $this->input->post('tahun_masuk'),
            'tahun_lulus'  => $this->input->post('tahun_lulus'),
            'pekerjaan'    => $this->input->post('pekerjaan'),
        ];
        $this->Alumni_model->insert($data);
        $this->session->set_flashdata('sukses', 'Data alumni berhasil ditambahkan.');
        redirect('alumni');
    }

    public function edit($id) {
        $row = $this->Alumni_model->get_by_id($id);
        if (!$row) { redirect('alumni'); }
        $data['judul'] = 'Edit Data Alumni';
        $data['aksi']  = base_url('alumni/update/' . $id);
        $data['row']   = $row;
        $this->load->view('templates/header', $data);
        $this->load->view('alumni/form', $data);
        $this->load->view('templates/footer');
    }

    public function update($id) {
        $this->_rules();
        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
            return;
        }
        $data = [
            'nama'         => $this->input->post('nama'),
            'tahun_masuk'  => $this->input->post('tahun_masuk'),
            'tahun_lulus'  => $this->input->post('tahun_lulus'),
            'pekerjaan'    => $this->input->post('pekerjaan'),
        ];
        $this->Alumni_model->update($id, $data);
        $this->session->set_flashdata('sukses', 'Data alumni berhasil diubah.');
        redirect('alumni');
    }

    public function hapus($id) {
        $this->Alumni_model->delete($id);
        $this->session->set_flashdata('sukses', 'Data alumni berhasil dihapus.');
        redirect('alumni');
    }

    private function _rules() {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('tahun_masuk', 'Tahun Masuk', 'required|numeric');
        $this->form_validation->set_rules('tahun_lulus', 'Tahun Lulus', 'required|numeric');
        $this->form_validation->set_rules('pekerjaan', 'Pekerjaan', 'required');
    }
}