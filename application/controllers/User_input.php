<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_input extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model("login_model");
        //loading sesstion library
        $this->load->library('session');
    }

    public function index(){
        $this->load->view('user_input');
    }

    public function tambah(){
        $user = $this->login_model;
        $result = $user->save();
        if($result > 0) $this->sukses();
        else $this->gagal();
    }

    function sukses(){
        redirect(site_url('user_lihat'));
    }
    function gagal(){
        echo "<script>alert('input data gagal)</script>";
    }

}

?>

