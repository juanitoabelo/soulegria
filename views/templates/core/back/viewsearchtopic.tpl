{strip}

	<div class="content-box row">

		<div class="col-sm-12">
			<h3 id='mn-subhd-h3' class='fntsz21'>Edit: <span class='clr-primary'>{$topicDetails.TopicName}{$TipLinkSEOTips}</span></h3>
		</div>

		<div class="content-box-content col-sm-12" >
			<div class='pos-rel' id='ListingDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchlisting","outer_content",1,"",0);'>
					<input form='EditForm' type='hidden' id='SearchTopicID' name='SearchTopicID' value='{$topicDetails.SearchTopicID}' />
					<input form='EditForm' type='hidden' id='Action' name='Action' value='edittopic' />

					<!-- SUBTOPIC URL -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="TopicURL" class='hidden-xs hidden-sm'>SubTopic URL</label>
								<label form='EditForm' for="TopicURL" class='hidden-md hidden-lg'>View Your SubTopic</label>
								<span class='fntsz14 form-control hidden-xs hidden-sm'>{$THEFULLURL}SearchResult/q/{$topicDetails.TopicName|replace:' ':'-'}<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Page</i><a href='{$THEFULLURL}SearchResult/q/{$topicDetails.TopicName|replace:' ':'-'}' target='_blank' class='faHlp fa-eye'></a></span>
								<span class='fntsz14 form-control hidden-md hidden-lg'>Preview SubTopic Page <a href='{$THEFULLURL}SearchResult/q/{$topicDetails.TopicName|replace:' ':'-'}' target='_blank' class='faHlp fa-eye'></a></span>
							</div>
						</div>
					</div><!--/SubTopic URL-->

					<!-- SUBTOPIC TITLE -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditTopicName" class=""><span class="emph vertalignm">SubTopic Title</span>
									{$TipAdminSubtopicTitle}
								</label>
								<input form='EditForm' name='EditTopicName' id='EditTopicName' required='' type='text' class='text-input form-control' maxlength='75' value='{$topicDetails.TopicName}' />
							</div>
						</div>
					</div><!--/SubTopic Title-->

					<!-- SUBTOPIC CONTENT -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb40">
								<hr class="mgt20 mgb20" />
								<label form='EditForm' for="EditTopicDesc" class="mgb10"><span class="emph vertalignm">SubTopic Content</span>
									{$TipAdminSubtopicContent}
								</label>
								<textarea form='EditForm' id='EditTopicDesc' name='EditTopicDesc' class='tinymce form-control hgt300'>{$topicDetails.TopicDesc}</textarea>
							</div>
						</div>
					</div><!--/SubTopic Content-->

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
							data: {customname: "{/literal}{$topicDetails.SearchTopicID}{literal}", dirname: "topics"},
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
								alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured subtopic image. Reduce the file size of your image and try again... Thanks!');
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
									feedImage.value = '/img/search/topics/'+response.file;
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
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditFeedImage" class="">Featured Image</label>
								<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='{$topicDetails.FeedImage}' />
							</div>
						</div>
					</div>

				<div class='row'>
					<div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
						{if $topicDetails.FeedImage == ''}{$FeatImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
					</div>
					<div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
						<a class='' href='{if $topicDetails.FeedImage == ''}/rfimg/image-placeholder.png{else}{$topicDetails.FeedImage}{/if}' title='' target='_blank'>
						<img class='featImgPreview' src='{if $topicDetails.FeedImage == ''}/rfimg/image-placeholder.png{else}{$topicDetails.FeedImage}{/if}' alt='{$topicDetails.TopicName} Image' title='{$topicDetails.TopicName} Image' /></a>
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

					<h3 id='mn-subhd-h3' class='mgb20'>SubTopic Details</h3>

					<!-- CHOOSE TOPIC -->
					<div class="row mgb20">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditTopicGroup" class="mgb10"><span class="emph vertalignm">Choose Topic</span>
									{$TipAdminSubtopicTopic}
								</label>
								<select form='EditForm' name='EditTopicGroup' class="form-control">
								<option value='0' {if $topicDetails.TopicGroup == 0}SELECTED{/if}>None</option>
								{foreach from=$groupList item=myGroup}
								<option value='{$myGroup.TopicGroupID}' {if $topicDetails.TopicGroup == $myGroup.TopicGroupID}SELECTED{/if}>{$myGroup.GroupName}</option>
								{/foreach}
								</select>
							</div>
						</div>
					</div><!--/Choose Topic-->

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditIsSection1" class="fntsz14">Display Under Topic Section One?</label>
								<select form='EditForm' name='EditIsSection1' class="form-control">
								<option value='0' {if $topicDetails.IsSection1 == 0}SELECTED{/if}>No</option>
								<option value='1' {if $topicDetails.IsSection1 == 1}SELECTED{/if}>Yes</option>
								</select>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditIsSection2" class="fntsz14">Display Under Topic Section Two?</label>
								<select form='EditForm' name='EditIsSection2' class="form-control">
								<option value='0' {if $topicDetails.IsSection2 == 0}SELECTED{/if}>No</option>
								<option value='1' {if $topicDetails.IsSection2 == 1}SELECTED{/if}>Yes</option>
								</select>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditIsSection3" class="fntsz14">Display Under Topic Section Three?</label>
								<select form='EditForm' name='EditIsSection3' class="form-control">
								<option value='0' {if $topicDetails.IsSection3 == 0}SELECTED{/if}>No</option>
								<option value='1' {if $topicDetails.IsSection3 == 1}SELECTED{/if}>Yes</option>
								</select>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditIsSection4" class="fntsz14">Display Under Topic Section Four?</label>
								<select form='EditForm' name='EditIsSection4' class="form-control">
								<option value='0' {if $topicDetails.IsSection4 == 0}SELECTED{/if}>No</option>
								<option value='1' {if $topicDetails.IsSection4 == 1}SELECTED{/if}>Yes</option>
								</select>
							</div>
						</div>
					</div>

					<div class="row mgb20">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditIsSection5" class="fntsz14">Display Under Topic Section Five?</label>
								<select form='EditForm' name='EditIsSection5' class="form-control">
								<option value='0' {if $topicDetails.IsSection5 == 0}SELECTED{/if}>No</option>
								<option value='1' {if $topicDetails.IsSection5 == 1}SELECTED{/if}>Yes</option>
								</select>
							</div>
						</div>
					</div>

					<!-- AUTHOR -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb10">
								<label form='EditForm' for="EditUserID" class="">Author</label>
								<select form='EditForm' name='EditUserID' class="form-control">
								<option value='0' {if $topicDetails.UserID == 0}SELECTED{/if}>--Select--</option>
								{foreach from=$coUserList item=myUser}
								<option {if $myUser.UserID == $topicDetails.UserID}SELECTED{/if} value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
								{/foreach}
								</select>
							</div>
						</div>
					</div><!--/Author-->

					<div class="row mgb10">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE/SAVE SUBTOPIC PAGE</button>
							</div>
						</div>
					</div>

				</form>
				{include file="/core/back/viewfeedlistinglist.tpl"}
			</div>
			{$WordCounterEmbed}
		</div>
	</div>
{/strip}