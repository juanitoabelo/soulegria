{strip}

	<div class="content-box row">
		<div class="{$Columns12}">
			<h3 id='mn-subhd-h3'>Add New Company Listing {$TipAdminListingAdd}</h3>
		</div>

		<div class="content-box-content {$Columns12}">
			<div style='position:relative;' id='ListingDetails'>
				<form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);' autocomplete='on'>
					<input form='AddForm' type='hidden' id='Action' name='Action' value='add' />
					<input form='AddForm' type='hidden' id='LandingPageID' name='LandingPageID' value='0' />
					<input form='AddForm' type='hidden' id='IsLandingPage' name='IsLandingPage' value='1' />
					<input form='AddForm' type='hidden' id='ListingURL' name='ListingURL' value='' />

					<!--=== COMPANY URL ===-->
					<div class="row">
						<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
							<div class="form-group">
								<label form='AddForm' for="CompanyURL" class="">Company Website URL</label>
								<input form='AddForm' type='url' class='textbox form-control' id='CompanyURL' name='CompanyURL' value='' placeholder="http://www.example.com" required='' />
							</div>
						</div>
					</div>

					<!--=== COMPANY NAME ===-->
					<div class="row">
						<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
							<div class="form-group">
								<label form='AddForm' for="ListingTitle" class="">Company Name</label>
								<input form='AddForm' type='text' class='textbox form-control' id='ListingTitle' name='ListingTitle' value='' required='' pattern="[A-Za-z0-9-\s]{ldelim}4,60{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (min 4 - max 60 characters)." />
							</div>
						</div>
					</div>

					<!--=== COMPANY SUB TITLE ===-->
					<div class="row">
						<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
							<div class="form-group">
								<label form='AddForm' for="SubTitle" class="">Subtitle (use industry-type or slogan)</label>
								<input form='AddForm' type='text' class='textbox form-control' id='SubTitle' name='SubTitle' value='' pattern="[^'\x22]+" title="This field must not contain apostrophies or quotes (50 characters or less)." maxlength="50" />
							</div>
						</div>
					</div>

					<!--=== COMPANY PHONE ===-->
					<div class="row">
						<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
							<div class="form-group">
								<label form='AddForm' for="ContactPhone" class="">Company Phone</label>
								<input form='AddForm' type='tel' class='textbox form-control' id='ContactPhone' name='ContactPhone' value='' placeholder='435-234-5678' required='' />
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
								<label form='AddForm' for="CompanyAddress" class="">Street</label>
								<input form='AddForm' type='text' class='textbox form-control' id='CompanyAddress' name='CompanyAddress' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
							<div class="form-group">
								<label form='AddForm' for="CompanyCity" class="">City</label>
								<input form='AddForm' type='text' class='textbox form-control' id='CompanyCity' name='CompanyCity' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-xs-6 col-sm-5 col-md-4 col-lg-3">
							<div class="form-group">
								<label form='AddForm' for="CompanyState" class="">State</label>
								<input form='AddForm' type='text' class='textbox form-control' id='CompanyState' name='CompanyState' value='' pattern="[A-Z]{ldelim}2{rdelim}" title="This field can only contain 2 uppercase letters (use state abbreviation please)." />
								{*<!--
								<select form='AddForm' id='CompanyState' name='CompanyState' class='form-control'>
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
								<label form='AddForm' for="CompanyZip" class="">Zip</label>
								<input form='AddForm' type='text' class='textbox form-control' id='CompanyZip' name='CompanyZip' value='' pattern="[0-9-]{ldelim}5,{rdelim}" title="This field can only contain numbers & hyphens (min 5 characters)." />
							</div>
						</div>
					</div>

					<!--=====COMPANY DESCRIPTION=====-->
					<div class="row">
						<div class="col-xs-12 col-sm-10">
							<div class="form-group mgb20">
								<label form='AddForm' for="ListingDesc" class="">Description</label>
								<textarea form='AddForm' name='ListingDesc' id='ListingDesc' class='tinymce form-control hgt200'></textarea>
							</div>
						</div>
					</div>

					<!--=== COMPANY STAFF ===-->
					<div class="row">
						<div class="col-xs-12 col-sm-10">
							<div class="form-group mgb20">
								<label form='AddForm' for="Staff" class="">Staff</label>
								<textarea form='AddForm' name='Staff' id='Staff' class='tinymce form-control'></textarea>
							</div>
						</div>
					</div>

					<!--=== COMPANY FOCUS ===-->
					<div class="row">
						<div class="col-xs-12 col-sm-10">
							<div class="form-group mgb40">
								<label form='AddForm' for="ClientFocus" class="">Specialty(ies)</label>
								<textarea form='AddForm' name='ClientFocus' id='ClientFocus' class='tinymce form-control'></textarea>
							</div>
						</div>
					</div>

					<!--=== COMPANY KEYWORDS ===-->
					<div class="row">
						<div class="col-xs-12 col-sm-12 col-md-10">
							<div class="form-group">
								<label form='AddForm' for="ListingKeywords" class="">Keywords (comma separated)</label>
								<input form='AddForm' type='text' class='textbox form-control' id='ListingKeywords' name='ListingKeywords' value='' placeholder='flugelbinders,widgets,red whatchamacallits' />
							</div>
						</div>
					</div>

					<!--=== COMPANY ===-->
					<div class="row">
						<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6">
							<div class="form-group">
								<label form='AddForm' for="CompanyID" class="">Company</label>
								<select form='AddForm' name='CompanyID' class="form-control">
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
								<label form='AddForm' for="UserID" class="">User</label>
								<select form='AddForm' name='UserID' class="form-control">
									<option value='0'>--Select User--</option>
									{foreach from=$userList item=myUser}
									<option value='{$myUser.UserID}' {if $myUser.UserID == $listingDetails.UserID}SELECTED{/if}>{$myUser.FirstName} {$myUser.LastName}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					<div class="row mgt30">
						<div class="{$Columns12}">
							<div class="form-group">
								<button form='AddForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE NEW COMPANY LISTING</button>
							</div>
						</div>
					</div>

				</form>
				{$WordCounterEmbed}
			</div>
		</div>
	</div>
{/strip}