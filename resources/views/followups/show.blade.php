@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Follow-up Details</h2>

    <table class="table table-bordered">

        <tr>
            <th>Lead</th>
            <td>{{ $followUp->lead->name }}</td>
        </tr>

        <tr>
            <th>Follow-up Date</th>
            <td>{{ $followUp->follow_up_date }}</td>
        </tr>

        <tr>
            <th>Notes</th>
            <td>{{ $followUp->notes }}</td>
        </tr>

        <tr>
            <th>Status</th>
            <td>{{ ucfirst($followUp->status) }}</td>
        </tr>

        <tr>
            <th>Created At</th>
            <td>{{ $followUp->created_at }}</td>
        </tr>

    </table>

    <a href="{{ route('followups.edit',$followUp) }}"
       class="btn btn-warning">
        Edit
    </a>

    <a href="{{ route('followups.index') }}"
       class="btn btn-secondary">
        Back
    </a>

</div>

@endsection