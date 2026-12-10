{strip}

	<div class="content-box row">

		<div class="col-sm-12">
			<h3 id='mn-subhd-h3' class='fntsz22'>Edit: <span class='clr-primary'>{$groupDetails.GroupName}{$TipLinkSEOTips}</span></h3>
		</div>

		<div class="content-box-content col-sm-12">
			<div class='pos-rel' id='ListingDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchlisting","outer_content",1,"",0);'>
					<input form='EditForm' type='hidden' id='TopicGroupID' name='TopicGroupID' value='{$groupDetails.TopicGroupID}' />
					<input form='EditForm' type='hidden' id='Action' name='Action' value='edittopicgroup' />

					<!-- TOPIC URL -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="TopicGroupURL" class='hidden-xs hidden-sm'>Topic Page URL</label>
								<label form='EditForm' for="TopicGroupURL" class='hidden-md hidden-lg'>View Your Topic Page</label>
								<span class='fntsz14 form-control hidden-xs hidden-sm'>{$THEFULLURL}SearchTopicGroup/{$groupDetails.DomainKey}/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Page</i><a href='{$THEFULLURL}SearchTopicGroup/{$groupDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
								<span class='fntsz14 form-control hidden-md hidden-lg'>Preview Topic Page <a href='{$THEFULLURL}SearchTopicGroup/{$groupDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
							</div>
						</div>
					</div><!--/Topic URL-->

					<!-- Topic TITLE -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditGroupName" class="mgb10"><span class="emph vertalignm">Topic Title</span>
									{$TipAdminTopicTitle}
								</label>
								<input form='EditForm' name='EditGroupName' id='EditGroupName' required='' type='text' class='text-input form-control' maxlength='75' value='{$groupDetails.GroupName}' />
							</div>
						</div>
					</div><!--/Topic Title-->

					<hr class="hr20" />

					<!-- TOPIC CONTENT -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditGroupDesc" class="mgb10">
									<span class="emph vertalignm">
										{if $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section1
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section1
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section1
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section1
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section1
										{else}
										{$groupDetails.GroupName}
										{/if} (Section One)
									</span>
									{$TipAdminTopicContent}
								</label>
								<textarea form='EditForm' id='EditGroupDesc' name='EditGroupDesc' class='tinymce form-control hgt250'>{$groupDetails.GroupDesc}</textarea>
							</div>
						</div>
					</div>

					<!-- Update/Save Button -->
					<div class="row mgb30">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE PROGRESS</button>
							</div>
						</div>
					</div>

					<hr class="hr10" />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditSection2" class="mgb10">
									<span class="emph vertalignm">
										{if $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section2
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section2
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section2
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section2
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section2
										{else}
										{$groupDetails.GroupName}
										{/if} (Section Two)
									</span>
								</label>
								<textarea form='EditForm' id='EditSection2' name='EditSection2' class='tinymce form-control hgt250'>{$groupDetails.Section2}</textarea>
							</div>
						</div>
					</div>

					<!-- Update/Save Button -->
					<div class="row mgb30">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE PROGRESS</button>
							</div>
						</div>
					</div>

					<hr class="hr10" />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditSection3" class="mgb10">
									<span class="emph vertalignm">
										{if $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section3
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section3
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section3
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section3
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section3
										{else}
										{$groupDetails.GroupName}
										{/if} (Section Three)
									</span>
								</label>
								<textarea form='EditForm' id='EditSection3' name='EditSection3' class='tinymce form-control hgt250'>{$groupDetails.Section3}</textarea>
							</div>
						</div>
					</div>

					<!-- Update/Save Button -->
					<div class="row mgb30">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE PROGRESS</button>
							</div>
						</div>
					</div>

					<hr class="hr10" />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditSection4" class="mgb10">
									<span class="emph vertalignm">
										{if $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section4
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section4
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section4
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section4
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section4
										{else}
										{$groupDetails.GroupName}
										{/if} (Section Four)
									</span>
								</label>
								<textarea form='EditForm' id='EditSection4' name='EditSection4' class='tinymce form-control hgt250'>{$groupDetails.Section4}</textarea>
							</div>
						</div>
					</div>

					<!-- Update/Save Button -->
					<div class="row mgb30">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE PROGRESS</button>
							</div>
						</div>
					</div>

					<hr class="hr10" />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb40">
								<label form='EditForm' for="EditSection5" class="mgb10">
									<span class="emph vertalignm">
										{if $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section5
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section5
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section5
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section5
										{elseif $groupDetails.TopicGroupID == 00}<!-- TopicTitle_TBD -->
										Topic_Label_SubTitle_Section5
										{else}
										{$groupDetails.GroupName}
										{/if} (Section Five)
									</span>
								</label>
								<textarea form='EditForm' id='EditSection5' name='EditSection5' class='tinymce form-control hgt250'>{$groupDetails.Section5}</textarea>
							</div>
						</div>
					</div><!--/Topic Content-->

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
						var uploader = new ss.SimpleUpload({
							button: btn,
							url: '/ajax/adminuploader.php',
							progressUrl: '/ajax/adminuploadprogress.php',
							name: 'uploadfile',
							data: {customname: "{/literal}{$groupDetails.TopicGroupID}{literal}", dirname: "topicgroups"},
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
								alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured topic image. Reduce the file size of your image and try again... Thanks!');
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
									feedImage.value = '/img/search/topicgroups/'+response.file;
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

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditFeedImage" class="">Featured Image</label>
								<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='{$groupDetails.FeedImage}' />
							</div>
						</div>
					</div>

				<div class='row'>
					<div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
						{if $groupDetails.FeedImage == ''}{$FeatImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
					</div>
					<div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
						<a class='' href='{if $groupDetails.FeedImage == ''}/rfimg/image-placeholder.png{else}{$groupDetails.FeedImage}{/if}' title='' target='_blank'>
						<img class='featImgPreview' src='{if $groupDetails.FeedImage == ''}/rfimg/image-placeholder.png{else}{$groupDetails.FeedImage}{/if}' alt='{$groupDetails.GroupName} Image' title='{$groupDetails.GroupName} Image' /></a>
					</div>
				</div><!-- /Featured image -->

				<div class='row mgt10'>
					<div class='col-sm-12'>
						<div class='form-group'>
							<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
						</div>
					</div>
				</div>
				<hr class='mgt40 mgb20' />

					<!-- AUTHOR -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb20">
								<label form='EditForm' for="EditUserID" class="">Author</label>
								<select form='EditForm' name='EditUserID' class="form-control">
								<option value='0' {if $groupDetails.UserID == 0}SELECTED{/if}>--Select--</option>
								{foreach from=$coUserList item=myUser}
								<option {if $myUser.UserID == $groupDetails.UserID}SELECTED{/if} value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
								{/foreach}
								</select>
							</div>
						</div>
					</div><!--/Author-->

					<!-- CHOOSE GEOCATEGORY -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb20">
								<label form='EditForm' for="EditSearchCategoryID" class="mgb10 mgt20"><span class="emph vertalignm">Choose a GeoCategory widget for this Topic to display</span>
									{$TipAdminTopicGeo}
								</label>
								<select form='EditForm' name='EditSearchCategoryID' class='form-control'>
								<option value='0' {if $groupDetails.SearchCategoryID == 0}SELECTED{/if}>--Select--</option>
								{foreach from=$catList item=myCat}
								<option {if $myCat.SearchCategoryID == $groupDetails.SearchCategoryID}SELECTED{/if} value='{$myCat.SearchCategoryID}'>{$myCat.CategoryName}</option>
								{/foreach}
								</select>
							</div>
						</div>
					</div><!--/Choose GeoCategory-->

					<!-- Update/Save Button -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE/SAVE {$groupDetails.GroupName}</button>
							</div>
						</div>
					</div>
				</form>
				{$WordCounterEmbed}
			</div>
		</div>
	</div>
{/strip}