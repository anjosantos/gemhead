<nav class="navbar navbar-expand-md navbar-dark bg-dark">
    @include('inc.branding')

    <div class="collapse navbar-collapse" id="navbarsExampleDefault">
    <ul class="navbar-nav mr-auto">
        <li class="{{Request::is('/') ? 'active ' : ''}}nav-item">
        <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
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
    </ul>
    <form class="form-inline my-2 my-lg-0">
        <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form>
    </div>
</nav>