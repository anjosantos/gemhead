@if(count($messagesFromGuests) > 0)
    @foreach($messagesFromGuests as $message)

        <div class="card convos mb-3">
            <div class="row m-0">
                <div class="item-thumbnail" style="background: url(/storage/images/{{$message->listing->image}}) center center; background-size: cover;">
                </div>
                <div class="col-9 card-body">
                    <h6>{{$message->listing->title}}</h6>
                    <h5>{{$message->contact}}</h5> 
                    <p>{{$message->message}}</p>
                    <div class="date">
                        <span>{{$message->created_at}}</span>
                    </div>
                </div>
            </div>
        </div>
        
    @endforeach
@endif