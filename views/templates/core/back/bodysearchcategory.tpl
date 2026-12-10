{include file="/core/back/backheader.tpl"}
	{strip}
	
	<div class="row" style='margin-bottom:0px;padding-left:35px;'>
		<div class="col-md-12">
			<h3 id='mn-subhd-h3'>Specialties</h3>
		</div>
		<div class="col-md-11" style='font-size:13px;'>
		Please identify the areas in which you specialize.  <br />Check as many as you like.
		</div>
	</div>
	
	<div style='padding:35px;'>
		<form id='EditListing' name='EditListing' onsubmit='return doHelper("EditListing","SearchListing","",0,"",0);'>
    		<input type='hidden' id='Action' name='Action' value='editcat' />
    		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
    		
    		<div class="row">
				
				{foreach from=$parent1List item=myCat}
					<div class="col-md-6">
						<div class="checkbox" style='font-size:10px;margin-top:0px;'>
							<label>
								<input type='checkbox' id='selParent{$myCat.SearchCategoryID}' name='selParent{$myCat.SearchCategoryID}' {if $myCat.IsSelected == 1}CHECKED{/if} /> {$myCat.CategoryName} 
							</label>
						</div>
					</div>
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