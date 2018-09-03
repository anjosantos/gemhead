@extends('layouts.main')

@section('content')
<script>
$(document).ready(function(){

    $('#sortdropdown').change(function(e){
        console.log(e);
        var selected = e.target.value;
        if(selected == ""){
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'category' => request('category'), 'location' => request('location')]); ?>";
        }else{
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'category' => request('category'), 'location' => request('location'), 'sort' => '']); ?>"+selected;
        }
    });
    let searchParams = new URLSearchParams(window.location.search);
    if(searchParams.has('sort')){
        let paramSort = searchParams.get('sort')
        $('#sortdropdown').val(paramSort);
    }
    $('#filtercategorydropdown').change(function(e){
        console.log(e);
        var selected = e.target.value;
        if(selected == ""){
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'sort' => request('sort'), 'location' => request('location')]); ?>";
        }else{
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'sort' => request('sort'), 'location' => request('location'), 'category' => '']); ?>"+selected;
        }
    });
    if(searchParams.has('category')){
        let paramCat = searchParams.get('category')
        $('#filtercategorydropdown').val(paramCat);
    }
    $('#filterlocationdropdown').change(function(e){
        console.log(e);
        var selected = e.target.value;
        if(selected == ""){
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'category' => request('category'), 'sort' => request('sort')]); ?>";
        }else{
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'category' => request('category'), 'sort' => request('sort'), 'location' => '']); ?>"+selected;
        }
    });
    if(searchParams.has('location')){
        let paramLoc = searchParams.get('location')
        $('#filterlocationdropdown').val(paramLoc);
    }
    
});
</script>
<div class="col-sm-8">
    <div class="container">
        <div class="row">
            <div class="col">
                <h2>All Gems</h2>
            </div>
        </div>
        @if(count($listings) > 0)

            <div class="row mb-4">
                <div class="col-sm-12 mb-3">
                    {!! Form::open(['action' => ['ListingsController@getAll'], 'method' => 'GET']) !!}
                        <div class="input-group">
                            {{Form::text('q', '', ['class' => 'form-control', 'placeholder' => 'Looking for what to Sell'])}}
                            {{Form::hidden('sort', '',['id' => 'sorthidden'])}}
                            {{Form::hidden('category', '',['id' => 'categoryhidden'])}}
                            {{Form::hidden('location', '',['id' => 'locationhidden'])}}
                            {{Form::submit('Search', ['class' => 'btn btn-primary'])}}
                        </div>
                    {!! Form::close() !!}
                </div>

                <div class="col-sm-12">     
                    <select class="select" id="sortdropdown">
                        <option value="">Sort by</option>
                        <option value="budget_asc">Budget ASC</option>
                        <option value="budget_desc">Budget DESC</option>
                        <option value="condition_asc">Condition ASC</option>
                        <option value="condition_desc">Condition DESC</option>
                    </select>

                    {{Form::select('filtercategorydropdown', $categories, null, ['id' => 'filtercategorydropdown','placeholder' => 'All Categories'])}}
                    {{Form::select('filterlocationdropdown', $locations, null, ['id' => 'filterlocationdropdown','placeholder' => 'All Location'])}}
                </div>
                
                <div class="col-sm-12">
                    <hr>
                </div>
                
            </div>
            <div class="row">
                @foreach($listings as $listing)

                    <div class="col-md-4">
                        <a href="/listing/{{$listing->id}}" class="item">
                            <div class="card">
                                <div class="item-thumbnail">
                                    <img style="width:100%" class="card-img-top" src="/storage/images/{{$listing->image}}" alt="{{$listing->category->subname}}">
                                </div>
                                
                                <div class="card-body">
                                    <h4 class="card-title">{{$listing->title}}</h4>
                                    <p class="card-text lead">{{$listing->category->subname}}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="row">
                {{$listings-> links()}}
            </div>
        @endif
        
    </div>
</div>
<br />
<br />


@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection