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
});
</script>
<h1>Listing</h1>

<br />
<br />
{!! Form::open(['action' => ['ListingsController@update', $listing->id], 'method' => 'POST', 'enctype' => 'multipart/form-data']) !!}
    
    @if($listing->image != 'noimage.jpg')
        <div class="form-group">
            <img style="width:100%" src="/storage/images/{{$listing->image}}">
        </div>
        <div class="form-group">
            <a href="/listing/{{$listing->id}}/edit/removeimage" class="btn btn-primary">Remove Current Image</a>
        </div>
    @endif
    <div class="form-group">
        {{Form::label('title', 'Title')}}
        {{Form::text('title', $listing->title, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('condition', 'Condition')}}
        {{Form::text('condition', $listing->condition, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('budget', 'Budget')}}
        {{Form::text('budget', $listing->budget, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        <label for="category">Category</label>
        <select class="form-control category" id="category" name="category">
            <option value="">Pick a Category...</option>
            @foreach($categories as $category)
                <option {{$listing->category_id == $category->id ? 'selected="selected"' : ''}} value="{{$category->id}}">{{$category->subname}}</option>
            @endforeach
        </select>
    </div>
    <div id="attributes">{!!$attributeshtml!!}</div>
    <div class="form-group">
        {{Form::label('country', 'Country')}}
        {{Form::select('country', $countries, $listing->location->country, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        <label for="category">City</label>
        <select class="form-control city" id="city" name="city">
        {!!$provinceshtml!!}
        </select>
    </div>
    <!--
    <div class="form-group">
        {{Form::label('province', 'Province')}}
        {{Form::select('province', $provinces, $listing->location->province, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('city', 'City')}}
        {{Form::select('city', $cities, $listing->location->city, ['class' => 'form-control'])}}
    </div>-->
    <div class="form-group">
        {{Form::label('description', 'Description')}}
        {{Form::textarea('description', $listing->description, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::file('image')}}
    </div>
    {{Form::hidden('_method','PUT')}}
    <div>
        {{Form::submit('Update Listing', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection
