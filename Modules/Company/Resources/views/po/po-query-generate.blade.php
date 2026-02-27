<section class="chat-app-window">
	<!-- To load Conversation -->
	<div class="start-chat-area">
	</div>
	<!--/ To load Conversation -->

	<!-- Active Chat -->
	<div class="active-chat">
		<!-- Chat Header -->
		<div class="chat-navbar">
		</div>
		<!--/ Chat Header -->

		<!-- User Chat messages -->
		<div class="user-chats">
			<div class="chats" id="chat-data">
				
			</div>
		</div>
		<!-- User Chat messages -->

		<!-- Submit Chat form -->
		<form class="chat-app-form" action="javascript:void(0);" onsubmit="">
			@if(isset($QueryList["is_any_query_flag"]) && ($QueryList["is_any_query_flag"] == true))
				<div class="input-group input-group-merge me-1 form-send-message">
					<span class="speech-to-text input-group-text"><i data-feather="mic" class="cursor-pointer"></i></span>
					<input type="text" class="form-control message" id="remark" name="remark" placeholder="Write query here" required />
				</div>
				<div class="me-1">				
					<button type="button" class="btn btn-primary send" onclick="QueryGenerate(this)" data-id="{{$po_id}}">
						<i data-feather="send" class="d-lg-none"></i>
						<span class="d-none d-lg-block">Submit</span>
					</button>
				</div>
			@elseif(isset($QueryList["is_any_query_flag_vendor"]) && ($QueryList["is_any_query_flag_vendor"] == true))
				<div class="input-group input-group-merge me-1 form-send-message">
					<span class="speech-to-text input-group-text"><i data-feather="mic" class="cursor-pointer"></i></span>
					<input type="text" class="form-control message" id="remark" name="remark" placeholder="Write query here" required />
				</div>
				<div class="me-1">
					<button type="button" class="btn btn-primary send" onclick="QueryGenerate(this)" data-id="{{$po_id}}">
						<i data-feather="send" class="d-lg-none"></i>
						<span class="d-none d-lg-block">Submit</span>
					</button>
				</div>
			@endif
			@if(isset($QueryList["resolved_flag"]) && ($QueryList["resolved_flag"] ==true))
				<div class="">
					<button type="button" class="btn btn-primary send" onclick="QueryResolved(this)" data-id="{{$po_id}}">
						<i data-feather="send" class="d-lg-none"></i>
						<span class="d-none d-lg-block">Resolved</span>
					</button>
				</div>
			@endif
			</div>
		</form>
		<!--/ Submit Chat form -->
	</div>
	<!--/ Active Chat -->
</section>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages/app-chat.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages/app-chat-list.min.css') }}">
<script type="text/javascript">
	viewQueryGenerateList('{{$po_id}}');
</script>