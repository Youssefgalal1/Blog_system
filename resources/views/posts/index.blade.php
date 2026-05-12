@extends('layout.app')
@section('title') Index   @endsection('title')  
@section('content')
@include('inc.message')
<div class="text-center my-3">
  @can('create-post')
  <a href="{{route('posts.create')}}" class="btn btn-success">Create Post</a>
  @endcan
</div>  
<table class="table mt-3">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">title</th>
      <th scope="col">Posted By</th>
      <th scope="col">Created At</th>
      <th scope="col">Tags</th>
      <th scope="col">image</th>
      <th scope="col">Actions</th>

    </tr>
  </thead>
  <tbody>
<!--  -->
@foreach($posts as $post)
    <tr>
      <th scope="row">{{$post['id']}}</th>
      <td>{{$post['title']}}</td>
      <td>{{$post->user->name}}</td>
      <td>{{$post->created_at->format('Y-m-d')}}</td>
      <td>
        @foreach ($post->tags as $tag)
          <span class="badge bg-warning my-1"> {{$tag->name}} </span>
          <br>
        @endforeach
      </td>
      <td>
        <!-- @if (is_null($post->image))
        <img src="public/62QoZt3OEHqPjU6lPMqxOVELCEcLmEUM9HJPgfrV.png" height="150" width="150" alt="">
        @else
        <img src="{{$post->image}}" height="150" width="150" alt="">
        @endif -->
        <img src="{{$post->image()}}" height="150" width="150" alt="">
      </td>
      <td>
        <div class="d-flex flex-column gap-2">
        <a href="{{route('posts.show',$post['id'])}}" class="btn btn-info">View</a>
        @can('update-post',$post)
        <a href="{{route('posts.edit',$post['id'])}}" class="btn btn-primary">Edit</a>
        <form style="display:inline;" method="POST" action="{{route('posts.destroy',$post['id'])}}" >
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">Delete</button>
        </form>
        @endcan
        </div>
      </td>

    </tr>
@endforeach

  </tbody>
</table>
<!-- pagination -->
<div>
   {{ $posts->links() }}
</div>
<!--  -->

@endsection('content')
