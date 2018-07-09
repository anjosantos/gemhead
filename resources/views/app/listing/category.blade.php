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
<h1>Category: {{$category->name}}</h1>
<div class="container">
    @if(count($listings) > 0)
        {!! Form::open(['action' => ['ListingsController@getAllCategory', $cid], 'method' => 'GET']) !!}
            <div id="searchparams" class="input-group">
                {{Form::label('q', 'Search')}}
                {{Form::text('q', '', ['class' => 'form-control', 'placeholder' => 'Looking for what to Sell'])}}
                {{Form::hidden('sort', '',['id' => 'sorthidden'])}}
                {{Form::hidden('location', '',['id' => 'locationhidden'])}}
                {{Form::submit('Search', ['class' => 'btn btn-primary'])}}
            </div>
        {!! Form::close() !!}

        <div class="row">
            <select class="select" id="sortdropdown">
                <option value="">Select Sort..</option>
                <option value="budget_asc">Budget ASC</option>
                <option value="budget_desc">Budget DESC</option>
                <option value="condition_asc">Condition ASC</option>
                <option value="condition_desc">Condition DESC</option>
            </select>
            
            {{Form::select('filterlocationdropdown', $locations, null, ['id' => 'filterlocationdropdown','placeholder' => 'All Location'])}}
        </div>
        <div id="advancedfilters" class="row">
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
        </div>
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
        <div class="row">
            {{$listings-> links()}}
        </div>
    @endif
    
</div>
<br />
<br />


@endsection

@section('sidebar')
    @parent
    <p>This is appended to sidebar</p>
@endsection