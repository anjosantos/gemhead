@extends( Auth::check() ? 'layouts.main' : 'layouts.login' )

@section('content')

<div class="container ">
    @if(Auth::user()!=null)
        @if(Auth::user()->id != $listing->user_id)
            <div class="row justify-content-center">
                <div class="col-md-9">
                    <div class="card card-nohover card-body card-light mb-3">
                        <p class="m-0">Someone is looking for this item, send them a message to know that you're selling this :)</p>
                    </div>
                </div>
            </div>
        @endif
    @else
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card card-nohover card-body card-light mb-3">
                    <p class="m-0">Someone is looking for this item, send them a message to know that you're selling this :)</p>
                </div>
            </div>
        </div>
    @endif
    <div class="row justify-content-center mb-5">
        <div class="col-md-5 order-md-5">
            <div class="card card-nohover item-show mb-3">
                <div class="card-body">
                    <h5>Looking for: {{$listing->title}}</h5>
                    @if($listing->status == "inactive")
                        <p class="lead inactive">Inactive</p>
                    @elseif($listing->status == "active")
                        <p class="lead active">Active</p>
                    @endif
                    <p class="lead">{{$listing->category->subname}}</p>
                </div>
                <hr class="m-0">
                <div class="card-body">
                    <div class="card-text">
                        <div class="row">
                            
                            <div class="w-100"></div>
                            <div class="col mb-3">
                                <h6>Condition:</h6>
                                <p class="card-text">{{Config::get('constants.conditions.'.($listing->condition))}}</p>
                            </div>
                            <div class="col mb-3">
                                <h6>Budget:</h6>
                                <p class="card-text">₱ {{$listing->budget}}</p>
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
                @if(isset(Auth::user()->email) && Auth::user()->id == $listing->user_id)
                    <div class="text-center bottomBtn">
                        <hr class="m-0">
                            <div class="col">
                                <a href="/listing/{{$listing->id}}/edit" class="btn btn-white no-boxshadow"><i class="material-icons">edit</i> Edit Details</a>
                            </div>
                    </div>
                @endif

            </div>
        </div>

        <div class="col-md-4 order-md-4">
            <div class=" card card-nohover convo-item mb-3">
                <div class="row m-0">
                    <div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
                    </div>
                    <div class="card-body">
                        <h6>Interested Buyer:</h6>
                        <p>{{$listing->user->initials}} ({{$listing->user->finitials}}...{{$listing->user->linitials}}...@gmail.com)</p>
                        <div id="numbercard" style="display:none;">
                            <hr class="hr-dashed">
                            <h6>Contact Number:</h6>
                            <p class="card-text">{{$listing->user->number}}</p>
                        </div>
                    </div>
                    @if(!isset(Auth::user()->email) || (isset(Auth::user()->email) && Auth::user()->id != $listing->user_id))
                        <div class="text-center bottomBtn">
                            <hr class="m-0">
                                @if(isset(Auth::user()->email))
                                    <a href="#" id="shownumberbtn" class="btn btn-white no-boxshadow"><i class="material-icons">call</i> Show Number</a>
                                    <a href="/message/sendmessage/{{$listing->user_id}}/{{$listing->id}}" class="btn btn-primary no-boxshadow">Message</a>
                                @else
                                    <a href="/message/sendmessage/guest/{{$listing->user_id}}/{{$listing->id}}" class="btn btn-primary no-boxshadow">Message</a>
                                @endif
                        </div>
                    @endif
                </div>
            </div>
            
        </div>

        
    </div>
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

@endsection