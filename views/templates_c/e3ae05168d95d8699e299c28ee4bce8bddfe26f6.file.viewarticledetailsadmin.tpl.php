<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:21:50
         compiled from "/var/www/html/cdp/views/templates//core/back/viewarticledetailsadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16438884665cc9ffdeecc234-54345566%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e3ae05168d95d8699e299c28ee4bce8bddfe26f6' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewarticledetailsadmin.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '16438884665cc9ffdeecc234-54345566',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3' class='fntsz22'>Edit: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
</span></h3>

		<?php if ($_smarty_tpl->getVariable('permissions')->value['deletelisting']==1){?>
		<div style='position:absolute;right:15px;top:20px;'>
			<form class="form form-inline" id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","searcharticle","outer_content",1,"",0);'>
				<input form='DeleteForm' type='hidden' name='SearchArticleID' value='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['SearchArticleID'];?>
' title='Password = DELETEARTICLE' />
				<?php if ($_smarty_tpl->getVariable('articleDetails')->value['IsApproved']==1){?>
				<input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0 wdt80' placeholder='password' value='' title='Password = DELETEARTICLE' />
				<?php }else{ ?>
				<input form='DeleteForm' type='hidden' name='DelPass' value='DELETEARTICLE' />
				<?php }?>
				<input form='DeleteForm' type='hidden' name='Action' value='delete' title='Password = DELETEARTICLE' />
				<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' title='Password = DELETEARTICLE' />
			</form>
		</div>
		<?php }?>
	</div>
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<form id='EditArticle' name='EditArticle' onsubmit='return doHelper("EditArticle","SearchArticle","outer_content",1,"",0);'>
			<input form='EditArticle' type='hidden' name='Action' value='edit' />
			<input form='EditArticle' type='hidden' name='SearchArticleID' value='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['SearchArticleID'];?>
' />
			<input form='EditArticle' type='hidden' name='IsAdmin' value='1' />
			<input form='EditArticle' type='hidden' id='submitbtn' name='submitbtn' value='publish' />
      <?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>

      
      <!--=====ARTICLE URL=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="ArticleURL" class="hidden-xs hidden-sm">Article URL</label>
            <label form='EditArticle' for="ArticleURL" class="hidden-md hidden-lg">View Your Article</label>
            <?php if ($_smarty_tpl->getVariable('articleDetails')->value['SearchListingID']==0){?>
              <span class='fntsz14 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Article</i><a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span>
              <span class='fntsz14 form-control hidden-md hidden-lg'>Preview Article <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span>
              <?php }else{ ?>
              <span class='fntsz14 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Article</i><a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span>
              <span class='fntsz14 form-control hidden-md hidden-lg'>Preview Article <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span>
            <?php }?>
					</div>
				</div>
			</div><!--/Article URL-->

      <!--=====ARTICLE TITLE=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditArticleTitle" class="mgb10"><span class="emph vertalignm">Article Title</span>
            <?php echo $_smarty_tpl->getVariable('TipAdminArticleTitle')->value;?>

            </label>
            <input pattern='[^~@_{}[\]\<>/|]+' required='' form='EditArticle' type='text' class='text-input form-control' name='EditArticleTitle' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' value='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
' maxlength='75' minlength='10' />
					</div>
				</div>
			</div><!--/Article Title-->

      <!--=====ARTICLE CONTENT=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group mgb40">
            <hr class="mgt15 mgb10" />
						<label form='EditArticle' for="EditArticleText" class="mgb10"><span class="emph vertalignm">Article Content</span>
              <?php echo $_smarty_tpl->getVariable('TipAdminArticleContentOne')->value;?>

            </label>
						<textarea form='EditArticle' name='EditArticleText' id='EditArticleText' class='tinymce form-control hgt400'><?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleText'];?>
