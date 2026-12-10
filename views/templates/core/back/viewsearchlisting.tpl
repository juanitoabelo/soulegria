<div class="content-box row">
	<div class="{$Columns12}">
    <h3 id='mn-subhd-h3' class='fntsz21'>Edit: <span class='clr-primary'>{$listingDetails.ListingTitle} {$TipAdminListing}</span></h3>

		{if $permissions.deletelisting == 1}
		<div style='position:absolute;right:15px;top:20px;'>
			<form class='form form-inline' id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","searchlisting","outer_content",1,"",0);'>
				<input form='DeleteForm' type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
        <input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0 wdt80' placeholder='password' value='' title='Password = DELETELISTING'{if $listingDetails.SearchListingID eq 1} disabled{/if} />
				<input form='DeleteForm' type='hidden' name='Action' value='DELETELISTING' title='Password = DELETELISTING' />
				<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' />
			</form>
		</div>
		{/if}
	</div>

	<div class="content-box-content {$Columns12}">{$TipLinkSEOTips}
		<div class='pos-rel' id='ListingDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchlisting","outer_content",1,"",0);'>
				<input form='EditForm' type='hidden' id='SearchListingID' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='edit' />

				<div class="{$Columns12} pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb20'>Widget/Listing Content</h3>
				</div>

				<!-- Widget Title -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="EditListingTitle" class="">Widget/Listing Title</label>
							<input form='EditForm' type='text' required='' class='text-input form-control' id='EditListingTitle' name='EditListingTitle' value='{$listingDetails.ListingTitle}'{if $listingDetails.SearchListingID eq 1} disabled{/if} />
						</div>
					</div>
				</div>

				<!-- Widget URL -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="EditListingURL" class="">
								Widget/Listing URL (page url) {if $listingDetails.SearchListingID eq 1}
								<small><i class="clr-primary">*This is where your button will link to;</i> <i class="clr-danger">**Required</i></small>
								{/if}
							</label>
							<input form='EditForm' type='text' required='' class='text-input form-control' id='EditListingURL' name='EditListingURL' value='{$listingDetails.ListingURL}' />
						</div>
					</div>
				</div>

<!--=====================================
ASIDE CONTENT FOR CALL-TO-ACTION WIDGET
=====================================-->

