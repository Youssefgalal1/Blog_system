@extends('layout.app')

@section('title') index @endsection

@section('content')
@include('inc.message')
<div class="text-center my-3">
  @can('create',\App\Models\Tag::class)
  <a href="{{route('tags.create')}}" class="btn btn-success">Add Tag</a>
  @endcan
</div> 

<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Name</th>
      <th scope="col">Posts</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($tags as $tag)
    <tr>
      <th scope="row">{{$tag->id}}</th>
      <td>{{$tag->name}}</td>
      <td>
        @foreach ($tag->posts as $post)
          <span class="badge bg-success my-1">{{$post->title}}</span>
          <br>
        @endforeach
      </td>
      <td>
        @can('view',$tag)
        <a href="{{route('tags.edit',$tag->id)}}" class="btn btn-info">Edit</a>
        @endcan
      <form style="display:inline;" method="POSt" action="{{route('tags.destroy',$tag->id)}}">
        @csrf
        @method("DELETE")
        <button onclick="confirm('do you want to delete?')" class="btn btn-danger">Delete</button>
      </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div>
   {{ $tags->links() }}
</div>

@endsection