<nav id="mainNav" class="navbar navbar-home fixed-top navbar-expand-md">
    <div class="container">
        <!-- @include('inc.branding') -->
        <a class="navbar-brand" href="/"><img src="/storage/images/landing/gemhead-logo.png" alt="Gemhead Logo" class="img-fluid"></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <i class="material-icons">menu</i>
        </button>
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav mr-auto">
                <li class="{{Request::is('about') ? Config::get('constants.activity_status.ACTIVE') : ''}} nav-item">
                <a class="nav-link" href="/about">ABOUT</a>
                </li>
                <li class="{{Request::is('contact') ? Config::get('constants.activity_status.ACTIVE') : ''}} nav-item">
                <a class="nav-link" href="/contact">CONTACT</a>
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
                        <a class="nav-link btn-outline-white" href="/register">Create Free Account</a>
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