<!-- Modal -->
<div class="modal fade text-start" id="generateReferenceModal" tabindex="-1" aria-labelledby="myModalLabel33" style="display: none;" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		{{ Form::model('generateReferenceNo',['id'=>'generateReferenceNo','enctype'=>'multipart/form-data','autocomplate'=>'off']) }}
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel33">Generate Reference No.</h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="" method="POST" class="form-validation" autocomplete="off">
				<div class="modal-body">
					<div class="mb-1">
						<span class="text-danger"><strong>Note: </strong></span>Generate reference No. for company to register on BAMS
					</div>
					<div class="mb-1">
						<label class="form-label" for="vendor_name"> <span class="text-danger">*</span>Company / Firm Name</label>
						<input name="vendor_name" type="text" lable="Vendor Name" class="form-control"></input>
						<span class="text-danger custom" id="vendor_name_msg"></span>
					</div>
					<div class="mb-1">
						<label class="form-label" for="mobile"> <span class="text-danger">*</span>Mobile</label>
						<input name="mobile" lable="Mobile" type="text" minlength="10" class="form-control" maxlength="10" data-numberonly></input>
						<span class="text-danger custom" id="mobile_msg"></span>
					</div>
					<div class="mb-1">
						<label class="form-label" for="email"> <span class="text-danger">*</span>Email</label>
						<input name="email" lable="email" type="email" minlength="10" class="form-control"></input>
						<span class="text-danger custom" id="email_msg"></span>
					</div>
					<div class="mb-1">
						<label class="form-label" for="payment_terms"><span class="text-danger">*</span>{{ __('company::vendor.payment_terms') }}</label>
						<select class="select2 form-select" data-allow-clear="true" data-placeholder="Select Payment Terms" name="payment_terms" id="payment_terms" tabindex="0" aria-hidden="false">
							<option value="">Select Payment Terms</option>
							@if(isset($payment_terms))
								@foreach($payment_terms as $key => $value)
									<option value="{{$value['para_id']}}">{{$value['para_value']}}</option>
								@endforeach
							@endif
						</select>
						<span class="text-danger custom" id="payment_terms_msg"></span>
					</div>	
				</div>
				<div class="modal-footer">
					<div class="text-center">
						<button type="submit" id="btn-save" class="btn btn-primary waves-effect waves-float waves-light">Generate</button>
					</div>
				</div>
			</form>
		</div>
		{{ Form::close() }}
	</div>
</div>