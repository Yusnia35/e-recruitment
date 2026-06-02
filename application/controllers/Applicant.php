<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Applicant extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Job_model');
        $this->load->model('Application_model');
        $this->load->model('User_model');
        $this->load->model('Company_model');
        $this->load->library('pagination');
    }

    public function index() {
        // Pagination and Search
        $keyword = $this->input->get('keyword');
        
        $config['base_url'] = base_url('applicant/index');
        $config['total_rows'] = $this->Job_model->count_all_jobs($keyword);
        $config['per_page'] = 5;
        $config['page_query_string'] = TRUE;
        $config['reuse_query_string'] = TRUE;
        
        // Bootstrap 5 pagination config
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close'] = '</span></li>';
        $config['prev_link'] = '&laquo';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close'] = '</span></li>';
        $config['next_link'] = '&raquo';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>';
        
        $this->pagination->initialize($config);
        
        $page = $this->input->get('per_page') ? $this->input->get('per_page') : 0;
        
        $data['jobs'] = $this->Job_model->get_jobs($config['per_page'], $page, $keyword);
        $data['pagination'] = $this->pagination->create_links();
        $data['keyword'] = $keyword;
        $data['company'] = $this->Company_model->get_profile();
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('applicant/jobs/index', $data);
        $this->load->view('templates/footer');
    }

    public function apply($job_id) {
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Please login to apply for a job.');
            redirect('auth/login');
        }

        $data['job'] = $this->Job_model->get_job($job_id);
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Upload Config
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'pdf|jpg|png|jpeg';
            $config['max_size'] = 2048; // 2MB
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);
            
            // Check if upload directory exists
            if (!is_dir('./uploads')) {
                mkdir('./uploads', 0777, true);
            }

            $cv_file = '';
            $photo_file = '';

            // Upload CV
            if ($this->upload->do_upload('cv_file')) {
                $cv_file = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('applicant/apply/'.$job_id);
                return;
            }

            // Upload Photo and Resize
            if ($this->upload->do_upload('photo_file')) {
                $photo_data = $this->upload->data();
                $photo_file = $photo_data['file_name'];
                
                // Resize Photo (Requirement 4)
                $config_resize['image_library'] = 'gd2';
                $config_resize['source_image'] = './uploads/'.$photo_file;
                $config_resize['create_thumb'] = FALSE;
                $config_resize['maintain_ratio'] = TRUE;
                $config_resize['width'] = 300;
                $config_resize['height'] = 300;

                $this->load->library('image_lib', $config_resize);
                $this->image_lib->resize();
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('applicant/apply/'.$job_id);
                return;
            }

            $application_data = [
                'job_id' => $job_id,
                'user_id' => $this->session->userdata('user_id'),
                'cv_file' => $cv_file,
                'photo_file' => $photo_file,
                'applied_at' => date('Y-m-d H:i:s')
            ];

            // Database Transaction in Model
            if ($this->Application_model->apply_job($application_data)) {
                $this->session->set_flashdata('success', 'Application submitted successfully!');
                redirect('applicant/my_applications');
            } else {
                $this->session->set_flashdata('error', 'Failed to submit application.');
                redirect('applicant/apply/'.$job_id);
            }
        } else {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('applicant/jobs/apply', $data);
            $this->load->view('templates/footer');
        }
    }
    
    public function my_applications() {
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        $data['applications'] = $this->Application_model->get_user_applications($this->session->userdata('user_id'));
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('applicant/my_applications', $data);
        $this->load->view('templates/footer');
    }

    public function profile() {
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        $profile = $this->User_model->get_profile($user_id);

        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'trim');
        $this->form_validation->set_rules('address', 'Address', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $data['profile'] = $profile;
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('applicant/profile', $data);
            $this->load->view('templates/footer');
            return;
        }

        $profile_data = [
            'full_name' => $this->input->post('full_name', true),
            'email' => $this->input->post('email', true),
            'phone' => $this->input->post('phone', true),
            'address' => $this->input->post('address', true),
        ];

        if ($this->User_model->update_profile($user_id, $profile_data)) {
            $this->session->set_flashdata('success', 'Profile updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update profile.');
        }

        redirect('applicant/profile');
    }

    public function company() {
        $data['company'] = $this->Company_model->get_profile();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('applicant/company', $data);
        $this->load->view('templates/footer');
    }
}
