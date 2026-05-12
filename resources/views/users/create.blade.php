@extends('layout.app')
@section('title') Create   @endsection('title')  

@section('content')

<!-- Create Post Form -->
<div class="col-6 mx-auto">
<form  method="POST" action="{{route('users.store')}}" class="form border p-3" >
@csrf
@include('inc.message')
  <div class="mb-3">
    <label class="form-label">name</label>
    <input name="name" type="text" class="form-control" value="{{old('name')}}">
  </div>
  <div class="mb-3">
    <label class="form-label">email</label>
    <input name="email" type="email" class="form-control" value="{{old('email')}}">
  </div>
  <div class="mb-3">
    <label class="form-label">password</label>
    <input name="password" type="password" class="form-control" value="{{old('password')}}">
  </div>
  <div class="mb-3">
    <label class="form-label">confirm password</label>
    <input name="confirm_password" type="password" class="form-control" value="{{old('confirm_password')}}">
  </div>
  <div class="mb-3">
    <label class="form-label">user type</label>
    <select name="user_type" class="form-control">
        <option value="admin">admin</option>
        <option  value="writer">writer</option>
        <!-- @if(old('user_type') == 'admin' ) selected @endif  -->       
    </select>
  </div>
    <button type="submit" class="btn btn-success form-control">ADD</button>
</form>
</div>

@endsection('content')