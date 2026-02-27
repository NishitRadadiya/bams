<form enctype="multipart/form-data" id="my_form" class="form-validation invoice-repeater">
	<div class="row overflow-auto pt-10">
		<div class="row">
			<div class="col-md-12 form-group">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::quotation.item_detail') }}</legend>
					<table class="table table-bordered">
						<thead>
							<tr class="details">
								<th></th>
								<th>Item</th>
								<th>HSN</th>
								<th>REMAINING QTY</th>
								<th>QTY</th>
								<th>UOM</th>
							</tr>
						</thead>
						<tbody id="contacts_data">
							<input type="hidden" value="{{encode($data->id)}}" id="po_id" name="po_id">
							<input type="hidden" value="{{$data->status}}" id="status" name="status">
							@isset($data->vendor_po_item)
								@foreach ($data->vendor_po_item as $RowID=>$item)
									@if(isset($item->grn_remain_qty) && $item->grn_remain_qty > 0)
										<!-- <tr class="details">
											<td>
												<input type="checkbox" name="item_check[]" id="chk_{{$RowID}}"  aria-label="Checkbox" value="{{$item->id}}" >
											</td>
												<input type="hidden" id="chk_item_id_{{$RowID}}" value="{{ $item->id}}">
											<td>{{$item->title}}<br/><small>{{$item->description}}</small></td>
											<td class="text-center">{{$item->hsn_code}}</td>
											<td class="text-center">{{$item->grn_remain_qty}}</td>
											<td class="text-center">
												<input type="number" class="form-control" name="qty[]" id="qty_{{$RowID}}" value="{{$item->grn_remain_qty}}" />
												<input type="hidden" class="form-control" name="old_qty[]" id="old_qty_{{$RowID}}" value="{{$item->grn_remain_qty}}" />
											</td>
											<td>{{$item->uom_name}}</td>
										</tr> -->

									<tr>
									<td>
												<input type="checkbox" name="item_check[]" id="chk_{{$RowID}}"  aria-label="Checkbox" value="{{$item->id}}" >
											</td>
									<input type="hidden" id="chk_item_id_{{$RowID}}" value="{{ $item->id}}">

									<td>{{$item->title}}<br/><small>{{$item->description}}</small></td>

									<td class="text-center">{{$item->hsn_code}}</td>
									<td class="text-center">{{$item->grn_remain_qty}}</td>
									<td class="text-center">
												<input type="number" class="form-control" name="qty[]" id="qty_{{$RowID}}" value="{{$item->grn_remain_qty}}" />
												<input type="hidden" class="form-control" name="old_qty[]" id="old_qty_{{$RowID}}" value="{{$item->grn_remain_qty}}" />
											</td>
									<td>{{$item->uom_name}}</td>

									</tr>
									@endif

								@endforeach
							@endisset
						</tbody>
					</table>
				</fieldset>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6">
				<div class="col-md-12 form-group">
					<table class="table table-responsive">
						<tr>
							<td><input type="file" class="form-control" name="material_file[]" id="file" multiple></td>
						</tr>
						<tr>
							<td><textarea name="remark" class="form-control" id="material_remark" placeholder="Enter Remark"></textarea></td>
						</tr>
						<tr>
							<td><input type="checkbox" name="quality_checked" id="accept_checkbox" value="1"> Quality Verified?</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="col-md-3"></div>
			<div class="col-md-3"></div>
		</div>
		<div class="row">
			<div class="col-md-12">
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-success waves-effect waves-float waves-light" type="button" id="save_material_btn">Save</button>
		<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
	</div>
</form>