{if $listingDetails.SearchListingID eq 1}
			<div class="cta_widget">

				<!-- CTA Description -->
				<div class="row mgt20">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="Summary" class="">
								CTA Description <small>*This is the top "italicised" text in CTA widget; *90 character max; *Not required</small>
							</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Summary' name='EditSummary' 
							maxlength="90" placeholder="90 character max" value='{$listingDetails.Summary}' />
						</div>
					</div>
				</div>
				<!-- CTA Statement #1 -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="Misc1" class="">
								CTA Statement #1 <small>*This is the subsequent paragraph space; *60 character max; *Not required</small>
							</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Misc1' name='EditMisc1' 
							maxlength="60" placeholder="60 character max" value='{$listingDetails.Misc1}' />
						</div>
					</div>
				</div>
				<!-- CTA Statement #2 -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="Misc2" class="">
								CTA Statement #2 <small>*This is the subsequent paragraph space; *60 character max; *Not required</small>
							</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Misc2' name='EditMisc2' 
							maxlength="60" placeholder="60 character max" value='{$listingDetails.Misc2}' />
						</div>
					</div>
				</div>
				<!-- Listing Content -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="ListingContent" class="">CTA Button Text
								<small> 
									*By default, the button will link to the URL above [<i class='text-gray-s5'>{$listingDetails.ListingURL|truncate:30}</i>]; *20 character max; 
									<i class="clr-danger"> **Required</i>
								</small>
							</label>
							<input form='EditForm' type='text' class='text-input form-control' id='ListingContent' name='EditListingContent' 
							maxlength="20" placeholder="20 character max" value='{$listingDetails.ListingContent}' required />
						</div>
					</div>
				</div>
				<!-- Phone -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="CompanyPhone" class="">
								Phone Number <small>*Leave this blank to use your default company phone; *Not required</small>
							</label>
							<input form='EditForm' type='tel' class='text-input form-control' id='CompanyPhone' name='EditCompanyPhone' value='{$listingDetails.CompanyPhone}' placeholder="{$CompanyPhone}" />
						</div>
					</div>
				</div>
				<!-- Use Phone as Link? -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group input-group">
							<label form='EditForm' for="FreePhone" class="">
								Use Phone (call) as Button Link?
								<small>*Currently, this button is linking to:
									<i class='text-gray-s5'>
										{if $listingDetails.FreePhone eq 0}{$listingDetails.ListingURL}
										{else}{if $listingDetails.CompanyPhone neq ''}1-{$listingDetails.CompanyPhone}
										{else}1-{$CompanyPhone}{/if}
										{/if}
									</i>
								</small>
							</label>
							<select class='form-control' id='FreePhone' name='EditFreePhone' style="max-width:150px">
								<option value='0'{if $listingDetails.FreePhone eq 0} selected{/if}>No</option>
								<option value='1'{if $listingDetails.FreePhone eq 1} selected{/if}>Yes</option>
							</select>
						</div>
					</div>
				</div>
				<div class="col-sm-12 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz20 mgt20 mgb30'>
						Social Media Buttons (if needed) <small>*By placing URL (or text) in any of the social URL's, an icon will show on CTA widget.</small>
					</h3>
				</div>
				<!-- Facebook -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="FBURL" class="">Facebook URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='FBURL' name='EditFBURL' value='{$listingDetails.FBURL}' 
							placeholder="https://www.facebook.com/mypage/" />
						</div>
					</div>
				</div>
				<!-- Twitter -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="TWURL" class="">Twitter URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='TWURL' name='EditTWURL' value='{$listingDetails.TWURL}' 
							placeholder="https://twitter.com/myhandle" />
						</div>
					</div>
				</div>
				<!-- Instagram -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="IGURL" class="">Instagram URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='IGURL' name='EditIGURL' value='{$listingDetails.IGURL}' 
							placeholder="https://www.instagram.com/myprofile/" />
						</div>
					</div>
				</div>
				<!-- YouTube -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="YTURL" class="">YouTube URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='YTURL' name='EditYTURL' value='{$listingDetails.YTURL}' 
							placeholder="https://www.youtube.com/mychannel/" />
						</div>
					</div>
				</div>
				<!-- Pinterest -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="PinterestURL" class="">Pinterest URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='PinterestURL' name='EditPinterestURL' 
							value='{$listingDetails.PinterestURL}' placeholder="https://www.pinterest.com/myboard/" />
						</div>
					</div>
				</div>
				<!-- LinkedIn -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="LIURL" class="">LinkedIn URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='LIURL' name='EditLIURL' value='{$listingDetails.LIURL}' 
							placeholder="https://www.linkedin.com/myprofile/" />
						</div>
					</div>
				</div>

			</div><!-- /.cta_widget -->

