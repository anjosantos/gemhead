<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Basic Website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">    
    @include('inc.imports')
    <link rel="stylesheet" href="/css/signin.css">
</head>
<body>
    @include('inc.nav.navbar-landing')
    @yield('content')

@include('inc.footer')
</body>
</html>