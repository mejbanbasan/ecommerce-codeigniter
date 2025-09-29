<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {

    public function check_login($email, $password) {
        $this->db->where('email', $email);
        $this->db->where('password', $password); // Plain text for now, you can hash later
        $query = $this->db->get('login');

        if ($query->num_rows() == 1) {
            return $query->row(); // user found
        } else {
            return false; // not found
        }
    }
}
