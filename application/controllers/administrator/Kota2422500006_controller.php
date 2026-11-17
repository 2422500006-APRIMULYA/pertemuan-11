<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kota2422500006_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_administrator_logged_in();
        $this->load->model('Kota2422500006_model');
    }

    public function index()
    {
        $data['list_Kota'] = $this->Kota2422500006_model->get_all();
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/Kota2422500006/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah_Kota2422500006()
    {
        $data['title'] = 'Tambah Kota2422500006';
        $this->form_validation->set_rules('nama_kota006', 'Nama Kota', 'required');
        $this->form_validation->set_rules('jenis_kota006', 'Jenis Kota', 'required');
        $this->form_validation->set_rules('provinsi006', 'Provinsi', 'required');
        $this->form_validation->set_rules('status006', 'Status', 'required');

        if ($this->form_validation->run() !== FALSE) {
            $this->__simpan_Kota2422500006();
        } else {
            $this->load->view('administrator/templates/header', $data);
            $this->load->view('administrator/templates/sidebar');
            $this->load->view('administrator/Kota2422500006/tambah_Kota');
            $this->load->view('administrator/templates/footer');
        }
    }

    private function __simpan_Kota2422500006()
    {
        $data = [
            'nama_kota006'   => ucwords($this->input->post('nama_kota006')),
            'jenis_kota006'  => ucfirst($this->input->post('jenis_kota006')),
            'provinsi006'    => ucwords($this->input->post('provinsi006')),
            'status006'      => $this->input->post('status006')
        ];

        $simpan = $this->Kota2422500006_model->tambah($data);

        if ($simpan) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    <div>Berhasil menambahkan Kota2422500006!!</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>Gagal menambahkan Kota2422500006!!</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        }
        redirect('administrator/Kota2422500006');
    }

    public function hapus_Kota2422500006($id)
    {
        $Kota2422500006 = $this->Kota2422500006_model->get_by_id($id);
        if ($Kota2422500006) {
            $hapus = $this->Kota2422500006_model->hapus($id);
            if ($hapus) {
                $this->session->set_flashdata('message', '
                    <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                            <use xlink:href="#check-circle-fill" />
                        </svg>
                        <div>Berhasil menghapus Kota2422500006!!</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                ');
            } else {
                $this->session->set_flashdata('message', '
                    <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>Gagal menghapus Kota2422500006!!</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                ');
            }
            redirect('administrator/Kota2422500006');
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>Kota2422500006 tidak ditemukan!!</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
            redirect('administrator/Kota2422500006');
        }
    }

    public function ubah_Kota2422500006($id)
    {
        $Kota2422500006 = $this->Kota2422500006_model->get_by_id($id);
        if ($Kota2422500006) {
            $this->form_validation->set_rules('nama_kota006', 'Nama Kota', 'required');
            $this->form_validation->set_rules('jenis_kota006', 'Jenis Kota', 'required');
            $this->form_validation->set_rules('provinsi006', 'Provinsi', 'required');
            $this->form_validation->set_rules('status006', 'Status', 'required');

            if ($this->form_validation->run() != FALSE) {
                $this->__ubah_Kota2422500006($id);
            } else {
                $data['title'] = 'Ubah Kota2422500006';
                $data['Kota2422500006'] = $Kota2422500006;
                $this->load->view('administrator/templates/header', $data);
                $this->load->view('administrator/templates/sidebar');
                $this->load->view('administrator/Kota2422500006/ubah_Kota', $data);
                $this->load->view('administrator/templates/footer');
            }
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>Kota2422500006 tidak ditemukan!!</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
            redirect('administrator/Kota2422500006');
        }
    }

    private function __ubah_Kota2422500006($id)
    {
        $data = [
            'nama_kota006'   => ucwords($this->input->post('nama_kota006')),
            'jenis_kota006'  => ucfirst($this->input->post('jenis_kota006')),
            'provinsi006'    => ucwords($this->input->post('provinsi006')),
            'status006'      => $this->input->post('status006')
        ];

        $ubah = $this->Kota2422500006_model->ubah($data, $id);

        if ($ubah) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    <div>Berhasil mengubah Kota2422500006!!</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>Gagal mengubah Kota2422500006!!</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        }
        redirect('administrator/Kota2422500006');
    }
}