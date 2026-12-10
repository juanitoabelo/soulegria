<?php /* Smarty version Smarty3-RC3, created on 2023-12-11 16:22:32
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewpagedetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:209794234657799b85bdec6-11305948%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0bb7d5d7694bb2ae4d3facbf36124c2274db9f1d' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewpagedetails.tpl',
      1 => 1696912414,
    ),
  ),
  'nocache_hash' => '209794234657799b85bdec6-11305948',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
?><div class="content-box row"><div class="col-sm-12"><h3 id='mn-subhd-h3' class='fntsz22'>Edit:<?php if ($_smarty_tpl->getVariable('pageDetails')->value['PageID']==8){?><span class='clr-primary'> Home Page <small>(<?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageDetails')->value['PageTitle'],40,true);?>
)</small></span><?php }else{ ?><span class='clr-primary'> <?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageDetails')->value['PageTitle'],50,true);?>
</span><?php }?></h3><?php if (($_smarty_tpl->getVariable('permissions')->value['deletelisting']==1)&&$_smarty_tpl->getVariable('pageDetails')->value['PageID']!=8){?><div style='position:absolute;right:15px;top:20px;'><form class='form form-inline' id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","page","outer_content",1,"",0);'><input form='DeleteForm' type='hidden' name='PageID' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageID'];?>
' /><input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0' value='' placeholder='password = DELETEPAGE' style='width:180px' /><input form='DeleteForm' type='hidden' name='Action' value='delete' /><input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' title='Password = DELETEPAGE' /></form></div><?php }?></div><div class="content-box-content col-sm-12"><form id='EditPage' name='EditPage' onsubmit='return doHelper("EditPage","Page","outer_content",1,"",0);'><input form='EditPage' type='hidden' name='Action' value='edit' /><input form='EditPage' type='hidden' name='PageID' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageID'];?>
' /><?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
<!--== Page URL ==--><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditPage' for="PageURL" class='hidden-xs hidden-sm'><span class="strongLabel">Page URL</span></label><label form='EditPage' for="PageURL" class='hidden-md hidden-lg'><span class="strongLabel">View Your Page</span></label><span class='fntsz14 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
<?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?>f/<?php echo $_smarty_tpl->getVariable('pageDetails')->value['DomainKey'];?>
/<?php }?><span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Page</i><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
<?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?>f/<?php echo $_smarty_tpl->getVariable('pageDetails')->value['DomainKey'];?>
/<?php }?>" target="_blank" class="faHlp fa-eye"></a></span><span class="fntsz14 form-control hidden-md hidden-lg">Preview Page <a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
<?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?>f/<?php echo $_smarty_tpl->getVariable('pageDetails')->value['DomainKey'];?>
/<?php }?>" target="_blank" class="faHlp fa-eye"></a></span></div></div></div><!--== Page Title ==--><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditPage' for="EditPageTitle" class=""><span class="strongLabel">Page Title</span><?php echo $_smarty_tpl->getVariable('TipAdminPagesTitle')->value;?>
</label><input form='EditPage' name='EditPageTitle' required='' type='text' class='text-input form-control'  value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
' maxlength='75' /></div></div></div><?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditPage' for="EditHeadText1" class=""><span class="strongLabel">Subtitle</span><small class="fntsty-i"> *This is the text "blurb" found above the page heading;<span class="clr-danger"> *36 character max</span></small></label><input form='EditPage' name='EditHeadText1' id='EditHeadText1' type='text' class='text-input form-control' minlength='5'  maxlength='36' placeholder='Let Us Present [Your Company Name]' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadText1'];?>
' /></div></div></div><?php }?><hr class="mgt20 mgb30" /><!--== Page Content (for foundation page - not home page) ==--><?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?><div class="row"><div class="col-sm-12"><div class="form-group mgb40"><label form='EditPage' for="EditPageHTML" class=""><span class="strongLabel">Page Content (section #1)</span><small class=""> *This will be placed at top, above the "call-to-action"</small><?php echo $_smarty_tpl->getVariable('TipAdminPagesContent')->value;?>
</label><textarea form='EditPage' name='EditPageHTML' id='EditPageHTML' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageHTML'];?>
</textarea></div></div></div><!--== Page Call-to-Action Section ==--><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditPage' for="EditHeadText2" class=""><span class="strongLabel">CTA Section - Description</span><small class="fntsty-i"> *This will be placed in the call-to-action section (leave blank for no CTA);<span class="clr-danger"> *75 character max</span></small></label><input name='EditHeadText2' id='EditHeadText2' type='text' class='text-input form-control' maxlength='75'placeholder='Looking for a top business consultant? Look no further!' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadText2'];?>
' /></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditPage' for="EditBlock3" class=""><span class="strongLabel">CTA Section - Button Text</span><small class="fntsty-i"> *This will be placed in the call-to-action button;<span class="clr-danger"> *20 character max</span></small></label><input name='EditBlock3' id='EditBlock3' type='text' class='text-input form-control' maxlength='20'placeholder='Get a Free Quote' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block3'];?>
' /></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group mgb30"><label form='EditPage' for="EditBlock4" class=""><span class="strongLabel">CTA Section - Button Link/URL</span><small class="fntsty-i"> *This is the link/url for the call-to-action button;<span class="clr-danger"> *ALL three CTA fields must be completed for CTA to display.</span></small></label><input name='EditBlock4' id='EditBlock4' type='url' class='text-input form-control'placeholder='http://www.example.com/free-quote/' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block4'];?>
' /></div></div></div><!--== Page Content (section #2) ==--><div class="row"><div class="col-sm-12"><div class="form-group mgb40"><label form='EditPage' for="EditBlock2" class=""><span class="strongLabel">Page Content (section #2)</span><small class=""> *This will be placed at bottom, below the "call-to-action"</small></label><textarea form='EditPage' name='EditBlock2' id='EditBlock2' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block2'];?>
</textarea></div></div></div><?php }else{ ?><!--== Page Content (for home page - not foundation page) ==--><div class="row"><div class="col-sm-12"><div class="form-group mgb40"><label form='EditPage' for="EditBlock1" class=""><span class="strongLabel">Page Content (section #1)</span><?php echo $_smarty_tpl->getVariable('TipAdminPagesContent')->value;?>
</label><textarea form='EditPage' name='EditBlock1' id='EditBlock1' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block1'];?>
</textarea></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group mgb40"><label form='EditPage' for="EditBlock2" class=""><span class="strongLabel">Page Content (section #2)</span></label><textarea form='EditPage' name='EditBlock2' id='EditBlock2' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block2'];?>
</textarea></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group mgb40"><label form='EditPage' for="EditBlock3" class=""><span class="strongLabel">Page Content (section #3)</span></label><textarea form='EditPage' name='EditBlock3' id='EditBlock3' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block3'];?>
</textarea></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group mgb40"><label form='EditPage' for="EditBlock4" class=""><span class="strongLabel">Page Content (section #4)</span></label><textarea form='EditPage' name='EditBlock4' id='EditBlock4' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block4'];?>
</textarea></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group mgb40"><label form='EditPage' for="EditBlock5" class=""><span class="strongLabel">Page Content (section #5)</span></label><textarea form='EditPage' name='EditBlock5' id='EditBlock5' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['Block5'];?>
</textarea></div></div></div><?php }?><!-- /$pageDetails.Layout neq 'bodyfront.tpl' --><!--== Featured Image ==--><?php echo $_smarty_tpl->getVariable('FeaturedImageUploadButton')->value;?>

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
								if (response.msg) {
									errBox.innerHTML = response.msg;
								} else {
									errBox.innerHTML = 'Unable to upload file';
								}
							}
						}
					});
				</script>
				<!-- Featured image --><div class='row'><div class='col-sm-12'><div class='form-group'><label for='EditHeadImage' class=''>Featured Image</label><input type='text' class='text-input form-control' id='EditHeadImage' name='EditHeadImage' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
' /></div></div></div><div class='row'><div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'><?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']==''){?><?php echo $_smarty_tpl->getVariable('FeatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?></div><div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'><a class='' href='<?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
<?php }?>' title='' target='_blank'><img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
 Image' /></a></div></div><div class='row mgt10'><div class='col-sm-12'><div class='form-group'><button form='EditPage' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE IMAGE</button></div></div></div><hr class='mgt40 mgb20' /><h3 id='mn-subhd-h3' class='mgb20'>Page Details</h3><!--== Author ==--><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditPage' for="EditUserID" class=""><span class="strongLabel">Author</span></label><select form='EditPage' class="form-control" name="EditCreatedBy"<?php if ($_smarty_tpl->getVariable('pageDetails')->value['PageID']==8){?> disabled<?php }?>><option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['CreatedBy']==0){?>selected<?php }?> value='0'></option><?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?><option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['CreatedBy']==$_smarty_tpl->tpl_vars['myUser']->value['UserID']){?>selected<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myUser']->value['EmailAddress'];?>
)</option><?php }} ?></select></div></div></div><!--== Meta Description ==--><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditPage' for="EditMetaDesc" class=""><span class="strongLabel">Meta Description</span><?php echo $_smarty_tpl->getVariable('TipAdminPagesDescrip')->value;?>
</label><input form='EditPage' required='' type='text' class='text-input form-control' name='EditMetaDesc' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['MetaDesc'];?>
' maxlength='164' placeholder='The description or call-to-action for the article, which displays below the url in search engine results pages. Notice this description is precisely 164 characters.' maxlength='165' minlength='60' /></div></div></div><!--== Page Layout (for foundation page - not home page) ==--><?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']!='bodyfront.tpl'){?><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditPage' for="EditLayout" class=""><span class="strongLabel">Layout</span></label><select class="form-control" name="EditLayout"><option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']=='bodypage.tpl'){?>selected<?php }?> value='bodypage.tpl'>Two Column (with sidebar)</option><option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']=='bodypagefullwidth.tpl'){?>selected<?php }?> value='bodypagefullwidth.tpl'>Full Width (no sidebar)</option></select></div></div></div><!--== Page Sidebar (for two-column page - not full-width page) ==--><?php if ($_smarty_tpl->getVariable('pageDetails')->value['Layout']=='bodypage.tpl'){?><div class="row"><div class="col-sm-12"><div class="form-group mgb40"><label form='EditPage' for="EditRightContent" class=""><span class="strongLabel">Sidebar Placement</span></label><select class="form-control" name="EditRightContent"><option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['RightContent']=='1'){?>selected<?php }?> value='1'>Right sidebar</option><option <?php if ($_smarty_tpl->getVariable('pageDetails')->value['RightContent']=='0'){?>selected<?php }?> value='0'>Left sidebar</option></select></div></div></div><?php }?><?php }?><!--/$pageDetails.Layout neq 'bodyfront.tpl' --><!--== Add Styles ==--><div class="row"><div class="col-sm-12"><div class="form-group mgb30"><label form='EditPage' for="EditOtherTags" class=""><span class="strongLabel">Add CSS to Document &lt;head&gt; Section</span><?php echo $_smarty_tpl->getVariable('TipAdminPagesParam')->value;?>
</label><textarea form='EditPage' name='EditOtherTags' id='EditOtherTags' class='form-control hgt200'placeholder='img {display:block;}'><?php echo $_smarty_tpl->getVariable('pageDetails')->value['OtherTags'];?>
</textarea></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group"><button form='EditPage' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE/SAVE<?php if ($_smarty_tpl->getVariable('pageDetails')->value['PageID']==8){?> Home Page<?php }else{ ?> <?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageDetails')->value['PageTitle'],40,true);?>
<?php }?></button></div></div></div></form><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div></div>