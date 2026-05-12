@extends('layout.app')
@section('title') Create   @endsection('title')  

@section('content')

<!-- Create Post Form -->
<div class="col-6 mx-auto">
<form  method="POST" action="{{route('tags.store')}}" class="form border p-3" >
@csrf
@include('inc.message')
  <div class="mb-3">
    <label class="form-label">name</label>
    <input name="name" type="text" class="form-control" value="{{old('name')}}">
  </div>
    <button type="submit" class="btn btn-success form-control">ADD</button>
</form>
</div>

@endsection('content')