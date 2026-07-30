@extends('layouts.app')

@section('content')

<div class="container">

<h2>Add Lead</h2>

<form
action="{{ route('leads.store') }}"
method="POST">

@csrf

<input
type="text"
name="name"
class="form-control mb-2"
placeholder="Name">

<input
type="email"
name="email"
class="form-control mb-2"
placeholder="Email">

<input
type="text"
name="phone"
class="form-control mb-2"
placeholder="Phone">

<input
type="text"
name="company"
class="form-control mb-2"
placeholder="Company">

<select
name="source"
class="form-control mb-2">

<option>Website</option>

<option>Call</option>

<option>Referral</option>

</select>

<select
name="status"
class="form-control mb-2">

<option>new</option>

<option>contacted</option>

<option>qualified</option>

<option>converted</option>

<option>lost</option>

</select>

<select
name="user_id"
class="form-control mb-2">

@foreach($users as $user)

<option value="{{ $user->id }}">

{{ $user->name }}

</option>

@endforeach

</select>

<input
type="number"
step="0.01"
name="expected_value"
class="form-control mb-2"
placeholder="Expected Value">

<button
class="btn btn-success">

Save

</button>

</form>

</div>

@endsection