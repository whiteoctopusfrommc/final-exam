<?php
namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController
{
    public function home(): View
    {
        return view('front.pages.home.index', [
            'title' => 'Home',
        ]);
    }

    public function about()
    {
        return view('front.pages.about.index', [
            'title' => 'About',
        ]);
    }

    public function contact()
    {
        return view('front.pages.support.index', [
            'title' => 'Support',
        ]);
    }
}


