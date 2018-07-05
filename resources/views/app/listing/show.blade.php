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

            $("#province").html(defaultoptionProvince);
            $("#city").html(defaultoptionCity);

            $.ajax({
                type:'POST',
                url:'/listing/'+selected+'/getprovinces',
                data:'_token = <?php echo csrf_token() ?>',
                success:function(data){
                    $("#province").html(data.provinces);
                }
            });
    });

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
    $('#shownumberbtn').click(function(e){
            e.preventDefault();
            $('#numbercard').show();
    });
});
</script>
<h1>Listing</h1>

@if(isset(Auth::user()->email) && Auth::user()->id == $listing->user_id)
    <a href="/listing/{{$listing->id}}/edit" class="btn btn-primary">Update</a>
    {!! Form::open(['action' => ['ListingsController@destroy', $listing->id], 'method' => 'POST']) !!}
        {{Form::hidden('_method','DELETE')}}
        {{Form::submit('Delete', ['class' => 'btn btn-danger'])}}
    {!! Form::close() !!}
@else
    @if(isset(Auth::user()->email))
        <a href="/message/sendmessage/{{$listing->user_id}}/{{$listing->id}}" class="btn btn-primary">Message</a>
        <a href="#" id="shownumberbtn" class="btn btn-primary">Show Number</a>
        <div id="numbercard" class="card" style="display:none;">
            <div class="card-body">
                <h4 class="card-title">User Contact Number:</h4>
                <p class="card-text lead">{{$listing->user->number}}</p>
            </div>
        </div>
    @else
        <a href="/message/sendmessage/guest/{{$listing->user_id}}/{{$listing->id}}" class="btn btn-primary">Message</a>
    @endif
@endif
<br />
<br />
{!! Form::open(['action' => ['ListingsController@update', $listing->id], 'method' => 'POST']) !!}
    <div class="form-group">
        <img style="width:100%" src="/storage/images/{{$listing->image}}">
    </div>
    <div class="form-group">
        {{Form::label('title', 'Title')}}
        {{Form::text('title', $listing->title, ['class' => 'form-control', 'disabled' => 'disabled'])}}
    </div>
    <div class="form-group">
        {{Form::label('condition', 'Condition')}}
        {{Form::text('condition', $listing->condition, ['class' => 'form-control', 'disabled' => 'disabled'])}}
    </div>
    <div class="form-group">
        {{Form::label('budget', 'Budget')}}
        {{Form::text('budget', $listing->budget, ['class' => 'form-control', 'disabled' => 'disabled'])}}
    </div>
    <div class="form-group">
        {{Form::label('category', 'Category')}}
        {{Form::select('category', $categories, $listing->category->id, ['class' => 'form-control', 'disabled' => 'disabled'])}}
    </div>
    <div id="attributes">{!!$attributeshtml!!}</div>
    <div class="form-group">
        {{Form::label('country', 'Country')}}
        {{Form::select('country', $countries, $listing->location->country, ['class' => 'form-control', 'disabled' => 'disabled'])}}
    </div>
    <div class="form-group">
        {{Form::label('province', 'Province')}}
        {{Form::select('province', $provinces, $listing->location->province, ['class' => 'form-control', 'disabled' => 'disabled'])}}
    </div>
    <div class="form-group">
        {{Form::label('city', 'City')}}
        {{Form::select('city', $cities, $listing->location->city, ['class' => 'form-control', 'disabled' => 'disabled'])}}
    </div>
    <div class="form-group">
        {{Form::label('description', 'Description')}}
        {{Form::textarea('description', $listing->description, ['class' => 'form-control', 'disabled' => 'disabled'])}}
    </div>
    {{Form::hidden('_method','PUT')}}
{!! Form::close() !!}

@endsection
