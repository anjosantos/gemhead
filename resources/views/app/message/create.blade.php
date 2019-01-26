@extends( Auth::check() ? 'layouts.main' : 'layouts.login' )

@section('content')

<div class="container page-settings">
    <div class="row justify-content-center">
        <div class="col-sm-4">
            <div class=" card card-nohover convo-item">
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
                        <p>{{$listing->user->initials}} ({{$listing->user->finitials}}......{{$listing->user->linitials}}@g...l.com)</p>
                        <div id="numbercard" style="display:none;">
                            <hr class="hr-dashed">
                            <h6>Contact Number:</h6>
                            <p class="card-text">{{$listing->user->number}}</p>
                        </div>
                    </div>
                    <hr class="m-0">
                    <div class="text-center bottomBtn">
                        <a href="{{ URL::previous() }}" class="btn btn-white"><i class="material-icons">arrow_back</i> Back</a>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="col-md-5">
            <div class="card mb-5">
                <div class="card-body">
                    <h3 class="mb-0">Send Message</h3>
                </div>
                <div><hr class="m-0"></div>
                <div class="card-body">
                    {!! Form::open(['action' => 'MessagesController@store', 'method' => 'POST']) !!}
                        {{Form::hidden('rid',$rid)}}
                        {{Form::hidden('lid',$lid)}}
                        <div class="form-group row justify-content-center">
                            @if($isguest)
                                <div class="col-md-12 mb-3">
                                   {{Form::label('contactinfo', 'Email or Contact Number', ['class'=>'col-form-label'])}}
                                    {{Form::text('contactinfo', '', ['class' => 'form-control', 'placeholder' => 'Enter Contact Info'])}}
                                </div>
                            @endif
                            <div class="col-md-12 mb-3">
                                {{Form::label('message', 'Message', ['class'=>'col-form-label'])}}
                                {{Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Hi, I have this item. Are you interested in buying? Thanks!', 'required' => true])}}
                            </div>

                            <div class="col-md-8 text-center mt-4">
                                {{Form::submit('Send', ['class' => 'btn btn-primary mb-3'])}}
                            </div>
                        </div>
                        
                    {!! Form::close() !!}
                </div>
            
            </div>
        </div>
    </div>
</div>



@endsection
