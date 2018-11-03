@extends('layouts.main')

@section('content')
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

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="row">
                <div class="col-6">
                    <h2>Edit Listing</h2>
                </div>
                
                <div class="col-6 buttonTitle text-right">
                    @if($listing->status == "inactive")
                        {!! Form::open(['url' => '/listing/activate/'.$listing->id, 'method' => 'GET', 'id' => 'formActivateListing'.$listing->id, 'class'=>'btns']) !!}
                            <button type="button" class="btn btn-outline-md-default" data-toggle="modal" data-target="#modalActivateListing" onclick="document.getElementById('modalActivateListingForm').value = 'formActivateListing{{$listing->id}}'"><i class="material-icons">unarchive</i> <span>Restore</span></button>
                        {!! Form::close() !!}
                    @elseif($listing->status == "active")
                        {!! Form::open(['url' => '/listing/deactivate/'.$listing->id, 'method' => 'GET', 'id' => 'formDeactivateListing'.$listing->id, 'class'=>'btns']) !!}
                            <button type="button" class="btn btn-outline-md-default" data-toggle="modal" data-target="#modalDeactivateListing" onclick="document.getElementById('modalDeactivateListingForm').value = 'formDeactivateListing{{$listing->id}}'"><i class="material-icons">archive</i> <span>Archive</span></button>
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
                            <select class="form-control category" id="category" name="category">
                                <option value="">Pick a Category...</option>
                                @foreach($categories as $category)
                                    <option {{$listing->category_id == $category->id ? 'selected="selected"' : ''}} value="{{$category->id}}">{{$category->subname}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="attributes" class="col-sm-12">{!!$attributeshtml!!}</div>

                        <div class="col-sm-6 mb-3">
                            {{Form::label('condition', 'Condition', ['class'=>'col-form-label'])}}
                            {{Form::select('condition', $conditions, $listing->condition, ['class' => 'form-control'])}}
                        </div>
                        <div class="col-sm-6 mb-3">
                            {{Form::label('budget', 'Budget', ['class'=>'col-form-label'])}}
                            {{Form::text('budget', $listing->budget, ['class' => 'form-control'])}}
                        </div>

                        <div class="col-sm-6 mb-3">
                            {{Form::label('country', 'Country', ['class'=>'col-form-label'])}}
                            {{Form::select('country', $countries, $listing->location->country, ['class' => 'form-control'])}}
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="category" class="col-form-label">City</label>
                            <select class="form-control city" id="city" name="city">
                            {!!$provinceshtml!!}
                            </select>
                        </div>

                        <div class="col-sm-12 mb-3">
                            {{Form::label('description', 'Description', ['class'=>'col-form-label'])}}
                            {{Form::textarea('description', $listing->description, ['class' => 'form-control'])}}
                        </div>
                        
                        <div class="col-sm-6 text-left mb-3">
                            <a class="btn btn-default" href="{{ url()->previous() }}">Cancel</a>
                        </div>
                        <div class="col-sm-6 text-right mb-3">
                            {{Form::hidden('_method','PUT')}}
                            {{Form::submit('Save Changes', ['class' => 'btn btn-primary'])}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    {!! Form::close() !!}



</div>

@endsection
