@if(count($messages) > 0)
    @foreach($messages as $message)
        <div class="card card-nohover mb-3 {{ Auth::user()->id == $message->user->id ? 'float-right' : 'float-left'}}">
            <div class="card-body {{ Auth::user()->id == $message->user->id ? 'bg-recipient' : 'bg-sender' }}">
                <p class="mb-1">{{$message->message}}</p>
                <span class="date">{{$message->created_at}}</span>
            </div>
        </div>
    @endforeach
@endif