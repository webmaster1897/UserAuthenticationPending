@extends('layouts.app')


@section('title','Register')


@section('content')


<h2>
Create Account
</h2>


<form method="POST" action="{{ route('register') }}">

@csrf


<div class="mb-3">

<label>Name</label>

<input 
type="text"
name="name"
class="form-control"
value="{{old('name')}}">

@error('name')
<span class="text-danger">
{{$message}}
</span>
@enderror

</div>



<div class="mb-3">

<label>Email</label>

<input 
type="email"
name="email"
class="form-control"
value="{{old('email')}}">


@error('email')
<span class="text-danger">
{{$message}}
</span>
@enderror


</div>



<div class="mb-3">

<label>Password</label>

<input 
type="password"
name="password"
class="form-control">


@error('password')
<span class="text-danger">
{{$message}}
</span>
@enderror


</div>



<div class="mb-3">

<label>Confirm Password</label>

<input 
type="password"
name="password_confirmation"
class="form-control">

</div>



<button class="btn btn-primary">
Register
</button>


</form>


@endsection