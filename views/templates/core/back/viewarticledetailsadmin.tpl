{strip}

	<div class="content-box row">

		<div class="col-sm-12">
			<h3 class='fntsz20'>
				Edit: <span class='clr-primary'>{$articleDetails.ArticleTitle|truncate:50}</span>
				<small class="disp-b mgt15 fntsz14 fntsty-i">
					{if $feedListingCount eq 0} Currently NOT listed in any section categories (<a class="clr-success" href="/protected/searcharticleadmin/#FeedListingList">do this now</a>).
					{else} Currently listed in <strong>{$feedListingCount}</strong> section categories.
					{/if}
				</small>
			</h3>

			{if $permissions.deletelisting eq 1}
			<!--== DELETE ARTICLE FORM ==-->
			<div style='position:absolute;right:15px;top:25px'>
				<form class="form form-inline" id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","searcharticle","outer_content",1,"",0);'>
					<input type='hidden' name='SearchArticleID' value='{$articleDetails.SearchArticleID}' />
					<input type='hidden' name='Action' value='delete' />
					{if $articleDetails.IsApproved eq 1}
					<input type='password' name='DelPass' class='form-control form-inline mgr10 mgb0' style='width:200px' placeholder='password = DELETEARTICLE' value='' />
					{else}
					<input type='hidden' name='DelPass' value='DELETEARTICLE' />
					{/if}
					<!-- submit button -->
					<input type='submit' class='btn btn-danger' value='Delete' {if $feedListingCount gte 1} disabled{/if} />
				</form>
				<!-- mask button for (delete article) popup -->
				{if $feedListingCount gte 1}
				<span id="deleteMessage" class="btn btn-danger pos-abs" style="z-index:1;top:0;right:0;width:75px;height:32px" 
				data-title="<i class='fntwgt7 clr-danger'>REQUIRED:</i> Before you can delete this article, you <i class='fntwgt7 clr-danger'>must</i> remove this article from all sections, as well as <i class='fntwgt7 clr-danger'>removing ALL tags..</i><br />Then click &quot;save&quot; (<a class='clr-info' href='/protected/searcharticleadmin/#FeedListingList'>take me there now</a>)." data-location="left-bottom" data-trigger="click" data-opacity="1" data-backcolor="#000" data-textcolor="#fff" data-padding="15" data-width="360">DELETE</span>
				<script type="text/javascript">$("#deleteMessage").LiteTooltip();</script>
				{/if}
			</div>
			{/if}
		</div><!-- /.col -->


		<!--== EDIT ARTICLE FORM ==-->
		<div class="content-box-content col-sm-12">
			<form id='EditArticle' name='EditArticle' onsubmit='return doHelper("EditArticle","SearchArticle","outer_content",1,"",0);'>
				<input form='EditArticle' type='hidden' name='Action' value='edit' />
				<input form='EditArticle' type='hidden' name='SearchArticleID' value='{$articleDetails.SearchArticleID}' />
				<input form='EditArticle' type='hidden' name='IsAdmin' value='1' />
				<input form='EditArticle' type='hidden' id='submitbtn' name='submitbtn' value='publish' />
				{$TipLinkSEOTips}
				
				<!--== ARTICLE URL ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="ArticleURL" class="hidden-xs hidden-sm">Article URL</label>
							<label form='EditArticle' for="ArticleURL" class="hidden-md hidden-lg">View Your Article</label>
							{if $articleDetails.SearchListingID eq 0}
								<span class='fntsz14 form-control hidden-xs hidden-sm'>{$THEFULLURL}FeedItem/{$articleDetails.DomainKey}/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Article</i><a href='{$THEFULLURL}FeedItem/{$articleDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
								<span class='fntsz14 form-control hidden-md hidden-lg'>Preview Article <a href='{$THEFULLURL}FeedItem/{$articleDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
								{else}
								<span class='fntsz14 form-control hidden-xs hidden-sm'>{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleDetails.DomainKey}/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Article</i><a href='{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
								<span class='fntsz14 form-control hidden-md hidden-lg'>Preview Article <a href='{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
							{/if}
						</div>
					</div>
				</div><!--/Article URL-->

				<!--== ARTICLE TITLE ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditArticleTitle" class="mgb10"><span class="emph vertalignm">Article Title</span>
							{$TipAdminArticleTitle}
							</label>
							<input required='' form='EditArticle' type='text' class='text-input form-control' name='EditArticleTitle'  value='{$articleDetails.ArticleTitle}' minlength='8' maxlength='75' />
						</div>
					</div>
				</div><!--/Article Title-->

				<!--== ARTICLE CONTENT ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<hr class="mgt15 mgb10" />
							<label form='EditArticle' for="EditArticleText" class="mgb10"><span class="emph vertalignm">Article Content</span>
								{$TipAdminArticleContentOne}
							</label>
							<textarea form='EditArticle' name='EditArticleText' id='EditArticleText' class='tinymce form-control hgt400'>{$articleDetails.ArticleText}</textarea>
						</div>
					</div>
				</div><!--/Article Content-->

				<!--== FEATURED IMAGE ==-->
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
						data: {customname: "{/literal}{$articleDetails.SearchArticleID}{literal}", dirname: "articles"},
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
							alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured article image. Reduce the file size of your image and try again... Thanks!');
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
								feedImage.value = '/img/search/articles/'+response.file;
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
							<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='{$articleDetails.FeedImage}' />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-xs-9 col-sm-9 col-md-11 col-lg-11">
						{if $articleDetails.FeedImage eq ''}{$FeatImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
					</div>
					<div class="col-xs-4 col-sm-4 col-md-2 col-lg-2">
						<a class='' href='{if $articleDetails.FeedImage eq ''}/rfimg/image-placeholder.png{else}{$articleDetails.FeedImage}{/if}' title='' target='_blank'>
						<img class='featImgPreview' src='{if $articleDetails.FeedImage eq ''}/rfimg/image-placeholder.png{else}{$articleDetails.FeedImage}{/if}' alt='{$articleDetails.ArticleTitle} Image' title='{$articleDetails.ArticleTitle} Image' /></a>
					</div>
				</div><!-- /Featured image -->
				
				<div class="row mgt10">
					<div class="col-sm-12">
						<div class="form-group">
							<button form='EditArticle' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save"
							{if $articleDetails.IsApproved eq 1} onclick="$('#submitbtn').val('save');"{/if}>UPDATE IMAGE</button>
						</div>
					</div>
				</div>

				<hr class="mgt40 mgb20" />

				<!--== ARTICLE CONTENT (PAGE TWO) ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mgb40">
							<label form='EditArticle' for="EditPage2" class="mgb10 mgt5"><span class="emph vertalignm">Article Content (Page Two)</span>
								{$TipAdminArticleContentTwo}
							</label>
							<textarea form='EditArticle' name='EditPage2' id='EditPage2' class='tinymce form-control hgt300'>{$articleDetails.Page2}</textarea>
						</div>
					</div>
				</div><!--/Article Content (Page Two)-->
				
				<!--== ARTICLE DETAILS ==-->
				<h3 class='mgb20'>Article Details</h3>

				<!--== AUTHOR ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditUserID" class="">Author</label>
							<select form='EditArticle' class="form-control" name="EditUserID">
							<option {if $articleDetails.UserID eq 0}SELECTED{/if} value='0'></option>
							{foreach from=$userList item=myUser}
							<option {if $articleDetails.UserID eq $myUser.UserID}SELECTED{/if} value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName} ({$myUser.EmailAddress})</option>
							{/foreach}
							</select>
						</div>
					</div>
				</div><!--/Author-->

				<!--== META DESCRIPTION ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditMetaDesc" class="">Meta Description <span class="fntsz13">(Leave blank for auto)</span>
								{$TipAdminPagesDescrip}
							</label>
							<input form='EditArticle' type='text' class='text-input form-control' id='EditMetaDesc' name='EditMetaDesc' value='{$articleDetails.MetaDesc}' maxlength='166' placeholder='The description or call-to-action for the article, which displays below the url in search engine results pages. Notice this description is precisely 164 characters.'/>
						</div>
					</div>
				</div><!--/Meta Description-->

				<!--== TAGS ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditTags" class="">Tags <span class="fntsz13">(Comma separated)</span>
								{$TipAdminArticleTags}
							</label>
							<input form='EditArticle' type='text' class='text-input form-control' id='EditTags' name='EditTags' value='{$articleDetails.Tags}' placeholder='keyword, keyword two, this is keyword three'/>
						</div>
					</div>
				</div><!--/Tags-->

				<!--== CANONICAL TAG ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditCanon" class="">
								Canonical tag:
								<span class="fntsz13"> If using/copying content from an existing webpage, cite your source here (Use: <span class="clr-danger">&lt;link</span> href=&quot;<span class="clr-primary">SourceURLGoesHere</span>&quot; rel=&quot;canonical&quot; <span class="clr-danger">&sol;&gt;</span> - otherwise, leave blank)
								</span>
								{$TipAdminArticleCanon}
							</label>
							<input form='EditArticle' type='text' class='text-input form-control' id='EditCanon' name='EditCanon' value='{$articleDetails.Canon}' placeholder='<link href="SourceURLGoesHere" rel="canonical" />'/>
						</div>
					</div>
				</div><!--/Canonical-->

				{*!----- blocked content -------
				<!--== SPONSOR ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditSearchListingID" class="">Sponsor</label>
							<select form='EditArticle' class="form-control" name="EditSearchListingID">
							<option {if $articleDetails.SearchListingID eq 0}SELECTED{/if} value='0'>No Sponsor</option>
							{foreach from=$listingList item=myList}
							<option {if $articleDetails.SearchListingID eq $myList.SearchListingID}SELECTED{/if} value='{$myList.SearchListingID}'>{$myList.ListingTitle}</option>
							{/foreach}
							</select>
						</div>
					</div>
				</div>
				-------------------------------------!*}

				<hr class="mgt20 mgb10" />

				<!--== PERMISSION/ADMIN SETTINGS ==-->
				<h3>Permission/Admin Settings {$TipAdminArticleApproved}</h3>

				<!--== APPROVED? ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditIsApproved" class="">Approved?</label>
							<select form='EditArticle' class="form-control" name="EditIsApproved">
							<option {if $articleDetails.IsApproved eq 0}SELECTED{/if} value='0'>No</option>
							<option {if $articleDetails.IsApproved eq 1}SELECTED{/if} value='1'>Yes</option>
							</select>
						</div>
					</div>
				</div>

				<!--== REJECTED? ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditIsRejected" class="">Rejected?</label>
							<select form='EditArticle' class="form-control" name="EditIsRejected">
							<option {if $articleDetails.IsRejected eq 0}SELECTED{/if} value='0'>No</option>
							<option {if $articleDetails.IsRejected eq 1}SELECTED{/if} value='1'>Yes</option>
							</select>
						</div>
					</div>
				</div>

				{*!----- blocked content -------
				<!--== APPLIED? ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditIsApproved" class="">Applied?</label>
							<select form='EditArticle' class="form-control" name="EditIsApplied">
							<option {if $articleDetails.IsApplied eq 0}SELECTED{/if} value='0'>No</option>
							<option {if $articleDetails.IsApplied eq 1}SELECTED{/if} value='1'>Yes</option>
							</select>
						</div>
					</div>
				</div>
				-------------------------------------!*}

				{*!----- blocked content -------
				<!--== FEEDBACK ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditArticleFeedback" class="">Feedback</label>
							<textarea form='EditArticle' class="form-control" id='EditArticleFeedback' name='EditArticleFeedback'>{$articleDetails.ArticleFeedback}</textarea>
						</div>
					</div>
				</div>
				-------------------------------------!*}

				{*!----- blocked content -------
				<!--== FEED QUOTE ==-->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditArticle' for="EditFeedQuote" class="">Feed Quote</label>
							<input form='EditArticle' type='text' class='text-input form-control' id='EditFeedQuote' name='EditFeedQuote' value='{$articleDetails.FeedQuote}' />
						</div>
					</div>
				</div>
				-------------------------------------!*}

				<div class="row mgt10 mgb10">
					<div class="col-sm-12">
						<div class="form-group">
							<button form='EditArticle' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save"
							{if $articleDetails.IsApproved eq 1} onclick="$('#submitbtn').val('save');"{/if}>UPDATE/SAVE ARTICLE</button>
							{*!----- blocked content -------
							<button form='EditArticle' type='submit' class="btn btn-primary form-inline pull-right mgr6" name='preview' value='Preview' onclick='$("#submitbtn").val("preview");' >Preview</button>
							<button form='EditArticle' class="btn btn-success pull-left mgt10 mgl20 fntsz14 fntwgt5" type='submit' name="publish" value="Publish" onclick="$('#submitbtn').val('publish');">PUBLISH</button>
							-------------------------------------!*}
						</div>
					</div>
				</div>

			</form>
			{include file="/core/back/viewfeedlistinglist.tpl"}
			{$WordCounterEmbed}
		</div>
	</div>
{/strip}