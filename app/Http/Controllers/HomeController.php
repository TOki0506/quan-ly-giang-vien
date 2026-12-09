<?php 

  

namespace App\Http\Controllers; 

  

class HomeController extends Controller 

{ 

    // Hiển thị trang Tổng quan 

    public function index() 

    { 

        return view('home'); 

    } 

} 
