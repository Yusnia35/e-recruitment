<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Application_model extends CI_Model {

    public function apply_job($application_data) {
        // Requirement 10: Database Transaction
        $this->db->trans_start();
        
        $this->db->insert('applications', $application_data);
        
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function get_user_applications($user_id) {
        $this->db->select('applications.*, jobs.title as job_title');
        $this->db->from('applications');
        $this->db->join('jobs', 'jobs.id = applications.job_id');
        $this->db->where('applications.user_id', $user_id);
        $this->db->order_by('applications.applied_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_all_applications($job_id = null) {
        $this->db->select('applications.*, jobs.title as job_title, users.username, profiles.full_name, profiles.email, profiles.phone');
        $this->db->from('applications');
        $this->db->join('jobs', 'jobs.id = applications.job_id');
        $this->db->join('users', 'users.id = applications.user_id');
        $this->db->join('profiles', 'profiles.user_id = users.id');
        
        if ($job_id) {
            $this->db->where('applications.job_id', $job_id);
        }
        
        $this->db->order_by('applications.applied_at', 'DESC');
        return $this->db->get()->result_array();
    }
    
    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('applications', ['status' => $status]);
    }
    
    public function get_application_detail($id) {
        $this->db->select('applications.*, jobs.title as job_title, profiles.full_name, profiles.email, profiles.phone, profiles.address');
        $this->db->from('applications');
        $this->db->join('jobs', 'jobs.id = applications.job_id');
        $this->db->join('users', 'users.id = applications.user_id');
        $this->db->join('profiles', 'profiles.user_id = users.id');
        $this->db->where('applications.id', $id);
        return $this->db->get()->row_array();
    }

    public function get_total_applications() {
        return $this->db->count_all('applications');
    }
}
