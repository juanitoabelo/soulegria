<?php /* Smarty version Smarty3-RC3, created on 2023-11-21 17:46:38
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewuser.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2052004609655d4f6e64ed89-74875487%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd24fda6236f32538b46f401faae109a0ef06a5b8' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewuser.tpl',
      1 => 1696912398,
    ),
  ),
  'nocache_hash' => '2052004609655d4f6e64ed89-74875487',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
?><?php $_smarty_tpl->tpl_vars["profileID"] = new Smarty_variable($_smarty_tpl->getVariable('userDetails')->value['UserID'], null, null);?>
<?php ob_start();?><?php echo ($_smarty_tpl->getVariable('userID')->value==1)||$_smarty_tpl->getVariable('userID')->value==2||$_smarty_tpl->getVariable('userID')->value==5||$_smarty_tpl->getVariable('userID')->value==9||$_smarty_tpl->getVariable('userID')->value==49;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["devUserLoggedin"] = new Smarty_variable($_tmp1, null, null);?>
<?php ob_start();?><?php echo ($_smarty_tpl->getVariable('userID')->value!=1)||$_smarty_tpl->getVariable('userID')->value!=2||$_smarty_tpl->getVariable('userID')->value!=5||$_smarty_tpl->getVariable('userID')->value!=9||$_smarty_tpl->getVariable('userID')->value!=49;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["notDevUserLoggedin"] = new Smarty_variable($_tmp2, null, null);?>
<?php ob_start();?><?php echo ($_smarty_tpl->getVariable('profileID')->value==1)||$_smarty_tpl->getVariable('profileID')->value==2||$_smarty_tpl->getVariable('profileID')->value==5||$_smarty_tpl->getVariable('profileID')->value==9||$_smarty_tpl->getVariable('profileID')->value==49;?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["devUserProfile"] = new Smarty_variable($_tmp3, null, null);?>
<?php ob_start();?><?php echo ($_smarty_tpl->getVariable('profileID')->value!=1)||$_smarty_tpl->getVariable('profileID')->value!=2||$_smarty_tpl->getVariable('profileID')->value!=5||$_smarty_tpl->getVariable('profileID')->value!=9||$_smarty_tpl->getVariable('profileID')->value!=49;?>
<?php $_tmp4=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["notDevUserProfile"] = new Smarty_variable($_tmp4, null, null);?>
<div class="content-box row"><div class="col-sm-12"><h3 id='mn-subhd-h3' class='fntwgt5 fntsz20 mgb15'>View/Edit User</h3><div class="disp-b mgb30"><img class='profileImgThumb' src='<?php echo smarty_modifier_default($_smarty_tpl->getVariable('userDetails')->value['ImageURL'],"/rfimg/profile-avatar.png");?>
' alt='<?php echo $_smarty_tpl->getVariable('userDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('userDetails')->value['LastName'];?>
 Profile Image' /><span class='disp-ib mgl8 fntwgt5 fntsz20'><?php echo $_smarty_tpl->getVariable('userDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('userDetails')->value['LastName'];?>
</span></div></div><div class="content-box-content col-sm-12"><form id='ViewUser' name='ViewUser'><input form='ViewUser' type='hidden' id='Action' name='Action' value='view' /><input form='ViewUser' type='hidden' id='UserID' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['UserID'];?>
' /></form><div style='position:relative;' id='UserDetails'><form id='EditUser' name='EditUser' onsubmit='return doHelper("EditUser","User","outer_content",1,"",0);' autocomplete='on'><input form='EditUser' type='hidden' id='Action' name='Action' value='edit' /><input form='EditUser' type='hidden' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['UserID'];?>
' /><div class='row'><div class='col-sm-12 col-lg-6'><div class='form-group '><label form='EditUser' for='ProfileURL' class='hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('userDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('userDetails')->value['LastName'];?>
's Author/Profile URL</label><label form='EditUser' for='ProfileURL' class='hidden-md hidden-lg'>View Your Profile</label><span class='fntsz14 pdb25 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('userDetails')->value['AuthorURL'];?>
<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Your Profile Page</i><a href='<?php echo $_smarty_tpl->getVariable('userDetails')->value['AuthorURL'];?>
' target='_blank' class='faHlp fa-eye'></a></span><span class='fntsz14 pdb25 form-control hidden-md hidden-lg'>Preview Your Profile Page <a href='<?php echo $_smarty_tpl->getVariable('userDetails')->value['AuthorURL'];?>
' target='_blank' class='faHlp fa-eye'></a></span></div></div><div class='col-sm-12 col-lg-6'><div class='form-group '><label form='EditUser' for='ArticlesURL' class=''><?php echo $_smarty_tpl->getVariable('userDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('userDetails')->value['LastName'];?>
's Articles</label><span class='fntsz14 pdb25 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('userDetails')->value['AuthorURL'];?>
Articles/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Your Articles</i><a href='<?php echo $_smarty_tpl->getVariable('userDetails')->value['AuthorURL'];?>
Articles/' target='_blank' class='faHlp fa-eye'></a></span><span class='fntsz14 pdb25 form-control hidden-md hidden-lg'>Preview Your Articles <a href='<?php echo $_smarty_tpl->getVariable('userDetails')->value['AuthorURL'];?>
Articles/' target='_blank' class='faHlp fa-eye'></a></span></div></div></div><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditCompanyID" class="">Company</label><select class="form-control" name='EditCompanyID'><?php  $_smarty_tpl->tpl_vars['myCompany'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCompany']->key => $_smarty_tpl->tpl_vars['myCompany']->value){
?><option <?php if ($_smarty_tpl->tpl_vars['myCompany']->value['CompanyID']==$_smarty_tpl->getVariable('userDetails')->value['CompanyID']){?>selected <?php }?>value='<?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyName'];?>
</option><?php }} ?></select></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditUserStatus" class="">Status</label><select class="form-control" name="EditUserStatus"><option <?php if ($_smarty_tpl->getVariable('userDetails')->value['UserStatus']=="Active"){?>selected <?php }?>value="Active">Active</option><option <?php if ($_smarty_tpl->getVariable('userDetails')->value['UserStatus']=="InActive"){?>selected <?php }?>value="InActive">InActive</option></select></div></div></div><div class="row"><div class='col-sm-12 col-lg-6'><div class="form-group"><label for="EditDepartment" class="">Department</label><select class="form-control" name="EditDepartment"><option value="">– Select –</option><?php  $_smarty_tpl->tpl_vars['myDepartment'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('departmentList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myDepartment']->key => $_smarty_tpl->tpl_vars['myDepartment']->value){
?><?php $_smarty_tpl->tpl_vars["deptID"] = new Smarty_variable($_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentID'], null, null);?><?php $_smarty_tpl->tpl_vars["deptName"] = new Smarty_variable($_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentName'], null, null);?><?php $_smarty_tpl->tpl_vars["userDept"] = new Smarty_variable($_smarty_tpl->getVariable('userDetails')->value['Department'], null, null);?><option <?php if ($_smarty_tpl->getVariable('deptID')->value==$_smarty_tpl->getVariable('userDept')->value){?>selected <?php }?>value="<?php echo $_smarty_tpl->getVariable('deptID')->value;?>
"><?php echo $_smarty_tpl->getVariable('deptName')->value;?>
</option><?php }} ?></select></div></div><div class='col-sm-12 col-lg-6'><div class="form-group"><label for="EditDepartment2" class="">Department (additional/secondary)</label><select class="form-control" name="EditDepartment2"><option value="">– Select –</option><?php  $_smarty_tpl->tpl_vars['myDepartment'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('departmentList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myDepartment']->key => $_smarty_tpl->tpl_vars['myDepartment']->value){
?><?php $_smarty_tpl->tpl_vars["deptID"] = new Smarty_variable($_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentID'], null, null);?><?php $_smarty_tpl->tpl_vars["deptName"] = new Smarty_variable($_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentName'], null, null);?><?php $_smarty_tpl->tpl_vars["userDept2"] = new Smarty_variable($_smarty_tpl->getVariable('userDetails')->value['Department2'], null, null);?><option <?php if ($_smarty_tpl->getVariable('deptID')->value==$_smarty_tpl->getVariable('userDept2')->value){?>selected <?php }?>value="<?php echo $_smarty_tpl->getVariable('deptID')->value;?>
"><?php echo $_smarty_tpl->getVariable('deptName')->value;?>
</option><?php }} ?></select></div></div></div><h3 class="mgb5 fntsz18 texttrans-u">Basic Information</h3><hr class="mgt0 mgb30" style="border-top:1px solid #666" /><!--== BEGIN EDIT USER ==--><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditFirstName" class="">First Name</label><input type="text" class="text-input form-control" name="EditFirstName" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['FirstName'];?>
" maxlength="15" required /></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditLastName" class="">Last Name</label><input type="text" class="text-input form-control" name="EditLastName" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['LastName'];?>
" maxlength="20" required /></div></div></div><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditHonorificPrefix" class="">Prefix <small class="">(Dr., Professor, Sensei)</small></label><input type="text" class="text-input form-control" name="EditHonorificPrefix" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['HonorificPrefix'];?>
" /></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditHonorificSuffix" class="">Suffix <small class="">(credentials, e.g., LCSW, MSW)</small></label><input type="text" class="text-input form-control" name="EditHonorificSuffix" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['HonorificSuffix'];?>
" /></div></div></div><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditPhone" class="">Phone <small class="">(this will display on "team" page)</small></label><input type="tel" class="text-input form-control" name="EditPhone" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['Phone'];?>
" placeholder="xxx-xxx-xxxx" /></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditVideoURL" class="">Video URL <small class="">(this will display on "team" page)</small></label><input type="url" class="text-input form-control" name="EditVideoURL" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['VideoURL'];?>
" /></div></div></div><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditJobTitle" class="">Job Title</label><input type="text" class="text-input form-control" name="EditJobTitle" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['JobTitle'];?>
" placeholder="Office manager" /></div></div><div class="col-sm-12 col-lg-3"><div class="form-group"><label for="EditStaffPage" class="">Include on Staff Page?</label><select class="form-control" name="EditStaffPage"<?php if ($_smarty_tpl->getVariable('profileID')->value==99){?> disabled<?php }?>><option <?php if ($_smarty_tpl->getVariable('userDetails')->value['StaffPage']==0){?>selected <?php }?>value="0">No</option><option <?php if ($_smarty_tpl->getVariable('userDetails')->value['StaffPage']==1){?>selected <?php }?>value="1">Yes</option></select></div></div><div class="col-sm-12 col-lg-3"><div class="form-group"><label for="EditSort" class="">Sort <small class="">(order on "team" page)</small></label><input type="number" class="text-input form-control" name="EditSort" min="0" max="20" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['Sort'];?>
" /></div></div></div><!-- PROFILE IMAGE UPLOAD --><h3 class="mgt40 mgb5 fntsz18 texttrans-u">Profile Image</h3><hr class="mgt0 mgb40" style="border-top:1px solid #666" /><div><input type="button" id="upload-btn" class="btn btn-default clearfix" value="UPLOAD PROFILE IMAGE" /><span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size). *Recommend 500x500 square.</i></span><div id="errormsg" class="clearfix redtext"></div><div id="pic-progress-wrap" class="progress-wrap mgt10 mgb10"></div><div id="picbox" class="clear pdt0 pdb10"></div></div>
					<script>
						function safe_tags( str ) {
						return String( str )
						.replace( /&/g, '&amp;' )
						.replace( /"/g, '&quot;' )
						.replace( /'/g, '&rsquo;' )
						.replace( /</g, '&lt;' )
						.replace( />/g, '&gt;' );
						}
						var btn = document.getElementById('upload-btn'),
						wrap = document.getElementById('pic-progress-wrap'),
						picBox = document.getElementById('picbox'),
						errBox = document.getElementById('errormsg'),
						feedImage = document.getElementById('EditImageURL');
						var uploader = new ss.SimpleUpload({
						button: btn,
						url: '/ajax/adminuploader.php',
						progressUrl: '/ajax/adminuploadprogress.php',
						name: 'uploadfile',
						data: {customname: "<?php echo $_smarty_tpl->getVariable('userDetails')->value['UserID'];?>
", dirname: "authors"},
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
						alert(filename + ' is not a permitted file type.'+"\n\n"+' Only .png, .jpg, and .gif files are allowed.');
						},
						onSizeError: function(filename, fileSize) {
						alert(filename + ' has a file size that is too big. 200KB is the max file size for a profile image. Reduce the file size of your awesome image and try again... Thanks!');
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
						btn.value = 'Profile image uploaded';
						},
						startXHR: function() {
						// Dynamically add a "Cancel" button to be displayed when upload begins
						// By doing it here ensures that it will only be added in browsers which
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
						feedImage.value = '/img/search/authors/'+response.file;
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
					<div class="row"><div class="col-xs-9 col-sm-9 col-md-11 col-lg-11"><?php if ($_smarty_tpl->getVariable('userDetails')->value['ImageURL']==''){?><?php echo $_smarty_tpl->getVariable('ProfImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?></div><div class="col-sm-4"><a class="" href="<?php echo smarty_modifier_default($_smarty_tpl->getVariable('userDetails')->value['ImageURL'],'/rfimg/profile-avatar.png');?>
" target="_blank"><img style="display:block;object-fit:cover;width:auto;min-width:150px;max-width:300px;height:150px;border:1px solid #666" src="<?php echo smarty_modifier_default($_smarty_tpl->getVariable('userDetails')->value['ImageURL'],'/rfimg/profile-avatar.png');?>
" title="<?php echo $_smarty_tpl->getVariable('userDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('userDetails')->value['LastName'];?>
 profile image" /></a></div></div><!-- /profile image --><div class="row"><div class="col-sm-12 mgt25"><div class="form-group"><label for="EditImageURL" class="">Profile Image link path</label><input type='text' class='text-input form-control' id='EditImageURL' name='EditImageURL' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['ImageURL'];?>
' /></div></div></div><div class="row mgt10"><div class="col-sm-12"><div class="form-group"><button class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save"<?php if ($_smarty_tpl->getVariable('devUserLoggedin')->value){?><?php }else{ ?><?php if ($_smarty_tpl->getVariable('devUserProfile')->value){?> disabled<?php }?><?php }?>>UPDATE IMAGE</button></div></div></div><h3 class="mgt40 mgb5 fntsz18 texttrans-u">Social Media</h3><hr class="mgt0 mgb30" style="border-top:1px solid #666" /><div class="row"><div class="col-sm-12"><div class="form-group"><label for="EditFacebookURL" class="">Facebook</label><input type='url' class='text-input form-control' name='EditFacebookURL' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['FacebookURL'];?>
' placeholder='https://www.facebook.com/myUsername' /></div></div><div class="col-sm-12"><div class="form-group"><label for="EditInstaURL" class="">Instagram</label><input type='url' class='text-input form-control' name='EditInstaURL' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['InstaURL'];?>
' placeholder='https://www.instagram.com/myUsername/' /></div></div><div class="col-sm-12"><div class="form-group"><label for="EditTwitterURL" class="">Twitter</label><input type='url' class='text-input form-control' name='EditTwitterURL' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['TwitterURL'];?>
' placeholder='https://twitter.com/myUsername' /></div></div><div class="col-sm-12"><div class="form-group"><label for="EditGPlusURL" class="">YouTube</label><input type='url' class='text-input form-control' name='EditGPlusURL' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['GPlusURL'];?>
' placeholder='https://www.youtube.com/channel/user' /></div></div><div class="col-sm-12"><div class="form-group"><label for="EditLinkedURL" class="">Linkedin</label><input type='url' class='text-input form-control' name='EditLinkedURL' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['LinkedURL'];?>
' placeholder='https://www.linkedin.com/in/myUsername/' /></div></div><div class="col-sm-12"><div class="form-group"><label for="EditPinterestURL" class="">Pinterest</label><input type='url' class='text-input form-control' name='EditPinterestURL' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['PinterestURL'];?>
' placeholder='https://www.pinterest.com/myUsername/' /></div></div></div><h3 class="mgb5 fntsz18 texttrans-u">Credentials/Education</h3><hr class="mgt0 mgb30" style="border-top:1px solid #666" /><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditUnderGradDegree" class="">Undergraduate Degree</label><input type="text" class="text-input form-control" name="EditUnderGradDegree" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['UnderGradDegree'];?>
" /></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditUnderGradInstitute" class="">Undergraduate College/Institute</label><input type="text" class="text-input form-control" name="EditUnderGradInstitute" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['UnderGradInstitute'];?>
" /></div></div></div><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditPostGradDegree" class="">Postgraduate Degree</label><input type="text" class="text-input form-control" name="EditPostGradDegree" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['PostGradDegree'];?>
" /></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditPostGradInstitute" class="">Postgraduate College/Institute</label><input type="text" class="text-input form-control" name="EditPostGradInstitute" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['PostGradInstitute'];?>
" /></div></div></div><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditDoctorateDegree" class="">Doctorate Degree</label><input type="text" class="text-input form-control" name="EditDoctorateDegree" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['DoctorateDegree'];?>
" /></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditDoctorateInstitute" class="">Doctorate College/Institute</label><input type="text" class="text-input form-control" name="EditDoctorateInstitute" value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['DoctorateInstitute'];?>
" /></div></div></div><hr class="mgt20 mgb40" /><div class="row"><div class="col-sm-12"><div class="form-group"><label for="EditSpecialty" class="">Describe Your Specialty</label><textarea class="tinymce form-control" name="EditSpecialty"><?php echo $_smarty_tpl->getVariable('userDetails')->value['Specialty'];?>
</textarea></div></div><div class="col-sm-12"><div class="form-group"><label for="EditAuthorBio" class="">General "About" Info/Bio</label><textarea class="tinymce form-control" name="EditAuthorBio"><?php echo $_smarty_tpl->getVariable('userDetails')->value['AuthorBio'];?>
</textarea></div></div></div><?php if ($_smarty_tpl->getVariable('devUserLoggedin')->value){?><!-- ADMIN SECTION --><h3 class="mgt40 mgb5 fntsz18 texttrans-u">Admin Section</h3><hr class="mgt0 mgb30" style="border-top:1px solid #666" /><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditIsRep" class="">Lead Rep? <small class="">(related to the "Lead Management System")</small></label><select class="form-control" name="EditIsRep"<?php if ($_smarty_tpl->getVariable('profileID')->value==99){?> disabled<?php }?>><option <?php if ($_smarty_tpl->getVariable('userDetails')->value['IsRep']==0){?>selected <?php }?>value="0">No</option><option <?php if ($_smarty_tpl->getVariable('userDetails')->value['IsRep']==1){?>selected <?php }?>value="1">Yes</option></select></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label for="EditIsCloser" class="">Lead Closer? <small class="">(related to the "Lead Management System")</small></label><select class="form-control" name="EditIsCloser"<?php if ($_smarty_tpl->getVariable('profileID')->value==99){?> disabled<?php }?>><option <?php if ($_smarty_tpl->getVariable('userDetails')->value['IsCloser']==0){?>selected <?php }?>value="0">No</option><option <?php if ($_smarty_tpl->getVariable('userDetails')->value['IsCloser']==1){?>selected <?php }?>value="1">Yes</option></select></div></div></div><?php }?><div class="row mgb10 mgt20"><div class="col-sm-12"><div class="form-group"><button class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save"<?php if ($_smarty_tpl->getVariable('devUserLoggedin')->value){?><?php }else{ ?><?php if ($_smarty_tpl->getVariable('devUserProfile')->value){?> disabled<?php }?><?php }?>>UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('userDetails')->value['FirstName'];?>
'S PROFILE</button></div></div></div></form></div><div style='position:relative;clear:both;'></div></div></div><!--== RESET PASSWORD ==--><div class="content-box row"><div class="col-sm-12"><h3 class="mgt50 mgb5 fntsz18 texttrans-u">Reset Login Credentials</h3><hr class="mgt0 mgb30" style="border-top:1px solid #666" /></div><div class="content-box-content col-sm-12"><div class="row"><div class="col-sm-12 col-md-6"><div class="form-group"><label form="EditUser" for="EditEmailAddress" class="">Email <small class="">(this is your login username)</small></label><input form="EditUser" type="email" class="text-input form-control" name="EditEmailAddress"<?php if ($_smarty_tpl->getVariable('profileID')->value==99){?> value="admin@<?php echo $_smarty_tpl->getVariable('DomainName')->value;?>
" disabled<?php }else{ ?> value="<?php echo $_smarty_tpl->getVariable('userDetails')->value['EmailAddress'];?>
"<?php }?> required /></div></div></div><div class='pos-rel' id='UserDetailsPass'><form id='EditUserPass' name='EditUserPass' onsubmit='return doHelper("EditUserPass","User","",0,"",0);'><input form='EditUserPass' type='hidden' id='Action' name='Action' value='setpass' /><input form='EditUserPass' type='hidden' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['UserID'];?>
' /><div class="row"><div class="col-sm-12 col-md-6"><div class="form-group"><label form='EditUserPass' for="MyPassword" class="">Old Password</label><input form='EditUserPass' type='password' class='text-input form-control' name='MyPassword' value='<?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('userDetails')->value['MyPassword'],7,'',true);?>
' /></div></div></div><div class="row"><div class="col-sm-12 col-md-6"><div class="form-group"><label form='EditUserPass' for="MyPassword" class="">New Password</label><input required form='EditUserPass' type='password' class='text-input form-control' name='MyPassword' minlength='4' value='' /></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group"><button form='EditUserPass' class="btn btn-danger mgt10 pull-left" type="submit" name="save" value="Save"<?php if ($_smarty_tpl->getVariable('devUserLoggedin')->value){?><?php }else{ ?><?php if ($_smarty_tpl->getVariable('devUserProfile')->value){?> disabled<?php }?><?php }?>>UPDATE/SAVE PASSWORD</button></div></div></div></form></div><div style='position:relative;clear:both;'></div></div></div><hr class="mgt40" />
	<script type="text/javascript">
		// Script for phone# form input format
		$('input[type="tel"]').keyup(function() {$(this).val(function(i, val) {return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');});}).trigger('keyup');
	</script>
	<script type='text/javascript'>
		tinymce.remove();
		$('textarea.tinymce').tinymce({
		plugins: [
		'advlist autolink lists link image charmap print preview anchor',
		'wordcount searchreplace visualblocks code fullscreen',
		'insertdatetime media table contextmenu paste jbimages emoticons textcolor'
		],
		toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons',
		convert_urls: 0,
		remove_script_host : 0,
		relative_urls: false,
		resize: 'both',
		extended_valid_elements: '@[*]',
		valid_children : '+body[meta],+div[h2|span|meta|object|link],+span[h2|div|meta|object|link],+object[param|embed],+p[h2|span|meta|object|link]',
		rel_list: [
		{title: 'Lightbox', value: 'lightbox'},
		{title: 'Table of contents', value: 'toc'},
		{title: 'Start', value: 'start'},
		{title: 'Next', value: 'next'},
		{title: 'Prev', value: 'prev'},
		{title: 'No Follow', value: 'nofollow'}
		]
		});
	</script>
	<?php $_template = new Smarty_Internal_Template("/core/back/viewuserpermissionlist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>