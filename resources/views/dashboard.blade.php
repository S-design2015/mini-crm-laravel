@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">CRM Dashboard</h2>

    <div class="row">

        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>Total Leads</h5>
                    <h2>{{ $totalLeads }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5>New Leads</h5>
                    <h2>{{ $newLeads }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5>Today's Follow-ups</h5>
                    <h2>{{ $followUpsToday }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5>Converted Leads</h5>
                    <h2>{{ $convertedLeads }}</h2>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection

