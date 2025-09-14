@extends('layout.app')
@section('content')
@include('layout.navbar')
<div class="modal-body">
    <form action="{{url('login_user')}}" method="post">
        @csrf
        <div class="form-group">
        <label for="exampleInputEmail1">Email address</label>
        <input type="email" class="form-control" id="email" name="email" value="{{old('email')}}" aria-describedby="emailHelp" placeholder="Enter email">
        @error('email')
                <div class="text-danger">{{ $message }}</div>
        @enderror    
        </div>
        <div class="form-group">
        <label for="exampleInputPassword1">Password</label>
        <input type="password" class="form-control" name="password" id="password" value="{{old('password')}}" placeholder="Password">
        @error('password')
                <div class="text-danger">{{ $message }}</div>
        @enderror 
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>&nbsp;&nbsp;<span><a id="signup" href="{{url('signup')}}">Signup</a></span>
    </form>
</div>
@endsection