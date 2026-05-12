@extends('layout.app')
@section('title') Edit   @endsection('title')  

@section('content')

<!-- /resources/views/post/edit.blade.php -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Create Post Form -->
<div class="col-6 mx-auto">
<form  method="POST" action="{{route('users.update',$UserDataFromDB->id)}}" class="form border p-3">
@csrf
@method('PUT')
  <div class="mb-3">
    <label class="form-label">name</label>
    <input name="name" type="text" class="form-control" value="{{$errors->any()? old('name') : $UserDataFromDB['name']}}">
  </div>
  <div class="mb-3">
    <label class="form-label">email</label>
    <input name="email" type="email" class="form-control" value="{{$errors->any()? old('email') : $UserDataFromDB['email']}}">
  </div>
  <div class="mb-3">
    <label class="form-label">password</label>
    <input name="password" type="password" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">confirm password</label>
    <input name="confirm_password" type="password" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">user type</label>
    <select name="type" class="form-control">
        <option value="admin" @if($UserDataFromDB->user_type == 'admin') selected @endif >admin</option>
        <option value="writer" @selected($UserDataFromDB->user_type == 'writer') >writer</option>
    </select>
  </div>
    <button type="submit" class="btn btn-success">ADD</button>
</form>
</div>
@endsection('content')