@extends('layouts.app')

@section('content')

<div class="container">

<h2>Edit Lead</h2>

<form
action="{{ route('leads.update',$lead) }}"
method="POST">

@csrf

@method('PUT')

<input
type="text"
name="name"
class="form-control mb-2"
value="{{ $lead->name }}">

<input
type="email"
name="email"
class="form-control mb-2"
value="{{ $lead->email }}">

<input
type="text"
name="phone"
class="form-control mb-2"
value="{{ $lead->phone }}">

<input
type="text"
name="company"
class="form-control mb-2"
value="{{ $lead->company }}">

<select
name="source"
class="form-control mb-2">

<option
{{ $lead->source=='Website'?'selected':'' }}>

Website

</option>

<option
{{ $lead->source=='Call'?'selected':'' }}>

Call

</option>

<option
{{ $lead->source=='Referral'?'selected':'' }}>

Referral

</option>

</select>

<select
name="status"
class="form-control mb-2">

<option value="new"
{{ $lead->status=='new'?'selected':'' }}>
New
</option>

<option value="contacted"
{{ $lead->status=='contacted'?'selected':'' }}>
Contacted
</option>

<option value="qualified"
{{ $lead->status=='qualified'?'selected':'' }}>
Qualified
</option>

<option value="converted"
{{ $lead->status=='converted'?'selected':'' }}>
Converted
</option>

<option value="lost"
{{ $lead->status=='lost'?'selected':'' }}>
Lost
</option>

</select>

<select
name="user_id"
class="form-control mb-2">

@foreach($users as $user)

<option
value="{{ $user->id }}"
{{ $lead->user_id==$user->id?'selected':'' }}>

{{ $user->name }}

</option>

@endforeach

</select>

<input
type="number"
step="0.01"
name="expected_value"
class="form-control mb-2"
value="{{ $lead->expected_value }}">

<button
class="btn btn-primary">

Update

</button>

</form>

</div>

@endsection