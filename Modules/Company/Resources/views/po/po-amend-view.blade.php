<div class="row overflow-auto pt-10">
	<div class="row">
		<div class="col-md-12 form-group">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::quotation.item_detail') }}</legend>
				<table class="table table-bordered">
					<thead>
						<th>Item</th>
						<th>HSN</th>
						<th>QTY</th>
						<th>RATE</th>
						<th>UOM</th>
						<th>GROSS AMOUNT</th>
						<th>GST AMOUNT</th>
						<th>NET AMOUNT</th>
						<th>CREATED DATE</th>
					</thead>
					<tbody id="contacts_data">
						@isset($ItemList)
							@foreach ($ItemList as $RowID=>$item)
								<tr class="details">
									<td>{{$item->title}}<br/><small>{{$item->description}}</small></td>
									<td class="text-center">{{$item->hsn_code}}</td>
									<td class="text-center">{{$item->qty}}</td>
									<td class="text-center">{{$item->rate}}</td>
									<td>{{$item->uom_name}}</td>
									<td class="text-center">{{$item->gross_amount}}</td>
									<td class="text-center">{{$item->gst_amount}}</td>
									<td class="text-center">{{$item->net_amount}}</td>
									<td class="text-center">{{$item->created_at}}</td>
								</tr>
							@endforeach
						@endisset
					</tbody>
				</table>
			</fieldset>
		</div>
	</div>
</div>