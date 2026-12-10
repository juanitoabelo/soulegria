{include file="/core/back/backheader.tpl"}
	{strip}
	
	<div class="row" style='margin-bottom:0px;padding-left:35px;'>
		<div class="col-md-12">
			<h3 id='mn-subhd-h3'>
				{if $subPage == 'personal'}
					Name and Program
				{elseif $subPage == 'company'}
					Company Details
				{elseif $subPage == 'location'}
					Primary Location
				{elseif $subPage == 'image'}
					Add Photo / Logo
				{elseif $subPage == 'pass'}
					Reset Password
				{else}
					Company Profile
				{/if}
			</h3>
		</div>
		<div class="col-md-11" style='font-size:13px;'>
		{if $subPage == 'personal'}
			Welcome to your new home on the web. Here, you will be able to promote yourself, your organization or your company. Using Therapy Insider you will be able to provide the most important information in order to distinguish yourself to your future customers and peers. Now it's time to fill out your profile. The more information you provide, the easier time your audience will have finding you. Once you've filled out your profile as completely as you are able to, you can start publishing articles.
		{elseif $subPage == 'location'}
			Your primary location is where you and/or your primary practice or program is located. If you have more than one location, you'll be able to add it later.
		{/if}
		</div>
	</div>
	
	<div style='padding:35px;'>
		{if $subPage == 'personal'}
			<form id='EditListing' name='EditListing' onsubmit='return doHelper("EditListing","SearchListing","",0,"",0);'>
				<input type='hidden' id='Action' name='Action' value='editprofile' />
			    <input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
			    
			    <div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditNameTitle" class="">Title (Dr., Mr., Mrs. etc)</label>
							<select name="EditNameTitle" class='form-control'>
								<option value=""></option>
			        			<option {if $listingDetails.NameTitle == 'Dr.'}SELECTED{/if} value="Dr.">Dr.</option>
			        			<option {if $listingDetails.NameTitle == 'Drs.'}SELECTED{/if} value="Drs.">Drs.</option>
			        			<option {if $listingDetails.NameTitle == 'Mr.'}SELECTED{/if} value="Mr.">Mr.</option>
			        			<option {if $listingDetails.NameTitle == 'Mrs.'}SELECTED{/if} value="Mrs.">Mrs.</option>
			        			<option {if $listingDetails.NameTitle == 'Miss.'}SELECTED{/if} value="Miss.">Miss.</option>
			        			<option {if $listingDetails.NameTitle == 'Ms.'}SELECTED{/if} value="Ms.">Ms.</option>
			        			<option {if $listingDetails.NameTitle == 'Prof.'}SELECTED{/if} value="Prof.">Prof.</option>
			        			<option {if $listingDetails.NameTitle == 'Rev.'}SELECTED{/if} value="Rev.">Rev.</option>
			        			<option {if $listingDetails.NameTitle == 'Rabbi'}SELECTED{/if} value="Rabbi">Rabbi</option>
			        			<option {if $listingDetails.NameTitle == 'Sister'}SELECTED{/if} value="Sister">Sister</option>
			        		</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditFirstName" class="">First Name</label>
							<input type="text" class="text-input form-control" name="EditFirstName" value="{$listingDetails.FirstName}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditMiddleName" class="">Middle Name (optional)</label>
							<input type="text" class="text-input form-control" name="EditMiddleName" value="{$listingDetails.MiddleName}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditLastName" class="">Last Name</label>
							<input type="text" class="text-input form-control" name="EditLastName" value="{$listingDetails.LastName}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditCompanyName" class="">Program Name (if applicable)</label>
							<input type="text" class="text-input form-control" name="EditCompanyName" value="{$listingDetails.CompanyName}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditUseCompanyName" class="">Use Program Name instead of Contact Name for Profile</label>
							<select name="EditUseCompanyName" class='form-control'>
								<option {if $listingDetails.UseCompanyName == 0}SELECTED{/if} value='0'>No</option>
				        		<option {if $listingDetails.UseCompanyName == 1}SELECTED{/if} value='1'>Yes</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditFirstName" class="">Credentials (optional)<br>Specify the initials to be included after your name (PhD, MA, LCSW, etc.)</label>
							<input type="text" class="text-input form-control" name="EditCredentials" value="{$listingDetails.Credentials}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditSubTitle" class="">Short Description<br>(ie. Therapist, Psychologist, etc.)</label>
							<input type="text" class="text-input form-control" name="EditSubTitle" value="{$listingDetails.SubTitle}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditGender" class="">Gender</label>
							<select name="EditGender" class="form-control">
								<option value="0"></option>
				        		<option {if $listingDetails.Gender == 'Male'}SELECTED{/if} value="Male">Male</option>
				        		<option {if $listingDetails.Gender == 'Female'}SELECTED{/if} value="Female">Female</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditCompanyURL" class="">Website<br>If you have a website include its address here</label>
							<input type="text" class="text-input form-control" name="EditCompanyURL" value="{$listingDetails.CompanyURL}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
						</div>
					</div>
				</div>
		
			</form>
		{/if}
		{if $subPage == 'pass'}
				
			<form id='EditListing' name='EditListing' onsubmit='return doHelper("EditListing","User","",0,"",0);'>
	    		<input type='hidden' id='Action' name='Action' value='setpass' />
	    		<input type='hidden' name='UserID' value='{$userID}' />
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="MyPassword" class="">Enter Password</label>
							<input type="password" class="text-input form-control" name="MyPassword" value="" />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
						</div>
					</div>
				</div>
			
			</form>		
			
		{/if}
		{if $subPage == 'company'}
			
			<form id='EditListing' name='EditListing' onsubmit='return doHelper("EditListing","SearchListing","",0,"",0);'>
	    		<input type='hidden' id='Action' name='Action' value='editprofile' />
	    		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />

				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
						</div>
					</div>
				</div>
			
			</form>		
			
		{/if}
		{if $subPage == 'location'}
					
			<form id='EditListing' name='EditListing' onsubmit='return doHelper("EditListing","SearchListing","",0,"",0);'>
	    		<input type='hidden' id='Action' name='Action' value='editprofile' />
	    		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditCompanyAddress" class="">Street Address</label>
							<input type="text" class="text-input form-control" name="EditCompanyAddress" value="{$listingDetails.CompanyAddress}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditCompanyCity" class="">City</label>
							<input type="text" class="text-input form-control" name="EditCompanyCity" value="{$listingDetails.CompanyCity}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditCompanyState" class="">State</label>
							<select name="EditCompanyState" class="form-control">
								<option value="">Select State/Province...</option>
			        			<option {if $listingDetails.CompanyState == 'Alabama'}SELECTED{/if} value="Alabama">Alabama</option>
			        			<option {if $listingDetails.CompanyState == 'Alaska'}SELECTED{/if} value="Alaska">Alaska</option>
			        			<option {if $listingDetails.CompanyState == 'Arizona'}SELECTED{/if} value="Arizona">Arizona</option>
			        			<option {if $listingDetails.CompanyState == 'Arkansas'}SELECTED{/if} value="Arkansas">Arkansas</option>
			        			<option {if $listingDetails.CompanyState == 'California'}SELECTED{/if} value="California">California</option>
			        			<option {if $listingDetails.CompanyState == 'Colorado'}SELECTED{/if} value="Colorado">Colorado</option>
			        			<option {if $listingDetails.CompanyState == 'Connecticut'}SELECTED{/if} value="Connecticut">Connecticut</option>
			        			<option {if $listingDetails.CompanyState == 'Delaware'}SELECTED{/if} value="Delaware">Delaware</option>
			        			<option {if $listingDetails.CompanyState == 'District of Columbia'}SELECTED{/if} value="District of Columbia">District of Columbia</option>
			        			<option {if $listingDetails.CompanyState == 'Florida'}SELECTED{/if} value="Florida">Florida</option>
			        			<option {if $listingDetails.CompanyState == 'Georgia'}SELECTED{/if} value="Georgia">Georgia</option>
			        			<option {if $listingDetails.CompanyState == 'Guam'}SELECTED{/if} value="Guam">Guam</option>
			        			<option {if $listingDetails.CompanyState == 'Hawaii'}SELECTED{/if} value="Hawaii">Hawaii</option>
			        			<option {if $listingDetails.CompanyState == 'Idaho'}SELECTED{/if} value="Idaho">Idaho</option>
			        			<option {if $listingDetails.CompanyState == 'Illinois'}SELECTED{/if} value="Illinois">Illinois</option>
			        			<option {if $listingDetails.CompanyState == 'Indiana'}SELECTED{/if} value="Indiana">Indiana</option>
			        			<option {if $listingDetails.CompanyState == 'Iowa'}SELECTED{/if} value="Iowa">Iowa</option>
			        			<option {if $listingDetails.CompanyState == 'Kansas'}SELECTED{/if} value="Kansas">Kansas</option>
			        			<option {if $listingDetails.CompanyState == 'Kentucky'}SELECTED{/if} value="Kentucky">Kentucky</option>
			        			<option {if $listingDetails.CompanyState == 'Louisiana'}SELECTED{/if} value="Louisiana">Louisiana</option>
			        			<option {if $listingDetails.CompanyState == 'Maine'}SELECTED{/if} value="Maine">Maine</option>
			        			<option {if $listingDetails.CompanyState == 'Maryland'}SELECTED{/if} value="Maryland">Maryland</option>
			        			<option {if $listingDetails.CompanyState == 'Massachusetts'}SELECTED{/if} value="Massachusetts">Massachusetts</option>
			        			<option {if $listingDetails.CompanyState == 'Michigan'}SELECTED{/if} value="Michigan">Michigan</option>
			        			<option {if $listingDetails.CompanyState == 'Minnesota'}SELECTED{/if} value="Minnesota">Minnesota</option>
			        			<option {if $listingDetails.CompanyState == 'Mississippi'}SELECTED{/if} value="Mississippi">Mississippi</option>
			        			<option {if $listingDetails.CompanyState == 'Missouri'}SELECTED{/if} value="Missouri">Missouri</option>
			        			<option {if $listingDetails.CompanyState == 'Montana'}SELECTED{/if} value="Montana">Montana</option>
			        			<option {if $listingDetails.CompanyState == 'Nebraska'}SELECTED{/if} value="Nebraska">Nebraska</option>
			        			<option {if $listingDetails.CompanyState == 'Nevada'}SELECTED{/if} value="Nevada">Nevada</option>
			        			<option {if $listingDetails.CompanyState == 'New Hampshire'}SELECTED{/if} value="New Hampshire">New Hampshire</option>
			        			<option {if $listingDetails.CompanyState == 'New Jersey'}SELECTED{/if} value="New Jersey">New Jersey</option>
			        			<option {if $listingDetails.CompanyState == 'New Mexico'}SELECTED{/if} value="New Mexico">New Mexico</option>
			        			<option {if $listingDetails.CompanyState == 'New York'}SELECTED{/if} value="New York">New York</option>
			        			<option {if $listingDetails.CompanyState == 'North Carolina'}SELECTED{/if} value="North Carolina">North Carolina</option>
			        			<option {if $listingDetails.CompanyState == 'North Dakota'}SELECTED{/if} value="North Dakota">North Dakota</option>
			        			<option {if $listingDetails.CompanyState == 'Ohio'}SELECTED{/if} value="Ohio">Ohio</option>
			        			<option {if $listingDetails.CompanyState == 'Oklahoma'}SELECTED{/if} value="Oklahoma">Oklahoma</option>
			        			<option {if $listingDetails.CompanyState == 'Oregon'}SELECTED{/if} value="Oregon">Oregon</option>
			        			<option {if $listingDetails.CompanyState == 'Pennsylvania'}SELECTED{/if} value="Pennsylvania">Pennsylvania</option>
			        			<option {if $listingDetails.CompanyState == 'Rhode Island'}SELECTED{/if} value="Rhode Island">Rhode Island</option>
			        			<option {if $listingDetails.CompanyState == 'South Carolina'}SELECTED{/if} value="South Carolina">South Carolina</option>
			        			<option {if $listingDetails.CompanyState == 'South Dakota'}SELECTED{/if} value="South Dakota">South Dakota</option>
			        			<option {if $listingDetails.CompanyState == 'Tennessee'}SELECTED{/if} value="Tennessee">Tennessee</option>
			        			<option {if $listingDetails.CompanyState == 'Texas'}SELECTED{/if} value="Texas">Texas</option>
			        			<option {if $listingDetails.CompanyState == 'Utah'}SELECTED{/if} value="Utah">Utah</option>
			        			<option {if $listingDetails.CompanyState == 'Vermont'}SELECTED{/if} value="Vermont">Vermont</option>
			        			<option {if $listingDetails.CompanyState == 'Virginia'}SELECTED{/if} value="Virginia">Virginia</option>
			        			<option {if $listingDetails.CompanyState == 'Washington'}SELECTED{/if} value="Washington">Washington</option>
			        			<option {if $listingDetails.CompanyState == 'West Virginia'}SELECTED{/if} value="West Virginia">West Virginia</option>
			        			<option {if $listingDetails.CompanyState == 'Wisconsin'}SELECTED{/if} value="Wisconsin">Wisconsin</option>
			        			<option {if $listingDetails.CompanyState == 'Wyoming'}SELECTED{/if} value="Wyoming">Wyoming</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditCompanyZip" class="">Zip</label>
							<input type="text" class="text-input form-control" name="EditCompanyZip" value="{$listingDetails.CompanyZip}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditCompanyPhone" class="">How can people reach you by phone?</label>
							<input type="text" class="text-input form-control" name="EditCompanyPhone" value="{$listingDetails.CompanyPhone}">
						</div>
					</div>
				</div>
			
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
						</div>
					</div>
				</div>
			
			</form>		
			
		{/if}
		{if $subPage == 'image'}
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label for="EditThumbnail" class="">Logo or Company Photo <br /></label>
		            	{$errormsg}
		            	{$image_content}
		            	{*
		            	<div id='upload_thumb' style='position:relative;height:181px;'>
			            	<div id='pickprofilehold'>
			            		{if $listingDetails.CompanyImage != ''}
			            			<img id='thumbnailpic' style='position:absolute;bottom:0px;left:0px;' height=181 width=216 src='{$listingDetails.CompanyImage}' />
			            		{else}
			            			<img id='thumbnailpic' style='position:absolute;bottom:0px;left:0px;' height=181 width=216 src='{$THEFULLURL}img/clear_up.png' />
			            		{/if}
			            		<a href='#' style='display:block;position:absolute;bottom:0px;left:0px;width:216px;height:181px;z-index:2;' id='pickprofile'></a>
			            	</div>
			        		<div id='picprogress' style='position:absolute;top:50px;left:20px;font-size:10px;color:#b2830d;'></div>
			            </div>
			            *}
					</div>
				</div>
			</div>
		
		{/if}
	</div>	
    {/strip}
{include file="/core/back/backfooter.tpl"}