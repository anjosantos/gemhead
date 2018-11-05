<div id="card_{{$convo->listener->id}}_{{$convo->listing_id}}" class="card convos mb-3">
    <a href="/message/conversation/{{$convo->listener->id}}/{{ $convo->listing_id }}">
        <div class="row m-0">
            <div class="item-thumbnail" style="background: url(/storage/images/{{$convo->listing->image}}) center center; background-size: cover;">
            </div>
            <div class="col-9 card-body">
                <h6>{{$convo->listing->title}}</h6>
                <h5>{{$convo->listener->name}}
                    @if($convo->count>0)
                        <span id="badge_{{$convo->listener->id}}_{{$convo->listing_id}}" class="badge badge-danger">
                            {{$convo->count}}
                        </span>
                    @endif
                </h5>
                <!-- <p>{{$convo->listener->name}}</p> -->
                <div class="date">
                    <p>{{$convo->listener->updated_at}}</p>
                </div>
                
            </div>
        </div>
    </a>

</div>