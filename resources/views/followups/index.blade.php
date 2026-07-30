@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-3">Follow-ups</h2>

    <a href="{{ route('followups.create') }}" class="btn btn-primary mb-3">
        Add Follow-up
    </a>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Lead</th>
                <th>Follow-up Date</th>
                <th>Notes</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($followUps as $followUp)

            <tr>

                <td>{{ $followUp->lead->name ?? 'N/A' }}</td>

                <td>{{ $followUp->follow_up_date }}</td>

                <td>{{ $followUp->notes }}</td>

                <td>{{ ucfirst($followUp->status) }}</td>

                <td>

                    <a href="{{ route('followups.edit', $followUp->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('followups.destroy', $followUp) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="5" class="text-center">
                    No follow-ups found.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

    {{ $followUps->links() }}

</div>

@endsection