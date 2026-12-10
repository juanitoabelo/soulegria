{include file="/core/back/backheader.tpl"}
	{strip}
	
	<div class="row" style='margin-bottom:0px;padding-left:35px;'>
		<div class="col-md-12">
			<h3 id='mn-subhd-h3'>Nearby Areas</h3>
		</div>
		<div class="col-md-11" style='font-size:13px;'>
		On this page you can choose nearby areas where you would like to attract new clients from. You will still have the ability to market yourself to potential customers who live further away, but this will allow us to target your reach better. For best results, choose 3 to 5 locations.
		</div>
	</div>
	
	<div style='padding:35px;'>
	
		<form id='EditListing' name='EditListing' onsubmit='return doHelper("EditListing","SearchListing","",0,"",0);'>
    		<input type='hidden' id='Action' name='Action' value='editregion' />
    		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
    		
    		<div class="row">
    		
    			{foreach from=$regionList item=myRegion}
					{if $myRegion.RegionID != 45}
						{if $myRegion.RegionCity == ''}
						
						{else}
							<div class="col-md-4">
								<div class="checkbox" style='font-size:12px;margin-top:0px;'>
									<label>
									<input type='checkbox' class='regioncheck regioncheck{$myRegion.RegionState}' id='selRegion{$myRegion.RegionID}' name='selRegion{$myRegion.RegionID}' {if $myRegion.IsSelected == 1}CHECKED{/if} /> {$myRegion.RegionCity}, {$myRegion.RegionState}
									</label>
								</div>
							</div>
						{/if}
					{/if}
				{/foreach}

    		</div>
			
		
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
					<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
					</div>
				</div>
			</div>
		
		</form>	
	
	</div>
    {/strip}
{include file="/core/back/backfooter.tpl"}