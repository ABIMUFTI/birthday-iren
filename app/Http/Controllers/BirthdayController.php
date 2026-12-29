<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BirthdayController extends Controller
{
    public function index(): View
    {
        return view('birthday.index');
    }
}