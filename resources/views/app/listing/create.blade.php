@extends('layouts.main')

@section('additional-css')
<link href="/css/material-bootstrap-wizard.css" rel="stylesheet" />
@endsection

@section('content')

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
                    {!! Form::open(['action' => 'ListingsController@store', 'method' => 'POST', 'enctype' => 'multipart/form-data', 'id' => 'createListingForm']) !!}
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
                                        <div class="btn-select">
                                            <select class="form-control category" id="category" name="category">
                                                <option selected="selected" value="">Pick a Category...</option>
                                                @foreach($categories as $category)
                                                    <option value="{{$category->id}}">{{$category->subname}}</option>
                                                @endforeach
                                            </select>
                                            <svg class="shopee-svg-icon icon-arrow-down-small" viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                                        </div>
                                    </div>
                                    <div id="attributes" class="col-sm-12"></div>
                                </div>
                            </div>
                            <div class="tab-pane" id="details">
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        {{Form::label('condition', 'Condition', ['class'=>'col-form-label'])}}
                                        <div class="btn-select">
                                            {{Form::select('condition', $conditions, "0", ['class' => 'form-control'])}}
                                            <svg class="shopee-svg-icon icon-arrow-down-small" viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                                        </div>
                                        
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        {{Form::label('budget', 'Budget', ['class'=>'col-form-label'])}}
                                        {{Form::text('budget', '', ['class' => 'form-control', 'placeholder' => 'No Budget'])}}
                                    </div>

                                    {{Form::hidden('country', $default, ['id'=>'country'])}}
                                    <div class="col-sm-12 mb-3">
                                        <label for="category" class="col-form-label">City (Preferred Meetup)</label>
                                        <div class="btn-select">
                                            <select class="form-control city" id="city" name="city">
                                                <option selected="selected" value="">Pick a Province...</option>
                                            </select><svg class="shopee-svg-icon icon-arrow-down-small" viewBox="0 0 10 6"><path d="M9.7503478 1.37413402L5.3649665 5.78112957c-.1947815.19574157-.511363.19651982-.7071046.00173827a.50153763.50153763 0 0 1-.0008702-.00086807L.2050664 1.33007451l.0007126-.00071253C.077901 1.18820749 0 1.0009341 0 .79546595 0 .35614224.3561422 0 .7954659 0c.2054682 0 .3927416.07790103.5338961.20577896l.0006632-.00066318.0226101.02261012a.80128317.80128317 0 0 1 .0105706.0105706l3.3619016 3.36190165c.1562097.15620972.4094757.15620972.5656855 0a.42598723.42598723 0 0 0 .0006944-.00069616L8.6678481.20650022l.0009529.0009482C8.8101657.07857935 8.9981733 0 9.2045341 0 9.6438578 0 10 .35614224 10 .79546595c0 .20495443-.077512.39180497-.2048207.53283641l.0003896.00038772-.0096728.00972053a.80044712.80044712 0 0 1-.0355483.03572341z" fill-rule="nonzero"></path></svg>
                                        </div>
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

@section('additional-javascript')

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
                    $("#city").append(data);
                }
            });

        }

        $('#category').change(function(e){
            console.log(e);
            var selected = e.target.value;
            $("#attributes").fadeOut();
            setTimeout(function(){ 
                $("#attributes").html(""); 
                $.ajax({
                    type:'POST',
                    url:'/listing/getcategories/'+selected,
                    data:'_token = <?php echo csrf_token() ?>',
                    success:function(data){
                        $("#attributes").html(data.attributes).hide().fadeIn('slow');
                        //alert(data.attributes);
                    }
                });
            }, 300);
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

        $('#createListingForm').on('submit', function(){
            if($("#budget").val() != ""){
                if(!$.isNumeric($("#budget").val())){
                    $('#alertBudgetNumeric').modal('show');
                    return false;
                }
            }
            
            if($("#city").val() == ""){
                $('#alertCityRequired').modal('show');
                return false;
            }

        });
        
    });
</script>

@endsection