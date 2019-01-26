@extends('layouts.main')

@section('content')

<div class="container page-settings">
    <div class="row justify-content-center">
        <div class="col-sm-6">
            <h2>Create New Gem</h2>
        </div>
        <div class="w-100"></div>
        <div class="col-sm-6">
            <hr>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    {!! Form::open(['action' => 'ListingsController@store', 'method' => 'POST', 'enctype' => 'multipart/form-data', 'id' => 'createListingForm']) !!}
                        <div class="form-group row justify-content-center">
                            <div class="col-sm-12 mb-3">
                                {{Form::label('title', 'Title', ['class'=>'col-form-label'])}}
                                {{Form::text('title', '', ['class' => 'form-control', 'placeholder' => 'Looking for...', 'required'])}}
                            </div>
                            <div class="col-sm-12 mb-3 category-parent">
                                <label for="category" class="col-form-label">Category</label>
                                <div class="btn-select">
                                    <select class="form-control category" id="category" name="category" required>
                                        <option selected="selected" value="">Pick a Category...</option>
                                        @foreach($categories as $category)
                                            <option value="{{$category->id}}">{{$category->subname}}</option>
                                        @endforeach
                                    </select>
                                    <svg viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                                </div>
                            </div>

                            <div class="col-md-8 text-center mt-4">
                                {{Form::submit('Create Gem', ['class' => 'btn btn-primary btn-finish btn-wd w-100'])}}
                            </div>
                        </div>
                        
                    {!! Form::close() !!}
                </div>
                
            </div>
        </div>
    </div>
</div>

@endsection

@section('additional-javascript')

<script>
    $(document).ready(function(){

        $('.category').select2({
            placeholder: "Pick a Category...",
            allowClear: true
        });

    });
</script>

@endsection