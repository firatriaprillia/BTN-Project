<?php

namespace App\Http\Controllers;
use App\Models\Ekstrakurikuler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    public function index() : View

    {
        $ekstrakurikulers = Ekstrakurikuler::all();
         return view('ekstrakurikuler', compact('ekstrakurikulers'));
    }
}
