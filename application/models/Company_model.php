<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Company_model extends CI_Model {

    public function get_profile() {
        $row = $this->db->get('company_profile', 1)->row_array();
        if (!$row) {
            $this->_create_default();
            $row = $this->db->get('company_profile', 1)->row_array();
        }
        return $row;
    }

    public function update_profile($data) {
        $existing = $this->db->get('company_profile', 1)->row_array();
        if ($existing) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->where('id', $existing['id']);
            return $this->db->update('company_profile', $data);
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('company_profile', $data);
    }

    private function _create_default() {
        $this->db->insert('company_profile', [
            'company_name' => 'Perusahaan Anda',
            'tagline' => 'Sistem Rekrutmen Online',
            'description' => 'Lengkapi profil perusahaan melalui menu admin.',
            'email' => 'hr@perusahaan.com',
            'phone' => '',
            'address' => '',
            'website' => '',
            'logo_file' => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
