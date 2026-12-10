<div class="content-box">
	                				
			<div class="content-box-header">
				<h3 style="cursor: s-resize;">Edit Ad</h3>
			</div>
		
			<div class="content-box-content" >

<div style='position:relative;float:left;padding:10px;width:500px;' id='ListingDetails'>
	<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","ad","outer_content",1,"",0);'>
		<input type='hidden' id='AdID' name='AdID' value='{$adDetails.AdID}' />
		<input type='hidden' id='Action' name='Action' value='edit' />
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Slot:</div>
			<div>
				<select name='EditAdSlotID'>
					{foreach from=$slotList item=mySlot}
						<option value='{$mySlot.AdSlotID}' {if $mySlot.AdSlotID == $adDetails.AdSlotID}SELECTED{/if}>{$mySlot.SlotName}</option>
					{/foreach}
				</select>
			</div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Company:</div>
			<div>
				<select name='EditAdCompanyID' style='width:450px;'>
					<option value='0'>--Select Company--</option>
        		{foreach from=$companyList item=myCompany}
        			<option value='{$myCompany.CompanyID}' {if $myCompany.CompanyID == $adDetails.AdCompanyID}SELECTED{/if}>{$myCompany.CompanyName}</option>
            	{/foreach}
        		</select>
			</div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Status</div>
			<div>
				<select name='EditAdStatus' style='width:450px;'>
					<option value='Active' {if 'Active' == $adDetails.AdStatus}SELECTED{/if}>Active</option>
					<option value='InActive' {if 'InActive' == $adDetails.AdStatus}SELECTED{/if}>InActive</option>
				</select>
			</div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Image URL:</div>
			<div><input type='text' class='textbox' style='width:450px;' id='EditAdImageURL' name='EditAdImageURL' value='{$adDetails.AdImageURL}' /></div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Link URL:</div>
			<div><input type='text' class='textbox' style='width:450px;' name='EditAdLinkURL' value='{$adDetails.AdLinkURL}' /></div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:660px;'>
			<div>Select Categories: <!--<a href='#' onclick='return clearCatsAll();'>Clear All</a>--></div>
			<div style='position:relative;float:left;width:500px;height:20px;'></div>
			{foreach from=$parent1List item=myCat}
			<div style='position:relative;float:left;width:330px;'>
				<div style='font-size:9px;'>
					
						<input type='checkbox' id='selParent{$myCat.SearchCategoryID}' name='selParent{$myCat.SearchCategoryID}' {if $myCat.IsSelected == 1}CHECKED{/if} /> {$myCat.CategoryName} <br />
					
				</div>
			</div>
			{/foreach}
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:660px;'>
			<div>Select Regions: <!--<a href='#' onclick='return clearRegionsAll();'>Clear All</a>--></div>
			<div style='position:relative;float:left;width:500px;height:20px;'></div>
			
					{foreach from=$regionList item=myRegion}
						{if $myRegion.RegionID == 45}
						<div style='position:relative;float:left;width:220px;'>
							<div style='font-size:10px;'>
						<input type='checkbox' id='selRegion{$myRegion.RegionID}' name='selRegion{$myRegion.RegionID}' {if $myRegion.IsSelected == 1}CHECKED{/if} /> {$myRegion.RegionCode} <br />
							</div>
						</div>
						{/if}
					{/foreach}
					{foreach from=$regionList item=myRegion}
						{if $myRegion.RegionID != 45}
						<div style='position:relative;float:left;width:220px;'>
							<div style='font-size:10px;'>
						<input type='checkbox' id='selRegion{$myRegion.RegionID}' name='selRegion{$myRegion.RegionID}' {if $myRegion.IsSelected == 1}CHECKED{/if} /> {$myRegion.RegionCode} <br />
						</div>
						</div>
						{/if}
					{/foreach}
				
		</div>
		
		<div style='position:relative;clear:both;'></div>
		
        <div style='position:relative;width:500px;height:20px;'></div>
		<input type='submit' class='button' value='Save' />
	</form>
</div>

<div style='position:relative;clear:both;'></div>
			</div>