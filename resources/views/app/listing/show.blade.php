@extends( Auth::check() ? 'layouts.main' : 'layouts.login' )

@section('content')

<div class="container ">
    @if(Auth::user()!=null)
        @if(Auth::user()->isadmin == 1)
            <div class="row justify-content-center">
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-sm-6">
                            <h2>ADMIN RIGHTS:</h2>
                        </div>

                        <div class="col-sm-6 buttonTitle">
                            @if($listing->status == "inactive")
                                <button type="button" class="btn btn-outline-md-default" data-toggle="modal" data-target="#modalActivate"><i class="material-icons">unarchive</i> <span>Activate</span></button>
                            @elseif($listing->status == "active")
                                <button type="button" class="btn btn-outline-md-default" data-toggle="modal" data-target="#modalDeactivate"><i class="material-icons">archive</i> <span>Deactivate</span></button>
                            @endif
                                <button type="button" class="btn btn-outline-md-default" data-toggle="modal" data-target="#modalDelete"><i class="material-icons">delete</i> <span>Delete</span></button>
                        </div>
                    </div>
                    <hr>
                </div>
            </div>
            <div class="modal fade" id="modalActivate" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Activate Gem (Admin)</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Do you wish to Activate this Listing?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        {!! Form::open(['url' => route('listing.admin.activate', [ $listing->id ]), 'method' => 'GET', 'id' => 'formActivateListing', 'class'=>'btns']) !!}
                            <button type="submit" class="btn btn-primary no-boxshadow">Activate</button>
                        {!! Form::close() !!}
                    </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalDeactivate" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Deactivate Gem (Admin)</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Do you wish to Deactivate this Listing?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        {!! Form::open(['url' => route('listing.admin.deactivate', [ $listing->id ]), 'method' => 'GET', 'id' => 'formDeactivateListing', 'class'=>'btns']) !!}
                            <button type="submit" class="btn btn-primary no-boxshadow">Deactivate</button>
                        {!! Form::close() !!}
                    </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Delete Gem (Admin)</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Do you wish to Delete this Listing?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        {!! Form::open(['url' => route('listing.admin.delete', [ $listing->id ]), 'method' => 'GET', 'id' => 'formDeleteListing', 'class'=>'btns']) !!}
                            <button type="submit" class="btn btn-primary no-boxshadow">Delete</button>
                        {!! Form::close() !!}
                    </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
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
                            @if($locations)
                                <div class="col mb-3">
                                    <h6>Meetup Location/s:</h6>
                                    <ul class="list-unstyled">
                                    @foreach($locations as $location)
                                        <li>
                                            <p class="mb-1"><i class="fas fa-map-marker-alt"></i> {{ $location->city }}</p>
                                        </li>
                                    @endforeach
                                    </ul>
                                    
                                </div>
                            @endif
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
                    @if(substr($listing->image, 0, strlen('noimage')) === 'noimage')
                        <div class="item-thumbnail" style="background: url(/images/placeholders/{{$listing->image}}) center center; background-size: cover;">
                        </div>
                    @else
                        <div class="item-thumbnail" style="background: url(/storage/images/{{$listing->image}}) center center; background-size: cover;">
                        </div>
                    @endif
                    <div class="card-body">
                        <h6>Interested Buyer:</h6>
                        <p>
                            <a href="{{ route('user.show', [ $listing->user->id ]) }}">
                                <strong>{{$listing->user->initials}}</strong>
                            </a>
                            ({{$listing->user->finitials}}...{{$listing->user->linitials}}...@gmail.com)
                        </p>
                        @if(isset(Auth::user()->email))
                        <div id="numbercard" style="display:none;">
                            <hr class="hr-dashed">
                            <h6>Contact Number:</h6>
                            <p class="card-text">{{$listing->user->number}}</p>
                        </div>
                        @endif
                    </div>
                    @if(!isset(Auth::user()->email) || (isset(Auth::user()->email) && Auth::user()->id != $listing->user_id))
                        <div class="text-center bottomBtn">
                            <hr class="m-0">
                                @if(isset(Auth::user()->email))
                                    <a href="#" id="shownumberbtn" class="btn btn-white no-boxshadow"><i class="material-icons">call</i> Show Number</a>
                                    <a href="/message/sendmessage/{{$listing->user_id}}/{{$listing->id}}" class="btn btn-primary no-boxshadow">Message</a>
                                @else
                                    <button type="button" class="btn btn-white no-boxshadow" data-toggle="modal" data-target="#modalShowContact"><i class="material-icons">call</i> Show Number</button>
                                    <a href="/message/sendmessage/guest/{{$listing->user_id}}/{{$listing->id}}" class="btn btn-primary no-boxshadow">Message</a>
                                @endif
                        </div>
                    @endif
                </div>
            </div>
            
        </div>

        
    </div>
</div>
<div class="modal fade" id="modalShowContact" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalLabel">Login</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <p>Please login to your account to view the contact details or create an account.</p>
        </div>
        <div class="modal-footer">
            {!! Form::open(['url' => route('register'), 'method' => 'GET', 'class'=>'btns']) !!}
                <button type="submit" class="btn btn-outline-primary no-boxshadow">Create Account</button>
            {!! Form::close() !!}
            {!! Form::open(['url' => route('login'), 'method' => 'GET', 'class'=>'btns']) !!}
                <button type="submit" class="btn btn-primary no-boxshadow">Login</button>
            {!! Form::close() !!}
        </div>
        </div>
    </div>
</div>

@endsection

@section('additional-javascript')

<script>
    $(document).ready(function(){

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

        $('#shownumberbtn').click(function(e){
                e.preventDefault();
                $('#numbercard').show();
        });
    });
</script>

@endsection

@section('socialshare')
    <script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-5c4bff16c08dbd4d"></script>
@endsection