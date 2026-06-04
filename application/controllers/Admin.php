<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role_id') != 1) {
            redirect('auth/login');
        }
        $this->load->model('Job_model');
        $this->load->model('Application_model');
        $this->load->model('Company_model');
    }

    public function dashboard() {
        $data['jobs_count'] = $this->Job_model->get_total_jobs();
        $data['applications_count'] = $this->Application_model->get_total_applications();
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function jobs() {
        $data['jobs'] = $this->Job_model->get_all_jobs();
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/jobs/index', $data);
        $this->load->view('templates/footer');
    }

    public function create_job() {
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('requirements', 'Requirements', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/jobs/create');
            $this->load->view('templates/footer');
        } else {
            $data = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'requirements' => $this->input->post('requirements'),
                'is_active' => $this->input->post('is_active') ? 1 : 0,
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Job_model->insert_job($data);
            $this->session->set_flashdata('success', 'Job created successfully!');
            redirect('admin/jobs');
        }
    }

    public function edit_job($id = null) {
        $id = (int) $id;
        $job = $id ? $this->Job_model->get_job($id) : null;
        if (!$job) {
            $this->session->set_flashdata('error', 'Job not found.');
            redirect('admin/jobs');
            return;
        }

        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('requirements', 'Requirements', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['job'] = $job;
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/jobs/edit', $data);
            $this->load->view('templates/footer');
        } else {
            $update = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'requirements' => $this->input->post('requirements'),
                'is_active' => $this->input->post('is_active') ? 1 : 0,
            ];
            $this->Job_model->update_job($id, $update);
            $this->session->set_flashdata('success', 'Job updated successfully!');
            redirect('admin/jobs');
        }
    }

    public function delete_job($id = null) {
        if (strtoupper($this->input->server('REQUEST_METHOD')) !== 'POST') {
            $this->session->set_flashdata('error', 'Invalid request.');
            redirect('admin/jobs');
            return;
        }

        $id = (int) $id;
        $job = $id ? $this->Job_model->get_job($id) : null;
        if (!$job) {
            $this->session->set_flashdata('error', 'Job not found.');
            redirect('admin/jobs');
            return;
        }

        $this->Job_model->delete_job($id);
        $this->session->set_flashdata('success', 'Job deleted successfully!');
        redirect('admin/jobs');
    }

    public function company_profile() {
        $company = $this->Company_model->get_profile();

        $this->form_validation->set_rules('company_name', 'Nama Perusahaan', 'required|trim');
        $this->form_validation->set_rules('tagline', 'Tagline', 'trim');
        $this->form_validation->set_rules('description', 'Deskripsi', 'trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email');
        $this->form_validation->set_rules('phone', 'Telepon', 'trim');
        $this->form_validation->set_rules('website', 'Website', 'trim');
        $this->form_validation->set_rules('address', 'Alamat', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $data['company'] = $company;
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/company/profile', $data);
            $this->load->view('templates/footer');
            return;
        }

        $update = [
            'company_name' => $this->input->post('company_name', true),
            'tagline' => $this->input->post('tagline', true),
            'description' => $this->input->post('description', true),
            'email' => $this->input->post('email', true),
            'phone' => $this->input->post('phone', true),
            'website' => $this->input->post('website', true),
            'address' => $this->input->post('address', true),
        ];

        if (!empty($_FILES['logo_file']['name'])) {
            if (!is_dir('./uploads')) {
                mkdir('./uploads', 0777, true);
            }

            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('logo_file')) {
                if (!empty($company['logo_file']) && file_exists('./uploads/' . $company['logo_file'])) {
                    @unlink('./uploads/' . $company['logo_file']);
                }
                $update['logo_file'] = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/company_profile');
                return;
            }
        }

        if ($this->Company_model->update_profile($update)) {
            $this->session->set_flashdata('success', 'Profil perusahaan berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan profil perusahaan.');
        }
        redirect('admin/company_profile');
    }
    
    public function applications() {
        $data['applications'] = $this->Application_model->get_all_applications();
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/applications/index', $data);
        $this->load->view('templates/footer');
    }
    
    public function update_application_status($id) {
        $status = $this->input->post('status');
        $this->Application_model->update_status($id, $status);
        $this->session->set_flashdata('success', 'Status updated successfully!');
        redirect('admin/applications');
    }

    public function export_pdf($id) {
        $application = $this->Application_model->get_application_detail($id);
        
        $html = $this->load->view('admin/reports/application_pdf', ['application' => $application], true);
        
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("Application_".$application['full_name'].".pdf", array("Attachment" => false));
    }
    
    public function export_excel() {
        $applications = $this->Application_model->get_all_applications();
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Header
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Job Title');
        $sheet->setCellValue('C1', 'Applicant Name');
        $sheet->setCellValue('D1', 'Email');
        $sheet->setCellValue('E1', 'Phone');
        $sheet->setCellValue('F1', 'Status');
        $sheet->setCellValue('G1', 'Applied At');
        
        $row = 2;
        $no = 1;
        foreach($applications as $app) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $app['job_title']);
            $sheet->setCellValue('C'.$row, $app['full_name']);
            $sheet->setCellValue('D'.$row, $app['email']);
            $sheet->setCellValue('E'.$row, $app['phone']);
            $sheet->setCellValue('F'.$row, $app['status']);
            $sheet->setCellValue('G'.$row, date('d-m-Y H:i:s', strtotime($app['applied_at'])));
            $row++;
        }
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'Applications_Report_'.date('Ymd').'.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
    }
}
