<div class="row overflow-auto pt-10">
	<div class="row">
		<div class="col-md-12 form-group">
			<!-- <fieldset class="fieldset-border"> -->
			<legend class="fieldset-legend bg-dark">{{ __('company::quotation.item_detail') }}</legend>
			<table class="table table-responsive">
				<thead>
					<th>#</th>
					<th>Po No.</th>
					<th>HSN</th>
					<th>QTY</th>
					<th>UOM</th>
					<th>Created By</th>
					<th>Created Date</th>
				</thead>
				<tbody>
					@isset($data[0]['item_list'])
						@foreach ($data as $RowID=>$item)
						
								
								@foreach ($item['item_list'] as $RowID=>$items)
									<tr class="details">
										<td>{{$RowID+1}}</td>
										<td>{{$item['po_number']}}</td>
										<td class="text-center">{{!empty($items['hsn_code'])?$items['hsn_code']:"-"}}</td>
										<td>{{!empty($items['qty'])?$items['qty']:"-"}}</td>
										<td>{{!empty($items['uom_name'])?$items['uom_name']:"-"}}</td>
										<td class="text-center">{{$item['created_by_name']}}</td>
										<td class="text-center">{{$item['created_at']}}</td>
									</tr>
								@endforeach
								
							
						@endforeach
					@endisset
				</tbody>
			</table>
			<!-- </fieldset> -->
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			@if(isset($data[0]['grn_docs']) && !empty($data[0]['grn_docs']))
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">GRN Documents</legend>
					<table class="table table-borderless">
						@foreach($data[0]['grn_docs'] as $doc)
							<tr>
								<th>Document</th>
									<td><a href='{{ $doc["url"] }}' target="_blank"><i class="fa fa-picture-o" aria-hidden='true'></i></a></td>
							</tr>
						@endforeach
					</table>
				</fieldset>
			@endif
		</div>
	</div>
</div>
<div class="modal-footer">
	<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
</div>
