@extends( Auth::check() ? 'layouts.main' : 'layouts.login' )

@section('content')

<div class="container ">
    <div class="row">
        <div class="col-sm-3 searchFilters-desktop d-none d-md-block">
            <div class="card card-body card-nohover mb-3">
                <h6 class="mb-3">Categories</h6>
                <div class="btn-select">
                    {{Form::select('filtercategoriesdropdwn', $categories, empty($category) == 0 ? $category->id : null, ['id' => 'selectCategory','placeholder' => 'All Categories'])}}
                    <svg viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                </div>
                <hr>
                <h6 class="mb-3">Meetup Locations</h6>
                <div class="btn-select">
                    <select name="cities[]" class="form-control city" id="city" name="city" multiple="multiple">
                        {!! $alllocationsHtml !!}
                    </select>
                    <svg viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                </div>
                <hr>
                <h6 class="mb-3">Condition</h6>
                <ul class="list-unstyled">
                    @foreach($conditions as $key=>$condition)
                        <li>
                            <label class="checkContainer">{{$condition}}
                                <input type="checkbox" {{in_array($key, $conditionvalue_rqt) ? ' checked="checked" ' : '' }} class="condition_chkbox" value="{{$key}}" name="chk_{{strtolower(str_replace(' ', '', $condition))}}" id="chk_{{$key}}">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>
            @if(empty($category) == 0 && $category->attributes->count() <> 0)
                <div class="card card-body card-nohover mb-3">
                    @foreach($category->attributes as $attribute)
                        @if($attribute->type == Config::get('constants.attribute_types.OPTIONS'))
                            <h6 class="mb-3">{{$attribute->name}}</h6>
                            <ul class="list-unstyled ul_advancefilter" id="{{strtolower(str_replace(' ', '_', $attribute->name))}}">
                                @foreach($attribute->values as $index=>$value)
                                    @if($index == Config::get('constants.settings.MAX_ATTRIBUTES_SEARCH_FILTER'))
                                    <div class="collapse" id="collapse{{strtolower(str_replace(' ', '_', $attribute->name))}}">
                                    @endif
                                        <li>
                                            <label class="checkContainer">{{$value->value}}
                                                <input type="checkbox" {{in_array(strtolower($value->value), $attributesvalue_rqt[strtolower(str_replace(' ', '_', $attribute->name))] ?? []) ? ' checked="checked" ' : '' }} id="chk_{{strtolower(str_replace(' ', '_', $attribute->name))}}" class="advancefilter chk_{{strtolower(str_replace(' ', '_', $attribute->name))}}_{{strtolower(str_replace(' ', '_', $value->value))}}" value="{{strtolower($value->value)}}">
                                                <span class="checkmark"></span>
                                            </label>
                                        </li>
                                @endforeach
                            </ul>
                            @if($attribute->values->count() > Config::get('constants.settings.MAX_ATTRIBUTES_SEARCH_FILTER'))
                                <button class="btn btn-outline-sm-primary expandAttributesLink" type="button" data-toggle="collapse" data-target="#collapse{{strtolower(str_replace(' ', '_', $attribute->name))}}" aria-expanded="false" aria-controls="collapseExample">
                                </button>
                            @endif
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
                            {{Form::text('q', '', ['class' => 'form-control', 'placeholder' => 'Search for items'])}}
                            {{Form::hidden('sort', '',['id' => 'sorthidden'])}}
                            {{Form::hidden('category', '',['id' => 'categoryhidden'])}}
                            {{Form::hidden('location', '',['id' => 'locationhidden'])}}
                            {{Form::hidden('condition', '',['id' => 'conditionhidden'])}}
                            {{Form::button('<i class="material-icons">search</i>', ['type' => 'submit', 'class' => 'btn btn-white'])}}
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
                                    <p><strong>{{$response['total']}} results</strong>@if(empty(request('q')) == 0) for "{{request('q')}}"@endif</p>
                                </div>
                            </div>
                            <div class="col sort-btn-group">
                                <div class="card-title sort-btn-group">
                                    <h6>Sort by: </h6>
                                    <button type="button" class="btn btn-default {{$sortvalue_rqt == 'latest_desc' ? ' '.Config::get('constants.activity_status.ACTIVE') : ''}}" id="latest_desc">Latest</button>
                                    <button type="button" class="btn btn-default {{$sortvalue_rqt == 'budget_desc' ? ' '.Config::get('constants.activity_status.ACTIVE') : ''}}" id="budget_desc">Budget</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row d-md-none .d-lg-block">
                <div class="col">
                    <button type="button" id="mobilesortopenbtn" class="btn btn-default">
                        <i class="material-icons">filter_list</i> Sort & Filters
                    </button>
                </div>
            </div>
            
            <div class="row">
                <div class="col mb-3">
                    <hr> 
                </div>
            </div>
            @if(count($response['data']) > 0)
                <div class="row">
                    @foreach($response['data'] as $listing)
                        <div class="col-md-4">
                            <a href="/listing/{{$listing->id}}" class="item">
                                <div class="card item">
                                @if(substr($listing->image, 0, strlen('noimage')) === 'noimage')
                                    <div class="item-thumbnail" style="background: url(/images/placeholders/{{$listing->image}}) center center; background-size: cover;">
                                    </div>
                                @else
                                    <div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
                                    </div>
                                @endif
                                    <div class="card-body">
                                        <h4 class="card-title">{{$listing->title}}</h4>
                                        
                                        <div class="row">
                                            <div class="col item-details">
                                                <h6 class="mb-1">Budget</h6>
                                                <p>₱ {{$listing->budget}}</p>
                                            </div>
                                            <div class="col item-details">
                                                <h6 class="mb-1">Condition</h6>
                                                <p>{{Config::get('constants.conditions.'.($listing->condition))}}</p>
                                            </div>
                                        </div>

                                        <p class="card-text lead">{{$listing->category->subname}}</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="row">
                    <div class="col mt-3">
                        {!! $response['pagination'] !!}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>


@endsection

@section('additional-javascript')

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
        $('#selectCategory').select2({
            allowClear: true,
        });
        $('#selectCategory').change(function(e){
            var selected = e.target.value;
            if(selected==""){
                location.href = "/listing/all"
            }else{
                location.href = "/listing/category/"+selected
            }
        });
        
        //CONDITION LOGIC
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
@endsection
