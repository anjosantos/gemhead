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
    }
    $('#filterlocationdropdown').change(function(e){
        console.log(e);
        var selected = e.target.value;
        if(selected == ""){
            location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'sort' => request('sort')]); ?>"+advancefilters;
        }else{
            location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'sort' => request('sort'), 'location' => '']); ?>"+selected+advancefilters;
        }
    });
    if(searchParams.has('location')){
        let paramLoc = searchParams.get('location')
        $('#filterlocationdropdown').val(paramLoc);
    }
    
});
</script>



<div class="container ">
    <div class="row">
        <div class="col-sm-12">
            <h2>Category: {{$category->name}}</h2>
        </div>

        @if(count($listings) > 0)
            <div class="col-sm-3 mb-3">
                {{Form::select('filterlocationdropdown', $locations, null, ['id' => 'selectCategory','placeholder' => 'All Categories'])}}
            </div>
            <div class="col-sm-9 mb-3">
                {!! Form::open(['action' => ['ListingsController@getAllCategory', $cid], 'method' => 'GET']) !!}
                    <div class="input-group">
                        {{Form::text('q', '', ['class' => 'form-control', 'placeholder' => 'Looking for what to Sell'])}}
                        {{Form::hidden('sort', '',['id' => 'sorthidden'])}}
                        {{Form::hidden('category', '',['id' => 'categoryhidden'])}}
                        {{Form::hidden('location', '',['id' => 'locationhidden'])}}
                        {{Form::submit('Search', ['class' => 'btn btn-primary'])}}
                    </div>
                {!! Form::close() !!}
            </div>
        
            <!-- <div id="advancedfilters" class="row">
                <h3>Advance Filters</h3>
                @foreach($category->attributes as $attribute)
                    @if($attribute->type == Config::get('constants.attribute_types.OPTIONS'))
                        <select class="select advancefilter" id="{{strtolower(str_replace(' ', '_', $attribute->name))}}" id="{{strtolower(str_replace(' ', '_', $attribute->name))}}">
                            <option value="">Disable</option>
                            @foreach($attribute->values as $value)
                                <option value="{{$value->value}}">{{$value->value}}</option>
                            
                            @endforeach
                        </select>
                    @endif
                @endforeach
            </div> -->
        @endif
    </div>

@if(count($listings) > 0)
    <div class="row">
        <div class="col-sm-3 searchFilters-desktop">
            <div class="card card-body card-nohover mb-3">
                <h6 class="mb-3">Meetup Locations</h6>
                {{Form::select('filterlocationdropdown', $locations, null, ['id' => 'filterlocationdropdown','placeholder' => 'All Location'])}}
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
        </div>

        <div class="col-sm-9">
            <div class="row">
                <div class="col mb-3">
                    <div class="card card-nohover card-light">
                        <h5 class="d-inline-block mr-2">Sort by</h5>  
                        <div class="d-inline-block sort-btn-group">
                            <button type="button" class="btn btn-default" id="latest_desc">Latest</button>
                            <button type="button" class="btn btn-default" id="budget_desc">Budget</button>
                        </div> 
                    </div>
                </div>
            </div>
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
        </div>
        
    </div>
    <div class="row">
        {{$listings-> links()}}
    </div>
@endif

</div>


@endsection

