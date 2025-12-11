<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class User_model extends CI_Model{
    public function __construct(){ parent::__construct(); }
    public function create($email, $password_hash){
        $this->db->insert('users', ['email'=>$email, 'password'=>$password_hash]);
        return $this->db->insert_id();
    }
    public function get_by_email($email){
        return $this->db->where('email',$email)->get('users')->row();
    }
    public function get($id){
        return $this->db->where('id',$id)->get('users')->row();
    }
}
