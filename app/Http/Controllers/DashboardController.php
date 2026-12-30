<?php

namespace App\Http\Controllers;

use App\Services\DashboardMetricsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardMetricsService $metricsService,
    ) {}

    public function index(): View
    {
        return view('pages.dashboard.index', [
            'title' => __('tps.sidebar.items.dashboard'),
            'metrics' => $this->metricsService->getDashboardMetrics(),
        ]);
    }

    public function globalSearch(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = (string) ($validated['q'] ?? '');

        return view('pages.search.index', [
            'title' => __('tps.search.title'),
            'results' => $this->metricsService->searchGlobal($query),
        ]);
    }
}
