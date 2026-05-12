@extends('layout.app')
@section('title') Edit   @endsection('title')  

@section('content')

@include('inc.message')
<!-- Create Post Form -->

<div class="col-8 mx-auto border mt-5">
<form  method="POST" action="{{route('tags.update',$tag->id)}}" class="p-4">
@csrf
@method('PUT')
  <div class="mb-3">
    <label class="form-label">name</label>
    <input name="name" type="text" class="form-control" value="{{$errors->any()? old('name') : $tag['name']}}">
  </div>
    <button type="submit" class="btn btn-success">ADD</button>
</form>
</div>
@endsection('content')