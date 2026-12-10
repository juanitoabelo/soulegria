<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:24:16
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsearchtopic.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4149873795cca00708f92d1-11066229%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5b0b253d6053d78aa58ca81b9f53e19bb7c51d54' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsearchtopic.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '4149873795cca00708f92d1-11066229',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/cdp/views/libs/plugins/modifier.replace.php';
?><div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <h3 id='mn-subhd-h3' class='fntsz21'>Edit: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</span></h3>
	</div>
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
" >
		<div class='pos-rel' id='ListingDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchlisting","outer_content",1,"",0);'>
				<input form='EditForm' type='hidden' id='SearchTopicID' name='SearchTopicID' value='<?php echo $_smarty_tpl->getVariable('topicDetails')->value['SearchTopicID'];?>
' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='edittopic' />

        <!--=====SUBTOPIC URL=====-->
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label form='EditForm' for="TopicURL" class='hidden-xs hidden-sm'>SubTopic URL</label>
              <label form='EditForm' for="TopicURL" class='hidden-md hidden-lg'>View Your SubTopic</label>
              <span class='fntsz14 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('topicDetails')->value['TopicName'],' ','-');?>
<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Page</i><a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('topicDetails')->value['TopicName'],' ','-');?>
' target='_blank' class='faHlp fa-eye'></a></span>
              <span class='fntsz14 form-control hidden-md hidden-lg'>Preview SubTopic Page <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('topicDetails')->value['TopicName'],' ','-');?>
' target='_blank' class='faHlp fa-eye'></a></span>
            </div>
          </div>
        </div><!--/SubTopic URL-->

        <!--=====SUBTOPIC TITLE=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditTopicName" class=""><span class="emph vertalignm">SubTopic Title</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminSubtopicTitle')->value;?>

              </label>
              <input form='EditForm' name='EditTopicName' id='EditTopicName' pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' maxlength='75' minlength='10' value='<?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
' />
						</div>
					</div>
				</div><!--/SubTopic Title-->
        
        <!--=====SUBTOPIC CONTENT=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb40">
              <hr class="mgt20 mgb20" />
							<label form='EditForm' for="EditTopicDesc" class="mgb10"><span class="emph vertalignm">SubTopic Content</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminSubtopicContent')->value;?>

              </label>
							<textarea form='EditForm' id='EditTopicDesc' name='EditTopicDesc' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicDesc'];?>
</textarea>
						</div>
					</div>
				</div><!--/SubTopic Content-->
				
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
          data: {customname: "<?php echo $_smarty_tpl->getVariable('topicDetails')->value['SearchTopicID'];?>
", dirname: "topics"},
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
        

        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label for="EditFeedImage" class="">Featured Image</label>
              <input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='<?php echo $_smarty_tpl->getVariable('topicDetails')->value['FeedImage'];?>
' />
            </div>
          </div>
        </div>

      <div class='row'>
        <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
          <?php if ($_smarty_tpl->getVariable('topicDetails')->value['FeedImage']==''){?><?php echo $_smarty_tpl->getVariable('FeatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
        </div>
        <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
          <a class='' href='<?php if ($_smarty_tpl->getVariable('topicDetails')->value['FeedImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('topicDetails')->value['FeedImage'];?>
<?php }?>' title='' target='_blank'>
          <img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('topicDetails')->value['FeedImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('topicDetails')->value['FeedImage'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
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
        
        <h3 id='mn-subhd-h3' class='mgb20'>SubTopic Details</h3>

        <!--=====CHOOSE TOPIC=====-->
				<div class="row mgb20">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditTopicGroup" class="mgb10"><span class="emph vertalignm">Choose Topic</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminSubtopicTopic')->value;?>

              </label>
							<select form='EditForm' name='EditTopicGroup' class="form-control">
							<option value='0' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['TopicGroup']==0){?>SELECTED<?php }?>>None</option>
							<?php  $_smarty_tpl->tpl_vars['myGroup'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('groupList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGroup']->key => $_smarty_tpl->tpl_vars['myGroup']->value){
?>
							<option value='<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['TopicGroup']==$_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID']){?>SELECTED<?php }?>><?php echo $_smarty_tpl->tpl_vars['myGroup']->value['GroupName'];?>
</option>
							<?php }} ?>
							</select>
						</div>
					</div>
				</div><!--/Choose Topic-->
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditIsSection1" class="fntsz14">Display Under Topic Section One?</label>
							<select form='EditForm' name='EditIsSection1' class="form-control">
							<option value='0' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection1']==0){?>SELECTED<?php }?>>No</option>
							<option value='1' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection1']==1){?>SELECTED<?php }?>>Yes</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditIsSection2" class="fntsz14">Display Under Topic Section Two?</label>
							<select form='EditForm' name='EditIsSection2' class="form-control">
							<option value='0' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection2']==0){?>SELECTED<?php }?>>No</option>
							<option value='1' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection2']==1){?>SELECTED<?php }?>>Yes</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditIsSection3" class="fntsz14">Display Under Topic Section Three?</label>
							<select form='EditForm' name='EditIsSection3' class="form-control">
							<option value='0' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection3']==0){?>SELECTED<?php }?>>No</option>
							<option value='1' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection3']==1){?>SELECTED<?php }?>>Yes</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditIsSection4" class="fntsz14">Display Under Topic Section Four?</label>
							<select form='EditForm' name='EditIsSection4' class="form-control">
							<option value='0' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection4']==0){?>SELECTED<?php }?>>No</option>
							<option value='1' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection4']==1){?>SELECTED<?php }?>>Yes</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row mgb20">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditIsSection5" class="fntsz14">Display Under Topic Section Five?</label>
							<select form='EditForm' name='EditIsSection5' class="form-control">
							<option value='0' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection5']==0){?>SELECTED<?php }?>>No</option>
							<option value='1' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['IsSection5']==1){?>SELECTED<?php }?>>Yes</option>
							</select>
						</div>
					</div>
				</div>
        
        <!--=====AUTHOR=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb10">
							<label form='EditForm' for="EditUserID" class="">Author</label>
							<select form='EditForm' name='EditUserID' class="form-control">
							<option value='0' <?php if ($_smarty_tpl->getVariable('topicDetails')->value['UserID']==0){?>SELECTED<?php }?>>--Select--</option>
							<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('coUserList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
							<option <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('topicDetails')->value['UserID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</option>
							<?php }} ?>
							</select>
						</div>
					</div>
				</div><!--/Author-->

				<div class="row mgb10">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE/SAVE SUBTOPIC PAGE</button>
						</div>
					</div>
				</div>
			</form>
      <?php $_template = new Smarty_Internal_Template("/core/back/viewfeedlistinglist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
		</div>
    <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

	</div>
</div>
