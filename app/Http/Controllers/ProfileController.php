<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
   public function index()
   {
      // Data profil dikirim dari controller
      $data = [
         'nama' => 'Hanan Nurin Ramadhan Chaliq', // Ganti nama lu
         'foto' => 'images/profile.jpg', // Jalur relatif dari folder public
         'alamat' => 'Jl. Maumere - Larantuka, Kab. Sikka, Nusa Tenggara Timur',
         'asal_sekolah' => 'Madrasah Aliyah Kejuruan Negeri Ende',
         'bio' => 'Seorang developer web yang suka kopi, begadang, dan debug error sampai pagi. Berprinsip: "Error adalah teman, deadline adalah raja."'
      ];

      return view('profile', $data);
   }
}