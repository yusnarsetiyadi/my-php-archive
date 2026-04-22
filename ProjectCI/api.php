<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item_api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Item_model');
    }

    public function index() {
        $items = $this->Item_model->get_all_items();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($items));
    }

    public function view($id) {
        $item = $this->Item_model->get_item($id);
        if ($item) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($item));
        } else {
            $this->output->set_status_header(404, 'Item Not Found');
        }
    }

    public function create() {
        $data = json_decode($this->input->raw_input_stream, true);
        if ($this->Item_model->insert_item($data)) {
            $this->output->set_status_header(201);
        } else {
            $this->output->set_status_header(500, 'Internal Server Error');
        }
    }

    public function update($id) {
        $data = json_decode($this->input->raw_input_stream, true);
        if ($this->Item_model->update_item($id, $data)) {
            $this->output->set_status_header(200);
        } else {
            $this->output->set_status_header(500, 'Internal Server Error');
        }
    }

    public function delete($id) {
        if ($this->Item_model->delete_item($id)) {
            $this->output->set_status_header(200);
        } else {
            $this->output->set_status_header(500, 'Internal Server Error');
        }
    }
}
