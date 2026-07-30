@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Follow-up</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('followups.update', ['followup' => $followUp->id]) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">Lead</label>

            <select name="lead_id" class="form-control">

                @foreach($leads as $lead)

                    <option value="{{ $lead->id }}"
                        {{ $followUp->lead_id == $lead->id ? 'selected' : '' }}>

                        {{ $lead->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">Follow-up Date</label>

            <input
                type="date"
                name="follow_up_date"
                class="form-control"
                value="{{ $followUp->follow_up_date }}">

        </div>

        <div class="mb-3">

            <label class="form-label">Notes</label>

            <textarea
                name="notes"
                class="form-control"
                rows="4">{{ $followUp->notes }}</textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">Status</label>

            <select
                name="status"
                class="form-control">

                <option value="pending"
                    {{ $followUp->status=='pending'?'selected':'' }}>
                    Pending
                </option>

                <option value="completed"
                    {{ $followUp->status=='completed'?'selected':'' }}>
                    Completed
                </option>

            </select>

        </div>

        <button class="btn btn-primary">
            Update Follow-up
        </button>

        <a href="{{ route('followups.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection