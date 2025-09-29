<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model {

    public function get_settings($id) {
        return $this->db->get_where('settings', array('id' => $id))->row();
    }

    public function update_settings($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('settings', $data);
    }
}