{else}

				<!-- Secondary URL -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="CompanyURL" class="">Secondary URL (if needed)</label>
							<input form='EditForm' type='url' class='text-input form-control' id='CompanyURL' name='EditCompanyURL' value='{$listingDetails.CompanyURL}' />
						</div>
					</div>
				</div>

				<!-- Widget SubTitle -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="EditSubTitle" class="">SubTitle</label>
							<input form='EditForm' type='text' class='text-input form-control' id='EditSubTitle' name='EditSubTitle' value='{$listingDetails.SubTitle}' />
						</div>
					</div>
				</div>

				<!-- Widget Text -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group mgb20">
							<label form='EditForm' for="EditListingDesc" class="">Text/HTML</label>
							<textarea form='EditForm' id='EditListingDesc' name='EditListingDesc' class="tinymce form-control hgt200">{$listingDetails.ListingDesc}</textarea>
						</div>
					</div>
				</div>

				<!-- Excerpt/Summary -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="Summary" class="">Excerpt/Summary</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Summary' name='EditSummary' value='{$listingDetails.Summary}' />
						</div>
					</div>
				</div>

				<!-- Keywords/Tags -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="ListingKeywords" class="">Keywords/Tags (comma separated)</label>
							<input form='EditForm' type='text' class='text-input form-control' id='ListingKeywords' name='EditListingKeywords' value='{$listingDetails.ListingKeywords}' />
						</div>
					</div>
				</div>

				<div class="{$Columns12} pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb20'>Contact/Location Info</h3>
				</div>

				<!-- Phone -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="CompanyPhone" class="">Phone Number</label>
							<input form='EditForm' type='tel' class='text-input form-control' id='CompanyPhone' name='EditCompanyPhone' value='{$listingDetails.CompanyPhone}' />
						</div>
					</div>
				</div>

				<!-- Email -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="CompanyEmail" class="">Email Address</label>
							<input form='EditForm' type='email' class='text-input form-control' id='CompanyEmail' name='EditCompanyEmail' value='{$listingDetails.CompanyEmail}' />
						</div>
					</div>
				</div>

				<!-- Address -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="CompanyAddress" class="">Street Address</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyAddress' name='EditCompanyAddress' value='{$listingDetails.CompanyAddress}' />
						</div>
					</div>
				</div>

				<!-- City -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="CompanyCity" class="">City</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyCity' name='EditCompanyCity' value='{$listingDetails.CompanyCity}' />
						</div>
					</div>
				</div>

				<!-- State -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="CompanyState" class="">State</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyState' name='EditCompanyState' value='{$listingDetails.CompanyState}' />
						</div>
					</div>
				</div>

				<!-- Zip Code -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="CompanyZip" class="">Zip Code</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyZip' name='EditCompanyZip' value='{$listingDetails.CompanyZip}' />
						</div>
					</div>
				</div>

				<div class="{$Columns12} pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb20'>Social Media/Instant Messaging</h3>
				</div>

				<!-- Facebook -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="FBURL" class="">Facebook Page</label>
							<input form='EditForm' type='url' class='text-input form-control' id='FBURL' name='EditFBURL' value='{$listingDetails.FBURL}' />
						</div>
					</div>
				</div>

				<!-- Twitter -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="TWURL" class="">Twitter Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='TWURL' name='EditTWURL' value='{$listingDetails.TWURL}' />
						</div>
					</div>
				</div>

				<!-- Instagram -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="IGURL" class="">Instagram Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='IGURL' name='EditIGURL' value='{$listingDetails.IGURL}' />
						</div>
					</div>
				</div>

				<!-- YouTube -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="YTURL" class="">YouTube Channel</label>
							<input form='EditForm' type='url' class='text-input form-control' id='YTURL' name='EditYTURL' value='{$listingDetails.YTURL}' />
						</div>
					</div>
				</div>

				<!-- Pinterest -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="PinterestURL" class="">Pinterest Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='PinterestURL' name='EditPinterestURL' value='{$listingDetails.PinterestURL}' />
						</div>
					</div>
				</div>

				<!-- LinkedIn -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="LIURL" class="">LinkedIn Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='LIURL' name='EditLIURL' value='{$listingDetails.LIURL}' />
						</div>
					</div>
				</div>

				<!-- Skype -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="SkypeName" class="">Skype Name</label>
							<input form='EditForm' type='text' class='text-input form-control' id='SkypeName' name='EditSkypeName' 
							value='{$listingDetails.SkypeName}' placeholder="my.username" />
						</div>
					</div>
				</div>

				<!-- Quora -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="QuoraURL" class="">Quora Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='QuoraURL' name='EditQuoraURL' value='{$listingDetails.QuoraURL}' />
						</div>
					</div>
				</div>

