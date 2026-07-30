<?php

namespace App\Http\Controllers;
use App\Models\Lead;
use App\Models\FollowUp;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Leads
        $totalLeads = Lead::count();

        // New Leads
        $newLeads = Lead::where('status', 'new')->count();

        // Follow-ups scheduled for today
        $followUpsToday = FollowUp::whereDate('follow_up_date', today())->count();

        // Converted Leads
        $convertedLeads = Lead::where('status', 'converted')->count();

        return view('dashboard', compact(
            'totalLeads',
            'newLeads',
            'followUpsToday',
            'convertedLeads'
        ));
    }
}
