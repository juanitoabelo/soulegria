<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:23:44
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsearchtopicgroup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:635909015cca0050055429-26959723%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f1c76657513674d3ac144223b2187bda5999efdc' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsearchtopicgroup.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '635909015cca0050055429-26959723',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <h3 id='mn-subhd-h3' class='fntsz22'>Edit: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</span></h3>
	</div>
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div class='pos-rel' id='ListingDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchlisting","outer_content",1,"",0);'>
				<input form='EditForm' type='hidden' id='TopicGroupID' name='TopicGroupID' value='<?php echo $_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID'];?>
' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='edittopicgroup' />

        <!--=====TOPIC URL=====-->
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label form='EditForm' for="TopicGroupURL" class='hidden-xs hidden-sm'>Topic Page URL</label>
              <label form='EditForm' for="TopicGroupURL" class='hidden-md hidden-lg'>View Your Topic Page</label>
              <span class='fntsz14 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchTopicGroup/<?php echo $_smarty_tpl->getVariable('groupDetails')->value['DomainKey'];?>
/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Page</i><a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchTopicGroup/<?php echo $_smarty_tpl->getVariable('groupDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span>
              <span class='fntsz14 form-control hidden-md hidden-lg'>Preview Topic Page <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchTopicGroup/<?php echo $_smarty_tpl->getVariable('groupDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span>
            </div>
          </div>
        </div><!--/Topic URL-->

        <!--=====Topic TITLE=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditGroupName" class="mgb10"><span class="emph vertalignm">Topic Title</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminTopicTitle')->value;?>

              </label>
              <input form='EditForm' name='EditGroupName' id='EditGroupName' pattern='[^~@_{}[\]\<>/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' maxlength='75' minlength='10' value='<?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
' />
						</div>
					</div>
				</div><!--/Topic Title-->
        <hr class="hr20" />

        <!--=====TOPIC CONTENT=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditGroupDesc" class="mgb10">
                <span class="emph vertalignm">
                  <?php if ($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section1
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section1
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section1
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section1
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section1
                  <?php }else{ ?>
                  <?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>

                  <?php }?> (Section One)
                </span>
                <?php echo $_smarty_tpl->getVariable('TipAdminTopicContent')->value;?>

              </label>
							<textarea form='EditForm' id='EditGroupDesc' name='EditGroupDesc' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupDesc'];?>
</textarea>
						</div>
					</div>
				</div>

        <!-- Update/Save Button -->
				<div class="row mgb30">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE PROGRESS</button>
						</div>
					</div>
				</div>

        <hr class="hr10" />

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditSection2" class="mgb10">
                <span class="emph vertalignm">
                  <?php if ($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section2
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section2
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section2
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section2
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section2
                  <?php }else{ ?>
                  <?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>

                  <?php }?> (Section Two)
                </span>
              </label>
							<textarea form='EditForm' id='EditSection2' name='EditSection2' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('groupDetails')->value['Section2'];?>
</textarea>
						</div>
					</div>
				</div>

        <!-- Update/Save Button -->
				<div class="row mgb30">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE PROGRESS</button>
						</div>
					</div>
				</div>

        <hr class="hr10" />
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditSection3" class="mgb10">
                <span class="emph vertalignm">
                  <?php if ($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section3
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section3
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section3
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section3
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section3
                  <?php }else{ ?>
                  <?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>

                  <?php }?> (Section Three)
                </span>
              </label>
							<textarea form='EditForm' id='EditSection3' name='EditSection3' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('groupDetails')->value['Section3'];?>
</textarea>
						</div>
					</div>
				</div>

        <!-- Update/Save Button -->
				<div class="row mgb30">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE PROGRESS</button>
						</div>
					</div>
				</div>

        <hr class="hr10" />
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditSection4" class="mgb10">
                <span class="emph vertalignm">
                  <?php if ($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section4
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section4
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section4
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section4
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section4
                  <?php }else{ ?>
                  <?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>

                  <?php }?> (Section Four)
                </span>
              </label>
							<textarea form='EditForm' id='EditSection4' name='EditSection4' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('groupDetails')->value['Section4'];?>
</textarea>
						</div>
					</div>
				</div>

        <!-- Update/Save Button -->
				<div class="row mgb30">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE PROGRESS</button>
						</div>
					</div>
				</div>

        <hr class="hr10" />
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb40">
							<label form='EditForm' for="EditSection5" class="mgb10">
                <span class="emph vertalignm">
                  <?php if ($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section5
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section5
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section5
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section5
                  <?php }elseif($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID']==00){?><!-- TopicTitle_TBD -->
                  Topic_Label_SubTitle_Section5
                  <?php }else{ ?>
                  <?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>

                  <?php }?> (Section Five)
                </span>
              </label>
							<textarea form='EditForm' id='EditSection5' name='EditSection5' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('groupDetails')->value['Section5'];?>
</textarea>
						</div>
					</div>
				</div><!--/Topic Content-->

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
          data: {customname: "<?php echo $_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID'];?>
", dirname: "topicgroups"},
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
              <input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='<?php echo $_smarty_tpl->getVariable('groupDetails')->value['FeedImage'];?>
' />
            </div>
          </div>
        </div>

      <div class='row'>
        <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
          <?php if ($_smarty_tpl->getVariable('groupDetails')->value['FeedImage']==''){?><?php echo $_smarty_tpl->getVariable('FeatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
        </div>
        <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
          <a class='' href='<?php if ($_smarty_tpl->getVariable('groupDetails')->value['FeedImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('groupDetails')->value['FeedImage'];?>
<?php }?>' title='' target='_blank'>
          <img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('groupDetails')->value['FeedImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('groupDetails')->value['FeedImage'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
 Image' /></a>
        </div>
      </div><!-- /Featured image -->

      <div class='row mgt10'>
        <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
          <div class='form-group'>
            <button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
          </div>
        </div>
      </div>
      <hr class='mgt40 mgb20' />

        <!--=====AUTHOR=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb20">
							<label form='EditForm' for="EditUserID" class="">Author</label>
							<select form='EditForm' name='EditUserID' class="form-control">
							<option value='0' <?php if ($_smarty_tpl->getVariable('groupDetails')->value['UserID']==0){?>SELECTED<?php }?>>--Select--</option>
							<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('coUserList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
							<option <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('groupDetails')->value['UserID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</option>
							<?php }} ?>
							</select>
						</div>
					</div>
				</div><!--/Author-->

        <!--=====CHOOSE GEOCATEGORY=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb20">
							<label form='EditForm' for="EditSearchCategoryID" class="mgb10 mgt20"><span class="emph vertalignm">Choose a GeoCategory widget for this Topic to display</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminTopicGeo')->value;?>

              </label>
							<select form='EditForm' name='EditSearchCategoryID' class='form-control'>
							<option value='0' <?php if ($_smarty_tpl->getVariable('groupDetails')->value['SearchCategoryID']==0){?>SELECTED<?php }?>>--Select--</option>
							<?php  $_smarty_tpl->tpl_vars['myCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('catList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCat']->key => $_smarty_tpl->tpl_vars['myCat']->value){
?>
							<option <?php if ($_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID']==$_smarty_tpl->getVariable('groupDetails')->value['SearchCategoryID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCat']->value['CategoryName'];?>
</option>
							<?php }} ?>
							</select>
						</div>
					</div>
				</div><!--/Choose GeoCategory-->

        <!-- Update/Save Button -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('groupDetails')->value['GroupName'];?>
</button>
						</div>
					</div>
				</div>
			</form>
      <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>
</div>