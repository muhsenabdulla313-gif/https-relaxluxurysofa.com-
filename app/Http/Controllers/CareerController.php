<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Career;
class CareerController extends Controller
{
  public function index()
    {
        $careers = Career::latest()->get();
        return view('career', compact('careers'));
    }}
