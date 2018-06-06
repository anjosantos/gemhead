<nav class="navbar navbar-expand-md navbar-dark bg-dark">
    @include('inc.branding')

    <div class="collapse navbar-collapse" id="navbarsExampleDefault">
    <ul class="navbar-nav mr-auto">
        <li class="{{Request::is('home') ? 'active ' : ''}}nav-item">
        <a class="nav-link" href="/home">Home</a>
        </li>
        <li class="{{Request::is('about') ? 'active ' : ''}}nav-item">
        <a class="nav-link" href="/about">About</a>
        </li>
        <li class="{{Request::is('contact') ? 'active ' : ''}}nav-item">
        <a class="nav-link" href="/contact">Contact</a>
        </li>
        <li class="{{Request::is('messages') ? 'active ' : ''}}nav-item">
        <a class="nav-link" href="/messages">Messages</a>
        </li>
        <li class="{{Request::is('location') ? 'active ' : ''}}nav-item">
        <a class="nav-link" href="/location">Locations</a>
        </li>
        <li class="{{Request::is('category') ? 'active ' : ''}}nav-item">
        <a class="nav-link" href="/category">Categories</a>
        </li>
    </ul>
    <form class="form-inline my-2 my-lg-0">
        <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success my-2 my-sm-0 mr-sm-2" type="submit">Search</button>
        @if(isset(Auth::user()->email))
            <strong class="navbar-brand mr-sm-2">{{Auth::user()->name}}</strong>
            <button class="btn btn-outline-danger my-2 my-sm-0" type="button" onclick="window.location = '/logout'">Logout</button>
        @else
            <script>
                window.location = "/login";
            </script>
        @endif
    </form>
    </div>
</nav>