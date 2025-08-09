<?php

class About extends Controller
{
    public function index()
    {
        $data['judul'] = 'About';
        $data['content'] = '../app/views/about/index.php';
        $this->view('layout/layout', $data);
    }
}