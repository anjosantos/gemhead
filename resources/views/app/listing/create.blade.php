@extends('layouts.main')

@section('content')
<link href="/css/material-bootstrap-wizard.css" rel="stylesheet" />
<script>
$(document).ready(function(){

    if($('#category').val() != ""){
        var selected = $('#category').val();
        $.ajax({
            type:'POST',
            url:'/listing/getcategories/'+selected,
            data:'_token = <?php echo csrf_token() ?>',
            success:function(data){
                $("#attributes").html(data.attributes);
                //alert(data.attributes);
            }
        });
    }
    if($('#country').val() != ""){
        var selected = $('#country').val();
        $.ajax({
            type:'GET',
            url:'/listing/'+selected+'/getprovincescities',
            success:function(data){
                $("#city").html(data.provincescities);
            }
        });

    }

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
    var defaultoptionProvince = '<option selected="selected" value="">Pick a Province...</option>';
    var defaultoptionCity = '<option selected="selected" value="">Pick a City...</option>';

    $('#country').change(function(e){
        console.log(e);
        var selected = e.target.value;

        //$("#province").html(defaultoptionProvince);
        $("#city").html(defaultoptionCity);

        $.ajax({
            //type:'POST',
            //url:'/listing/'+selected+'/getprovinces',
            type:'GET',
            url:'/listing/'+selected+'/getprovincescities',
            success:function(data){
                //$("#province").html(data.provinces);
                $("#city").html(data.provincescities);
            }
        });
    });
    /**
    $('#province').change(function(e){
        console.log(e);
        var selected = e.target.value;

        $("#city").html(defaultoptionCity);
        $.ajax({
            type:'POST',
            url:'/listing/'+$("#country").val()+'/'+selected+'/getcities',
            data:'_token = <php echo csrf_token() ?>',
            success:function(data){
                $("#city").html(data.cities);
            }
        });
    });
     */
    $('.category').select2({
        placeholder: "Pick a Category...",
        allowClear: true
    });
    $('.city').select2({
        placeholder: "Pick a City...",
        allowClear: true
    });

    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).siblings('.custom-file-label').addClass("selected").html(fileName);
    });
    $('select.category').on('change', function() {
        if(this.value != ""){
            $('select.category').parent('.has-error').parent().find('span.select2-selection').removeClass('has-error-input');
        }else{
            $('select.category').parent().parent().find('span.select2-selection').addClass('has-error-input');
        }
    });

    
});
</script>

<div class="container page-settings">
    <div class="row justify-content-center">
        <div class="col-sm-6">
            <h2>Create New Listing</h2>
        </div>
        <div class="w-100"></div>
        <div class="col-sm-6">
            <hr>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <!--      Wizard container        -->
            <div class="wizard-container">
		                <div class="card wizard-card" data-color="orange" id="wizardProfile">
                            {!! Form::open(['action' => 'ListingsController@store', 'method' => 'POST', 'enctype' => 'multipart/form-data']) !!}
		                <!--        You can switch " data-color="purple" "  with one of the next bright colors: "green", "orange", "red", "blue"       -->

								<div class="wizard-navigation">
									<ul>
			                            <li><a href="#basic" data-toggle="tab">Basic</a></li>
			                            <li><a href="#details" data-toggle="tab">Details</a></li>
			                        </ul>
								</div>
		                        <div class="tab-content">
		                            <div class="tab-pane" id="basic">
		                                <div class="row">
                                            <div class="col-sm-12 mb-3">
                                                {{Form::label('title', 'Title', ['class'=>'col-form-label'])}}
                                                {{Form::text('title', '', ['class' => 'form-control', 'placeholder' => 'Looking for...'])}}
                                            </div>
                                            <div class="col-sm-12 mb-3 category-parent">
                                                <label for="category" class="col-form-label">Category</label>
                                                <select class="form-control category" id="category" name="category">
                                                    <option selected="selected" value="">Pick a Category...</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{$category->id}}">{{$category->subname}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div id="attributes" class="col-sm-12"></div>
                                        </div>
		                            </div>
		                            <div class="tab-pane" id="details">
		                                <div class="row">
                                            <div class="col-sm-6 mb-3">
                                                {{Form::label('condition', 'Condition', ['class'=>'col-form-label'])}}
                                                {{Form::select('condition', $conditions, "0", ['class' => 'form-control'])}}
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                {{Form::label('budget', 'Budget', ['class'=>'col-form-label'])}}
                                                {{Form::text('budget', '', ['class' => 'form-control', 'placeholder' => 'No Budget'])}}
                                            </div>

                                            <!-- <div class="col-sm-6 mb-3">
                                                {{Form::label('country', 'Country', ['class'=>'col-form-label'])}}
                                                {{Form::select('country', $countries, $default, ['class' => 'form-control', 'placeholder' => 'Pick a Country...'])}}
                                            </div> -->
                                            {{Form::hidden('country', $default)}}
                                            <div class="col-sm-12 mb-3">
                                                <label for="category" class="col-form-label">City (Preferred Meetup)</label>
                                                <select class="form-control city" id="city" name="city">
                                                </select>
                                            </div>

                                            <div class="col-sm-12 mb-3">
                                                {{Form::label('description', 'Description', ['class'=>'col-form-label'])}}
                                                {{Form::textarea('description', '', ['class' => 'form-control', 'placeholder' => 'Tell us more about what you\'re looking for...'])}}
                                            </div>

                                            <div class="col-sm-12">
                                                <label class="col-form-label">Image</label>
                                            </div>
                                            <div class="col-sm-12 mb-3 custom-file">
                                                <div class="position-relative" id="imageForm">
                                                    <input type="file" name="image" class="custom-file-input form-control" id="customFile">
                                                    <label class="custom-file-label form-control" for="customFile">Choose file</label>
                                                </div>
                                            </div>

		                                </div>
		                            </div>
		                        <div class="wizard-footer">
		                            <div class="pull-right float-none float-sm-right text-center mb-2 mb-sm-0 float-md-none mb-md-2 mb-lg-0 float-lg-right">
		                                <input type='button' class='btn btn-next btn-fill btn-primary btn-wd w-100' name='next' value='Next' />
		                                {{Form::submit('Create Listing', ['class' => 'btn btn-primary btn-finish btn-wd w-100'])}}
		                            </div>

		                            <div class="pull-left float-none float-sm-left float-md-none float-lg-left">
		                                <input type='button' class='btn btn-previous btn-fill btn-default btn-wd w-100' name='previous' value='Previous' />
		                            </div>
		                            <div class="clearfix"></div>
		                        </div>
                            {!! Form::close() !!}
		                </div>
		            </div> <!-- wizard container -->

        </div>
    </div>

</div>




@endsection