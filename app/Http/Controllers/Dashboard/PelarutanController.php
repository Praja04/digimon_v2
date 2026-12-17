<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Support\DashboardDateFilter;

class PelarutanController extends Controller
{
    public function index()
    {
        $variants = DashboardDateFilter::getVariants();
        return view('dashboard.pelarutan.index', compact('variants'));
    }
}