</textarea>
					</div>
				</div>
			</div><!--/Article Content-->

      <!--=====FEATURED IMAGE=====-->
      <?php echo $_smarty_tpl->getVariable('FeaturedImageUploadButton')->value;?>


      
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
        data: {customname: "<?php echo $_smarty_tpl->getVariable('articleDetails')->value['SearchArticleID'];?>
", dirname: "articles"},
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
        if (response.msg)  {
        errBox.innerHTML = response.msg;
        } else {
        errBox.innerHTML = 'Unable to upload file';
        }
        }
        }
        });
      </script>
      

  			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label for="EditFeedImage" class="">Featured Image</label>
						<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['FeedImage'];?>
' />
					</div>
				</div>
			</div>

      <div class="row">
        <div class="col-xs-9 col-sm-9 col-md-11 col-lg-11">
          <?php if ($_smarty_tpl->getVariable('articleDetails')->value['FeedImage']==''){?><?php echo $_smarty_tpl->getVariable('FeatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
        </div>
        <div class="col-xs-4 col-sm-4 col-md-2 col-lg-2">
          <a class='' href='<?php if ($_smarty_tpl->getVariable('articleDetails')->value['FeedImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('articleDetails')->value['FeedImage'];?>
<?php }?>' title='' target='_blank'>
          <img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('articleDetails')->value['FeedImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('articleDetails')->value['FeedImage'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
 Image' /></a>
        </div>
      </div><!-- /Featured image -->
      
      <div class="row mgt10">
        <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
          <div class="form-group">
            <button form='EditArticle' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">UPDATE IMAGE</button>
          </div>
        </div>
      </div>
      <hr class="mgt40 mgb20" />

      <!--=====ARTICLE CONTENT (PAGE TWO)=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group mgb40">
						<label form='EditArticle' for="EditPage2" class="mgb10 mgt5"><span class="emph vertalignm">Article Content (Page Two)</span>
              <?php echo $_smarty_tpl->getVariable('TipAdminArticleContentTwo')->value;?>

            </label>
						<textarea form='EditArticle' name='EditPage2' id='EditPage2' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('articleDetails')->value['Page2'];?>
</textarea>
					</div>
				</div>
			</div><!--/Article Content (Page Two)-->
      
      <!--=====ARTICLE DETAILS=====-->
      <h3 id='mn-subhd-h3' class='mgb20'>Article Details</h3>

      <!--=====AUTHOR=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditUserID" class="">Author</label>
						<select form='EditArticle' class="form-control" name="EditUserID">
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['UserID']==0){?>SELECTED<?php }?> value='0'></option>
						<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['UserID']==$_smarty_tpl->tpl_vars['myUser']->value['UserID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myUser']->value['EmailAddress'];?>
)</option>
						<?php }} ?>
						</select>
					</div>
				</div>
			</div><!--/Author-->

      <!--=====META DESCRIPTION=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditMetaDesc" class="">Meta Description <span class="fntsz13">(Leave blank for auto)</span>
              <?php echo $_smarty_tpl->getVariable('TipAdminPagesDescrip')->value;?>

            </label>
						<input form='EditArticle' type='text' class='text-input form-control' id='EditMetaDesc' name='EditMetaDesc' value='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['MetaDesc'];?>
' maxlength='164' placeholder='The description or call-to-action for the article, which displays below the url in search engine results pages. Notice this description is precisely 164 characters.'/>
					</div>
				</div>
			</div><!--/Meta Description-->

      <!--=====TAGS=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditTags" class="">Tags <span class="fntsz13">(Comma separated)</span>
              <?php echo $_smarty_tpl->getVariable('TipAdminArticleTags')->value;?>

            </label>
						<input form='EditArticle' type='text' class='text-input form-control' id='EditTags' name='EditTags' value='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['Tags'];?>
' placeholder='keyword, keyword two, this is keyword three'/>
					</div>
				</div>
			</div><!--/Tags-->

      <!--=====CANONICAL TAG=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditCanon" class="">Canonical tag <span class="fntsz13">(Leave blank for auto or Use: &lt;link href=&ldquo;Source URL&rdquo; rel=&ldquo;canonical&rdquo; &sol;&gt;)</span>
              <?php echo $_smarty_tpl->getVariable('TipAdminArticleCanon')->value;?>

            </label>
						<input form='EditArticle' type='text' class='text-input form-control' id='EditCanon' name='EditCanon' value='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['Canon'];?>
