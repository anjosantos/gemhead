@extends('layouts.main')

@section('content')
<h1>All Gems</h1>
<div class="container">
    <div class="row">
    @foreach($listings as $listing)

        <div class="col-md-4">
            <div class="card">
                <img style="width:100%" class="card-img-top" src="/storage/images/{{$listing->image}}" alt="Card image cap">
                <div class="card-body">
                    <a href="/listing/{{$listing->id}}"><h4 class="card-title">{{$listing->title}}</h4></a>
                    <p class="card-text lead">Category: {{$listing->category->name}}</p>
                </div>
            </div>
            
            
        </div>
    @endforeach
    </div>
</div>
<br />
<br />


@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection