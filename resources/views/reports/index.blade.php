@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Sales Report</h2>

    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card p-3">
                <h5>Total Leads</h5>
                <h3>{{ $totalLeads }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h5>Converted Leads</h5>
                <h3>{{ $convertedLeads }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h5>Lost Leads</h5>
                <h3>{{ $lostLeads }}</h3>
            </div>
        </div>

    </div>

    <div class="row mb-4">

        <div class="col-md-6">
            <div class="card p-3">
                <h5>Total Expected Revenue</h5>
                <h3>₹{{ number_format($totalExpectedRevenue, 2) }}</h3>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h5>Total Converted Revenue</h5>
                <h3>₹{{ number_format($totalConvertedRevenue, 2) }}</h3>
            </div>
        </div>

    </div>

    <h4>Sales User Wise Report</h4>

    <table class="table table-bordered">

        <thead>

        <tr>
            <th>Sales User</th>
            <th>Total Leads</th>
            <th>Converted Leads</th>
            <th>Total Revenue</th>
        </tr>

        </thead>

        <tbody>

        @foreach($salesReport as $report)

            <tr>

                <td>{{ $report->user->name ?? 'N/A' }}</td>

                <td>{{ $report->total_leads }}</td>

                <td>{{ $report->converted_leads }}</td>

                <td>₹{{ number_format($report->total_revenue,2) }}</td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection