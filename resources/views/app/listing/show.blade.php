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

<div class="container ">
    <!-- <div class="row justify-content-center">
        <div class="col-sm-9">
            <h2>Your Listings</h2>
        </div>
        <div class="w-100"></div>
        <div class="col-sm-9">
            <hr>
        </div>
    </div> -->

    <div class="row justify-content-center">
        <div class="col-sm-4">
            <div class=" card card-body card-nohover">
                <img style="width:100%" src="/storage/images/{{$listing->image}}">
            </div>
            
        </div>

        <div class="col-sm-5">
            <div class="card card-nohover item-show">
                <div class="card-body">
                    <h3>{{$listing->title}}</h3>
                    <p class="lead">{{$listing->category->name}}</p>
                </div>
                <div>
                    <hr class="m-0">
                    <div class="row">
                        @if(isset(Auth::user()->email) && Auth::user()->id == $listing->user_id)
                            <div class="col">
                                <a href="/listing/{{$listing->id}}/edit" class="btn btn-white no-boxshadow"><i class="material-icons">edit</i> Edit Details</a>
                            </div>
                        @else
                            @if(isset(Auth::user()->email))
                                <div class="col no-paddingright">
                                    <a href="#" id="shownumberbtn" class="btn btn-white no-boxshadow"><i class="material-icons">call</i> Show Number</a>
                                </div>
                                <div class="col no-paddingleft">
                                    <a href="/message/sendmessage/{{$listing->user_id}}/{{$listing->id}}" class="btn btn-primary no-boxshadow">Message</a>
                                </div>
                            @else
                                <div class="col">
                                    <a href="/message/sendmessage/guest/{{$listing->user_id}}/{{$listing->id}}" class="btn btn-primary no-boxshadow">Message</a>
                                </div>
                            @endif
                        @endif
                    </div>
                    <hr class="m-0">
                </div>
                <div class="card-body">
                    <div class="card-text">
                        <div class="row">
                            <div class="col mb-3" id="numbercard"style="display:none;">
                                <h6>Contact Number:</h4>
                                <p class="card-text">{{$listing->user->number}}</p>
                            </div>
                            <div class="w-100"></div>
                            <div class="col mb-3">
                                <h6>Condition:</h6>
                                <p class="card-text">{{$listing->condition}}</p>
                            </div>
                            <div class="col mb-3">
                                <h6>Budget:</h6>
                                <p class="card-text">{{$listing->budget}}</p>
                            </div>
                            <div class="w-100"></div>
                            <div id="attributes">  
                                {!!$attributeshtml!!}
                            </div>
                            <div class="w-100"></div>
                            <div class="col mb-3">
                                <h6>Location:</h6>
                                <p class="card-text">{{$listing->location->city}}, {{$listing->location->province}}, {{$listing->location->country}}</p>
                            </div>
                            <div class="w-100"></div>
                            <div class="col mb-3">
                                <h6>Description</h6>
                                <p class="card-text">{{$listing->description}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
