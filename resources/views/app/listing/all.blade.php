@extends('layouts.main')

@section('content')
<script>
$(document).ready(function(){
    var advancefilters = "";
    let searchParams = new URLSearchParams(window.location.search);

    $('.advancefilter').each(function(e){
        if(searchParams.has(this.id)){
            let param = searchParams.get(this.id);
            $('#'+this.id).val(param);
            advancefilters = advancefilters + "&"+this.id+"="+param;
            $('#searchparams').append('<input id="'+this.id+'hidden" name="'+this.id+'" type="hidden" value="'+param+'"></input>');
        }
    });
    $('.advancefilter').change(function(e){
        console.log(e);
        var selected = e.target.value;
        var selectedid = e.target.id;

        var redirection = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'sort' => request('sort'), 'location' => request('location')]); ?>";

        var newfilters = "";
        $('.advancefilter').each(function(e){
            var advfilid = this.id;
            if(searchParams.has(advfilid)){
                if(selectedid != advfilid){
                    let param = searchParams.get(advfilid);
                    newfilters = newfilters +'&'+advfilid+'='+param;
                }
            }
        });

        if(selected != "")
            var redirection = redirection +'&'+selectedid+'='+selected;

        location.href = redirection+newfilters;
        // alert(redirection);
    });
    $('#sortdropdown').change(function(e){
        console.log(e);
        var selected = e.target.value;
        if(selected == ""){
            location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'location' => request('location')]); ?>"+advancefilters;
        }else{
            location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'location' => request('location'), 'sort' => '']); ?>"+selected+advancefilters;
        }
    });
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
        @if(empty($category) == 0)
            if($(this).attr('id') == "latest_desc"){
                location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'location' => request('location')]); ?>";
            }else{
                location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'location' => request('location'), 'sort' => '']); ?>"+$(this).attr('id');
            }
            @else
                if($(this).attr('id') == "latest_desc"){
                    location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location')]); ?>";
                }else{
                    location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location'), 'sort' => '']); ?>"+$(this).attr('id');
                }
        @endif
    });
    $('#filterlocationdropdown').change(function(e){
        console.log(e);
        var selected = e.target.value;
        if(selected == ""){
            location.href = "<?php echo route(empty($category) == 0 ? 'listing.category' : 'listing.all', ['cid' => request('cid'), 'q' => request('q'), 'sort' => request('sort')]); ?>"+advancefilters;
        }else{
            location.href = "<?php echo route(empty($category) == 0 ? 'listing.category' : 'listing.all', ['cid' => request('cid'), 'q' => request('q'), 'sort' => request('sort'), 'location' => '']); ?>"+selected+advancefilters;
        }
    });
    if(searchParams.has('location')){
        let paramLoc = searchParams.get('location')
        $('#filterlocationdropdown').val(paramLoc);
    }
    
    $('.city').select2({
        placeholder: "Pick a City...",
        allowClear: true
    });
    $('#selectCategory').change(function(e){
        var selected = e.target.value;
        if(selected==""){
            location.href = "/listing/all"
        }else{
            location.href = "/listing/category/"+selected
        }
    });
    
    
});
</script>



<div class="container ">
    <div class="row">
        @if(count($listings) > 0)
            <div class="col-sm-3 searchFilters-desktop d-none d-md-block">
                <div class="card card-body card-nohover mb-3">
                    <h6 class="mb-3">Categories</h6>
                    {{Form::select('filtercategoriesdropdwn', $categories, empty($category) == 0 ? $category->id : null, ['id' => 'selectCategory','placeholder' => 'All Categories'])}}
                    <hr>
                    <h6 class="mb-3">Meetup Locations</h6>
                        <select name="cities[]" class="form-control city" id="city" name="city" multiple="multiple">
                            @foreach($alllocations as $location)
                                <option value="{{$location->id}}">{{$location->city}}</option>
                            @endforeach
                        </select>
                    <hr>
                    <h6 class="mb-3">Condition</h6>
                    <ul class="list-unstyled">
                        <li>
                            <label class="checkContainer">Brand New
                                <input type="checkbox" checked="checked">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                        <li>
                            <label class="checkContainer">Used Item
                                <input type="checkbox">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                        <li>
                            <label class="checkContainer">Any
                                <input type="checkbox">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                    </ul>
                </div>

                @if(empty($category) == 0)
                    <div class="card card-body card-nohover mb-3">
                        <h6 class="mb-3">Shoe Color</h6>
                        <ul class="list-unstyled">
                            <li>
                                <label class="checkContainer">Brand New
                                    <input type="checkbox" checked="checked">
                                    <span class="checkmark"></span>
                                </label>
                            </li>
                            <li>
                                <label class="checkContainer">Used Item
                                    <input type="checkbox">
                                    <span class="checkmark"></span>
                                </label>
                            </li>
                            <li>
                                <label class="checkContainer">Any
                                    <input type="checkbox">
                                    <span class="checkmark"></span>
                                </label>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>

            <div class="col-sm-9 mb-3">
                <div class="row">
                    <div class="col mb-3"> 
                        {!! Form::open(['action' => empty($category) == 0 ?['ListingsController@getAllCategory', $cid]:['ListingsController@getAll'], 'method' => 'GET']) !!}
                            <div class="input-group">
                                {{Form::text('q', '', ['class' => 'form-control', 'placeholder' => 'Looking for what to Sell'])}}
                                {{Form::hidden('sort', '',['id' => 'sorthidden'])}}
                                {{Form::hidden('category', '',['id' => 'categoryhidden'])}}
                                {{Form::hidden('location', '',['id' => 'locationhidden'])}}
                                {{Form::submit('Search', ['class' => 'btn btn-primary'])}}
                            </div>
                        {!! Form::close() !!}
                    </div>
                </div>
                

                <div class="row searchSort-desktop d-none d-md-block">
                    <div class="col mb-3">
                        <div class="card card-nohover card-light">
                            <div class="row">
                                <div class="col">
                                    <div class="card-title">
                                        <p><strong>48 results</strong> for "search_keyword"</p>
                                    </div>
                                </div>
                                <div class="col sort-btn-group">
                                    <div class="card-title sort-btn-group">
                                        <h6>Sort by: </h6>
                                        <button type="button" class="btn btn-default" id="latest_desc">Latest</button>
                                        <button type="button" class="btn btn-default" id="budget_desc">Budget</button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <span id="mobilesortopenbtn" style="font-size:30px;cursor:pointer">Sort & Filters</span>
                <div class="row">
                    <div class="col mb-3">
                       <hr> 
                    </div>
                </div>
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

                <div class="row">
                    {{$listings-> links()}}
                </div>
            </div>
        
        @endif
    </div>
</div>


@endsection

