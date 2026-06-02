<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login() {
        if ($this->session->userdata('user_id')) {
            redirect('applicant'); // Default redirect
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/auth_header');
            $this->load->view('auth/login');
            $this->load->view('templates/auth_footer');
        } else {
            $this->_login();
        }
    }

    private function _login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->get_user_by_username($username);

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $data = [
                    'user_id' => $user['id'],
                    'role_id' => $user['role_id'],
                    'username' => $user['username']
                ];
                $this->session->set_userdata($data);
                
                if ($user['role_id'] == 1) {
                    redirect('admin/dashboard');
                } else {
                    redirect('applicant');
                }
            } else {
                $this->session->set_flashdata('error', 'Wrong password!');
                redirect('auth/login');
            }
        } else {
            $this->session->set_flashdata('error', 'Username is not registered!');
            redirect('auth/login');
        }
    }

    public function register() {
        if ($this->session->userdata('user_id')) {
            redirect('applicant');
        }

        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[5]|matches[passconf]');
        $this->form_validation->set_rules('passconf', 'Password Confirmation', 'required|trim|matches[password]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/auth_header');
            $this->load->view('auth/register');
            $this->load->view('templates/auth_footer');
        } else {
            $data = [
                'username' => $this->input->post('username', true),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role_id' => 2, // 2 is applicant
                'created_at' => date('Y-m-d H:i:s')
            ];

            $profile_data = [
                'full_name' => $this->input->post('full_name', true)
            ];

            if ($this->User_model->register_user($data, $profile_data)) {
                $this->session->set_flashdata('success', 'Registration successful! Please login.');
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('error', 'Registration failed.');
                redirect('auth/register');
            }
        }
    }

    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('role_id');
        $this->session->unset_userdata('username');
        
        $this->session->set_flashdata('success', 'You have been logged out!');
        redirect('auth/login');
    }
}
