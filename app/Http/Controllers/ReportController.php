<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Summary statistics
        $totalLeads = Lead::count();

        $convertedLeads = Lead::where('status', 'converted')->count();

        $lostLeads = Lead::where('status', 'lost')->count();

        $totalExpectedRevenue = Lead::sum('expected_value');

        $totalConvertedRevenue = Lead::where('status', 'converted')
            ->sum('expected_value');

        // Sales user-wise report
        $salesReport = Lead::select(
                'user_id',
                DB::raw('COUNT(*) as total_leads'),
                DB::raw("SUM(CASE WHEN status='converted' THEN 1 ELSE 0 END) as converted_leads"),
                DB::raw('SUM(expected_value) as total_revenue')
            )
            ->with('user')
            ->groupBy('user_id')
            ->get();

        return view('reports.index', compact(
            'totalLeads',
            'convertedLeads',
            'lostLeads',
            'totalExpectedRevenue',
            'totalConvertedRevenue',
            'salesReport'
        ));
    }
}