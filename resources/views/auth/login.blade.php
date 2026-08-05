@extends('layouts.app')


@section('title','Login')


@section('content')


<h2>
Login
</h2>



<form method="POST" action="{{route('login')}}">

@csrf


<div class="mb-3">

<label>Email</label>

<input 
type="email"
name="email"
class="form-control">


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


</div>



<div class="mb-3">

<input 
type="checkbox"
name="remember">

Remember me

</div>



<button class="btn btn-success">
Login
</button>


</form>



@endsection