<?php /* Smarty version Smarty3-RC3, created on 2024-08-07 16:17:41
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchlandinglisting.tpl" */ ?>
<?php /*%%SmartyHeaderCode:86876602766b3f2856de178-70686271%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4a729c6ecc6d47a8f090194b97e0d12f6aeb93c0' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchlandinglisting.tpl',
      1 => 1696912429,
    ),
  ),
  'nocache_hash' => '86876602766b3f2856de178-70686271',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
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
        <input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0 wdt80' placeholder='password' value='' title='Password = DELETELISTING' />
				<input form='DeleteForm' type='hidden' name='Action' value='DELETELISTING' title='Password = DELETELISTING' />
				<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' />
			</form>
		</div>
		<?php }?>
		<?php if ($_smarty_tpl->getVariable('listingDetails')->value['IsPremium']==1){?>
				<?php }?>
	</div>

	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>

		<div class='pos-rel' id='ListingDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchlisting","outer_content",1,"",0);' autocomplete='on'>
				<input form='EditForm' type='hidden' id='SearchListingID' name='SearchListingID' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SearchListingID'];?>
' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='edit' />

        <!--=====LISTING PAGE URL=====-->
        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
              <label form='EditArticle' for="ArticleURL" class="hidden-xs hidden-sm">Listing Page URL</label>
              <label form='EditArticle' for="ArticleURL" class="hidden-md hidden-lg">View Your Listing</label>
              <span class='fntsz14 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingURL'];?>
<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Listing</i><a href='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingURL'];?>
' target='_blank' class='faHlp fa-eye'></a>
              </span>
              <span class='fntsz14 form-control hidden-md hidden-lg'>Preview Listing <a href='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingURL'];?>
' target='_blank' class='faHlp fa-eye'></a>
              </span>
            </div>
          </div>
        </div>

        <!--=== COMPANY URL ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditCompanyURL" class="">Company Website URL</label>
							<input form='EditForm' type='url' class='textbox form-control' id='EditCompanyURL' name='EditCompanyURL' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyURL'];?>
' required='' />
						</div>
					</div>
				</div>

        <!--=== COMPANY NAME ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditListingTitle" class="">Company Name</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditListingTitle' name='EditListingTitle' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
'  maxlength='60' placeholder='max 60 characters' required='' pattern='[^\x22\x27]+' />
						</div>
					</div>
				</div>

        <!--=== COMPANY SUB TITLE ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditSubTitle" class="">Subtitle (use industry-type or slogan)</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditSubTitle' name='EditSubTitle' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SubTitle'];?>
' placeholder='This field cannot contain "quotes" or &apos;apostrophies&apos;' pattern='[^\x22\x27]+' />
						</div>
					</div>
				</div>

        <!--=== COMPANY PHONE ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditCompanyPhone" class="">Company Phone</label>
							<input form='EditForm' type='tel' class='textbox form-control' id='EditCompanyPhone' name='EditCompanyPhone' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyPhone'];?>
' placeholder='435-234-5678' required='' />
						</div>
					</div>
				</div>

        
        <script type="text/javascript">
          $('input[type="tel"]').keyup(function() {
            $(this).val(function(i, val) {
              return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
            });
          });
        </script>
        

        <!--=== COMPANY LOCATION ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditCompanyAddress" class="">Street</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditCompanyAddress' name='EditCompanyAddress' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyAddress'];?>
' />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditCompanyCity" class="">City</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditCompanyCity' name='EditCompanyCity' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyCity'];?>
' required='' />
						</div>
					</div>
				</div>

				<div class="row">
          <div class="col-xs-6 col-sm-5 col-md-4 col-lg-3">
            <div class="form-group">
              <label form='EditForm' for="EditCompanyState" class="">State</label>
              <input form='EditForm' type='text' class='textbox form-control' id='EditCompanyState' name='EditCompanyState' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyState'];?>
' required='' />
                          </div>
          </div>

          <div class="col-xs-6 col-sm-5 col-md-4 col-lg-3">
            <div class="form-group">
              <label form='EditForm' for="EditCompanyZip" class="">Zip</label>
              <input form='EditForm' type='text' class='textbox form-control' id='EditCompanyZip' name='EditCompanyZip' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyZip'];?>
'  />
            </div>
          </div>
				</div>

        <!--=====COMPANY DESCRIPTION=====-->
				<div class="row">
					<div class="col-xs-12 col-sm-10">
						<div class="form-group">
							<label form='EditForm' for="EditListingDesc" class="">Description</label>
							<textarea form='EditForm' name='EditListingDesc' id='EditListingDesc' class='tinymce form-control hgt200'><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingDesc'];?>
</textarea>
						</div>
					</div>
				</div>

        <!--=== COMPANY STAFF ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10">
						<div class="form-group">
							<label form='EditForm' for="EditStaff" class="">Staff</label>
							<textarea form='EditForm' name='EditStaff' id='EditStaff' class='tinymce form-control'><?php echo $_smarty_tpl->getVariable('listingDetails')->value['Staff'];?>
</textarea>
						</div>
					</div>
				</div>

        <!--=== COMPANY FOCUS ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10">
						<div class="form-group">
							<label form='EditForm' for="EditClientFocus" class="">Specialty(ies)</label>
							<textarea form='EditForm' name='EditClientFocus' id='EditClientFocus' class='tinymce form-control'><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ClientFocus'];?>
</textarea>
						</div>
					</div>
				</div>

        <!--=== COMPANY KEYWORDS ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-12 col-md-10">
						<div class="form-group mgb40">
							<label form='EditForm' for="EditListingKeywords" class="">Keywords (comma separated)</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditListingKeywords' name='EditListingKeywords' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingKeywords'];?>
' placeholder='flugelbinders,widgets,red whatchamacallits' />
						</div>
					</div>
				</div>

				<!--=====FEATURED IMAGE=====-->
				<?php echo $_smarty_tpl->getVariable('FeaturedImageUploadButton')->value;?>

        <div style="font-size:15px;font-style:italic;color:#e1213d;margin:-6px auto 8px">Image with 4w x 3h dimensions works best</div>
				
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
							<label for="EditFeedImage" class="">Feed Image</label>
							<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['FeedImage'];?>
' />
						</div>
					</div>
				</div>

        <div class='row'>
          <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
            <?php if ($_smarty_tpl->getVariable('listingDetails')->value['FeedImage']==''){?><?php echo $_smarty_tpl->getVariable('ProfImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
          </div>
          <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
            <a class='' href='<?php if ($_smarty_tpl->getVariable('listingDetails')->value['FeedImage']==''){?>/rfimg/generic-company-logo.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['FeedImage'];?>
<?php }?>' title='' target='_blank'>
            <img class='profileImgPreview' style='width:200px;max-width:200px;min-width:200px;height:150px' src='<?php if ($_smarty_tpl->getVariable('listingDetails')->value['FeedImage']==''){?>/rfimg/generic-company-logo.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['FeedImage'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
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

        <!--=== COMPANY ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group mgt20">
							<label form='EditForm' for="EditCompanyID" class="">Company</label>
							<select form='EditForm' name='EditCompanyID' class="form-control">
								<option value='0'>--Select Company--</option>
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
				</div>

        <!--=== COMPANY USER/ADMIN ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditUserID" class="">User</label>
							<select form='EditForm' name='EditUserID' class="form-control">
								<option value='0'>--Select User--</option>
								<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('listingDetails')->value['UserID']){?>SELECTED<?php }?>><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</option>
								<?php }} ?>
							</select>
						</div>
					</div>
				</div>

        <!-- SAVE -->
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

        <hr class="mgt40" />

				<!--=====ADMIN=====-->
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz22 mgt20 mgb20'>Admin Settings</h3>
				</div>

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb0">
							<input form='EditForm' type='checkbox' class="" id='IsPremium' name='IsPremium' <?php if ($_smarty_tpl->getVariable('listingDetails')->value['IsPremium']==1){?>checked="checked"<?php }?> />
							<label form='EditForm' for="IsPremium" class="">Premium Listing</label>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<input form='EditForm' type='checkbox' class="" id='IgnoreContent' name='IgnoreContent' <?php if ($_smarty_tpl->getVariable('listingDetails')->value['IgnoreContent']==1){?>checked="checked"<?php }?> />
							<label form='EditForm' for="IgnoreContent" class="">Spider Ignore Content:</label>
						</div>
					</div>
				</div>

        <hr class="hr20" />

				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0">
					<h3 id='mn-subhd-h3' class='fntsz22 mgb20'>Choose/Select Display Widgets For This Listing</h3>
				</div>

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="selectCategory" class="fntsz16 emph disp-b">Select GeoCategory Topic(s) for this listing to display</label>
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

				<!--=====REGIONS=====-->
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

      <?php $_template = new Smarty_Internal_Template("/core/back/viewfeedlistinglist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
      <?php $_template = new Smarty_Internal_Template("/core/back/viewtopiclistinglist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
      <?php $_template = new Smarty_Internal_Template("/core/back/viewtopicgrouplistinglist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>

      <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>
</div>