@extends('layout.app')

@section('title') Showcontent   @endsection('title')  

@section('content')
<div class="card">
  <div class="card-header">
    Post Info
  </div>
  <div class="card-body">
    <h5 class="card-title">Title : {{$post['title']}}</h5>
    <p class="card-text">describtion : {{$post['description']}}</p>
  </div>
</div>
</div>
<!--  -->
<div class="container mt-3">
<div class="card">
  <div class="card-header">
    Post Creator Info
  </div>
  <div class="card-body">
    <h5 class="card-title">Name : {{$post->user->name}}</h5>
    <h5 class="card-title">email : {{$post->user->email}}</h5>
    <p class="card-text">Created At : {{$post->user->created_at}}</p>
  </div>
</div>

@endsection('content')

