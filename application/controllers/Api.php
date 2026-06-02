<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Job_model');
        
        // Ensure the response is always JSON
        header('Content-Type: application/json');
    }

    public function jobs() {
        if ($this->input->server('REQUEST_METHOD') !== 'GET') {
            http_response_code(405);
            echo json_encode(['status' => false, 'message' => 'Method Not Allowed']);
            return;
        }

        $jobs = $this->Job_model->get_all_jobs();
        
        if ($jobs) {
            echo json_encode([
                'status' => true,
                'message' => 'Success',
                'data' => $jobs
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'No jobs found',
                'data' => []
            ]);
        }
    }

    public function job($id) {
        if ($this->input->server('REQUEST_METHOD') !== 'GET') {
            http_response_code(405);
            echo json_encode(['status' => false, 'message' => 'Method Not Allowed']);
            return;
        }

        $job = $this->Job_model->get_job($id);
        
        if ($job) {
            echo json_encode([
                'status' => true,
                'message' => 'Success',
                'data' => $job
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'status' => false,
                'message' => 'Job not found',
                'data' => null
            ]);
        }
    }
}
