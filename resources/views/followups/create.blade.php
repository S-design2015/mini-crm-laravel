@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Add Follow-up</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('followups.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Lead</label>

            <select name="lead_id" class="form-control" required>

                <option value="">Select Lead</option>

                @foreach($leads as $lead)

                    <option value="{{ $lead->id }}">
                        {{ $lead->name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Follow-up Date</label>

            <input type="date"
                   name="follow_up_date"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>

            <textarea
                name="notes"
                class="form-control"
                rows="4"
                required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>

            <select name="status" class="form-control">

                <option value="pending">Pending</option>
                <option value="completed">Completed</option>

            </select>
        </div>

        <button class="btn btn-success">
            Save Follow-up
        </button>

        <a href="{{ route('followups.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection