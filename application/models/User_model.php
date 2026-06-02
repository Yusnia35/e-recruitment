<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function register_user($data, $profile_data) {
        $this->db->trans_start();
        $this->db->insert('users', $data);
        $user_id = $this->db->insert_id();

        $profile_data['user_id'] = $user_id;
        $this->db->insert('profiles', $profile_data);
        
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function get_user_by_username($username) {
        return $this->db->get_where('users', ['username' => $username])->row_array();
    }

    public function get_profile($user_id) {
        return $this->db->get_where('profiles', ['user_id' => $user_id])->row_array();
    }
    
    public function update_profile($user_id, $data) {
        $this->db->where('user_id', $user_id);
        return $this->db->update('profiles', $data);
    }
}
