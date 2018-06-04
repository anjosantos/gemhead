@extends('layouts.main')

@section('content')
<h1>Home</h1>
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Maiores magnam, unde minima atque nulla itaque repellat voluptas labore dolore doloribus voluptatem quae molestiae quis cum, alias neque a deleniti perspiciatis?</p>
<br />
<br />


@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection