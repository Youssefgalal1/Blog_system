@extends('layout.app')
@section('title') Home   @endsection('title')  

@section('content')
@foreach ($posts as $post)
<div class="col-7 mx-auto mt-5">
 <div class="card">
    <div class="card-header">
         {{$post->user->name}}
    </div>
    <img src="{{asset($post->image())}}" width="100%" height="400" class="p-4" alt="...">
  <div class="card-body">
    <h5 class="card-title">{{$post->title}}</h5>
    <p class="card-text">{{ Str::limit($post->description, 200)}}</p>
    <a href="{{route('posts.show',$post->id)}}" class="btn btn-primary">Show Post</a>
  </div>
  <div class="card-footer text-body-secondary">
    {{ $post->created_at->format('Y-m-d') }}
  </div>
 </div>
</div>
@endforeach



@endsection