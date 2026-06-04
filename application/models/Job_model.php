<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Job_model extends CI_Model {

    public function get_jobs($limit, $start, $keyword = null) {
        if ($keyword) {
            $this->db->like('title', $keyword);
            $this->db->or_like('description', $keyword);
        }
        $this->db->where('is_active', 1);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('jobs', $limit, $start)->result_array();
    }

    public function count_all_jobs($keyword = null) {
        if ($keyword) {
            $this->db->like('title', $keyword);
            $this->db->or_like('description', $keyword);
        }
        $this->db->where('is_active', 1);
        return $this->db->count_all_results('jobs');
    }

    public function get_job($id) {
        return $this->db->get_where('jobs', ['id' => $id])->row_array();
    }
    
    public function get_all_jobs() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('jobs')->result_array();
    }

    public function insert_job($data) {
        return $this->db->insert('jobs', $data);
    }

    public function update_job($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('jobs', $data);
    }
    
    public function delete_job($id) {
        $this->db->where('id', $id);
        return $this->db->delete('jobs');
    }

    public function get_total_jobs() {
        return $this->db->count_all('jobs');
    }
}
