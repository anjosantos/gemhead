<nav class="navbar navbar-expand-md navbar-dark bg-dark-purple">
    <a class="navbar-brand" href="/listing/all">gem</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExampleDefault">
    <ul class="navbar-nav mr-auto">
        
        
    </ul>
    <!-- <form class="form-inline my-2 my-lg-0">
        <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success my-2 my-sm-0 mr-sm-2" type="submit">Search</button>  
    </form> -->
    <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a href="/listing/create" class="btn btn-primary">Create New Listing</a>
            </li>
            <li class="{{(strpos(Request::path(), 'listing') === 0 && strpos(Request::path(), 'listing/create') !== 0 && strpos(Request::path(), 'listing/all') !== 0) ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="/listing"><i class="material-icons">dashboard</i> <span class="d-md-none" style="vertical-align: super;">Listings</span></a>
            </li>
            <li class="{{strpos(Request::path(), 'message') === 0 ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="/message"><i class="material-icons">forum</i> <span class="d-md-none" style="vertical-align: super;">Messages</span></a>
            </li>
        @if(Auth::user()->isadmin == 1)
            <li class="{{strpos(Request::path(), 'location') === 0 ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="/location"><i class="material-icons">location_on</i>  <span class="d-md-none" style="vertical-align: super;">Locations</span></a>
            </li>
            <li class="{{strpos(Request::path(), 'category') === 0 ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="/category"><i class="material-icons">category</i>  <span class="d-md-none" style="vertical-align: super;">Categories</span></a>
            </li>
            <li class="{{strpos(Request::path(), 'attribute') === 0 ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="/attribute"><i class="material-icons">text_format</i>  <span class="d-md-none" style="vertical-align: super;">Attributes</span></a>
            </li>
        @endif
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <strong class="mr-sm-2">{{Auth::user()->initials}}</strong>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                <strong class="dropdown-item" href="javascript:void(0);">{{Auth::user()->name}}</strong>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="/settings">Settings</a>
                <a class="dropdown-item" href="#" onclick="window.location = '/logout'">Logout</a>
                </div>
            </li>
    </ul>
    </div>
</nav>