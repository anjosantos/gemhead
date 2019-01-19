@if(empty($modals) == 0)
	@foreach($modals as $modal)
		<!-- Modal -->
		<div class="modal fade" id="{{$modal["id"]}}" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalLabel">{{$modal["title"]}}</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{$modal["body"]}}
				</div>
				<input type="hidden" id="{{$modal["form"]}}"/>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">{{$modal["closeBtn"]}}</button>
					<button type="button" class="btn btn-primary no-boxshadow" id="{{$modal["primaryBtnId"]}}">{{$modal["primaryBtn"]}}</button>
				</div>
				</div>
			</div>
		</div>
	@endforeach
	@section('javascript-modal')

	@foreach($modals as $modal)
	<script>
		$(document).ready(function(){
			$("#{{$modal["primaryBtnId"]}}").click(function(){
				$("#"+$("#{{$modal["form"]}}").val()).submit();
			});
		});
	</script>
	@endforeach

	@endsection
@endif
