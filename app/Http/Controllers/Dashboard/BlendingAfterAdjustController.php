<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Support\DashboardDateFilter;

class BlendingAfterAdjustController extends Controller
{
    public function index()
    {
        $variants = DashboardDateFilter::getVariants();
        return view('dashboard.blending-after-adjust.index', compact('variants'));
    }
}
