<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\Cluster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OwnerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        // authorize using gate defined in AuthServiceProvider
        if (!Gate::allows('view-reports')) {
            abort(403);
        }

        // Owner dashboard can reuse existing OwnerReportController logic or views
        // For now, load owners and pass basic counts (if table exists)
        $owners = Owner::with('user')->get();
        return view('owner.dashboard', compact('owners'));
    }

    public function clustering()
    {
        // authorize using gate defined in AuthServiceProvider
        if (!Gate::allows('view-reports')) {
            abort(403);
        }

        // Get all clustering history ordered by latest
        $clusters = Cluster::with('clusterMembers')->latest()->paginate(10);
        return view('owner.clustering', compact('clusters'));
    }

    public function clusteringResults($id)
    {
        // authorize using gate defined in AuthServiceProvider
        if (!Gate::allows('view-reports')) {
            abort(403);
        }

        $cluster = Cluster::with(['clusterMembers.customer'])->findOrFail($id);

        // Reuse the same computation logic from ClusteringController
        $clusteringController = new \App\Http\Controllers\ClusteringController();
        $reflection = new \ReflectionClass($clusteringController);
        $method = $reflection->getMethod('computeClusterViewData');
        $method->setAccessible(true);

        $startDateStr = request()->get('start_date');
        $endDateStr = request()->get('end_date');
        $computed = $method->invoke($clusteringController, $cluster, $startDateStr, $endDateStr);

        return view('owner.clustering-results', array_merge(['cluster' => $cluster], $computed, [
            'startDate' => $computed['startDate'] ?? null,
            'endDate' => $computed['endDate'] ?? null,
            'startDateStr' => $startDateStr,
            'endDateStr' => $endDateStr,
        ]));
    }
}
