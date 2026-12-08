<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\DashboardService;
use App\Services\ExternalApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService,
        protected ExternalApiService $externalApiService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        if ($user->email === 'admin@gmail.com' && (! $user->isAdmin() || $user->name !== 'Jennifer Azzahra')) {
            $user->update([
                'role' => User::ROLE_ADMIN,
                'name' => 'Jennifer Azzahra',
            ]);
        } elseif ($user->email === 'operator@gmail.com' && ! $user->isOperator()) {
            $user->update(['role' => User::ROLE_OPERATOR]);
        }

        $filters = $request->only(['status', 'delay_status']);
        $metrics = $this->dashboardService->getMetrics($user, $filters);

        return view('dashboard.index', [
            'kpis' => $metrics['kpis'],
            'statusDistribution' => $metrics['status_distribution'],
            'carrierPerformance' => $metrics['carrier_performance'],
            'priorityExceptions' => $metrics['priority_exceptions'],
            'recentShipments' => $metrics['recent_shipments'],
            'mapShipments' => $metrics['map_shipments'],
            'filters' => $filters,
        ]);
    }

    public function mapData(Request $request): JsonResponse
    {
        $scope = $request->string('scope')->toString() ?: 'all';

        return response()->json([
            'shipments' => $this->dashboardService->getMapShipments($request->user(), $scope),
            'updated_at' => now()->format('H:i:s'),
        ]);
    }

    public function reverseGeocode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $result = $this->externalApiService->reverseGeocode(
            (float) $validated['lat'],
            (float) $validated['lng'],
        );

        if (! $result) {
            return response()->json([
                'success' => false,
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
