<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slider extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Slider_model');
        $this->load->library('upload');
        
    }

    public function index() {
        $data['sliders'] = $this->Slider_model->get_all();
        $this->load->view('includes/header');
        $this->load->view('includes/sidebar');
        $this->load->view('slider_list', $data);
        $this->load->view('includes/footer');
    }

    public function create() {
        if ($_POST) {
            $uploadData = $this->do_upload('image');

            $data = [
                'title'       => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'image'       => $uploadData ? $uploadData : '',
                'status'      => $this->input->post('status') ? 1 : 0
            ];
            $this->Slider_model->insert($data);
            redirect('slider');
        }

        $this->load->view('includes/header');
        $this->load->view('includes/sidebar');
        $this->load->view('slider_form');
        $this->load->view('includes/footer');
    }

    public function edit($id) {
        $slider = $this->Slider_model->get_by_id($id);

        if ($_POST) {
            $uploadData = $this->do_upload('image');
            $imageName = $uploadData ? $uploadData : $slider->image;

            $data = [
                'title'       => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'image'       => $imageName,
                'status'      => $this->input->post('status') ? 1 : 0
            ];

            $this->Slider_model->update($id, $data);
            redirect('slider');
        }

        $data['slider'] = $slider;
        $this->load->view('includes/header');
        $this->load->view('includes/sidebar');
        $this->load->view('slider_form', $data);
        $this->load->view('includes/footer');
    }

    public function delete($id) {
        $slider = $this->Slider_model->get_by_id($id);
        if ($slider && file_exists('./uploads/'.$slider->image)) {
            unlink('./uploads/'.$slider->image);
        }
        $this->Slider_model->delete($id);
        redirect('slider');
    }

    public function change_status($id) {
        $status = $this->input->post('status') == 1 ? 1 : 0;
        $this->Slider_model->update_status($id, $status);
        echo json_encode(['success' => true]);
    }

    private function do_upload($fieldName) {
        if (!empty($_FILES[$fieldName]['name'])) {
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name']     = time().'_'.$_FILES[$fieldName]['name'];

            $this->upload->initialize($config);

            if ($this->upload->do_upload($fieldName)) {
                $uploadData = $this->upload->data();
                return $uploadData['file_name'];
            }
        }
        return null;
    }
}
