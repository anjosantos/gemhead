<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Basic Website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('inc.imports')
</head>
<body>
    @include('inc.nav.navbar-main')
    <div class="main container mt-4" style="margin-bottom: 100px;">        
        <div class="row">
            <div class="col-md-8 col-lg-8">
                @include('inc.messages')
                @yield('content')
            </div>
            <div class="col-md-4 col-lg-4">
                @include('inc.sidebar')
            </div>
        </div>
    </div>

@include('inc.footer')
</body>
</html>