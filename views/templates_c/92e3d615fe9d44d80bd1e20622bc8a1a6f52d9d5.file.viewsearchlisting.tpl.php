<?php /* Smarty version Smarty3-RC3, created on 2024-03-15 23:35:31
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchlisting.tpl" */ ?>
<?php /*%%SmartyHeaderCode:69040638065f52fa3354951-78955329%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '92e3d615fe9d44d80bd1e20622bc8a1a6f52d9d5' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchlisting.tpl',
      1 => 1696912453,
    ),
  ),
  'nocache_hash' => '69040638065f52fa3354951-78955329',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
?><div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <h3 id='mn-subhd-h3' class='fntsz21'>Edit: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 <?php echo $_smarty_tpl->getVariable('TipAdminListing')->value;?>
</span></h3>

		<?php if ($_smarty_tpl->getVariable('permissions')->value['deletelisting']==1){?>
		<div style='position:absolute;right:15px;top:20px;'>
			<form class='form form-inline' id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","searchlisting","outer_content",1,"",0);'>
				<input form='DeleteForm' type='hidden' name='SearchListingID' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SearchListingID'];?>
' />
        <input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0 wdt80' placeholder='password' value='' title='Password = DELETELISTING'<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?> disabled<?php }?> />
				<input form='DeleteForm' type='hidden' name='Action' value='DELETELISTING' title='Password = DELETELISTING' />
				<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' />
			</form>
		</div>
		<?php }?>
	</div>

	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>

		<div class='pos-rel' id='ListingDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchlisting","outer_content",1,"",0);'>
				<input form='EditForm' type='hidden' id='SearchListingID' name='SearchListingID' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SearchListingID'];?>
' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='edit' />

				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb20'>Widget/Listing Content</h3>
				</div>

				<!-- Widget Title -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditListingTitle" class="">Widget/Listing Title</label>
							<input form='EditForm' type='text' required='' class='text-input form-control' id='EditListingTitle' name='EditListingTitle' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
'<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?> disabled<?php }?> />
						</div>
					</div>
				</div>

				<!-- Widget URL -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditListingURL" class="">
								Widget/Listing URL (page url) <?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?>
								<small><i class="clr-primary">*This is where your button will link to;</i> <i class="clr-danger">**Required</i></small>
								<?php }?>
							</label>
							<input form='EditForm' type='text' required='' class='text-input form-control' id='EditListingURL' name='EditListingURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingURL'];?>
' />
						</div>
					</div>
				</div>

<!--=====================================
ASIDE CONTENT FOR CALL-TO-ACTION WIDGET
=====================================-->

<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?>
			<div class="cta_widget">

				<!-- CTA Description -->
				<div class="row mgt20">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="Summary" class="">
								CTA Description <small>*This is the top "italicised" text in CTA widget; *90 character max; *Not required</small>
							</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Summary' name='EditSummary' 
							maxlength="90" placeholder="90 character max" value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['Summary'];?>
' />
						</div>
					</div>
				</div>
				<!-- CTA Statement #1 -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="Misc1" class="">
								CTA Statement #1 <small>*This is the subsequent paragraph space; *60 character max; *Not required</small>
							</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Misc1' name='EditMisc1' 
							maxlength="60" placeholder="60 character max" value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['Misc1'];?>
' />
						</div>
					</div>
				</div>
				<!-- CTA Statement #2 -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="Misc2" class="">
								CTA Statement #2 <small>*This is the subsequent paragraph space; *60 character max; *Not required</small>
							</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Misc2' name='EditMisc2' 
							maxlength="60" placeholder="60 character max" value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['Misc2'];?>
' />
						</div>
					</div>
				</div>
				<!-- Listing Content -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="ListingContent" class="">CTA Button Text
								<small> 
									*By default, the button will link to the URL above [<i class='text-gray-s5'><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('listingDetails')->value['ListingURL'],30);?>
</i>]; *20 character max; 
									<i class="clr-danger"> **Required</i>
								</small>
							</label>
							<input form='EditForm' type='text' class='text-input form-control' id='ListingContent' name='EditListingContent' 
							maxlength="20" placeholder="20 character max" value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingContent'];?>
' required />
						</div>
					</div>
				</div>
				<!-- Phone -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="CompanyPhone" class="">
								Phone Number <small>*Leave this blank to use your default company phone; *Not required</small>
							</label>
							<input form='EditForm' type='tel' class='text-input form-control' id='CompanyPhone' name='EditCompanyPhone' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyPhone'];?>
' placeholder="<?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
" />
						</div>
					</div>
				</div>
				<!-- Use Phone as Link? -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group input-group">
							<label form='EditForm' for="FreePhone" class="">
								Use Phone (call) as Button Link?
								<small>*Currently, this button is linking to:
									<i class='text-gray-s5'>
										<?php if ($_smarty_tpl->getVariable('listingDetails')->value['FreePhone']==0){?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingURL'];?>

										<?php }else{ ?><?php if ($_smarty_tpl->getVariable('listingDetails')->value['CompanyPhone']!=''){?>1-<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyPhone'];?>

										<?php }else{ ?>1-<?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
<?php }?>
										<?php }?>
									</i>
								</small>
							</label>
							<select class='form-control' id='FreePhone' name='EditFreePhone' style="max-width:150px">
								<option value='0'<?php if ($_smarty_tpl->getVariable('listingDetails')->value['FreePhone']==0){?> selected<?php }?>>No</option>
								<option value='1'<?php if ($_smarty_tpl->getVariable('listingDetails')->value['FreePhone']==1){?> selected<?php }?>>Yes</option>
							</select>
						</div>
					</div>
				</div>
				<div class="col-sm-12 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz20 mgt20 mgb30'>
						Social Media Buttons (if needed) <small>*By placing URL (or text) in any of the social URL's, an icon will show on CTA widget.</small>
					</h3>
				</div>
				<!-- Facebook -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="FBURL" class="">Facebook URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='FBURL' name='EditFBURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['FBURL'];?>
' 
							placeholder="https://www.facebook.com/mypage/" />
						</div>
					</div>
				</div>
				<!-- Twitter -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="TWURL" class="">Twitter URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='TWURL' name='EditTWURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['TWURL'];?>
' 
							placeholder="https://twitter.com/myhandle" />
						</div>
					</div>
				</div>
				<!-- Instagram -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="IGURL" class="">Instagram URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='IGURL' name='EditIGURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['IGURL'];?>
' 
							placeholder="https://www.instagram.com/myprofile/" />
						</div>
					</div>
				</div>
				<!-- YouTube -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="YTURL" class="">YouTube URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='YTURL' name='EditYTURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['YTURL'];?>
' 
							placeholder="https://www.youtube.com/mychannel/" />
						</div>
					</div>
				</div>
				<!-- Pinterest -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="PinterestURL" class="">Pinterest URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='PinterestURL' name='EditPinterestURL' 
							value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['PinterestURL'];?>
' placeholder="https://www.pinterest.com/myboard/" />
						</div>
					</div>
				</div>
				<!-- LinkedIn -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="LIURL" class="">LinkedIn URL/Link</label>
							<input form='EditForm' type='url' class='text-input form-control' id='LIURL' name='EditLIURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['LIURL'];?>
' 
							placeholder="https://www.linkedin.com/myprofile/" />
						</div>
					</div>
				</div>

			</div><!-- /.cta_widget -->

<?php }else{ ?>

				<!-- Secondary URL -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CompanyURL" class="">Secondary URL (if needed)</label>
							<input form='EditForm' type='url' class='text-input form-control' id='CompanyURL' name='EditCompanyURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyURL'];?>
' />
						</div>
					</div>
				</div>

				<!-- Widget SubTitle -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditSubTitle" class="">SubTitle</label>
							<input form='EditForm' type='text' class='text-input form-control' id='EditSubTitle' name='EditSubTitle' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SubTitle'];?>
' />
						</div>
					</div>
				</div>

				<!-- Widget Text -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb20">
							<label form='EditForm' for="EditListingDesc" class="">Text/HTML</label>
							<textarea form='EditForm' id='EditListingDesc' name='EditListingDesc' class="tinymce form-control hgt200"><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingDesc'];?>
</textarea>
						</div>
					</div>
				</div>

				<!-- Excerpt/Summary -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="Summary" class="">Excerpt/Summary</label>
							<input form='EditForm' type='text' class='text-input form-control' id='Summary' name='EditSummary' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['Summary'];?>
' />
						</div>
					</div>
				</div>

				<!-- Keywords/Tags -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="ListingKeywords" class="">Keywords/Tags (comma separated)</label>
							<input form='EditForm' type='text' class='text-input form-control' id='ListingKeywords' name='EditListingKeywords' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingKeywords'];?>
' />
						</div>
					</div>
				</div>

				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb20'>Contact/Location Info</h3>
				</div>

				<!-- Phone -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CompanyPhone" class="">Phone Number</label>
							<input form='EditForm' type='tel' class='text-input form-control' id='CompanyPhone' name='EditCompanyPhone' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyPhone'];?>
' />
						</div>
					</div>
				</div>

				<!-- Email -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CompanyEmail" class="">Email Address</label>
							<input form='EditForm' type='email' class='text-input form-control' id='CompanyEmail' name='EditCompanyEmail' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyEmail'];?>
' />
						</div>
					</div>
				</div>

				<!-- Address -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CompanyAddress" class="">Street Address</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyAddress' name='EditCompanyAddress' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyAddress'];?>
' />
						</div>
					</div>
				</div>

				<!-- City -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CompanyCity" class="">City</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyCity' name='EditCompanyCity' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyCity'];?>
' />
						</div>
					</div>
				</div>

				<!-- State -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CompanyState" class="">State</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyState' name='EditCompanyState' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyState'];?>
' />
						</div>
					</div>
				</div>

				<!-- Zip Code -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CompanyZip" class="">Zip Code</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyZip' name='EditCompanyZip' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyZip'];?>
' />
						</div>
					</div>
				</div>

				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb20'>Social Media/Instant Messaging</h3>
				</div>

				<!-- Facebook -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="FBURL" class="">Facebook Page</label>
							<input form='EditForm' type='url' class='text-input form-control' id='FBURL' name='EditFBURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['FBURL'];?>
' />
						</div>
					</div>
				</div>

				<!-- Twitter -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="TWURL" class="">Twitter Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='TWURL' name='EditTWURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['TWURL'];?>
' />
						</div>
					</div>
				</div>

				<!-- Instagram -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="IGURL" class="">Instagram Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='IGURL' name='EditIGURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['IGURL'];?>
' />
						</div>
					</div>
				</div>

				<!-- YouTube -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="YTURL" class="">YouTube Channel</label>
							<input form='EditForm' type='url' class='text-input form-control' id='YTURL' name='EditYTURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['YTURL'];?>
' />
						</div>
					</div>
				</div>

				<!-- Pinterest -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="PinterestURL" class="">Pinterest Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='PinterestURL' name='EditPinterestURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['PinterestURL'];?>
' />
						</div>
					</div>
				</div>

				<!-- LinkedIn -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="LIURL" class="">LinkedIn Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='LIURL' name='EditLIURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['LIURL'];?>
' />
						</div>
					</div>
				</div>

				<!-- Skype -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditForm' for="SkypeName" class="">Skype Name</label>
							<input form='EditForm' type='text' class='text-input form-control' id='SkypeName' name='EditSkypeName' 
							value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SkypeName'];?>
' placeholder="my.username" />
						</div>
					</div>
				</div>

				<!-- Quora -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="QuoraURL" class="">Quora Profile</label>
							<input form='EditForm' type='url' class='text-input form-control' id='QuoraURL' name='EditQuoraURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['QuoraURL'];?>
' />
						</div>
					</div>
				</div>

<?php }?><!-- /END ASIDE CONTENT FOR CALL-TO-ACTION WIDGET -->

				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb30'>
						Images/Media
						<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?>
						<small style="color:#337ab7;font-size:75%;font-style:italic"> *Upload your CTA widget image here; *It's best to use square image 500x500</small>
						<?php }?>
					</h3>
				</div>


				<!-- FEATURED IMAGE -->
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

					var uploader = new ss.SimpleUpload( {
						button: btn,
						url: '/ajax/adminuploader.php',
						progressUrl: '/ajax/adminuploadprogress.php',
						name: 'uploadfile',
						data: {customname: "<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SearchListingID'];?>
", dirname: "listings"},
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
							alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured listing image. Reduce the file size of your image and try again... Thanks!');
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
								feedImage.value = '/img/search/listings/'+response.file;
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
							<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['FeedImage'];?>
' />
						</div>
					</div>
				</div>

        <div class='row'>
          <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
            <?php if ($_smarty_tpl->getVariable('listingDetails')->value['FeedImage']==''){?><?php echo $_smarty_tpl->getVariable('FeatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
          </div>
          <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
            <a class='' href='<?php if ($_smarty_tpl->getVariable('listingDetails')->value['FeedImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['FeedImage'];?>
<?php }?>' title='' target='_blank'>
            <img class='featImgPreview<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?> cta<?php }?>' src='<?php if ($_smarty_tpl->getVariable('listingDetails')->value['FeedImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['FeedImage'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 Image' /></a>
          </div>
        </div>

        <div class='row mgt10'>
          <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
            <div class='form-group'>
              <button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
            </div>
          </div>
        </div>

<!-- BLOCKED CONTENT FOR CALL-TO-ACTION WIDGET -->
<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?>
<?php }else{ ?>

				<!-- Image 1 -->
				<div class="row mgt40">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CompanyImage" class="">Additional Image URL (#1)</label>
							<input form='EditForm' type='text' class='text-input form-control' id='CompanyImage' name='EditCompanyImage' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyImage'];?>
' />
						</div>
					</div>
				</div>

				<!-- Image 2 -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="AvatarImage" class="">Additional Image URL (#2)</label>
							<input form='EditForm' type='text' class='text-input form-control' id='AvatarImage' name='EditAvatarImage' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['AvatarImage'];?>
' />
						</div>
					</div>
				</div>

				<!-- Video URL -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="VideoURL" class="">Video URL</label>
							<input form='EditForm' type='text' class='text-input form-control' id='VideoURL' name='EditVideoURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['VideoURL'];?>
' />
						</div>
					</div>
				</div>

<?php }?><!-- /END BLOCKED CONTENT FOR CALL-TO-ACTION WIDGET -->
<!-- BLOCKED CONTENT FOR CALL-TO-ACTION WIDGET -->
<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?>
<?php }else{ ?>

        <hr class='mgt40 mgb20' />

				<!-- ADMIN -->
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgt20 mgb20'>Admin Settings</h3>
				</div>

				<!-- LISTING COMPANY -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb40">
							<label form='EditForm' for="CompanyID" class="">Company</label>
							<select form='EditForm' name='CompanyID' class="form-control">
							<?php  $_smarty_tpl->tpl_vars['myCompany'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCompany']->key => $_smarty_tpl->tpl_vars['myCompany']->value){
?>
							<option value='<?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myCompany']->value['CompanyID']==$_smarty_tpl->getVariable('listingDetails')->value['CompanyID']){?>SELECTED<?php }?>><?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyName'];?>
</option>
							<?php }} ?>
							</select>
						</div>
					</div>
				</div><!--/Listing Company-->

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb0">
							<input form='EditForm' type='checkbox' class="" id='IsPremium' name='IsPremium' <?php if ($_smarty_tpl->getVariable('listingDetails')->value['IsPremium']==1){?>checked="checked"<?php }?> />
							<label form='EditForm' for="IsPremium" class="">Premium Listing</label>
						</div>
					</div>
				</div>
        <hr class="hr20" />

				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz21 mgb20'>Choose/select where this listing/widget will display</h3>
				</div>

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="selectCategory" class="disp-b fntsz17 emph mgb10">Select GeoCategory pages for this listing/widget to display</label>
							<?php  $_smarty_tpl->tpl_vars['myCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('parent1List')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCat']->key => $_smarty_tpl->tpl_vars['myCat']->value){
?>
                <div class='fntsz9'>
                  <input form='EditForm' type='checkbox' class="" id='selParent<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
' name='selParent<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myCat']->value['IsSelected']==1){?>CHECKED<?php }?> />
                  <label form='EditForm' for="selectParent" class=""><?php echo $_smarty_tpl->tpl_vars['myCat']->value['CategoryName'];?>
</label>
                </div>
							<?php }} ?>
						</div>
					</div>
				</div>


				<!-- REGIONS -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgt20 mgb10">
							<div class="">
								<label form='EditForm' class="fntsz16 emph mgr10">Select Regions</label>
								<a href='#' onclick='return selRegionAllCheck();' class='regionButton bg-default mgl4'>Select All</a>
								<a href='#' onclick='return clearRegionCheck();' class='regionButton bg-danger'>Clear All</a>
							</div>
						</div>
					</div>
				</div>

				<div id='CityHoldAll'>
          <?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?>
            <?php if ($_smarty_tpl->tpl_vars['myRegion']->value['RegionID']==53){?>
              <input form='EditForm' type='checkbox' class="mgt0 mgb20 vertalignm" id='selRegion53' name='selRegion53' <?php if ($_smarty_tpl->tpl_vars['myRegion']->value['IsSelected']==1){?>CHECKED<?php }?> />
              <label form='EditForm' for="selRegion53" class="mgt0 mgb20">All GeoCategory Parent Pages</label>
            <?php }?>
          <?php }} ?>

					<?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?>
					<?php if ($_smarty_tpl->tpl_vars['myRegion']->value['RegionID']!=53){?>
					<?php if ($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity']==''){?>
        </div>

        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <div class='listLine lnhgt9 col-sm-1 col-md-1 col-lg-1 pdl0 pdr0'>
                <input form='EditForm' type='checkbox' class='regioncheck regioncheck<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
' id='selRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
' name='selRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myRegion']->value['IsSelected']==1){?>CHECKED<?php }?> />
                <label form='EditForm' for="selRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
" class="pdl6"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCode'];?>
</label>
              </div>
              <div class='listLines col-sm-5 col-md-5 col-lg-5 pdl0 pdr0'>
                <a href='#' onclick='return selRegionAllCheckState("<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
");' class='regionButton bg-default'>Select All</a>
                <a href='#' onclick='return clearRegionCheckState("<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
");' class='regionButton bg-danger'>Clear All</a>
                <a href='#' onclick='return showCityHold("<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
");' class='regionButton bg-default'>Show Cities</a>
                <a href='#' onclick='return hideCityHold("<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
");' class='regionButton bg-danger'>Hide Cities</a>
              </div>
            </div>
          </div>
        </div>

        <div id='CityHold<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
' style='display:none;'>
					<?php }else{ ?>
					<div class="row">
						<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
							<div class="form-group mgb0">

                <input form='EditForm' type='checkbox' class='regioncheck regioncheck<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
' id='selRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
' name='selRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myRegion']->value['IsSelected']==1){?>CHECKED<?php }?> />
                <label form='EditForm' for="selRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
" class="pdl6"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCode'];?>
</label>

							</div>
						</div>
					</div>
					<?php }?>
					<?php }?>
					<?php }} ?>
				</div><!--/Regions--><!--/Admin-->


<?php }?><!-- /END BLOCKED CONTENT FOR CALL-TO-ACTION WIDGET -->


				<div class="row mgt20">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
</button>
						</div>
					</div>
				</div>
			</form>

<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID']==1){?>
<?php }else{ ?>

      <?php $_template = new Smarty_Internal_Template("/core/back/viewfeedlistinglist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
      <?php $_template = new Smarty_Internal_Template("/core/back/viewtopiclistinglist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>

<?php }?>

      <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>

	
		<script type="text/javascript">
			// Script for phone# form input format
			$('input[type="tel"]').keyup(function() {$(this).val(function(i, val) {return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');});}).trigger('keyup');
		</script>
	

</div>