@foreach($provinces as $province)
    <optgroup label="{{$province}}">
    @foreach($locations as $location)
        @if($province == $location->province)
            <option value="{{$location->id}}">{{$location->city}}</option>
        @endif
    @endforeach
    </optgroup>
@endforeach