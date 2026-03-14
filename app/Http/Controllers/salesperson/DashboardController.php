<?php

namespace App\Http\Controllers\salesperson;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function salesperson(){
        return view('salesperson.dashboard');
    }
}
