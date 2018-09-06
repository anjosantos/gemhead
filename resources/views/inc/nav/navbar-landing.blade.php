<nav id="mainNav" class="navbar sticky-top navbar-expand-md navbar-dark bg-dark-purple">
    <div class="container">
        @include('inc.branding')

        <div class="collapse navbar-collapse" id="navbarsExampleDefault">
            <ul class="navbar-nav mr-auto">
                <li class="{{Request::is('about') ? Config::get('constants.activity_status.ACTIVE') : ''}} nav-item">
                <a class="nav-link" href="/about">About</a>
                </li>
                <li class="{{Request::is('contact') ? Config::get('constants.activity_status.ACTIVE') : ''}} nav-item">
                <a class="nav-link" href="/contact">Contact</a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                
                @if(Request::is('/'))
                    <li class="nav-item">
                        <a class="nav-link btn-outline-white" href="/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-outline-white" href="/register">Create Free Account</a>
                    </li>  
                @elseif(Request::is('login'))
                    <li class="nav-item">
                        <span class="navbar-text">Don't have an account yet?</span>
                    </li>  
                    <li class="nav-item">
                        <a class="nav-link" href="/register">Create Free Account</a>
                    </li>  
                @elseif(Request::is('register'))
                    <li class="nav-item">
                        <span class="navbar-text">Already have an account?</span>
                    </li>  
                    <li class="nav-item">
                        <a class="nav-link btn-outline-white" href="/login">Login</a>
                    </li> 
                @else
                    <li class="nav-item">
                        <a class="nav-link btn-outline-white" href="/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-outline-white" href="/register">Create Free Account</a>
                    </li>  
                @endif
                
            </ul>
        </div>
    </div>
</nav>