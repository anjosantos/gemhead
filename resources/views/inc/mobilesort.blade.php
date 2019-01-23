@if(empty($mobilesort) == 0)
    <div id="mobilesortsidenav" class="mobilesortsidenav">
        <div class="card-body">
            <div class="card-title mb-5">
                <a href="javascript:void(0)" id="mobilesortclosebtn" class="closebtn">&times;</a>
                <h4>Sort & Filters</h4>
            </div>
            <div class="card-text">
                <h6 class="mb-3">Categories</h6>
                <div class="btn-select">
                    {{Form::select('filtercategoriesdropdwn', $categories, empty($category) == 0 ? $category->id : null, ['id' => 'selectCategoryMobile','placeholder' => 'All Categories'])}}
                    <svg viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                </div>
                <hr>
                <div class="sort-btn-group">
                    <h6>Sort by: </h6>
                    <button type="button" class="btn btn-default {{$sortvalue_rqt == 'latest_desc' ? ' '.Config::get('constants.activity_status.ACTIVE') : ''}}" id="latest_desc">Latest</button>
                    <button type="button" class="btn btn-default {{$sortvalue_rqt == 'budget_desc' ? ' '.Config::get('constants.activity_status.ACTIVE') : ''}}" id="budget_desc">Budget</button>
                </div>
                <hr>
                <h6 class="mb-3">Meetup Locations</h6>
                <div class="btn-select">
                    <select name="cities[]" class="form-control city" id="citymobile" name="city" multiple="multiple">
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
                                <input type="checkbox" {{in_array($key, $conditionvalue_rqt) ? ' checked="checked" ' : '' }} class="condition_chkbox_mobile" value="{{$key}}" name="chk_{{strtolower(str_replace(' ', '', $condition))}}" id="mobile_chk_{{$key}}">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                    @endforeach
                </ul>

                @if(empty($category) == 0)
                    @foreach($category->attributes as $attribute)
                        @if($attribute->type == Config::get('constants.attribute_types.OPTIONS'))
                            <hr>
                            <h6 class="mb-3">{{$attribute->name}}</h6>
                            <ul class="list-unstyled ul_advancefilter_mobile" id="{{strtolower(str_replace(' ', '_', $attribute->name))}}">
                                @foreach($attribute->values as $index=>$value)
                                    @if($index == Config::get('constants.settings.MAX_ATTRIBUTES_SEARCH_FILTER'))
                                    <div class="collapse" id="collapseMobile{{strtolower(str_replace(' ', '_', $attribute->name))}}">
                                    @endif
                                    <li>
                                        <label class="checkContainer">{{$value->value}}
                                            <input type="checkbox" {{in_array(strtolower($value->value), $attributesvalue_rqt[strtolower(str_replace(' ', '_', $attribute->name))] ?? []) ? ' checked="checked" ' : '' }} id="mobile_chk_{{strtolower(str_replace(' ', '_', $attribute->name))}}" class="advancefilter_mobile chk_{{strtolower(str_replace(' ', '_', $attribute->name))}}_{{strtolower(str_replace(' ', '_', $value->value))}}" value="{{strtolower($value->value)}}">
                                            <span class="checkmark"></span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                            @if($attribute->values->count() > Config::get('constants.settings.MAX_ATTRIBUTES_SEARCH_FILTER'))
                                <button class="btn btn-link expandAttributesLink" type="button" data-toggle="collapse" data-target="#collapseMobile{{strtolower(str_replace(' ', '_', $attribute->name))}}" aria-expanded="false" aria-controls="collapseExample">
                                </button>
                            @endif
                            <hr>
                        @endif
                    @endforeach
                @endif
            </div>
            
        </div>
    </div>
    <div id="bgoverlay"></div>

@endif

@section('javascript-mobilesort')

<script>
    $(document).ready(function(){
        let searchParams = new URLSearchParams(window.location.search);

        $("#mobilesortopenbtn").click(function(){
            $("#mobilesortsidenav").css("width", "280px");
            $("#bgoverlay").fadeIn();
        });
        $("#mobilesortclosebtn").click(function(){
            $("#mobilesortsidenav").css("width", "0px");
            $("#bgoverlay").fadeOut();
        });
        $("#bgoverlay").click(function(){
            $("#mobilesortsidenav").css("width", "0px");
            $("#main").css("margin-right", "0px");
            $("#bgoverlay").fadeOut();
        });

        //CATEGORY LOGIC
        $('#selectCategoryMobile').select2({
            allowClear: true,
        });
        $('#selectCategoryMobile').change(function(e){
            var selected = e.target.value;
            if(selected==""){
                location.href = "/listing/all"
            }else{
                location.href = "/listing/category/"+selected
            }
        });

        //LOCATION LOGIC
        $('#citymobile').select2({
            placeholder: "Pick a City...",
            allowClear: true,
            multiple:true
        });
        if(searchParams.has('location')){
            $("#locationhidden").val("{{request('location')}}");
            var locationValueSplit = "{{request('location')}}".split(",");
            $('#citymobile').val(locationValueSplit).select2();
        }
        $('#citymobile').change(function(e){
            var selected = $('#citymobile').val();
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
        

        //CONDITION LOGIC
        $('.condition_chkbox_mobile').change(function(e){
            var chkArray_mobile = [];
            if(e.target.value != 0){
                $("#mobile_chk_0").prop('checked', false);
            }else{
                $('.condition_chkbox_mobile').prop('checked', false);
                $("#mobile_chk_0").prop('checked', true);
            }
        
            /* look for all checkboes that have a class 'chk' attached to it and check if it was checked */
            $(".condition_chkbox_mobile:checked").each(function() {
                chkArray_mobile.push($(this).val());
            });
            
            /* we join the array separated by the comma */
            var selected;
            selected = chkArray_mobile.join(',') ; 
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

        //ADVANCE FILTER LOGIC
        $('.advancefilter_mobile').change(function(e){
            var redirection = "<?php echo route('listing.category', ['cid' => request('cid'), 'q' => request('q'), 'sort' => request('sort'), 'location' => request('location'), 'condition' => request('condition')]); ?>";
            var newfilters = "";

            $('.ul_advancefilter_mobile').each(function(e){
                var chkArray = [];
                /* look for all checkboes that have a class 'chk' attached to it and check if it was checked */
                $("#mobile_chk_"+this.id+":checked").each(function() {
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
    });
</script>

@endsection