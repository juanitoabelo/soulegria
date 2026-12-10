{strip}

	<div class="content-box row">
		<div class="{$Columns12}">
			<h3 id='mn-subhd-h3'>Add New Widget {$TipAdminListingAdd}</h3>
		</div>

		<div class="content-box-content {$Columns12}">
			<div class='pos-rel' id='ListingDetails'>
				<form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);'>
					<input form='AddForm' type='hidden' id='Action' name='Action' value='add' />
					<input form='AddForm' type='hidden' id='LandingPageID' name='LandingPageID' value='0' />

					<!-- Widget Title -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='AddForm' for="ListingTitle" class="">Widget Title</label>
								<input form='AddForm' type='text' required='' class='text-input form-control' id='ListingTitle' name='ListingTitle' value='' pattern="[A-Za-z0-9-\s]{ldelim}4,50{rdelim}" title="This field can only contain letters, numbers, spaces & hyphens (min 4 - max 50 characters)." />
							</div>
						</div>
					</div>

					<!-- Widget URL -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='AddForm' for="ListingURL" class="">Widget URL (page url)</label>
								<input form='AddForm' type='text' required='' class='text-input form-control' id='ListingURL' name='ListingURL' onblur='getmeta();' value='' placeholder="http://www.example.com" />
							</div>
						</div>
					</div>

					<!-- Widget Text -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='AddForm' for="ListingDesc" class="">Widget Text</label>
								<textarea form='AddForm' id='ListingDesc' name='ListingDesc' class="tinymce form-control hgt200"></textarea>
							</div>
						</div>
					</div>

					<!-- Keywords/Tags -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='AddForm' for="ListingKeywords" class="">Keywords/Tags (comma separated)</label>
								<input form='AddForm' type='text' class='text-input form-control' id='ListingKeywords' name='ListingKeywords' value='' />
							</div>
						</div>
					</div>

					<!-- LISTING COMPANY -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='AddForm' for="CompanyID" class="">Company</label>
								<select form='AddForm' class="form-control" name='CompanyID'>
									{foreach from=$companyList item=myCompany}
									<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					<div class="row mgt20">
						<div class="{$Columns12}">
							<div class="form-group mgb20">
								<button form='AddForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE NEW LISTING</button>
							</div>
						</div>
					</div>

				</form>
				{$WordCounterEmbed}
			</div>
		</div>
	</div>
{/strip}