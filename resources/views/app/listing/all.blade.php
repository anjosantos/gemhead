@extends('layouts.main')

@section('content')
<script>
$(document).ready(function(){

    $('#sortdropdown').change(function(e){
        console.log(e);
        var selected = e.target.value;
        if(selected == ""){
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location')]); ?>";
        }else{
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location'), 'sort' => '']); ?>"+selected;
        }
    });
    let searchParams = new URLSearchParams(window.location.search);
    if(searchParams.has('sort')){
        let paramSort = searchParams.get('sort')
        $('#sortdropdown').val(paramSort);
        
        if(paramSort == "budget_desc"){
            $("#budget_desc").addClass("active");
        }else if(paramSort == "condition_desc"){
            $("#condition_desc").addClass("active");
        }else{
            $("#latest_desc").addClass("active");
        }
    }else{
        $("#latest_desc").addClass("active");

    }
    $(".sort-btn-group > .btn").click(function(){
        $(".sort-btn-group > .btn").removeClass("active");
        $(this).addClass("active");
        if($(this).attr('id') == "latest_desc"){
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location')]); ?>";
        }else{
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location'), 'sort' => '']); ?>"+$(this).attr('id');
        }
    });
    // $('#filtercategorydropdown').change(function(e){
    //     console.log(e);
    //     var selected = e.target.value;
    //     if(selected == ""){
    //         location.href = "<?php # echo route('listing.all', ['q' => request('q'), 'sort' => request('sort'), 'location' => request('location')]); ?>";
    //     }else{
    //         location.href = "<?php # echo route('listing.all', ['q' => request('q'), 'sort' => request('sort'), 'location' => request('location'), 'category' => '']); ?>"+selected;
    //     }
    // });
    // if(searchParams.has('category')){
    //     let paramCat = searchParams.get('category')
    //     $('#filtercategorydropdown').val(paramCat);
    // }
    $('#filterlocationdropdown').change(function(e){
        console.log(e);
        var selected = e.target.value;
        if(selected == ""){
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'sort' => request('sort')]); ?>";
        }else{
            location.href = "<?php echo route('listing.all', ['q' => request('q'), 'sort' => request('sort'), 'location' => '']); ?>"+selected;
        }
    });
    if(searchParams.has('location')){
        let paramLoc = searchParams.get('location')
        $('#filterlocationdropdown').val(paramLoc);
    }

    
});
</script>
<div class="container ">
    <div class="row justify-content-center">
        <div class="col-sm-9">
            <h2>All Gems</h2>
        </div>
        @if(count($listings) > 0)
            <div class="col-sm-9 mb-3">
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
            <div class="col-sm-9 mb-3">    
                @foreach($categories as $category) 
                <button type="button" onclick="location.href='/listing/category/{{$category->id}}';" class="btn btn-primary">{{$category->subname}}</button>
                @endforeach
            </div>
            <div class="col-sm-9 mb-3">
                <h5 class="d-inline-block mr-2">Sort by</h5>  
                <div class="d-inline-block sort-btn-group">
                    <button type="button" class="btn btn-default" id="latest_desc">Latest</button>
                    <button type="button" class="btn btn-default" id="condition_desc">Condition</button>
                    <button type="button" class="btn btn-default" id="budget_desc">Budget</button>
                </div>   
                <span id="mobilesortopenbtn" style="font-size:30px;cursor:pointer">Sort & Filters</span>
            </div>
            <div class="col-sm-9">
                <select class="select" id="sortdropdown">
                    <option value="">Sort by</option>
                    <option value="budget_asc">Budget ASC</option>
                    <option value="budget_desc">Budget DESC</option>
                    <option value="condition_asc">Condition ASC</option>
                    <option value="condition_desc">Condition DESC</option>
                </select>

                {{Form::select('filterlocationdropdown', $locations, null, ['id' => 'filterlocationdropdown','placeholder' => 'All Location'])}}
            </div>
        @endif

        <div class="w-100"></div>
        <div class="col-sm-9">
            <hr>
        </div>
    </div>

@if(count($listings) > 0)
    <div class="row justify-content-center">
        <div class="col-sm-9">
            <div class="row">
                @foreach($listings as $listing)
                    <div class="col-md-4">
                        <a href="/listing/{{$listing->id}}" class="item">
                            <div class="card">
                                <div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
                                </div>
                                
                                <div class="card-body">
                                    <h4 class="card-title">{{$listing->title}}</h4>
                                    <p class="card-text lead">{{$listing->category->name}}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        
    </div>
    <div class="row">
        {{$listings-> links()}}
    </div>
@endif
</div>



@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection