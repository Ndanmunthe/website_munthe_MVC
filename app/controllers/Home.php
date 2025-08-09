<?php

class Home extends Controller
{
    public function index()
    {
        $data['judul'] = 'Halaman Home';
        $data['content'] = '../app/views/home/index.php';
        $this->view('layout/layout', $data);
    }
}