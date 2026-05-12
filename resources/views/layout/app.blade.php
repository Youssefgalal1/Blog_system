<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .active{
          font-weight: bold;
        }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Blog</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item @if(request()->is('/')) active @endif">
          <a class="nav-link" aria-current="page" href="{{route('posts.home')}}">Home</a>
        </li>
        @auth
        <li class="nav-item @if(request()->is('posts*')) active @endif">
          <a class="nav-link" aria-current="page" href="{{route('posts.index')}}">All posts</a>
        </li>
        @can('admin-control')
        <li class="nav-item @if(request()->is('users*')) active @endif">
          <a class="nav-link" aria-current="page" href="{{route('users.index')}}">All users</a>
        </li>
        <li class="nav-item @if(request()->is('tags*')) active @endif">
          <a class="nav-link" aria-current="page" href="{{route('tags.index')}}">All tags</a>
        </li>   
        <li class="nav-item @if(request()->is('ajax-tags*')) active @endif">
          <a class="nav-link" aria-current="page" href="{{route('ajax-tags.index')}}">ajax-tags</a>
        </li>
        @endcan              
        @endauth
        <form action="{{route('posts.search')}}" method="POST" class="d-flex">
          @csrf
            <input type="search" name="search" class="form-control me-2" placeholder="search for post...." aria-label="search"> 
            <button type="submit" class="btn btn-outline-success">Search</button>
        </form>
      </ul>
    <!--  -->

    <ul class="navbar-nav">
    @guest
        @if (Route::has('login'))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
            </li>
        @endif

        @if (Route::has('register'))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
            </li>
        @endif
    @else
        <li class="nav-item dropdown">
            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                {{ Auth::user()->name }}
            </a>

            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                                  document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>
    @endguest
    </ul>

  </div>
    <!--  -->
  </div>
</nav> 

<div class="container">

@yield('content')

</div>
<!--  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>