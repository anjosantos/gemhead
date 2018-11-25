    <!-- Primary Meta Tags -->
    <title>Gemhead — Post what you're looking for</title>
    <meta name="title" content="{{ $seoprimary['TITLE'] }}">
    <meta name="description" content="{{ $seoprimary['DESCRIPTION'] }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="{{ $seoopengraph['TYPE'] }}">
    <meta property="og:url" content="{{ $seoopengraph['URL'] }}">
    <meta property="og:title" content="{{ $seoopengraph['TITLE'] }}">
    <meta property="og:description" content="{{ $seoopengraph['DESCRIPTION'] }}">
    <meta property="og:image" content="{{ $seoopengraph['IMAGE'] }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="{{ $seotwitter['CARD'] }}">
    <meta property="twitter:url" content="{{ $seotwitter['URL'] }}">
    <meta property="twitter:title" content="{{ $seotwitter['TITLE'] }}">
    <meta property="twitter:description" content="{{ $seotwitter['DESCRIPTION'] }}">
    <meta property="twitter:image" content="{{ $seotwitter['IMAGE'] }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">