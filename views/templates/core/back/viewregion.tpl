{strip}

	<div class="content-box row mgt20">

		<div class="{$Columns12}">
			<h3 id='mn-subhd-h3'>Edit {$regionDetails.RegionCity} {$regionDetails.RegionState} Region {$TipLinkSEOTips}</h3>
		</div>

		<div class="content-box-content {$Columns12}" style='min-height:800px;'>
			<div style='position:relative;' id='RegionDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","region","outer_content",1,"",0);'>
					<input form='EditForm' type='hidden' id='RegionID' name='RegionID' value='{$regionDetails.RegionID}' />
					<input form='EditForm' type='hidden' id='Action' name='Action' value='edit' />

					<!-- Region State -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='EditForm' for="State" class="">Region State</label>
								<select form='EditForm' name='State' class="form-control">
								{foreach from=$stateList item=myState}
								<option value='{$myState}' {if $myState == $regionDetails.RegionState}SELECTED{/if}>{$myState}</option>
								{/foreach}
								</select>
							</div>
						</div>
					</div>

					<!-- Region State Area -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='EditForm' for="RegionStatePart" class="">Region State Area
									{$TipAdminRegionStateArea}&nbsp;&nbsp;<span class="fntsz13 clr-danger">Select 'State Area' for <span class="emph">City, Community, or County</span> regions <span class="emph">ONLY</span>. Leave as <span class="emph">--None--</span> for State regions.</span>
								</label>
								<select form='EditForm' class="form-control" id='RegionStatePart' name='RegionStatePart'>
									<option value=''>--None--</option>
									<option {if $regionDetails.RegionStatePart == 'Northern'}SELECTED{/if} value='Northern'>Northern</option>
									<option {if $regionDetails.RegionStatePart == 'Southern'}SELECTED{/if} value='Southern'>Southern</option>
									<option {if $regionDetails.RegionStatePart == 'Eastern'}SELECTED{/if} value='Eastern'>Eastern</option>
									<option {if $regionDetails.RegionStatePart == 'Western'}SELECTED{/if} value='Western'>Western</option>
									<option {if $regionDetails.RegionStatePart == 'Central'}SELECTED{/if} value='Central'>Central</option>
								</select>
							</div>
						</div>
					</div>

					<!-- Region City (Community or County) -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='EditForm' for="City" class="">Region City, Community, or County</label>
								<input form='EditForm' type='text' pattern="[A-Za-z0-9.-\s]" class='textbox form-control' id='City' name='City' value='{$regionDetails.RegionCity}' title="This field can only contain letters, numbers, periods, hyphens & spaces." />
							</div>
						</div>
					</div>
					<hr class="mgt20 mgb20" />

					<!-- Region Content Box 1 -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='EditForm' for="Custom1" class="mgb10"><span class="emph vertalignm">Region Content Box 1</span></label>
								<textarea form='EditForm' name='Custom1' id='Custom1' class='tinymce form-control hgt200'>{$regionDetails.Custom1}</textarea>
							</div>
						</div>
					</div>

					<!-- Region Content Box 2 -->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='EditForm' for="Custom2" class="mgb10"><span class="emph vertalignm">Region Content Box 2</span></label>
								<textarea form='EditForm' name='Custom2' id='Custom2' class='tinymce form-control hgt200'>{$regionDetails.Custom2}</textarea>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE/SAVE {$regionDetails.RegionCity} {$regionDetails.RegionState} REGION</button>
							</div>
						</div>
					</div>

				</form>
				{$WordCounterEmbed}
			</div>
		</div>
	</div>
{/strip}