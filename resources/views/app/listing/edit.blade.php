@extends('layouts.main')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="row">
                <div class="col-sm-6">
                    <h2>Edit Listing</h2>
                </div>
                
                <div class="col-sm-6 buttonTitle">
                    @if($listing->status == "inactive")
                        {!! Form::open(['url' => '/listing/activate/'.$listing->id, 'method' => 'GET', 'id' => 'formActivateListing'.$listing->id, 'class'=>'btns']) !!}
                            <button type="button" class="btn btn-outline-md-default" data-toggle="modal" data-target="#modalActivateListing" onclick="document.getElementById('modalActivateListingForm').value = 'formActivateListing{{$listing->id}}'"><i class="material-icons">unarchive</i> <span>Activate</span></button>
                        {!! Form::close() !!}
                    @elseif($listing->status == "active")
                        {!! Form::open(['url' => '/listing/deactivate/'.$listing->id, 'method' => 'GET', 'id' => 'formDeactivateListing'.$listing->id, 'class'=>'btns']) !!}
                            <button type="button" class="btn btn-outline-md-default" data-toggle="modal" data-target="#modalDeactivateListing" onclick="document.getElementById('modalDeactivateListingForm').value = 'formDeactivateListing{{$listing->id}}'"><i class="material-icons">archive</i> <span>Deactivate</span></button>
                        {!! Form::close() !!}
                    @endif
                    {!! Form::open(['url' => '/listing/delete/'.$listing->id, 'method' => 'GET', 'id' => 'formDeleteListing'.$listing->id, 'class'=>'btns']) !!}
                        <button type="button" class="btn btn-outline-md-default" data-toggle="modal" data-target="#modalDeleteListing" onclick="document.getElementById('modalDeleteListingForm').value = 'formDeleteListing{{$listing->id}}'"><i class="material-icons">delete</i> <span>Delete</span></button>
                    {!! Form::close() !!}
                </div>
            </div>
            <hr>
        </div>
    </div>
    {!! Form::open(['action' => ['ListingsController@update', $listing->id], 'method' => 'POST', 'enctype' => 'multipart/form-data']) !!}
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card card-nohover convo-item mb-3">
                    <div class="row m-0">
                            <div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
                            </div>
                            @if($listing->image != 'noimage.jpg')
                                <div class="text-center bottomBtn">
                                    <hr class="m-0">
                                    <a href="/listing/{{$listing->id}}/edit/removeimage" class="btn btn-white"><i class="material-icons">close</i> Remove  Image</a>
                                    <hr class="m-0">
                                </div>
                            @endif
                            <div class="card-body">
                                <div class="custom-file">
                                        <input type="file" name="image" class="custom-file-input form-control" id="customFile">
                                        <label class="custom-file-label form-control" for="customFile">Choose file</label>
                                </div>
                            </div>
                    </div>
                </div>
                
            </div>

            <div class="col-md-5">
                <div class="card card-nohover card-body">
                    <div class="form-group row justify-content-center">
                        
                        <div class="col-sm-12 mb-3">
                            {{Form::label('title', 'Title', ['class'=>'col-form-label'])}}
                            {{Form::text('title', $listing->title, ['class' => 'form-control'])}}
                        </div>
                        <div class="col-sm-12 mb-3">
                            <label for="category" class="col-form-label">Category</label>
                            <div class="btn-select">
                                <select class="form-control category" id="category" name="category">
                                    <option value="">Pick a Category...</option>
                                    @foreach($categories as $category)
                                        <option {{$listing->category_id == $category->id ? 'selected="selected"' : ''}} value="{{$category->id}}">{{$category->subname}}</option>
                                    @endforeach
                                </select>
                                <svg class="shopee-svg-icon icon-arrow-down-small" viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                            </div>
                            

                        </div>

                        <div id="attributes" class="col-sm-12">{!!$attributeshtml!!}</div>

                        <div class="col-sm-6 mb-3">
                            {{Form::label('condition', 'Condition', ['class'=>'col-form-label'])}}
                            <div class="btn-select">
                                {{Form::select('condition', $conditions, $listing->condition, ['class' => 'form-control'])}}
                                <svg class="shopee-svg-icon icon-arrow-down-small" viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                            </div>

                        </div>
                        <div class="col-sm-6 mb-3">
                            {{Form::label('budget', 'Budget', ['class'=>'col-form-label'])}}
                            {{Form::text('budget', $listing->budget, ['class' => 'form-control'])}}
                        </div>

                        <div class="col-sm-6 mb-3">
                            {{Form::label('country', 'Country', ['class'=>'col-form-label'])}}
                            <div class="btn-select">
                                {{Form::select('country', $countries, $listing->location->country, ['class' => 'form-control'])}}
                                <svg class="shopee-svg-icon icon-arrow-down-small" viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                            </div>

                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="category" class="col-form-label">City</label>
                            <div class="btn-select">
                                <select class="form-control city" id="city" name="city">
                                {!!$provinceshtml!!}
                                </select>
                                <svg class="shopee-svg-icon icon-arrow-down-small" viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                            </div>

                        </div>

                        <div class="col-sm-12 mb-3">
                            {{Form::label('description', 'Description', ['class'=>'col-form-label'])}}
                            {{Form::textarea('description', $listing->description, ['class' => 'form-control'])}}
                        </div>
                        
                        <div class="col-sm-12 btns-bottom">
                            <div class="row">
                                <div class="col-sm-6 order-md-first order-12 mb-3">
                                    <a class="btn btn-default" href="{{ url()->previous() }}">Cancel</a>
                                </div>
                                <div class="col-sm-6 order-md-last order-1 d-flex justify-content-md-end mb-3">
                                    {{Form::hidden('_method','PUT')}}
                                    {{Form::submit('Save Changes', ['class' => 'btn btn-primary'])}}
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    {!! Form::close() !!}



</div>

@endsection

@section('additional-javascript')

<script>
    $(document).ready(function(){

        var defaultoptionProvince = '<option selected="selected" value="">Pick a Province...</option>';
        var defaultoptionCity = '<option selected="selected" value="">Pick a City...</option>';

        $('#category').change(function(e){
            console.log(e);
            var selected = e.target.value;
            $("#attributes").html("");

            $.ajax({
                type:'POST',
                url:'/listing/getcategories/'+selected,
                data:'_token = <?php echo csrf_token() ?>',
                success:function(data){
                    $("#attributes").html(data.attributes);
                    //alert(data.attributes);
                }
            });
        });

        $('#country').change(function(e){
            console.log(e);
            var selected = e.target.value;

            //$("#province").html(defaultoptionProvince);
            $("#city").html(defaultoptionCity);

            $.ajax({
                //type:'POST',
                //url:'/listing/'+selected+'/getprovinces',
                type:'GET',
                url:'/listing/'+selected+'/getprovincescities',
                success:function(data){
                    //$("#province").html(data.provinces);
                    $("#city").html(data.provincescities);
                }
            });
        });

    /**
        $('#province').change(function(e){
                console.log(e);
                var selected = e.target.value;
                
                $("#city").html(defaultoptionCity);

                $.ajax({
                    type:'POST',
                    url:'/listing/'+$("#country").val()+'/'+selected+'/getcities',
                    data:'_token = <?php echo csrf_token() ?>',
                    success:function(data){
                        $("#city").html(data.cities);
                    }
                });
        });
    */
        $('.category').select2({
            placeholder: "Pick a Category...",
            allowClear: true
        });
        $('.city').select2({
            placeholder: "Pick a City...",
            allowClear: true
        });

        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).siblings('.custom-file-label').addClass("selected").html(fileName);
        });
    });
</script>
@endsection