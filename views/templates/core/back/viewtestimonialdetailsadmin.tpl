<div class="content-box row">
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Edit Testimonial for {$listingDetails.ListingTitle}</h3>
	</div>
  
	<div class="content-box-content col-md-12">
		<div style='position:relative;' id='ListingDetails'>
			<form id='EditTestimonial' name='EditTestimonial' onsubmit='return doHelper("EditTestimonial","SearchListingTestimonial","outer_content",1,"",0);'>
				<input type='hidden' name='Action' value='editadmin' />
				<input type='hidden' name='TestimonialID' value='{$testDetails.TestimonialID}' />
				<input type='hidden' name='IsAdmin' value='1' />
        
				<!--=====TESTIMONIAL AUTHOR=====-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditTestimonialSubject" class="">Testimonial Author</label>
							<input type='text' class='text-input form-control' name='EditTestimonialSubject' value='{$testDetails.TestimonialSubject}' />
						</div>
					</div>
				</div><!--/Testimonial Author-->
        
				<!--=====TESTIMONIAL TEXT=====-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditTestimonialText" class="">Testimonial Text</label>
							<textarea name='EditTestimonialText' id='EditTestimonialText' class='tinymce form-control' style='height:600px;'>{$testDetails.TestimonialText}</textarea>
						</div>
					</div>
				</div><!--/Testimonial Text-->
        
				<!--=====TESTIMONIAL ADMIN=====-->
				<h3 id='mn-subhd-h3'>Admin</h3>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditIsApproved" class="">Approved?</label>
							<select class="form-control" name="EditIsApproved">
							<option {if $testDetails.IsApproved == 0}SELECTED{/if} value='0'>No</option>
							<option {if $testDetails.IsApproved == 1}SELECTED{/if} value='1'>Yes</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group mgb40">
							<label for="EditIsRejected" class="">Rejected?</label>
							<select class="form-control" name="EditIsRejected">
							<option {if $testDetails.IsRejected == 0}SELECTED{/if} value='0'>No</option>
							<option {if $testDetails.IsRejected == 1}SELECTED{/if} value='1'>Yes</option>
							</select>
						</div>
					</div>
				</div><!--/Testimonial Admin-->
        
				{literal}
				<script type='text/javascript'>
					$('textarea.tinymce').tinymce({
					// Location of TinyMCE script
					script_url : '/js/tiny_mce/tiny_mce.js',
					external_image_list_url : '/images/StockPictures/list.php',
					// General options
					theme : "advanced",
					theme_advanced_resizing : true,
					remove_script_host : 0,
					convert_urls : 0,
					plugins : "autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,advlist",
					});
				</script>
				{/literal}
        
				<!--=====FEATURED IMAGE=====-->
				{$FeaturedImageUploadButton}
        
				{literal}
				<script>
					function safe_tags( str ) {
					return String( str )
					.replace( /&/g, '&amp;' )
					.replace( /"/g, '&quot;' )
					.replace( /'/g, '&#39;' )
					.replace( /</g, '&lt;' )
					.replace( />/g, '&gt;' );
					}
					var btn = document.getElementById('upload-btn'),
					wrap = document.getElementById('pic-progress-wrap'),
					picBox = document.getElementById('picbox'),
					errBox = document.getElementById('errormsg'),
					feedImage = document.getElementById('EditFeedImage');
					var uploader = new ss.SimpleUpload({
					button: btn,
					url: '/ajax/adminuploader.php',
					progressUrl: '/ajax/adminuploadprogress.php',
					name: 'uploadfile',
					data: {customname: "{/literal}{$testDetails.TestimonialID}{literal}", dirname: "testimonials"},
					multiple: true,
					maxUploads: 2,
					maxSize: 500,
					allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
					accept: 'image/*',
					hoverClass: 'btn-hover',
					focusClass: 'active',
					disabledClass: 'disabled',
					responseType: 'json',
					onExtError: function(filename, extension) {
					alert(filename + ' is not a permitted file type.'+"\n\n"+'Only png, jpg, and gif files are allowed.');
					},
					onSizeError: function(filename, fileSize) {
					alert(filename + ' is too big. (500K max file size)');
					},
					onSubmit: function(filename, ext) {
					var prog = document.createElement('div'),
					outer = document.createElement('div'),
					bar = document.createElement('div'),
					size = document.createElement('div');
					prog.className = 'prog';
					size.className = 'size';
					outer.className = 'progress progress-striped active';
					bar.className = 'progress-bar progress-bar-success';
					outer.appendChild(bar);
					prog.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
					prog.appendChild(size);
					prog.appendChild(outer);
					wrap.appendChild(prog); // 'wrap' is an element on the page
					this.setProgressBar(bar);
					this.setProgressContainer(prog);
					this.setFileSizeBox(size);
					errBox.innerHTML = '';
					btn.value = 'Choose feed image';
					},
					startXHR: function() {
					// Dynamically add a "Cancel" button to be displayed when upload begins
					// By doing it here ensures that it will only be added in browses which
					// support cancelling uploads
					var abort = document.createElement('button');
					wrap.appendChild(abort);
					abort.className = 'btn btn-small btn-info';
					abort.innerHTML = 'Cancel';
					// Adds click event listener that will cancel the upload
					// The second argument is whether the button should be removed after the upload
					// true = yes, remove abort button after upload
					// false/default = do not remove
					this.setAbortBtn(abort, true);
					},
					onComplete: function(filename, response) {
					if (!response) {
					errBox.innerHTML = 'Unable to upload file';
					return;
					}
					if (response.success === true) {
					feedImage.value = '/img/search/testimonials/'+response.file;
					} else {
					if (response.msg)  {
					errBox.innerHTML = response.msg;
					} else {
					errBox.innerHTML = 'Unable to upload file';
					}
					}
					}
					});
				</script>
				{/literal}
        
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditFeedImage" class="">Featured Image URL</label>
							<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='{$testDetails.FeedImage}' />
						</div>
					</div>
				</div><!--/Featured Image-->
        
				<hr class="mgt20 mgb20" />
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<button class='btn btn-warning mgt10 pull-left' type='submit' name='save' value='Save'>UPDATE/SAVE</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
{include file="/core/back/viewfeedlistinglist.tpl"}