{/if}<!-- /END ASIDE CONTENT FOR CALL-TO-ACTION WIDGET -->

				<div class="{$Columns12} pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb30'>
						Images/Media
						{if $listingDetails.SearchListingID eq 1}
						<small style="color:#337ab7;font-size:75%;font-style:italic"> *Upload your CTA widget image here; *It's best to use square image 500x500</small>
						{/if}
					</h3>
				</div>


				<!-- FEATURED IMAGE -->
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

					var uploader = new ss.SimpleUpload( {
						button: btn,
						url: '/ajax/adminuploader.php',
						progressUrl: '/ajax/adminuploadprogress.php',
						name: 'uploadfile',
						data: {customname: "{/literal}{$listingDetails.SearchListingID}{literal}", dirname: "listings"},
						multiple: true,
						maxUploads: 2,
						maxSize: 210,
						allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
						accept: 'image/*',
						hoverClass: 'btn-hover',
						focusClass: 'active',
						disabledClass: 'disabled',
						responseType: 'json',
						onExtError: function(filename, extension) {
							alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
						},
						onSizeError: function(filename, fileSize) {
							alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured listing image. Reduce the file size of your image and try again... Thanks!');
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
								feedImage.value = '/img/search/listings/'+response.file;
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
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="EditFeedImage" class="">Featured Image</label>
							<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='{$listingDetails.FeedImage}' />
						</div>
					</div>
				</div>

        <div class='row'>
          <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
            {if $listingDetails.FeedImage == ''}{$FeatImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
          </div>
          <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
            <a class='' href='{if $listingDetails.FeedImage == ''}/rfimg/image-placeholder.png{else}{$listingDetails.FeedImage}{/if}' title='' target='_blank'>
            <img class='featImgPreview{if $listingDetails.SearchListingID eq 1} cta{/if}' src='{if $listingDetails.FeedImage == ''}/rfimg/image-placeholder.png{else}{$listingDetails.FeedImage}{/if}' alt='{$listingDetails.ListingTitle} Image' title='{$listingDetails.ListingTitle} Image' /></a>
          </div>
        </div>

        <div class='row mgt10'>
          <div class='{$Columns12}'>
            <div class='form-group'>
              <button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
            </div>
          </div>
        </div>

<!-- BLOCKED CONTENT FOR CALL-TO-ACTION WIDGET -->
{if $listingDetails.SearchListingID eq 1}
{else}

				<!-- Image 1 -->
				<div class="row mgt40">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="CompanyImage" class="">Additional Image URL (#1)</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyImage' name='EditCompanyImage' value='{$listingDetails.CompanyImage}' />
						</div>
					</div>
				</div>

				<!-- Image 2 -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="AvatarImage" class="">Additional Image URL (#2)</label>
							<input form='EditForm' type='text' class='text-input form-control' id='AvatarImage' name='EditAvatarImage' value='{$listingDetails.AvatarImage}' />
						</div>
					</div>
				</div>

				<!-- Video URL -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="VideoURL" class="">Video URL</label>
							<input form='EditForm' type='text' class='text-input form-control' id='VideoURL' name='EditVideoURL' value='{$listingDetails.VideoURL}' />
						</div>
					</div>
				</div>

{/if}<!-- /END BLOCKED CONTENT FOR CALL-TO-ACTION WIDGET -->


{*
				<!--== Additional Fields/Variables Available ==-->

				<!-- Listing Content -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="ListingContent" class="">Listing Content</label>
							<input form='EditForm' type='text' class='text-input form-control' id='ListingContent' name='EditListingContent' value='{$listingDetails.ListingContent}' />
						</div>
					</div>
				</div>

				<!-- Price1 -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="Price1" class="">Price #1</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Price1' name='EditPrice1' value='{$listingDetails.Price1}' />
						</div>
					</div>
				</div>

				<!-- Price2 -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="Price2" class="">Price #2</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Price2' name='EditPrice2' value='{$listingDetails.Price2}' />
						</div>
					</div>
				</div>

				<!-- Date Begin -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="DateBegin" class="">Date #1</label>
							<input form='EditForm' type='text' class='text-input form-control' id='DateBegin' name='EditDateBegin' value='{$listingDetails.DateBegin}' />
						</div>
					</div>
				</div>

				<!-- Date End -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="DateEnd" class="">Date #2</label>
							<input form='EditForm' type='text' class='text-input form-control' id='DateEnd' name='EditDateEnd' value='{$listingDetails.DateEnd}' />
						</div>
					</div>
				</div>

				<!-- Duration1 -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="Duration1" class="">Duration #1</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Duration1' name='EditDuration1' value='{$listingDetails.Duration1}' />
						</div>
					</div>
				</div>

				<!-- Duration2 -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="Duration2" class="">Duration #2</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Duration2' name='EditDuration2' value='{$listingDetails.Duration2}' />
						</div>
					</div>
				</div>

				<!-- Misc1 -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="Misc1" class="">Miscellaneous #1</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Misc1' name='EditMisc1' value='{$listingDetails.Misc1}' />
						</div>
					</div>
				</div>

				<!-- Misc2 -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="Misc2" class="">Miscellaneous #2</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Misc2' name='EditMisc2' value='{$listingDetails.Misc2}' />
						</div>
					</div>
				</div>

*}

<!-- BLOCKED CONTENT FOR CALL-TO-ACTION WIDGET -->
{if $listingDetails.SearchListingID eq 1}
{else}

        <hr class='mgt40 mgb20' />

				<!-- ADMIN -->
				<div class="{$Columns12} pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb20'>Admin Settings</h3>
				</div>

				<!-- LISTING COMPANY -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group mgb40">
							<label form='EditForm' for="CompanyID" class="">Company</label>
							<select form='EditForm' name='CompanyID' class="form-control">
							{foreach from=$companyList item=myCompany}
							<option value='{$myCompany.CompanyID}' {if $myCompany.CompanyID == $listingDetails.CompanyID}SELECTED{/if}>{$myCompany.CompanyName}</option>
							{/foreach}
							</select>
						</div>
					</div>
				</div><!--/Listing Company-->

				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group mgb0">
							<input form='EditForm' type='checkbox' class="" id='IsPremium' name='IsPremium' {if $listingDetails.IsPremium == 1}checked="checked"{/if} />
							<label form='EditForm' for="IsPremium" class="">Premium Listing</label>
						</div>
					</div>
				</div>

				{*
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<input form='EditForm' type='checkbox' class="" id='IgnoreContent' name='IgnoreContent' {if $listingDetails.IgnoreContent == 1}checked="checked"{/if} />
							<label form='EditForm' for="IgnoreContent" class="">Spider Ignore Content:</label>
						</div>
					</div>
				</div>
				*}

        <hr class="hr20" />

				<div class="{$Columns12} pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgb20'>Choose/select where this listing/widget will display</h3>
				</div>

				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="selectCategory" class="disp-b fntsz17 emph mgb10">Select GeoCategory pages for this listing/widget to display</label>
							{foreach from=$parent1List item=myCat}
                <div class='fntsz9'>
                  <input form='EditForm' type='checkbox' class="" id='selParent{$myCat.SearchCategoryID}' name='selParent{$myCat.SearchCategoryID}' {if $myCat.IsSelected == 1}CHECKED{/if} />
                  <label form='EditForm' for="selectParent" class="">{$myCat.CategoryName}</label>
                </div>
							{/foreach}
						</div>
					</div>
				</div>


				<!-- REGIONS -->
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group mgt20 mgb10">
							<div class="">
								<label form='EditForm' class="fntsz16 emph mgr10">Select Regions</label>
								<a href='#' onclick='return selRegionAllCheck();' class='regionButton bg-default mgl4'>Select All</a>
								<a href='#' onclick='return clearRegionCheck();' class='regionButton bg-danger'>Clear All</a>
							</div>
						</div>
					</div>
				</div>

				<div id='CityHoldAll'>
          {foreach from=$regionList item=myRegion}
            {if $myRegion.RegionID == 53}
              <input form='EditForm' type='checkbox' class="mgt0 mgb20 vertalignm" id='selRegion53' name='selRegion53' {if $myRegion.IsSelected == 1}CHECKED{/if} />
              <label form='EditForm' for="selRegion53" class="mgt0 mgb20">All GeoCategory Parent Pages</label>
            {/if}
          {/foreach}

					{foreach from=$regionList item=myRegion}
					{if $myRegion.RegionID != 53}
					{if $myRegion.RegionCity == ''}
        </div>

        <div class="row">
          <div class="{$Columns12}">
            <div class="form-group">
              <div class='listLine lnhgt9 col-sm-1 col-md-1 col-lg-1 pdl0 pdr0'>
                <input form='EditForm' type='checkbox' class='regioncheck regioncheck{$myRegion.RegionState}' id='selRegion{$myRegion.RegionID}' name='selRegion{$myRegion.RegionID}' {if $myRegion.IsSelected == 1}CHECKED{/if} />
                <label form='EditForm' for="selRegion{$myRegion.RegionID}" class="pdl6">{$myRegion.RegionCode}</label>
              </div>
              <div class='listLines col-sm-5 col-md-5 col-lg-5 pdl0 pdr0'>
                <a href='#' onclick='return selRegionAllCheckState("{$myRegion.RegionState}");' class='regionButton bg-default'>Select All</a>
                <a href='#' onclick='return clearRegionCheckState("{$myRegion.RegionState}");' class='regionButton bg-danger'>Clear All</a>
                <a href='#' onclick='return showCityHold("{$myRegion.RegionState}");' class='regionButton bg-default'>Show Cities</a>
                <a href='#' onclick='return hideCityHold("{$myRegion.RegionState}");' class='regionButton bg-danger'>Hide Cities</a>
              </div>
            </div>
          </div>
        </div>

        <div id='CityHold{$myRegion.RegionState}' style='display:none;'>
					{else}
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group mgb0">

                <input form='EditForm' type='checkbox' class='regioncheck regioncheck{$myRegion.RegionState}' id='selRegion{$myRegion.RegionID}' name='selRegion{$myRegion.RegionID}' {if $myRegion.IsSelected == 1}CHECKED{/if} />
                <label form='EditForm' for="selRegion{$myRegion.RegionID}" class="pdl6">{$myRegion.RegionCode}</label>

							</div>
						</div>
					</div>
					{/if}
					{/if}
					{/foreach}
				</div><!--/Regions--><!--/Admin-->


{/if}<!-- /END BLOCKED CONTENT FOR CALL-TO-ACTION WIDGET -->


				<div class="row mgt20">
					<div class="{$Columns12}">
						<div class="form-group">
							<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE/SAVE {$listingDetails.ListingTitle}</button>
						</div>
					</div>
				</div>
			</form>

{if $listingDetails.SearchListingID eq 1}
{else}

      {include file="/core/back/viewfeedlistinglist.tpl"}
      {include file="/core/back/viewtopiclistinglist.tpl"}

{/if}

      {$WordCounterEmbed}
		</div>
	</div>

	{literal}
		<script type="text/javascript">
			// Script for phone# form input format
			$('input[type="tel"]').keyup(function() {$(this).val(function(i, val) {return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');});}).trigger('keyup');
		</script>
	{/literal}

</div>