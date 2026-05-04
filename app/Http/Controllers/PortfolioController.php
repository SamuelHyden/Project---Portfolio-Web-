<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        $skills = [
            'PHP', 'Laravel', 'JavaScript', 'Vue.js',
            'MySQL', 'PostgreSQL', 'Redis', 'Docker',
            'REST API', 'Git', 'Linux', 'Tailwind CSS',
        ];

        $projects = [
            [
                'name'        => 'Software Engineering',
                'description' => 'Project description for Software Engineering.',
                'tags'        => ['Laravel', 'Vue.js', 'MySQL', 'Stripe', 'Docker', 'Git'],
                'url'         => 'https://github.com/dikanugraha/ecommerce',
            ],
            [
                'name'        => 'REST API Gateway',
                'description' => 'Microservice API gateway dengan rate limiting, JWT authentication, dan dokumentasi Swagger yang digenerate otomatis.',
                'tags'        => ['Laravel', 'Redis', 'Docker', 'Swagger'],
                'url'         => 'https://github.com/dikanugraha/api-gateway',
            ],
            [
                'name'        => 'HR Management System',
                'description' => 'Sistem manajemen SDM terintegrasi dengan fitur absensi, penggajian otomatis, dan laporan analitik berbasis dashboard.',
                'tags'        => ['Laravel', 'PostgreSQL', 'Livewire'],
                'url'         => null,
            ],
        ];

        return view('pages.home', compact('skills', 'projects'));
    }

    public function about()
    {
        $experiences = [
            [
                'role'    => 'Senior Software Engineer',
                'company' => 'PT Teknologi Maju — Jakarta',
                'period'  => 'Januari 2022 – Desember 2024',
            ],
            [
                'role'    => 'Mold Foundery Assistant',
                'company' => 'PT.Kito Multi Industri - Gabus',
                'period' => 'Maret 2018 – Mei 2019',
            ],
            [
                'role'    => 'Internship (IT Support)',
                'company' => 'Hotel The Acacia — Jakarta',
                'period'  => 'Agustus 2025 - November 2025',
            ]
        ];

        $education = [
            [
                'degree'      => 'S1 Teknik Informatika',
                'institution' => 'Universitas Bina Sarana Informatika',
                'year'        => '2022 – 2026',
            ],
            [
                'degree'     => 'Teknik Permesinan',
                'institution' => 'SMK Gelora Bekasi',
                'year'        => '2018 – 2021',
            ]
        ];

        return view('pages.about', compact('experiences', 'education'));
    }
    public function project(){
        $Project1 = [
            'name' => 'Pembuatan Aplikasi Sistem Data Karyawan terintegrasi untuk PT.KOMATSU INDONESIA',
            'description' => 'Aplikasi Mobile untuk mengelola data karyawan dengan fitur CRUD, autentikasi, dan laporan untuk kebutuhan Perusahaan PT.KOMATSU INDONESIA.',
            'tags' => ['PHP', 'Laravel', 'MySQL', 'Bootstrap','Tailwind CSS', 'Git'],
            'link' => 'https://github.com/dikanugraha/employee-management'
        ];

        $Project2 = [
            'name' => 'Pembuatan Website Portofolio untuk PT.Astra Autoparts Indonesia',
            'description' => 'Website portofolio untuk menampilkan profil dan layanan perusahaan PT.Astra Autoparts Indonesia. hal ini untuk meningkatkan kehadiran online perusahaan dan menarik lebih banyak klien potensial.',
            'tags' => ['PHP', 'Laravel', 'MySQL', 'Bootstrap','Tailwind CSS', 'Git'],
            'link' => 'https://github.com/dikanugraha/portfolio-website'
        ];

        $Project3 = [
            'name' => 'Sistem Jaringan Internal Staff Akuntasi dan Sales Di Hotel The Acacia',
            'description' => 'Sistem jaringan internal untuk menghubungkan staff akuntasi dan sales di Hotel The Acacia, memungkinkan mereka untuk berbagi data dan berkomunikasi secara efisien.',
            'tags' => ['PHP', 'Laravel', 'MySQL', 'Bootstrap','Tailwind CSS', 'Git'],
            'link' => 'https://github.com/dikanugraha/internal-network-system'
        ];

        return view('pages.project', compact('Project1', 'Project2', 'Project3'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // Kirim email (pastikan MAIL_* sudah dikonfigurasi di .env)
        \Mail::raw(
            "Dari: {$validated['name']} <{$validated['email']}>\n\n{$validated['message']}",
            function ($msg) use ($validated) {
                $msg->to(config('mail.portfolio_recipient', 'dika@email.com'))
                    ->subject("Portfolio Contact: {$validated['name']}");
            }
        );

        return redirect()->route('contact')->with('success', 'Pesanmu berhasil terkirim! Saya akan membalas secepatnya.');
    }
}