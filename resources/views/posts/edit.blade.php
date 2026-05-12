@extends('layout.app')
@section('title') Edit   @endsection('title')  

@section('content')

<!-- /resources/views/post/edit.blade.php -->
<form method="POST" action="{{route('posts.update',$id)}}" enctype="multipart/form-data">
@csrf
@include('inc.message')
@method('PUT')
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" type="text" class="form-control" value="{{$errors->any()? old('title') : $post['title']}}">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{$errors->any()? old('description') : $post['description']}}</textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Post Creator</label>
    <select name="id" class="form-control">
      @foreach ($users as $user)
        <option @if($user->id == $post->user_id) selected @endif value="{{$user['id']}}">{{$user['name']}}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Tags</label>
    <select name="tags[]" multiple class="form-control">
      @foreach ($tags as $tag)
      <!-- <option @foreach($post->tags as $tag1) @if($tag1->name == $tag->name) selected @endif @endforeach value="{{ $tag->id }}}">{{$tag->name}}</option> -->
      <option @if($post->tags->contains($tag)) selected @endif value="{{$tag->id}}">{{$tag->name}}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <lable>post image</lable>
    <input type="file" name="image" class="form-control">
  </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>

@endsection('content')