<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->library('session');
        $this->load->helper(array('form', 'url'));
    }

    public function index() {
        $this->load->view('login_view');
    }

    public function do_login() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->Login_model->check_login($email, $password);

        if ($user) {
            $this->session->set_userdata('user_id', $user->id);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Invalid Email or Password');
            redirect('');
        }
    }


public function logout()
{
    // Pehle message set karo
    $this->session->set_flashdata('success', 'Successfully logged out.');

    // Fir session destroy karo (only userdata, flashdata ko chhodke)
    $this->session->unset_userdata('user_id');

    redirect('');
}

}
