<div class="content-box row">
	<div class="{$Columns12}">
    <h3 id='mn-subhd-h3' class='fntsz21'>Edit: <span class='clr-primary'>{$listingDetails.ListingTitle} {$TipAdminListing}</span></h3>

		{if $permissions.deletelisting == 1}
		<div style='position:absolute;right:15px;top:20px;'>
			<form class='form form-inline' id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","searchlisting","outer_content",1,"",0);'>
				<input form='DeleteForm' type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
        <input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0 wdt80' placeholder='password' value='' title='Password = DELETELISTING' />
				<input form='DeleteForm' type='hidden' name='Action' value='DELETELISTING' title='Password = DELETELISTING' />
				<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' />
			</form>
		</div>
		{/if}
		{if $listingDetails.IsPremium == 1}
		{*
		<div style='position:absolute;right:50px;top:20px;'>
			<form id='LoginAsForm' name='LoginAsForm' action="/protected/loginas.php" method="post">
				<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
				<input type='hidden' name='UserID' value='{$listingDetails.UserID}' />
				<input type='submit' class='button' value='Login As' />
			</form>
		</div>
		*}
		{/if}
	</div>

	<div class="content-box-content {$Columns12}">{$TipLinkSEOTips}
		<div class='pos-rel' id='ListingDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchlisting","outer_content",1,"",0);' autocomplete='on'>
				<input form='EditForm' type='hidden' id='SearchListingID' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='edit' />

        <!--=====LISTING PAGE URL=====-->
        <div class="row">
          <div class="{$Columns12}">
            <div class="form-group">
              <label form='EditArticle' for="ArticleURL" class="hidden-xs hidden-sm">Listing Page URL</label>
              <label form='EditArticle' for="ArticleURL" class="hidden-md hidden-lg">View Your Listing</label>
              <span class='fntsz14 form-control hidden-xs hidden-sm'>{$listingDetails.ListingURL}<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Listing</i><a href='{$listingDetails.ListingURL}' target='_blank' class='faHlp fa-eye'></a>
              </span>
              <span class='fntsz14 form-control hidden-md hidden-lg'>Preview Listing <a href='{$listingDetails.ListingURL}' target='_blank' class='faHlp fa-eye'></a>
              </span>
            </div>
          </div>
        </div>

        <!--=== COMPANY URL ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditCompanyURL" class="">Company Website URL</label>
							<input form='EditForm' type='url' class='textbox form-control' id='EditCompanyURL' name='EditCompanyURL' value='{$listingDetails.CompanyURL}' required='' />
						</div>
					</div>
				</div>

        <!--=== COMPANY NAME ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditListingTitle" class="">Company Name</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditListingTitle' name='EditListingTitle' value='{$listingDetails.ListingTitle}'  maxlength='60' placeholder='max 60 characters' required='' pattern='[^\x22\x27]+' />
						</div>
					</div>
				</div>

        <!--=== COMPANY SUB TITLE ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditSubTitle" class="">Subtitle (use industry-type or slogan)</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditSubTitle' name='EditSubTitle' value='{$listingDetails.SubTitle}' placeholder='This field cannot contain "quotes" or &apos;apostrophies&apos;' pattern='[^\x22\x27]+' />
						</div>
					</div>
				</div>

        <!--=== COMPANY PHONE ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditCompanyPhone" class="">Company Phone</label>
							<input form='EditForm' type='tel' class='textbox form-control' id='EditCompanyPhone' name='EditCompanyPhone' value='{$listingDetails.CompanyPhone}' placeholder='435-234-5678' required='' />
						</div>
					</div>
				</div>

        {literal}
        <script type="text/javascript">
          $('input[type="tel"]').keyup(function() {
            $(this).val(function(i, val) {
              return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
            });
          });
        </script>
        {/literal}

        <!--=== COMPANY LOCATION ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditCompanyAddress" class="">Street</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditCompanyAddress' name='EditCompanyAddress' value='{$listingDetails.CompanyAddress}' />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
						<div class="form-group">
							<label form='EditForm' for="EditCompanyCity" class="">City</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditCompanyCity' name='EditCompanyCity' value='{$listingDetails.CompanyCity}' required='' />
						</div>
					</div>
				</div>

				<div class="row">
          <div class="col-xs-6 col-sm-5 col-md-4 col-lg-3">
            <div class="form-group">
              <label form='EditForm' for="EditCompanyState" class="">State</label>
              <input form='EditForm' type='text' class='textbox form-control' id='EditCompanyState' name='EditCompanyState' value='{$listingDetails.CompanyState}' required='' />
              {*<!--
              <select form='EditForm' id='EditCompanyState' name='EditCompanyState' class='form-control'>
                <option value='0'>--State--</option>
                <option value=''>AL</option><option value=''>AK</option><option value=''>AZ</option><option value=''>AR</option>
                <option value=''>CA</option><option value=''>CO</option><option value=''>CT</option><option value=''>DE</option>
                <option value=''>DC</option><option value=''>FL</option><option value=''>GA</option><option value=''>HI</option>
                <option value=''>ID</option><option value=''>IL</option><option value=''>IN</option><option value=''>IA</option>
                <option value=''>KS</option><option value=''>KY</option><option value=''>LA</option><option value=''>ME</option>
                <option value=''>MD</option><option value=''>MA</option><option value=''>MI</option><option value=''>MN</option>
                <option value=''>MS</option><option value=''>MO</option><option value=''>MT</option><option value=''>NE</option>
                <option value=''>NV</option><option value=''>NH</option><option value=''>NJ</option><option value=''>NM</option>
                <option value=''>NY</option><option value=''>NC</option><option value=''>ND</option><option value=''>OH</option>
                <option value=''>OK</option><option value=''>OR</option><option value=''>PA</option><option value=''>RI</option>
                <option value=''>SC</option><option value=''>SD</option><option value=''>TN</option><option value=''>TX</option>
                <option value=''>UT</option><option value=''>VT</option><option value=''>VA</option><option value=''>WA</option>
                <option value=''>WV</option><option value=''>WI</option><option value=''>WY</option>
              </select>
              -->*}
            </div>
          </div>

          <div class="col-xs-6 col-sm-5 col-md-4 col-lg-3">
            <div class="form-group">
              <label form='EditForm' for="EditCompanyZip" class="">Zip</label>
              <input form='EditForm' type='text' class='textbox form-control' id='EditCompanyZip' name='EditCompanyZip' value='{$listingDetails.CompanyZip}'  />
            </div>
          </div>
				</div>

        <!--=====COMPANY DESCRIPTION=====-->
				<div class="row">
					<div class="col-xs-12 col-sm-10">
						<div class="form-group">
							<label form='EditForm' for="EditListingDesc" class="">Description</label>
							<textarea form='EditForm' name='EditListingDesc' id='EditListingDesc' class='tinymce form-control hgt200'>{$listingDetails.ListingDesc}</textarea>
						</div>
					</div>
				</div>

        <!--=== COMPANY STAFF ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10">
						<div class="form-group">
							<label form='EditForm' for="EditStaff" class="">Staff</label>
							<textarea form='EditForm' name='EditStaff' id='EditStaff' class='tinymce form-control'>{$listingDetails.Staff}</textarea>
						</div>
					</div>
				</div>

        <!--=== COMPANY FOCUS ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-10">
						<div class="form-group">
							<label form='EditForm' for="EditClientFocus" class="">Specialty(ies)</label>
							<textarea form='EditForm' name='EditClientFocus' id='EditClientFocus' class='tinymce form-control'>{$listingDetails.ClientFocus}</textarea>
						</div>
					</div>
				</div>

        <!--=== COMPANY KEYWORDS ===-->
				<div class="row">
					<div class="col-xs-12 col-sm-12 col-md-10">
						<div class="form-group mgb40">
							<label form='EditForm' for="EditListingKeywords" class="">Keywords (comma separated)</label>
							<input form='EditForm' type='text' class='textbox form-control' id='EditListingKeywords' name='EditListingKeywords' value='{$listingDetails.ListingKeywords}' placeholder='flugelbinders,widgets,red whatchamacallits' />
						</div>
					</div>
				</div>

				<!--=====FEATURED IMAGE=====-->
				{$FeaturedImageUploadButton}
        <div style="font-size:15px;font-style:italic;color:#e1213d;margin:-6px auto 8px">Image with 4w x 3h dimensions works best</div>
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
					data: {customname: "{/literal}{$listingDetails.SearchListingID}{literal}", dirname: "listings"},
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
				{/literal}

				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="EditFeedImage" class="">Feed Image</label>
							<input type='text' class='text-input form-control' id='EditFeedImage' name='EditFeedImage' value='{$listingDetails.FeedImage}' />
						</div>
					</div>
				</div>

        <div class='row'>
          <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
            {if $listingDetails.FeedImage == ''}{$ProfImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
          </div>
          <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
            <a class='' href='{if $listingDetails.FeedImage == ''}/rfimg/generic-company-logo.png{else}{$listingDetails.FeedImage}{/if}' title='' target='_blank'>
            <img class='profileImgPreview' style='width:200px;max-width:200px;min-width:200px;height:150px' src='{if $listingDetails.FeedImage == ''}/rfimg/generic-company-logo.png{else}{$listingDetails.FeedImage}{/if}' alt='{$listingDetails.ListingTitle} Image' title='{$listingDetails.ListingTitle} Image' /></a>
          </div>
        </div><!-- /Featured image -->

        <div class='row mgt10'>
          <div class='{$Columns12}'>
            <div class='form-group'>
              <button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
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
								{foreach from=$companyList item=myCompany}
								<option value='{$myCompany.CompanyID}' {if $myCompany.CompanyID == $listingDetails.CompanyID}SELECTED{/if}>{$myCompany.CompanyName}</option>
								{/foreach}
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
								{foreach from=$userList item=myUser}
								<option value='{$myUser.UserID}' {if $myUser.UserID == $listingDetails.UserID}SELECTED{/if}>{$myUser.FirstName} {$myUser.LastName}</option>
								{/foreach}
							</select>
						</div>
					</div>
				</div>

        <!-- SAVE -->
				<div class="row mgt20">
					<div class="{$Columns12}">
						<div class="form-group">
							<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE/SAVE {$listingDetails.ListingTitle}</button>
						</div>
					</div>
				</div>

        <hr class="mgt40" />

				<!--=====ADMIN=====-->
				<div class="{$Columns12} pdl0">
					<h3 id='mn-subhd-h3' class='fntsz22 mgt20 mgb20'>Admin Settings</h3>
				</div>

				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group mgb0">
							<input form='EditForm' type='checkbox' class="" id='IsPremium' name='IsPremium' {if $listingDetails.IsPremium == 1}checked="checked"{/if} />
							<label form='EditForm' for="IsPremium" class="">Premium Listing</label>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<input form='EditForm' type='checkbox' class="" id='IgnoreContent' name='IgnoreContent' {if $listingDetails.IgnoreContent == 1}checked="checked"{/if} />
							<label form='EditForm' for="IgnoreContent" class="">Spider Ignore Content:</label>
						</div>
					</div>
				</div>

        <hr class="hr20" />

				<div class="{$Columns12} pdl0">
					<h3 id='mn-subhd-h3' class='fntsz22 mgb20'>Choose/Select Display Widgets For This Listing</h3>
				</div>

				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label form='EditForm' for="selectCategory" class="fntsz16 emph disp-b">Select GeoCategory Topic(s) for this listing to display</label>
							{foreach from=$parent1List item=myCat}
                <div class='fntsz9'>
                  <input form='EditForm' type='checkbox' class="" id='selParent{$myCat.SearchCategoryID}' name='selParent{$myCat.SearchCategoryID}' {if $myCat.IsSelected == 1}CHECKED{/if} />
                  <label form='EditForm' for="selectParent" class="">{$myCat.CategoryName}</label>
                </div>
							{/foreach}
						</div>
					</div>
				</div>

				<!--=====REGIONS=====-->
				<div class="row">
					<div class="{$Columns12}">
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
          {foreach from=$regionList item=myRegion}
            {if $myRegion.RegionID == 53}
              <input form='EditForm' type='checkbox' class="mgt0 mgb20 vertalignm" id='selRegion53' name='selRegion53' {if $myRegion.IsSelected == 1}CHECKED{/if} />
              <label form='EditForm' for="selRegion53" class="mgt0 mgb20">All GeoCategory Parent Pages</label>
            {/if}
          {/foreach}

					{foreach from=$regionList item=myRegion}
					{if $myRegion.RegionID != 53}
					{if $myRegion.RegionCity == ''}
        </div>

        <div class="row">
          <div class="{$Columns12}">
            <div class="form-group">
              <div class='listLine lnhgt9 col-sm-1 col-md-1 col-lg-1 pdl0 pdr0'>
                <input form='EditForm' type='checkbox' class='regioncheck regioncheck{$myRegion.RegionState}' id='selRegion{$myRegion.RegionID}' name='selRegion{$myRegion.RegionID}' {if $myRegion.IsSelected == 1}CHECKED{/if} />
                <label form='EditForm' for="selRegion{$myRegion.RegionID}" class="pdl6">{$myRegion.RegionCode}</label>
              </div>
              <div class='listLines col-sm-5 col-md-5 col-lg-5 pdl0 pdr0'>
                <a href='#' onclick='return selRegionAllCheckState("{$myRegion.RegionState}");' class='regionButton bg-default'>Select All</a>
                <a href='#' onclick='return clearRegionCheckState("{$myRegion.RegionState}");' class='regionButton bg-danger'>Clear All</a>
                <a href='#' onclick='return showCityHold("{$myRegion.RegionState}");' class='regionButton bg-default'>Show Cities</a>
                <a href='#' onclick='return hideCityHold("{$myRegion.RegionState}");' class='regionButton bg-danger'>Hide Cities</a>
              </div>
            </div>
          </div>
        </div>

        <div id='CityHold{$myRegion.RegionState}' style='display:none;'>
					{else}
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group mgb0">

                <input form='EditForm' type='checkbox' class='regioncheck regioncheck{$myRegion.RegionState}' id='selRegion{$myRegion.RegionID}' name='selRegion{$myRegion.RegionID}' {if $myRegion.IsSelected == 1}CHECKED{/if} />
                <label form='EditForm' for="selRegion{$myRegion.RegionID}" class="pdl6">{$myRegion.RegionCode}</label>

							</div>
						</div>
					</div>
					{/if}
					{/if}
					{/foreach}
				</div><!--/Regions--><!--/Admin-->

				<div class="row mgt20">
					<div class="{$Columns12}">
						<div class="form-group">
							<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE/SAVE {$listingDetails.ListingTitle}</button>
						</div>
					</div>
				</div>
			</form>

      {include file="/core/back/viewfeedlistinglist.tpl"}
      {include file="/core/back/viewtopiclistinglist.tpl"}
      {include file="/core/back/viewtopicgrouplistinglist.tpl"}

      {$WordCounterEmbed}
		</div>
	</div>
</div>