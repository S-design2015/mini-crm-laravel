@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-3">Lead Management</h2>

    @if(auth()->user()->role == 'admin')
    <a href="{{ route('leads.create') }}" class="btn btn-primary mb-3">
        Add Lead
    </a>
    @endif

    <form method="GET" action="{{ route('leads.index') }}" class="row g-2 mb-4">

        <div class="col-md-2">
            <input type="text"
                name="search"
                class="form-control"
                placeholder="Search Name"
                value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <select name="status" class="form-control">
                <option value="">All Status</option>

                <option value="new">New</option>
                <option value="contacted">Contacted</option>
                <option value="qualified">Qualified</option>
                <option value="converted">Converted</option>
                <option value="lost">Lost</option>

            </select>
        </div>

        <div class="col-md-2">
            <select name="user_id" class="form-control">

                <option value="">Sales User</option>

                @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-2">

            <select name="source" class="form-control">

                <option value="">Source</option>

                <option>Website</option>
                <option>Call</option>
                <option>Referral</option>

            </select>

        </div>

        <div class="col-md-2">

            <input type="date"
                name="from_date"
                class="form-control">

        </div>

        <div class="col-md-2">

            <input type="date"
                name="to_date"
                class="form-control">

        </div>

        <div class="mt-3">

            <button class="btn btn-success">

                Search

            </button>

        </div>

    </form>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>Name</th>

                <th>Email</th>

                <th>Phone</th>

                <th>Company</th>

                <th>Source</th>

                <th>Status</th>

                <th>Sales User</th>

                <th>Value</th>

                <th>Action</th>

            </tr>

        </thead>

        <tbody>

            @foreach($leads as $lead)

            <tr>

                <td>{{ $lead->name }}</td>

                <td>{{ $lead->email }}</td>

                <td>{{ $lead->phone }}</td>

                <td>{{ $lead->company }}</td>

                <td>{{ $lead->source }}</td>

                <td>{{ $lead->status }}</td>

                <td>{{ $lead->user->name }}</td>

                <td>{{ $lead->expected_value }}</td>

                <td>

                    @if(auth()->user()->role == 'admin')

                    <a href="{{ route('leads.edit', $lead) }}"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('leads.destroy', $lead) }}"
                        method="POST"
                        style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this lead?')">
                            Delete
                        </button>

                    </form>

                    @else

                    <span class="badge bg-secondary">No Permission</span>

                    @endif

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    {{ $leads->links() }}

</div>

@endsection