@extends('layouts.main')

@section('content')

<div class="container ">
    <div class="row justify-content-center">
        <div class="col-md-4">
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
                        <h5><a href="/listing/{{$listing->id}}" target="_blank">{{$listing->title}} <i class="material-icons">open_in_new</i></a></h5>
                        <hr class="hr-dashed">
                        <h6>Interested {{ $ifBuyer ? "Buyer" : "Seller" }} :</h6>
                        <p>{{$receiver->name}} ({{$receiver->email}})</p>
                    </div>
                    <hr class="m-0">
                    <div class="text-center bottomBtn">
                        <a href="{{ route('listing.show', ['listing' => $listing->id]) }}" class="btn btn-white"><i class="material-icons">arrow_back</i> Back</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-nohover">
                <div class="convo-message">
                    <div id="messages">
                        @foreach($messages as $message)
                            <div class="card card-nohover mb-3 {{ Auth::user()->id == $message->user->id ? 'float-right' : 'float-left'}}">
                                <div class="card-body {{ Auth::user()->id == $message->user->id ? 'bg-recipient' : 'bg-sender' }}">
                                    <p class="mb-1">{{$message->message}}</p>
                                    <span class="date">{{$message->created_at}}</span>
                                </div>
                            </div>
                            
                        @endforeach
                    </div>

                    <div class="convo-message-field">
                        {!! Form::open(['action' => 'MessagesController@store', 'method' => 'POST']) !!}
                            {{Form::hidden('rid',$receiver->id)}}
                            {{Form::hidden('lid',$listing->id)}}
                            <div class="form-group">
                                {{Form::label('message', 'Message')}}
                                {{Form::textarea('message', '', ['class' => 'form-control', 'placeholder' => 'Enter Message'])}}
                            </div>
                            <div class="text-right">
                                {{Form::submit('Send', ['class' => 'btn btn-primary'])}}
                            </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('additional-javascript')

<script>
    $(document).ready(function(){

        setInterval(function(){
            callUnseenMessages();
        }, 3000);

        function callUnseenMessages(){
            $.ajax({
                type:'GET',
                url:'/message/getmessages/{{$receiver->id}}/{{$listing->id}}',
                success:function(data){
                    if(data != ""){
                        $('#messages').append(data);
                        setTimeout(function(){ 
                            $('#messages').animate({scrollTop:$('#messages')[0].scrollHeight}, 500, 'swing', function() { });
                        }, 100);
                    }
                }
            });
        
        }
        $('#messages').scrollTop($('#messages')[0].scrollHeight);
        
    });
</script>

@endsection
