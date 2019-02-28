@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>Locations</h2>
            <hr>    

            @if(count($locations) > 0)
                <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Place</th>
                        <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody> 
                    @foreach($locations as $location)
                        <tr>
                            <td>{{$location->id}}</td>
                            <td>
                                <p class="mb-2"><strong>{{$location->city}}</strong></p>
                                <p>{{$location->province}}, {{$location->country}}</p>
                            </td>
                            <td>
                                <button onclick="location.href='{{ route('location.show', [ $location->id ]) }}';" class="btn btn-icon default" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="material-icons">edit</i></button>
                                {!! Form::open(['action' => ['LocationsController@destroy', $location->id], 'method' => 'POST']) !!}
                                    {{Form::hidden('_method','DELETE')}}
                                    <button type="submit" class="btn btn-icon danger""><i class="material-icons" data-toggle="tooltip" data-placement="bottom" title="Delete">delete_forever</i></button>
                                {!! Form::close() !!}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{$locations-> links()}}
            @endif
        </div>
        <div class="col-md-3">
            <div class="card card-nohover mb-5">
                <div class="card-header">
                    <h5 class="mt-2 mb-2">Add Location</h5>
                </div>

                <div class="card-body">
                    {!! Form::open(['action' => 'LocationsController@store', 'method' => 'POST']) !!}
                        <div class="form-group">
                            {{Form::label('country', 'Country', ['class' => 'col-form-label'])}}
                            {{Form::text('country', '', ['class' => 'form-control', 'placeholder' => 'Enter Country'])}}
                        </div>
                        <div class="form-group">
                            {{Form::label('province', 'Province', ['class' => 'col-form-label'])}}
                            {{Form::text('province', '', ['class' => 'form-control', 'placeholder' => 'Enter Province'])}}
                        </div>
                        <div class="form-group">
                            {{Form::label('city', 'City', ['class' => 'col-form-label'])}}
                            {{Form::text('city', '', ['class' => 'form-control', 'placeholder' => 'Enter City'])}}
                        </div>
                        <div class="text-center">
                            {{Form::submit('Create Location', ['class' => 'btn btn-primary'])}}
                        </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
