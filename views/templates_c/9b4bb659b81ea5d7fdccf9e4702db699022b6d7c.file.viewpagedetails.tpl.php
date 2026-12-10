<?php /* Smarty version Smarty3-RC3, created on 2019-04-11 01:03:04
         compiled from "/var/www/html/cdp/views/templates//core/back/viewpagedetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19174295195caee6a80d72f7-25894916%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9b4bb659b81ea5d7fdccf9e4702db699022b6d7c' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewpagedetails.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '19174295195caee6a80d72f7-25894916',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <h3 id='mn-subhd-h3' class='fntsz22'>Edit: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
</span></h3>
		<?php if ($_smarty_tpl->getVariable('permissions')->value['deletelisting']==1){?>
		<div style='position:absolute;right:15px;top:20px;'>
			<form class='form form-inline' id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","page","outer_content",1,"",0);'>
				<input form='DeleteForm' type='hidden' name='PageID' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageID'];?>
' />
				<input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0 wdt80' placeholder='password' value='' title='Password = DELETEPAGE' />
				<input form='DeleteForm' type='hidden' name='Action' value='delete' title='Password = DELETEPAGE' />
				<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' />
			</form>
		</div>
		<?php }?>
	</div>
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<form id='EditPage' name='EditPage' onsubmit='return doHelper("EditPage","Page","outer_content",1,"",0);'>
			<input form='EditPage' type='hidden' name='Action' value='edit' />
			<input form='EditPage' type='hidden' name='PageID' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageID'];?>
' />
      <?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>

    
      <!--=====PAGE URL=====-->
      <div class="row">
        <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
          <div class="form-group">
            <label form='EditPage' for="PageURL" class='hidden-xs hidden-sm'>Page URL</label>
            <label form='EditPage' for="PageURL" class='hidden-md hidden-lg'>View Your Page</label>
            <span class='fntsz14 form-control hidden-xs hidden-sm'>
							<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
<?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?>f/<?php echo $_smarty_tpl->getVariable('pageDetails')->value['DomainKey'];?>
/<?php }?>
							<span class='pdl6 pdr6'>&ndash;</span>
							<i class='fntsz13 pdr1'>Preview Page</i>
							<a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
<?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?>f/<?php echo $_smarty_tpl->getVariable('pageDetails')->value['DomainKey'];?>
/<?php }?>" target="_blank" class="faHlp fa-eye"></a>
						</span>
            <span class="fntsz14 form-control hidden-md hidden-lg">
							Preview Page <a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
<?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?>f/<?php echo $_smarty_tpl->getVariable('pageDetails')->value['DomainKey'];?>
/<?php }?>" target="_blank" class="faHlp fa-eye"></a>
						</span>
          </div>
        </div>
      </div><!--/Page URL-->
        
        <!--=====PAGE TITLE=====-->
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label form='EditPage' for="EditPageTitle" class=""><span class="emph vertalignm">Page Title</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesTitle')->value;?>

              </label>
              <input form='EditPage' name='EditPageTitle' pattern='[^~@_{}[\]\<>/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
' maxlength='75' minlength='4' />
            </div>
          </div>
        </div><!--/Page Title-->
        <hr class="mgt20 mgb20" />
        
       <?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?>
			 <!--=====PAGE CONTENT=====-->
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group mgb40">
              <label form='EditPage' for="EditPageHTML" class=""><span class='strongLabel'>Page Content <!--<a href='/buildpage/'>Page Builder</a>--></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesContent')->value;?>

              </label>
              <textarea form='EditPage' name='EditPageHTML' id='EditPageHTML' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageHTML'];?>
</textarea>
            </div>
          </div>
        </div><!--/Page Content-->
        <?php }?>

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
          feedImage = document.getElementById('EditHeadImage');
          var uploader = new ss.SimpleUpload({
          button: btn,
          url: '/ajax/adminuploader.php',
          progressUrl: '/ajax/adminuploadprogress.php',
          name: 'uploadfile',
          data: {customname: "<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageID'];?>
", dirname: "pages"},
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
          if (response.msg)  {
          errBox.innerHTML = response.msg;
          } else {
          errBox.innerHTML = 'Unable to upload file';
          }
          }
          }
          });
        </script>
        

        <!-- Featured image -->
  			<div class='row'>
				<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
					<div class='form-group'>
						<label for='EditHeadImage' class=''>Featured Image</label>
						<input type='text' class='text-input form-control' id='EditHeadImage' name='EditHeadImage' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
' />
					</div>
				</div>
			</div>
        
      <div class='row'>
        <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
          <?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']==''){?><?php echo $_smarty_tpl->getVariable('FeatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
        </div>
        <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
          <a class='' href='<?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
<?php }?>' title='' target='_blank'>
          <img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
 Image' /></a>
        </div>
      </div><!-- /Featured image -->

      <div class='row mgt10'>
        <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
          <div class='form-group'>
            <button form='EditPage' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
          </div>
        </div>
      </div>
      <hr class='mgt40 mgb20' />
        
        <h3 id='mn-subhd-h3' class='mgb20'>Page Details</h3>
        
        <!--=====AUTHOR=====-->
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label form='EditPage' for="EditUserID" class="mgb10"><span class="emph vertalignm">Author</span></label>
              <select form='EditPage' class="form-control" name="EditCreatedBy">
              <option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['CreatedBy']==0){?>SELECTED<?php }?> value='0'></option>
              <?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
              <option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['CreatedBy']==$_smarty_tpl->tpl_vars['myUser']->value['UserID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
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
              <label form='EditPage' for="EditMetaDesc" class="mgb10"><span class="emph vertalignm">Meta Description</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesDescrip')->value;?>

              </label>
              <input form='EditPage' required='' type='text' class='text-input form-control' name='EditMetaDesc' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['MetaDesc'];?>
' maxlength='164' placeholder='The description or call-to-action for the article, which displays below the url in search engine results pages. Notice this description is precisely 164 characters.' maxlength='165' minlength='60' />
            </div>
          </div>
        </div><!--/Meta Description-->

        <!--=====ADD SCRIPTS/STYLES=====-->
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label form='EditPage' for="EditOtherTags" class="mgb10">
								<span class="emph vertalignm">Add CSS/Scripts to Document &lt;head&gt; Section</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesParam')->value;?>

              </label>
              <textarea form='EditPage' name='EditOtherTags' id='EditOtherTags' class='form-control hgt200'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['OtherTags'];?>
</textarea>
            </div>
          </div>
        </div><!--/Add Scripts/Styles-->
	
				<?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?>
				<div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label form='EditPage' for="EditLayout" class="mgb10"><span class="emph vertalignm">Layout</span>
              </label>
              <select class="form-control" name="EditLayout">
	    			<option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']=='bodypage.tpl'){?>SELECTED<?php }?> value='bodypage.tpl'>Two Column</option>
					<option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']=='bodypagefullwidth.tpl'){?>SELECTED<?php }?> value='bodypagefullwidth.tpl'>Full Width</option>
	    		</select>
            </div>
          </div>
        </div>
			<?php }else{ ?>
    
    	<div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group mgb40">
              <label form='EditPage' for="EditBlock1" class=""><span class='strongLabel'>Section #1 - Image Slider <!--<a href='/buildpage/'>Page Builder</a>--></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesContent')->value;?>

              </label>
              <textarea form='EditPage' name='EditBlock1' id='EditBlock1' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block1'];?>
</textarea>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group mgb40">
              <label form='EditPage' for="EditBlock2" class=""><span class='strongLabel'>Section #2 - Feature Boxes <!--<a href='/buildpage/'>Page Builder</a>--></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesContent')->value;?>

              </label>
              <textarea form='EditPage' name='EditBlock2' id='EditBlock2' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block2'];?>
</textarea>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group mgb40">
              <label form='EditPage' for="EditBlock3" class=""><span class='strongLabel'>Section #3 - Nav-Tab Box <!--<a href='/buildpage/'>Page Builder</a>--></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesContent')->value;?>

              </label>
              <textarea form='EditPage' name='EditBlock3' id='EditBlock3' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block3'];?>
</textarea>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group mgb40">
              <label form='EditPage' for="EditBlock4" class=""><span class='strongLabel'>Section #4 - Testimonials Slider <!--<a href='/buildpage/'>Page Builder</a>--></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesContent')->value;?>

              </label>
              <textarea form='EditPage' name='EditBlock4' id='EditBlock4' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block4'];?>
</textarea>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group mgb40">
              <label form='EditPage' for="EditBlock5" class=""><span class='strongLabel'>Section #5 - Call-to-Action Row <!--<a href='/buildpage/'>Page Builder</a>--></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminPagesContent')->value;?>

              </label>
              <textarea form='EditPage' name='EditBlock5' id='EditBlock5' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block5'];?>
</textarea>
            </div>
          </div>
        </div>
    <?php }?>
        
        <!--=====PAGE STATUS=====
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label form='EditPage' for="EditPageStatus" class="">Status</label>
              <select form='EditPage' class="form-control" name="EditPageStatus">
              <option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['PageStatus']=='Active'){?>SELECTED<?php }?> value='Active'>Active</option>
              <option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['PageStatus']=='404'){?>SELECTED<?php }?> value='404'>404</option>
              </select>
            </div>
          </div>
        </div><!--/Page Status-->
        
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <button form='EditPage' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
</button>
            </div>
          </div>
        </div>
    </form>
    <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

	</div>
</div>
