<nav class="navbar navbar-expand-md navbar-dark bg-dark-purple">
    <a class="navbar-brand" href="/listing/all">gem</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExampleDefault">
    <ul class="navbar-nav mr-auto">
        <li class="{{Request::is('listing') ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
            <a class="nav-link" href="/listing">Listings</a>
        </li>
        <li class="{{Request::is('message') ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
            <a class="nav-link" href="/message">Messages</a>
        </li>
        <li class="{{Request::is('settings') ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
            <a class="nav-link" href="/settings">Settings</a>
        </li>
        @if(Auth::user()->isadmin == 1)
            <li class="{{Request::is('location') ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="/location">Locations</a>
            </li>
            <li class="{{Request::is('category') ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="/category">Categories</a>
            </li>
            <li class="{{Request::is('attribute') ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="/attribute">Attributes</a>
            </li>
        @endif
        
    </ul>
    <!-- <form class="form-inline my-2 my-lg-0">
        <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success my-2 my-sm-0 mr-sm-2" type="submit">Search</button>  
    </form> -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <strong class="mr-sm-2">{{Auth::user()->name}}</strong>
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
              <a class="dropdown-item" href="#">Action</a>
              <a class="dropdown-item" href="#">Another action</a>
              <a class="dropdown-item" href="#">Something else here</a>
            </div>
          </li>
    </ul>
        <button class="btn btn-outline-danger my-2 my-sm-0" type="button" onclick="window.location = '/logout'">Logout</button>
    </div>
</nav>