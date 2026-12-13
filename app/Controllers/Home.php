<?php
namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'name' => 'Mikael Tigana Agus',
            'role' => 'Junior Backend Developer',
            'about' => 'Lulusan yang fokus di Backend Development dengan PHP. Memahami konsep OOP, MVC, dan RESTful API. Terbiasa membangun aplikasi web dengan CodeIgniter 4 dan MySQL, serta menggunakan Git untuk version control. Eager to learn dan siap beradaptasi dengan Laravel & Node.js.',
            'skills' => [
                'PHP', 'CodeIgniter 4', 'OOP', 'MVC', 'RESTful API',
                'MySQL', 'Git & GitHub', 'JavaScript', 'HTML & CSS'
            ],
            'projects' => [
                [
                    'title' => 'RESTful API - Data Barang',
                    'tech' => 'PHP - CodeIgniter 4 - MySQL - REST API',
                    'desc' => 'Membangun REST API dengan method GET, POST, PUT, DELETE untuk manajemen data barang. Menerapkan konsep MVC dan response JSON yang terstruktur.'
                ],
                [
                    'title' => 'CRUD & Login System',
                    'tech' => 'PHP - CodeIgniter 4 - MySQL - OOP',
                    'desc' => 'Aplikasi CRUD dengan sistem login, session, dan validasi. Dibangun dengan pola MVC dan OOP agar kode mudah dirawat dan dikembangkan.'
                ],
                [
                    'title' => 'Portfolio Web - CodeIgniter 4',
                    'tech' => 'PHP - CodeIgniter 4 - Git',
                    'desc' => 'Website portfolio ini dibuat dari HP menggunakan CodeIgniter 4 dan dikelola dengan Git. Menampilkan data secara dinamis dari Controller ke View.'
                ],
            ]
        ];
        return view('portfolio', $data);
    }
}
