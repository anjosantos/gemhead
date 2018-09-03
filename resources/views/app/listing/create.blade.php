@extends('layouts.main')

@section('content')
<script>
$(document).ready(function(){

    if($('#category').val() != ""){
        var selected = $('#category').val();
        $.ajax({
            type:'POST',
            url:'/listing/getcategories/'+selected,
            data:'_token = <?php echo csrf_token() ?>',
            success:function(data){
                $("#attributes").html(data.attributes);
                //alert(data.attributes);
            }
        });
    }
    if($('#country').val() != ""){
        var selected = $('#country').val();
        $.ajax({
            type:'GET',
            url:'/listing/'+selected+'/getprovincescities',
            success:function(data){
                $("#city").html(data.provincescities);
            }
        });

    }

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
    var defaultoptionProvince = '<option selected="selected" value="">Pick a Province...</option>';
    var defaultoptionCity = '<option selected="selected" value="">Pick a City...</option>';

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
            data:'_token = <php echo csrf_token() ?>',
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
<h1>Create New Listing</h1>

<br />
<br />
{!! Form::open(['action' => 'ListingsController@store', 'method' => 'POST', 'enctype' => 'multipart/form-data']) !!}
    <div class="form-group">
        {{Form::label('title', 'Title')}}
        {{Form::text('title', '', ['class' => 'form-control', 'placeholder' => 'Enter Title'])}}
    </div>
    <div class="form-group">
        {{Form::label('condition', 'Condition')}}
        {{Form::text('condition', '', ['class' => 'form-control', 'placeholder' => 'Enter Condition'])}}
    </div>
    <div class="form-group">
        {{Form::label('budget', 'Budget')}}
        {{Form::text('budget', '', ['class' => 'form-control', 'placeholder' => 'Enter Budget'])}}
    </div>
    <div class="form-group">
        <label for="category">Category</label>
        <select class="form-control category" id="category" name="category">
            <option selected="selected" value="">Pick a Category...</option>
            @foreach($categories as $category)
                <option value="{{$category->id}}">{{$category->subname}}</option>
            @endforeach
            <optgroup label="Group Testing">
                <option>Testing</option>
            </optgroup>
        </select>
    </div>
    <!--
    <div class="form-group">
        {{Form::label('category', 'Category')}}
        {{Form::select('category', $categories, null, ['class' => 'form-control', 'placeholder' => 'Pick a Category...'])}}
    </div>-->
    <div id="attributes"></div>
    <div class="form-group">
        {{Form::label('country', 'Country')}}
        {{Form::select('country', $countries, $default, ['class' => 'form-control', 'placeholder' => 'Pick a Country...'])}}
    </div>
    <div class="form-group">
        <label for="category">City</label>
        <select class="form-control city" id="city" name="city">
        </select>
    </div>
    <!--
    <div class="form-group">
        {{Form::label('province', 'Province')}}
        {{Form::select('province', [''=>'Pick a Province...'], null, ['class' => 'form-control'])}}
    </div>
    <div class="form-group">
        {{Form::label('city', 'City')}}
        {{Form::select('city', [''=>'Pick a City...'], null, ['class' => 'form-control'])}}
    </div>
    -->
    <div class="form-group">
        {{Form::label('description', 'Description')}}
        {{Form::textarea('description', '', ['class' => 'form-control', 'placeholder' => 'Enter Description'])}}
    </div>
    <div class="form-group">
        {{Form::file('image')}}
    </div>

    <div>
        {{Form::submit('Create Listing', ['class' => 'btn btn-primary'])}}
    </div>
{!! Form::close() !!}

@endsection