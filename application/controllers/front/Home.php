<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function index()
    {
        // Load model
        $this->load->model('Category_model');
        $this->load->model('Product_model');
        $this->load->model('Slider_model');
        $this->load->model('Setting_model');

        // Get products from DB
        $data['products'] = $this->Product_model->get_all_products();
        $data['categories'] = $this->Category_model->get_all_active();
        $data['sliders'] = $this->Slider_model->get_active_sliders();
        $data['setting'] = $this->Setting_model->get_settings(1); 


        // Load view
        $this->load->view('front/index', $data);
    }
}
