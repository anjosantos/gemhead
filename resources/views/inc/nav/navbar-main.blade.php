<nav id="mainNav" class="navbar navbar-expand-md navbar-dashboard">
    <a class="navbar-brand" href="/"><img src="/images/gemhead-logo.png" alt="Gemhead Logo" class="img-fluid"></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
        <i class="material-icons">menu</i>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExampleDefault">
        <ul class="navbar-nav ml-auto">
            @if(\Request::is('/'))
                <li class="nav-item">
                    
                </li>
            @else
                <li class="nav-item">
                    <a href="{{ route('listing.create') }}" class="btn btn-primary">Create New Gem</a>
                </li>
                <li class="divider"></li>
            @endif
            
            <li class="{{(strpos(Request::path(), 'listing') === 0 && strpos(Request::path(), 'listing/create') !== 0 && strpos(Request::path(), 'listing/all') !== 0) ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">            
                <a class="nav-link" href="{{ route('listing.all') }}" data-toggle="tooltip" data-placement="bottom" title="Search"><i class="material-icons">search</i> <span class="d-md-none" style="vertical-align: super;">Search</span></a>
            </li>
            <li class="{{(strpos(Request::path(), 'listing') === 0 && strpos(Request::path(), 'listing/create') !== 0 && strpos(Request::path(), 'listing/all') !== 0) ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">            
                <a class="nav-link" href="{{ route('listing.index') }}" data-toggle="tooltip" data-placement="bottom" title="Wishlist"><i class="material-icons">star</i> <span class="d-md-none" style="vertical-align: super;">Wishlist</span></a>
            </li>
            <li class="{{strpos(Request::path(), 'message') === 0 ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="{{ route('message.index') }}" data-toggle="tooltip" data-placement="bottom" title="Messages">
                    <i class="material-icons">forum</i> 
                    <span class="d-md-none" style="vertical-align: super;">Messages</span>
                    <div id="nav_msg_count_badge" class="badge badge-danger" style="{{ $messageCount > 0 ? '' : 'display:none' }}">
                        {{ $messageCount == 0 ? "" : $messageCount }}
                    </div>
                </a>
                
            </li>
        @if(Auth::user()->isadmin == 1)
            <li class="{{strpos(Request::path(), 'location') === 0 ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="{{ route('location.index') }}" data-toggle="tooltip" data-placement="bottom" title="Locations"><i class="material-icons">location_on</i>  <span class="d-md-none" style="vertical-align: super;">Locations</span></a>
            </li>
            <li class="{{strpos(Request::path(), 'category') === 0 ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="{{ route('category.index') }}" data-toggle="tooltip" data-placement="bottom" title="Categories"><i class="material-icons">category</i>  <span class="d-md-none" style="vertical-align: super;">Categories</span></a>
            </li>
            <li class="{{strpos(Request::path(), 'attribute') === 0 ? Config::get('constants.activity_status.ACTIVE').' ' : ''}}nav-item">
                <a class="nav-link" href="{{ route('attribute.index') }}" data-toggle="tooltip" data-placement="bottom" title="Attributes"><i class="material-icons">text_format</i>  <span class="d-md-none" style="vertical-align: super;">Attributes</span></a>
            </li>
        @endif
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-sm-2 user-avatar">{{Auth::user()->initials}}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="{{ route('user.show', ['uid' => Auth::user()]) }}">
                    <strong>{{Auth::user()->name}}</strong>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('settings.index') }}">Settings</a>
                <a class="dropdown-item" href="#" onclick="window.location = '{{ route('logout') }}'">Logout</a>
                </div>
            </li>
    </ul>
    </div>
</nav>

@section('javascript-message-counter')

<script>
    $(document).ready(function(){
        setInterval(function(){
            $.ajax({
                type:'GET',
                url:'/message/getmessagescount/{{Auth::user()->id}}',
                success:function(data){
                    if(data.count>0 && $('#nav_msg_count_badge').html() != data.count){
                        $('#nav_msg_count_badge').html(data.count);
                        $('#nav_msg_count_badge').show();
                    }
                }
            });
        }, 3000);
    });
</script>

@endsection