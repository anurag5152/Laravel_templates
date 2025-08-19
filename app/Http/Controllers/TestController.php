<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return view('Testing.test', ['message' => 'Hello from Controller!']);
    }
    
    public function showATSChecker()
    {
        return view('resume.template_one');
    }
}