' placeholder='<link href=&ldquo;Source URL&rdquo; rel=&ldquo;canonical&rdquo; />'/>
					</div>
				</div>
			</div><!--/Canonical-->

      <!--=====SPONSOR=====
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditSearchListingID" class="">Sponsor</label>
						<select form='EditArticle' class="form-control" name="EditSearchListingID">
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['SearchListingID']==0){?>SELECTED<?php }?> value='0'>No Sponsor</option>
						<?php  $_smarty_tpl->tpl_vars['myList'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('listingList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myList']->key => $_smarty_tpl->tpl_vars['myList']->value){
?>
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['SearchListingID']==$_smarty_tpl->tpl_vars['myList']->value['SearchListingID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myList']->value['SearchListingID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myList']->value['ListingTitle'];?>
</option>
						<?php }} ?>
						</select>
					</div>
				</div>
			</div><!--/Sponsor-->
      <!--/Article Details-->

      <!--=====PERMISSION/ADMIN SETTINGS=====-->
      <hr class="mgt20 mgb10" />
			<h3 id='mn-subhd-h3'>Permission/Admin Settings <?php echo $_smarty_tpl->getVariable('TipAdminArticleApproved')->value;?>
</h3>
      
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditIsApproved" class="">Approved?</label>
						<select form='EditArticle' class="form-control" name="EditIsApproved">
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['IsApproved']==0){?>SELECTED<?php }?> value='0'>No</option>
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['IsApproved']==1){?>SELECTED<?php }?> value='1'>Yes</option>
						</select>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditIsRejected" class="">Rejected?</label>
						<select form='EditArticle' class="form-control" name="EditIsRejected">
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['IsRejected']==0){?>SELECTED<?php }?> value='0'>No</option>
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['IsRejected']==1){?>SELECTED<?php }?> value='1'>Yes</option>
						</select>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditIsApproved" class="">Applied?</label>
						<select form='EditArticle' class="form-control" name="EditIsApplied">
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['IsApplied']==0){?>SELECTED<?php }?> value='0'>No</option>
						<option <?php if ($_smarty_tpl->getVariable('articleDetails')->value['IsApplied']==1){?>SELECTED<?php }?> value='1'>Yes</option>
						</select>
					</div>
				</div>
			</div>
      
      <!--
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditArticleFeedback" class="">Feedback</label>
						<textarea form='EditArticle' class="form-control" id='EditArticleFeedback' name='EditArticleFeedback'><?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleFeedback'];?>
</textarea>
					</div>
				</div>
			</div><!--/Permission/Admin Settings-->
      
      <!--
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditArticle' for="EditFeedQuote" class="">Feed Quote</label>
						<input form='EditArticle' type='text' class='text-input form-control' id='EditFeedQuote' name='EditFeedQuote' value='<?php echo $_smarty_tpl->getVariable('articleDetails')->value['FeedQuote'];?>
' />
					</div>
				</div>
			</div>
      -->
      
			<div class="row mgt10 mgb10">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<button form='EditArticle' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save" onclick=\'$("#submitbtn").val("save");\'>UPDATE/SAVE ARTICLE</button>
            <!--
						<button form='EditArticle' type='submit' class="btn btn-primary form-inline pull-right mgr6" name='preview' value='Preview' onclick='$("#submitbtn").val("preview");' >Preview</button>
						<button form='EditArticle' type='submit' class="btn btn-primary form-inline pull-right mgr6" name='publish' value='Publish' onclick='$("#submitbtn").val("publish");' >Publish</button>
            -->
					</div>
				</div>
			</div>
		</form>
		<?php $_template = new Smarty_Internal_Template("/core/back/viewfeedlistinglist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
    <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

	</div>
</div>
