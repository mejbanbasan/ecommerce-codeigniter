<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Setting_model');
        $this->load->helper('form');

    }

    public function index() {
        // Get existing settings (id=1)
        $data['settings'] = $this->Setting_model->get_settings(1);

        if ($this->input->post()) {
            $updateData = array(
                'website_name'   => $this->input->post('website_name'),
                'email'          => $this->input->post('email'),
                'contact_number' => $this->input->post('contact_number'),
                'twitter_link'   => $this->input->post('twitter_link'),
                'instagram_id'   => $this->input->post('instagram_id'),
                'facebook_link'  => $this->input->post('facebook_link')
            );

            $this->Setting_model->update_settings(1, $updateData);
            redirect('dashboard'); // Update hone ke baad dashboard par
        }
        $this->load->view('includes/header');
        $this->load->view('includes/sidebar');
        $this->load->view('setting_view', $data);
         $this->load->view('includes/footer');
    }
}
