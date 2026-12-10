{assign var="profileID" value=$userDetails.UserID}
{assign var="devUserLoggedin" value={($userID eq 1) or $userID eq 2 or $userID eq 5 or $userID eq 9 or $userID eq 49}}
{assign var="notDevUserLoggedin" value={($userID != 1) or $userID != 2 or $userID != 5 or $userID != 9 or $userID != 49}}
{assign var="devUserProfile" value={($profileID eq 1) or $profileID eq 2 or $profileID eq 5 or $profileID eq 9 or $profileID eq 49}}
{assign var="notDevUserProfile" value={($profileID != 1) or $profileID != 2 or $profileID != 5 or $profileID != 9 or $profileID != 49}}
{strip}

	<div class="content-box row">

		<div class="col-sm-12">
			<h3 id='mn-subhd-h3' class='fntwgt5 fntsz20 mgb15'>View/Edit User</h3>
			<div class="disp-b mgb30">
				<img class='profileImgThumb' src='{$userDetails.ImageURL|default:"/rfimg/profile-avatar.png"}' alt='{$userDetails.FirstName} {$userDetails.LastName} Profile Image' />
				<span class='disp-ib mgl8 fntwgt5 fntsz20'>{$userDetails.FirstName} {$userDetails.LastName}</span>
			</div>
		</div>

		<div class="content-box-content col-sm-12">

			<form id='ViewUser' name='ViewUser'>
				<input form='ViewUser' type='hidden' id='Action' name='Action' value='view' />
				<input form='ViewUser' type='hidden' id='UserID' name='UserID' value='{$userDetails.UserID}' />
			</form>

			<div style='position:relative;' id='UserDetails'>

				<form id='EditUser' name='EditUser' onsubmit='return doHelper("EditUser","User","outer_content",1,"",0);' autocomplete='on'>
					<input form='EditUser' type='hidden' id='Action' name='Action' value='edit' />
					<input form='EditUser' type='hidden' name='UserID' value='{$userDetails.UserID}' />

					<div class='row'>
						<div class='col-sm-12 col-lg-6'>
							<div class='form-group '>
								<label form='EditUser' for='ProfileURL' class='hidden-xs hidden-sm'>{$userDetails.FirstName} {$userDetails.LastName}'s Author/Profile URL</label>
								<label form='EditUser' for='ProfileURL' class='hidden-md hidden-lg'>View Your Profile</label>
								<span class='fntsz14 pdb25 form-control hidden-xs hidden-sm'>{$userDetails.AuthorURL}<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Your Profile Page</i><a href='{$userDetails.AuthorURL}' target='_blank' class='faHlp fa-eye'></a></span>
								<span class='fntsz14 pdb25 form-control hidden-md hidden-lg'>Preview Your Profile Page <a href='{$userDetails.AuthorURL}' target='_blank' class='faHlp fa-eye'></a></span>
							</div>
						</div>

						<div class='col-sm-12 col-lg-6'>
							<div class='form-group '>
								<label form='EditUser' for='ArticlesURL' class=''>{$userDetails.FirstName} {$userDetails.LastName}'s Articles</label>
								<span class='fntsz14 pdb25 form-control hidden-xs hidden-sm'>{$userDetails.AuthorURL}Articles/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Your Articles</i><a href='{$userDetails.AuthorURL}Articles/' target='_blank' class='faHlp fa-eye'></a></span>
								<span class='fntsz14 pdb25 form-control hidden-md hidden-lg'>Preview Your Articles <a href='{$userDetails.AuthorURL}Articles/' target='_blank' class='faHlp fa-eye'></a></span>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditCompanyID" class="">Company</label>
								<select class="form-control" name='EditCompanyID'>
								{foreach from=$companyList item=myCompany}
								<option {if $myCompany.CompanyID == $userDetails.CompanyID}selected {/if}value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
								{/foreach}
								</select>
							</div>
						</div>
						
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditUserStatus" class="">Status</label>
								<select class="form-control" name="EditUserStatus">
									<option {if $userDetails.UserStatus eq "Active"}selected {/if}value="Active">Active</option>
									<option {if $userDetails.UserStatus eq "InActive"}selected {/if}value="InActive">InActive</option>
								</select>
							</div>
						</div>
					</div>

					<div class="row">
						<div class='col-sm-12 col-lg-6'>
							<div class="form-group">
								<label for="EditDepartment" class="">Department</label>
								<select class="form-control" name="EditDepartment">
									<option value="">– Select –</option>
									{foreach from=$departmentList item=myDepartment}
										{assign var="deptID" value=$myDepartment.DepartmentID}
										{assign var="deptName" value=$myDepartment.DepartmentName}
										{assign var="userDept" value=$userDetails.Department}
										<option {if $deptID eq $userDept}selected {/if}value="{$deptID}">{$deptName}</option>
									{/foreach}
								</select>
							</div>
						</div>

						<div class='col-sm-12 col-lg-6'>
							<div class="form-group">
								<label for="EditDepartment2" class="">Department (additional/secondary)</label>
								<select class="form-control" name="EditDepartment2">
									<option value="">– Select –</option>
									{foreach from=$departmentList item=myDepartment}
										{assign var="deptID" value=$myDepartment.DepartmentID}
										{assign var="deptName" value=$myDepartment.DepartmentName}
										{assign var="userDept2" value=$userDetails.Department2}
										<option {if $deptID eq $userDept2}selected {/if}value="{$deptID}">{$deptName}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					<h3 class="mgb5 fntsz18 texttrans-u">Basic Information</h3>
					<hr class="mgt0 mgb30" style="border-top:1px solid #666" />

					<!--== BEGIN EDIT USER ==-->

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditFirstName" class="">First Name</label>
								<input type="text" class="text-input form-control" name="EditFirstName" value="{$userDetails.FirstName}" maxlength="15" required />
							</div>
						</div>

						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditLastName" class="">Last Name</label>
								<input type="text" class="text-input form-control" name="EditLastName" value="{$userDetails.LastName}" maxlength="20" required />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditHonorificPrefix" class="">Prefix <small class="">(Dr., Professor, Sensei)</small></label>
								<input type="text" class="text-input form-control" name="EditHonorificPrefix" value="{$userDetails.HonorificPrefix}" />
							</div>
						</div>

						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditHonorificSuffix" class="">Suffix <small class="">(credentials, e.g., LCSW, MSW)</small></label>
								<input type="text" class="text-input form-control" name="EditHonorificSuffix" value="{$userDetails.HonorificSuffix}" />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditPhone" class="">
									Phone <small class="">(this will display on "team" page)</small>
								</label>
								<input type="tel" class="text-input form-control" name="EditPhone" value="{$userDetails.Phone}" placeholder="xxx-xxx-xxxx" />
							</div>
						</div>

						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditVideoURL" class="">
									Video URL <small class="">(this will display on "team" page)</small>
								</label>
								<input type="url" class="text-input form-control" name="EditVideoURL" value="{$userDetails.VideoURL}" />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditJobTitle" class="">Job Title</label>
								<input type="text" class="text-input form-control" name="EditJobTitle" value="{$userDetails.JobTitle}" placeholder="Office manager" />
							</div>
						</div>

						<div class="col-sm-12 col-lg-3">
							<div class="form-group">
								<label for="EditStaffPage" class="">Include on Staff Page?</label>
								<select class="form-control" name="EditStaffPage"{if $profileID eq 99} disabled{/if}>
									<option {if $userDetails.StaffPage eq 0}selected {/if}value="0">No</option>
									<option {if $userDetails.StaffPage eq 1}selected {/if}value="1">Yes</option>
								</select>
							</div>
						</div>
						<div class="col-sm-12 col-lg-3">
							<div class="form-group">
								<label for="EditSort" class="">Sort <small class="">(order on "team" page)</small></label>
								<input type="number" class="text-input form-control" name="EditSort" min="0" max="20" value="{$userDetails.Sort}" />
							</div>
						</div>
					</div>


					<!-- PROFILE IMAGE UPLOAD -->
					<h3 class="mgt40 mgb5 fntsz18 texttrans-u">Profile Image</h3>
					<hr class="mgt0 mgb40" style="border-top:1px solid #666" />

					<div>
						<input type="button" id="upload-btn" class="btn btn-default clearfix" value="UPLOAD PROFILE IMAGE" />
						<span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size). *Recommend 500x500 square.</i></span>
						<div id="errormsg" class="clearfix redtext"></div>
						<div id="pic-progress-wrap" class="progress-wrap mgt10 mgb10"></div>
						<div id="picbox" class="clear pdt0 pdb10"></div>
					</div>

					{literal}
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
						data: {customname: "{/literal}{$userDetails.UserID}{literal}", dirname: "authors"},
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
					{/literal}

					<div class="row">
						<div class="col-xs-9 col-sm-9 col-md-11 col-lg-11">
							{if $userDetails.ImageURL eq ''}{$ProfImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
						</div>
						<div class="col-sm-4">
							<a class="" href="{$userDetails.ImageURL|default:'/rfimg/profile-avatar.png'}" target="_blank">
							<img style="display:block;object-fit:cover;width:auto;min-width:150px;max-width:300px;height:150px;border:1px solid #666" src="{$userDetails.ImageURL|default:'/rfimg/profile-avatar.png'}" title="{$userDetails.FirstName} {$userDetails.LastName} profile image" /></a>
						</div>
					</div><!-- /profile image -->

					<div class="row">
						<div class="col-sm-12 mgt25">
							<div class="form-group">
								<label for="EditImageURL" class="">Profile Image link path</label>
								<input type='text' class='text-input form-control' id='EditImageURL' name='EditImageURL' value='{$userDetails.ImageURL}' />
							</div>
						</div>
					</div>

					<div class="row mgt10">
						<div class="col-sm-12">
							<div class="form-group">
								<button class="{$ButtonSaveClasses}" type="submit" name="save" value="Save"
									{if $devUserLoggedin}{else}{if $devUserProfile} disabled{/if}{/if}>
									UPDATE IMAGE
								</button>
							</div>
						</div>
					</div>


					<h3 class="mgt40 mgb5 fntsz18 texttrans-u">Social Media</h3>
					<hr class="mgt0 mgb30" style="border-top:1px solid #666" />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditFacebookURL" class="">Facebook</label>
								<input type='url' class='text-input form-control' name='EditFacebookURL' value='{$userDetails.FacebookURL}' placeholder='https://www.facebook.com/myUsername' />
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditInstaURL" class="">Instagram</label>
								<input type='url' class='text-input form-control' name='EditInstaURL' value='{$userDetails.InstaURL}' placeholder='https://www.instagram.com/myUsername/' />
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditTwitterURL" class="">Twitter</label>
								<input type='url' class='text-input form-control' name='EditTwitterURL' value='{$userDetails.TwitterURL}' placeholder='https://twitter.com/myUsername' />
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditGPlusURL" class="">YouTube</label>
								<input type='url' class='text-input form-control' name='EditGPlusURL' value='{$userDetails.GPlusURL}' placeholder='https://www.youtube.com/channel/user' />
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditLinkedURL" class="">Linkedin</label>
								<input type='url' class='text-input form-control' name='EditLinkedURL' value='{$userDetails.LinkedURL}' placeholder='https://www.linkedin.com/in/myUsername/' />
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditPinterestURL" class="">Pinterest</label>
								<input type='url' class='text-input form-control' name='EditPinterestURL' value='{$userDetails.PinterestURL}' placeholder='https://www.pinterest.com/myUsername/' />
							</div>
						</div>
					</div>

					<h3 class="mgb5 fntsz18 texttrans-u">Credentials/Education</h3>
					<hr class="mgt0 mgb30" style="border-top:1px solid #666" />

					 <div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditUnderGradDegree" class="">Undergraduate Degree</label>
								<input type="text" class="text-input form-control" name="EditUnderGradDegree" value="{$userDetails.UnderGradDegree}" />
							</div>
						</div>

						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditUnderGradInstitute" class="">Undergraduate College/Institute</label>
								<input type="text" class="text-input form-control" name="EditUnderGradInstitute" value="{$userDetails.UnderGradInstitute}" />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditPostGradDegree" class="">Postgraduate Degree</label>
								<input type="text" class="text-input form-control" name="EditPostGradDegree" value="{$userDetails.PostGradDegree}" />
							</div>
						</div>

						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditPostGradInstitute" class="">Postgraduate College/Institute</label>
								<input type="text" class="text-input form-control" name="EditPostGradInstitute" value="{$userDetails.PostGradInstitute}" />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditDoctorateDegree" class="">Doctorate Degree</label>
								<input type="text" class="text-input form-control" name="EditDoctorateDegree" value="{$userDetails.DoctorateDegree}" />
							</div>
						</div>

						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditDoctorateInstitute" class="">Doctorate College/Institute</label>
								<input type="text" class="text-input form-control" name="EditDoctorateInstitute" value="{$userDetails.DoctorateInstitute}" />
							</div>
						</div>
					</div>

					<hr class="mgt20 mgb40" />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditSpecialty" class="">Describe Your Specialty</label>
								<textarea class="tinymce form-control" name="EditSpecialty">{$userDetails.Specialty}</textarea>
							</div>
						</div>

						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditAuthorBio" class="">General "About" Info/Bio</label>
								<textarea class="tinymce form-control" name="EditAuthorBio">{$userDetails.AuthorBio}</textarea>
							</div>
						</div>
					</div>

					{if $devUserLoggedin}
					
					<!-- ADMIN SECTION -->
					<h3 class="mgt40 mgb5 fntsz18 texttrans-u">Admin Section</h3>
					<hr class="mgt0 mgb30" style="border-top:1px solid #666" />

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditIsRep" class="">
									Lead Rep? <small class="">(related to the "Lead Management System")</small>
								</label>
								<select class="form-control" name="EditIsRep"{if $profileID eq 99} disabled{/if}>
									<option {if $userDetails.IsRep eq 0}selected {/if}value="0">No</option>
									<option {if $userDetails.IsRep eq 1}selected {/if}value="1">Yes</option>
								</select>
							</div>
						</div>

						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label for="EditIsCloser" class="">
									Lead Closer? <small class="">(related to the "Lead Management System")</small>
								</label>
								<select class="form-control" name="EditIsCloser"{if $profileID eq 99} disabled{/if}>
									<option {if $userDetails.IsCloser eq 0}selected {/if}value="0">No</option>
									<option {if $userDetails.IsCloser eq 1}selected {/if}value="1">Yes</option>
								</select>
							</div>
						</div>
					</div>
					{/if}{*-- <!-- /$devUserLoggedin --> --*}


					<div class="row mgb10 mgt20">
						<div class="col-sm-12">
							<div class="form-group">
								<button class="{$ButtonSaveClasses}" type="submit" name="save" value="Save"
									{if $devUserLoggedin}{else}{if $devUserProfile} disabled{/if}{/if}>
									UPDATE/SAVE {$userDetails.FirstName}'S PROFILE
								</button>
							</div>
						</div>
					</div>

				</form>
			</div>

			<div style='position:relative;clear:both;'></div>

		</div>
	</div>


	<!--== RESET PASSWORD ==-->

	<div class="content-box row">

		<div class="col-sm-12">
			<h3 class="mgt50 mgb5 fntsz18 texttrans-u">Reset Login Credentials</h3>
			<hr class="mgt0 mgb30" style="border-top:1px solid #666" />
		</div>

		<div class="content-box-content col-sm-12">
		
			<div class="row">
				<div class="col-sm-12 col-md-6">
					<div class="form-group">
						<label form="EditUser" for="EditEmailAddress" class="">
							Email <small class="">(this is your login username)</small>
						</label>
						<input form="EditUser" type="email" class="text-input form-control" name="EditEmailAddress"
						{if $profileID eq 99} value="admin@{$DomainName}" disabled{else} value="{$userDetails.EmailAddress}"{/if} required />
					</div>
				</div>
			</div>

			<div class='pos-rel' id='UserDetailsPass'>
				<form id='EditUserPass' name='EditUserPass' onsubmit='return doHelper("EditUserPass","User","",0,"",0);'>
					<input form='EditUserPass' type='hidden' id='Action' name='Action' value='setpass' />
					<input form='EditUserPass' type='hidden' name='UserID' value='{$userDetails.UserID}' />

					<div class="row">
						<div class="col-sm-12 col-md-6">
							<div class="form-group">
								<label form='EditUserPass' for="MyPassword" class="">Old Password</label>
								<input form='EditUserPass' type='password' class='text-input form-control' name='MyPassword' value='{$userDetails.MyPassword|truncate:7:'':true}' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-md-6">
							<div class="form-group">
								<label form='EditUserPass' for="MyPassword" class="">New Password</label>
								<input required form='EditUserPass' type='password' class='text-input form-control' name='MyPassword' minlength='4' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditUserPass' class="btn btn-danger mgt10 pull-left" type="submit" name="save" value="Save"
									{if $devUserLoggedin}{else}{if $devUserProfile} disabled{/if}{/if}>
									UPDATE/SAVE PASSWORD
								</button>
							</div>
						</div>
					</div>

				</form>
			</div>

			<div style='position:relative;clear:both;'></div>

		</div>
	</div>

	<hr class="mgt40" />

	{literal}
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
	{/literal}
{strip}
{include file="/core/back/viewuserpermissionlist.tpl"}
{*{include file="/core/back/viewwebloglist.tpl"}*}
