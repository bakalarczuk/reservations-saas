<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminStatsService;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(AdminStatsService $statsService)
    {
        return Inertia::render('Admin/Dashboard/Index', [
            'stats' => $statsService->getPlatformStats(),
            'revenue' => $statsService->getRevenueStats(),
        ]);
    }
}
