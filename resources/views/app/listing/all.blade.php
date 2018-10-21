@extends('layouts.main')

@section('content')
<script>
$(document).ready(function(){
    let searchParams = new URLSearchParams(window.location.search);
    //ADVANCE FILTER LOGIC
    var advancefilters = "";
    $('.ul_advancefilter').each(function(e){
        if(searchParams.has(this.id)){
            let param = searchParams.get(this.id);
            if(param!=""){
                advancefilters = advancefilters +'&'+this.id+'='+param;
            }
            choices = param.split(",");
            for(x = 0; x< choices.length; x++){
                let choice = choices[x].replace(/ /g,"_").toLowerCase();
                $(".chk_"+this.id+"_"+choice).prop('checked', true);
            }
        }
    });
    $('.advancefilter').change(function(e){
        var redirection = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'sort' => request('sort'), 'location' => request('location'), 'condition' => request('condition')]); ?>";
        var newfilters = "";

        $('.ul_advancefilter').each(function(e){
            var chkArray = [];
            /* look for all checkboes that have a class 'chk' attached to it and check if it was checked */
            $("#chk_"+this.id+":checked").each(function() {
                chkArray.push($(this).val());
            });
            /* we join the array separated by the comma */
            var selected;
            selected = chkArray.join(',');
            if(selected != "")
                newfilters = newfilters +'&'+this.id+'='+selected;
        });

        location.href = redirection+newfilters;
        // alert(redirection);
    });

    //SORT LOGIC
    if(searchParams.has('sort')){
        let paramSort = searchParams.get('sort')
        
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
                location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'location' => request('location'), 'condition' => request('condition')]); ?>"+advancefilters;
            }else{
                location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'location' => request('location'), 'condition' => request('condition'), 'sort' => '']); ?>"+$(this).attr('id')+advancefilters;
            }
        @else
            if($(this).attr('id') == "latest_desc"){
                location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location'), 'condition' => request('condition')]); ?>";
            }else{
                location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location'), 'condition' => request('condition'), 'sort' => '']); ?>"+$(this).attr('id');
            }
        @endif
    });
    
    //LOCATION LOGIC
    $('#city').select2({
        placeholder: "Pick a City...",
        allowClear: true,
        multiple:true
    });
    if(searchParams.has('location')){
        $("#locationhidden").val("{{request('location')}}");
        var locationValueSplit = "{{request('location')}}".split(",");
        $('#city').val(locationValueSplit).select2();
    }
    $('#city').change(function(e){
        var selected = $('#city').val();
        if(selected.length > 0){
            @if(empty($category) == 0)
                location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'condition' => request('condition'), 'sort' => request('sort'), 'location' => '']); ?>"+selected;
            @else
                location.href = "<?php echo route('listing.all', ['q' => request('q'), 'condition' => request('condition'), 'sort' => request('sort'), 'location' => '']); ?>"+selected;
            @endif    
        }else{
            @if(empty($category) == 0)
                location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'condition' => request('condition'), 'sort' => request('sort')]); ?>";
            @else
                location.href = "<?php echo route('listing.all', ['q' => request('q'), 'condition' => request('condition'), 'sort' => request('sort')]); ?>";
            @endif    
        }
    });

    //CATEGORY LOGIC
    $('#selectCategory').change(function(e){
        var selected = e.target.value;
        if(selected==""){
            location.href = "/listing/all"
        }else{
            location.href = "/listing/category/"+selected
        }
    });
    
    //CONDITION LOGIC
    if(searchParams.has('condition')){
        if("{{request('condition')}}"==""){
            $("#chk_0").prop('checked', true);
        }else{
            $("#conditionhidden").val("{{request('condition')}}");
            var conditionValueSplit = "{{request('condition')}}".split(",");
            for(x = 0; x < conditionValueSplit.length; x++){
                $("#chk_"+conditionValueSplit[x]).prop('checked', true);
            }
        }
    }else{
        $("#chk_0").prop('checked', true);
    }
    $('.condition_chkbox').change(function(e){
        var chkArray = [];
        if(e.target.value != 0){
            $("#chk_0").prop('checked', false);
        }else{
            $('.condition_chkbox').prop('checked', false);
            $("#chk_0").prop('checked', true);
        }
	
        /* look for all checkboes that have a class 'chk' attached to it and check if it was checked */
        $(".condition_chkbox:checked").each(function() {
            chkArray.push($(this).val());
        });
        
        /* we join the array separated by the comma */
        var selected;
        selected = chkArray.join(',') ; 
        if(selected.length > 0){
            @if(empty($category) == 0)
                location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'location' => request('location'), 'sort' => request('sort'), 'condition' => '']); ?>"+selected;
            @else
                location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location'), 'sort' => request('sort'), 'condition' => '']); ?>"+selected;
            @endif    
        }else{
            @if(empty($category) == 0)
                location.href = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'location' => request('location'), 'sort' => request('sort')]); ?>";
            @else
                location.href = "<?php echo route('listing.all', ['q' => request('q'), 'location' => request('location'), 'sort' => request('sort')]); ?>";
            @endif    
        }

    });


});
</script>



<div class="container ">
    <div class="row">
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
                    @foreach($conditions as $key=>$condition)
                        <li>
                            <label class="checkContainer">{{$condition}}
                                <input type="checkbox" class="condition_chkbox" value="{{$key}}" name="chk_{{strtolower(str_replace(' ', '', $condition))}}" id="chk_{{$key}}">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if(empty($category) == 0)
                <div class="card card-body card-nohover mb-3">
                    @foreach($category->attributes as $attribute)
                        @if($attribute->type == Config::get('constants.attribute_types.OPTIONS'))
                            <h6 class="mb-3">{{$attribute->name}}</h6>
                            <ul class="list-unstyled ul_advancefilter" id="{{strtolower(str_replace(' ', '_', $attribute->name))}}">
                                @foreach($attribute->values as $value)
                                    <li>
                                        <label class="checkContainer">{{$value->value}}
                                            <input type="checkbox" id="chk_{{strtolower(str_replace(' ', '_', $attribute->name))}}" class="advancefilter chk_{{strtolower(str_replace(' ', '_', $attribute->name))}}_{{strtolower(str_replace(' ', '_', $value->value))}}" value="{{strtolower($value->value)}}">
                                            <span class="checkmark"></span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                            <hr>
                        @endif
                    @endforeach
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
                            {{Form::hidden('condition', '',['id' => 'conditionhidden'])}}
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
                                    <p><strong>{{$count}} results</strong>@if(empty(request('q')) == 0) for "{{request('q')}}"@endif</p>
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
            @if(count($listings) > 0)
                <div class="row">
                    @foreach($listings as $listing)
                        <div class="col-md-4">
                            <a href="/listing/{{$listing->id}}" class="item">
                                <div class="card item">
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
            @endif
        </div>
    </div>
</div>


@endsection

