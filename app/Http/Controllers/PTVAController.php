<?php

namespace App\Http\Controllers;

use App\Models\PTVA;
use Illuminate\Http\Request;

class PTVAController extends Controller
{
    public function index()
    {
        return PTVA::all();
    }
}
