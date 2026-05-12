@extends('layout.app')

@section('title') index @endsection

@section('content')
@include('inc.message')
<div class="text-center my-3">
  <a href="{{route('users.create')}}" class="btn btn-success">Add user</a>
</div> 

<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Type</th>
      <th scope="col">All posts</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($users as $user)
    <tr>
      <th scope="row">{{$user->id}}</th>
      <td>{{$user->name}}</td>
      <td>{{$user->email}}</td>
      <td>{!!$user->type()!!}</td>
      <td><a href="{{route('user.posts',$user->id)}}" class="btn btn-primary">Show posts</a></td>
      <td>
        <a href="{{route('users.edit',$user->id)}}" class="btn btn-info">Edit</a>
      <form style="display:inline;" method="POST" action="{{route('users.destroy',$user->id)}}">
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
   {{ $users->links() }}
</div>

@endsection