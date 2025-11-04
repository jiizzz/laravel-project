<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class Kontak extends Controller
{
    function index(){
        return view('kontak') ;
    }
    function kirim(Request $request){
        $nama = $request->nama;
        $email = $request->email;
        $pesan = $request->pesan;

        $text = "Nama : $nama \nEmail : $email \nPesan : $pesan";
        $no_tujuan = "085191269590"; //ganti dengan nomor tujuan
        $url = "https://api.whatsapp.com/send?phone=$no_tujuan&text=".urlencode($text);
        return redirect()->away($url);
    }
}   
