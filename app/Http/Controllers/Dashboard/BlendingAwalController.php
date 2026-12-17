<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Support\DashboardDateFilter;

class BlendingAwalController extends Controller
{
    public function index()
    {
        $variants = DashboardDateFilter::getVariants();
        return view('dashboard.blending-awal.index', compact('variants'));
    }
}
