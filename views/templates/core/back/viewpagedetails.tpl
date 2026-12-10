{strip}

	<div class="content-box row">

		<div class="col-sm-12">

			<h3 id='mn-subhd-h3' class='fntsz22'>Edit:
				{if $pageDetails.PageID eq 8}
				<span class='clr-primary'> Home Page <small>({$pageDetails.PageTitle|truncate:40:true})</small></span>
				{else}
				<span class='clr-primary'> {$pageDetails.PageTitle|truncate:50:true}</span>
				{/if}
			</h3>

			{if ($permissions.deletelisting eq 1) and $pageDetails.PageID neq 8}
			<div style='position:absolute;right:15px;top:20px;'>
				<form class='form form-inline' id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","page","outer_content",1,"",0);'>
					<input form='DeleteForm' type='hidden' name='PageID' value='{$pageDetails.PageID}' />
					<input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0' value='' placeholder='password = DELETEPAGE' style='width:180px' />
					<input form='DeleteForm' type='hidden' name='Action' value='delete' />
					<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' title='Password = DELETEPAGE' />
				</form>
			</div>
			{/if}
		</div>

		<div class="content-box-content col-sm-12">
			<form id='EditPage' name='EditPage' onsubmit='return doHelper("EditPage","Page","outer_content",1,"",0);'>
				<input form='EditPage' type='hidden' name='Action' value='edit' />
				<input form='EditPage' type='hidden' name='PageID' value='{$pageDetails.PageID}' />
				{$TipLinkSEOTips}

				<!--== Page URL ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="PageURL" class='hidden-xs hidden-sm'>
								<span class="strongLabel">Page URL</span>
							</label>
							<label form='EditPage' for="PageURL" class='hidden-md hidden-lg'>
								<span class="strongLabel">View Your Page</span>
							</label>
							<span class='fntsz14 form-control hidden-xs hidden-sm'>
								{$THEFULLURL}{if $pageDetails.Layout neq 'bodyfront.tpl'}f/{$pageDetails.DomainKey}/{/if}
								<span class='pdl6 pdr6'>&ndash;</span>
								<i class='fntsz13 pdr1'>Preview Page</i>
								<a href="{$THEFULLURL}{if $pageDetails.Layout neq 'bodyfront.tpl'}f/{$pageDetails.DomainKey}/{/if}" target="_blank" class="faHlp fa-eye"></a>
							</span>
							<span class="fntsz14 form-control hidden-md hidden-lg">
								Preview Page <a href="{$THEFULLURL}{if $pageDetails.Layout neq 'bodyfront.tpl'}f/{$pageDetails.DomainKey}/{/if}" target="_blank" class="faHlp fa-eye"></a>
							</span>
						</div>
					</div>
				</div>

				<!--== Page Title ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="EditPageTitle" class=""><span class="strongLabel">Page Title</span>
								{$TipAdminPagesTitle}
							</label>
							<input form='EditPage' name='EditPageTitle' required='' type='text' class='text-input form-control'  value='{$pageDetails.PageTitle}' maxlength='75' />
						</div>
					</div>
				</div>

				{if $pageDetails.Layout neq 'bodyfront.tpl'}
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="EditHeadText1" class="">
								<span class="strongLabel">Subtitle</span>
								<small class="fntsty-i"> *This is the text "blurb" found above the page heading;
									<span class="clr-danger"> *36 character max</span>
								</small>
							</label>
							<input form='EditPage' name='EditHeadText1' id='EditHeadText1' type='text' class='text-input form-control' minlength='5'  maxlength='36' placeholder='Let Us Present [Your Company Name]' value='{$pageDetails.HeadText1}' />
						</div>
					</div>
				</div>
				{/if}

				<hr class="mgt20 mgb30" />

				<!--== Page Content (for foundation page - not home page) ==-->
				{if $pageDetails.Layout neq 'bodyfront.tpl'}
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditPageHTML" class="">
								<span class="strongLabel">Page Content (section #1)</span>
								<small class=""> *This will be placed at top, above the "call-to-action"</small>
								{$TipAdminPagesContent}
							</label>
							<textarea form='EditPage' name='EditPageHTML' id='EditPageHTML' class='tinymce form-control hgt300'>{$pageDetails.PageHTML}</textarea>
						</div>
					</div>
				</div>

				<!--== Page Call-to-Action Section ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="EditHeadText2" class="">
								<span class="strongLabel">CTA Section - Description</span>
								<small class="fntsty-i"> *This will be placed in the call-to-action section (leave blank for no CTA);
									<span class="clr-danger"> *75 character max</span>
								</small>
							</label>
							<input name='EditHeadText2' id='EditHeadText2' type='text' class='text-input form-control' maxlength='75'
							placeholder='Looking for a top business consultant? Look no further!' value='{$pageDetails.HeadText2}' />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="EditBlock3" class="">
								<span class="strongLabel">CTA Section - Button Text</span>
								<small class="fntsty-i"> *This will be placed in the call-to-action button;
									<span class="clr-danger"> *20 character max</span>
								</small>
							</label>
							<input name='EditBlock3' id='EditBlock3' type='text' class='text-input form-control' maxlength='20'
							placeholder='Get a Free Quote' value='{$pageDetails.Block3}' />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb30">
							<label form='EditPage' for="EditBlock4" class="">
								<span class="strongLabel">CTA Section - Button Link/URL</span>
								<small class="fntsty-i"> *This is the link/url for the call-to-action button;
									<span class="clr-danger"> *ALL three CTA fields must be completed for CTA to display.</span>
								</small>
							</label>
							<input name='EditBlock4' id='EditBlock4' type='url' class='text-input form-control'
							placeholder='http://www.example.com/free-quote/' value='{$pageDetails.Block4}' />
						</div>
					</div>
				</div>

				<!--== Page Content (section #2) ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock2" class="">
								<span class="strongLabel">Page Content (section #2)</span>
								<small class=""> *This will be placed at bottom, below the "call-to-action"</small>
							</label>
							<textarea form='EditPage' name='EditBlock2' id='EditBlock2' class='tinymce form-control hgt300'>{$pageDetails.Block2}</textarea>
						</div>
					</div>
				</div>

				{else}

				<!--== Page Content (for home page - not foundation page) ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock1" class=""><span class="strongLabel">Page Content (section #1)</span>
								{$TipAdminPagesContent}
							</label>
							<textarea form='EditPage' name='EditBlock1' id='EditBlock1' class='tinymce form-control hgt300'>{$pageDetails.Block1}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock2" class="">
								<span class="strongLabel">Page Content (section #2)</span>
							</label>
							<textarea form='EditPage' name='EditBlock2' id='EditBlock2' class='tinymce form-control hgt300'>{$pageDetails.Block2}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock3" class="">
								<span class="strongLabel">Page Content (section #3)</span>
							</label>
							<textarea form='EditPage' name='EditBlock3' id='EditBlock3' class='tinymce form-control hgt300'>{$pageDetails.Block3}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock4" class="">
								<span class="strongLabel">Page Content (section #4)</span>
							</label>
							<textarea form='EditPage' name='EditBlock4' id='EditBlock4' class='tinymce form-control hgt300'>{$pageDetails.Block4}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock5" class="">
								<span class="strongLabel">Page Content (section #5)</span>
							</label>
							<textarea form='EditPage' name='EditBlock5' id='EditBlock5' class='tinymce form-control hgt300'>{$pageDetails.Block5}</textarea>
						</div>
					</div>
				</div>

				{/if}<!-- /$pageDetails.Layout neq 'bodyfront.tpl' -->


				<!--== Featured Image ==-->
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
					feedImage = document.getElementById('EditHeadImage');
					var uploader = new ss.SimpleUpload({
						button: btn,
						url: '/ajax/adminuploader.php',
						progressUrl: '/ajax/adminuploadprogress.php',
						name: 'uploadfile',
						data: {customname: "{/literal}{$pageDetails.PageID}{literal}", dirname: "pages"},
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
							alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured image. Reduce the file size of your awesome image and try again... Thanks!');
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
								feedImage.value = '/img/search/pages/'+response.file;
							} else {
								if (response.msg) {
									errBox.innerHTML = response.msg;
								} else {
									errBox.innerHTML = 'Unable to upload file';
								}
							}
						}
					});
				</script>
				{/literal}

				<!-- Featured image -->
				<div class='row'>
					<div class='col-sm-12'>
						<div class='form-group'>
							<label for='EditHeadImage' class=''>Featured Image</label>
							<input type='text' class='text-input form-control' id='EditHeadImage' name='EditHeadImage' value='{$pageDetails.HeadImage}' />
						</div>
					</div>
				</div>

				<div class='row'>
					<div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
						{if $pageDetails.HeadImage eq ''}{$FeatImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
					</div>
					<div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
						<a class='' href='{if $pageDetails.HeadImage eq ''}/rfimg/image-placeholder.png{else}{$pageDetails.HeadImage}{/if}' title='' target='_blank'>
						<img class='featImgPreview' src='{if $pageDetails.HeadImage eq ''}/rfimg/image-placeholder.png{else}{$pageDetails.HeadImage}{/if}' alt='{$pageDetails.PageTitle} Image' title='{$pageDetails.PageTitle} Image' /></a>
					</div>
				</div>

				<div class='row mgt10'>
					<div class='col-sm-12'>
						<div class='form-group'>
							<button form='EditPage' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
						</div>
					</div>
				</div>

				<hr class='mgt40 mgb20' />

				<h3 id='mn-subhd-h3' class='mgb20'>Page Details</h3>

				<!--== Author ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="EditUserID" class=""><span class="strongLabel">Author</span></label>
							<select form='EditPage' class="form-control" name="EditCreatedBy"{if $pageDetails.PageID eq 8} disabled{/if}>
							<option {if $pageDetails.CreatedBy eq 0}selected{/if} value='0'></option>
							{foreach from=$userList item=myUser}
							<option {if $pageDetails.CreatedBy eq $myUser.UserID}selected{/if} value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName} ({$myUser.EmailAddress})</option>
							{/foreach}
							</select>
						</div>
					</div>
				</div>

				<!--== Meta Description ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="EditMetaDesc" class=""><span class="strongLabel">Meta Description</span>
								{$TipAdminPagesDescrip}
							</label>
							<input form='EditPage' required='' type='text' class='text-input form-control' name='EditMetaDesc' value='{$pageDetails.MetaDesc}' maxlength='164' placeholder='The description or call-to-action for the article, which displays below the url in search engine results pages. Notice this description is precisely 164 characters.' maxlength='165' minlength='60' />
						</div>
					</div>
				</div>

				<!--== Page Layout (for foundation page - not home page) ==-->
				{if $pageDetails.Layout neq 'bodyfront.tpl'}
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="EditLayout" class="">
								<span class="strongLabel">Layout</span>
							</label>
							<select class="form-control" name="EditLayout">
								<option {if $pageDetails.Layout eq 'bodypage.tpl'}selected{/if} value='bodypage.tpl'>
									Two Column (with sidebar)
								</option>
								<option {if $pageDetails.Layout eq 'bodypagefullwidth.tpl'}selected{/if} value='bodypagefullwidth.tpl'>
									Full Width (no sidebar)
								</option>
							</select>
						</div>
					</div>
				</div>

				<!--== Page Sidebar (for two-column page - not full-width page) ==-->
				{if $pageDetails.Layout eq 'bodypage.tpl'}
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditRightContent" class="">
								<span class="strongLabel">Sidebar Placement</span>
							</label>
							<select class="form-control" name="EditRightContent">
								<option {if $pageDetails.RightContent eq '1'}selected{/if} value='1'>Right sidebar</option>
								<option {if $pageDetails.RightContent eq '0'}selected{/if} value='0'>Left sidebar</option>
							</select>
						</div>
					</div>
				</div>
				{/if}
				{/if}<!--/$pageDetails.Layout neq 'bodyfront.tpl' -->

				<!--== Add Styles ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb30">
							<label form='EditPage' for="EditOtherTags" class="">
								<span class="strongLabel">Add CSS to Document &lt;head&gt; Section</span>
								{$TipAdminPagesParam}
							</label>
							<textarea form='EditPage' name='EditOtherTags' id='EditOtherTags' class='form-control hgt200'
							placeholder='img {ldelim}display:block;{rdelim}'>{$pageDetails.OtherTags}</textarea>
						</div>
					</div>
				</div>

				{*!----- blocked content -------
				<!--== Additional Fields (currrently not being used) ==-->

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock6" class="">
								<span class="strongLabel">Page Content (section #6)</span>
							</label>
							<textarea form='EditPage' name='EditBlock6' id='EditBlock6' class='tinymce form-control hgt300'>{$pageDetails.Block6}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock7" class="">
								<span class="strongLabel">Page Content (section #7)</span>
							</label>
							<textarea form='EditPage' name='EditBlock7' id='EditBlock7' class='tinymce form-control hgt300'>{$pageDetails.Block7}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock8" class="">
								<span class="strongLabel">Page Content (section #8)</span>
							</label>
							<textarea form='EditPage' name='EditBlock8' id='EditBlock8' class='tinymce form-control hgt300'>{$pageDetails.Block8}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock9" class="">
								<span class="strongLabel">Page Content (section #9)</span>
							</label>
							<textarea form='EditPage' name='EditBlock9' id='EditBlock9' class='tinymce form-control hgt300'>{$pageDetails.Block9}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditPage' for="EditBlock10" class="">
								<span class="strongLabel">Page Content (section #10)</span>
							</label>
							<textarea form='EditPage' name='EditBlock10' id='EditBlock10' class='tinymce form-control hgt300'>{$pageDetails.Block10}</textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditPage' for="EditPageStatus" class="">Status</label>
							<select form='EditPage' class="form-control" name="EditPageStatus">
							<option {if $pageDetails.PageStatus eq 'Active'}selected{/if} value='Active'>Active</option>
							<option {if $pageDetails.PageStatus eq '404'}selected{/if} value='404'>404</option>
							</select>
						</div>
					</div>
				</div>
				-------------------------------------!*}

				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<button form='EditPage' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>
								UPDATE/SAVE
								{if $pageDetails.PageID eq 8} Home Page{else} {$pageDetails.PageTitle|truncate:40:true}{/if}
							</button>
						</div>
					</div>
				</div>

			</form>
			{$WordCounterEmbed}
		</div>
	</div>
{/strip}