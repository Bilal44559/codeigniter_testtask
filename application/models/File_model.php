<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class File_model extends CI_Model{
    public function __construct(){ parent::__construct(); }
    public function create($user_id, $original_name, $stored_name, $mime, $iv_hex){
        $this->db->insert('files', [
            'user_id'=>$user_id,
            'original_name'=>$original_name,
            'stored_name'=>$stored_name,
            'mime'=>$mime,
            'iv'=>$iv_hex
        ]);
        return $this->db->insert_id();
    }
    public function get_by_user($user_id){
        return $this->db->where('user_id',$user_id)->get('files')->row();
    }
    public function get($id){
        return $this->db->where('id',$id)->get('files')->row();
    }
    public function delete($id){
        return $this->db->where('id',$id)->delete('files');
    }
}
