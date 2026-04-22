<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Application\Report\Handlers\GetDashboardStatsHandler;

class DashboardController extends Controller
{
    public function __construct(
        private readonly GetDashboardStatsHandler $dashboardHandler,
    ) {}

    public function index()
    {
        $stats = $this->dashboardHandler->handle()->toArray();
        return view('dashboard.index', compact('stats'));
    }
}