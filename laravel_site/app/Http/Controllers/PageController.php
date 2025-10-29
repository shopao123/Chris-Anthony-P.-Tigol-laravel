<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        $cv = [
            'name' => 'Chris Anthony P. Tigol',
            'email' => 'tigolchris443@gmail.com',
            'education' => 'BSIT AT UNIVERSITY OF CEBU',
            'skills' => ['HTML'],
        ];
        return view('about', compact('cv'));
    }

    public function gallery()
    {
        // gallery will list 15 images named photo1.jpg .. photo15.jpg in /public/images
        return view('gallery');
    }
}