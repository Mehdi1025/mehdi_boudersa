<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function mentionsLegales(): View
    {
        return view('pages.mentions-legales');
    }

    public function confidentialite(): View
    {
        return view('pages.confidentialite');
    }
}