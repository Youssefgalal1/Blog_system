@extends('layout.app')
@section('title') Create   @endsection('title')  

@section('content')
<!-- Create Post Form -->
<div class="col-8 mx-auto mt-3">
<form  method="POST" action="{{route('posts.store')}}" class="form border p-3" enctype="multipart/form-data"> 
@csrf
@include('inc.message')
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" type="text" class="form-control" value="{{old('title')}}">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{old('description')}}</textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Post Creator</label>
    <select name="id" class="form-control">
      @foreach ($users as $user)
        <option value="{{$user->id}}">{{$user->name}}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label>Tags</label>
    <select name="tags[]" multiple class="form-control">
       @foreach ($tags as $tag)
         <option value="{{$tag->id}}">{{$tag->name}}</option>
       @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">post image</label>
    <input name="image" type="file" class="form-control">
  </div>
    <button type="submit" class="btn btn-success">Submit</button>
</form>
</div>
@endsection('content')

