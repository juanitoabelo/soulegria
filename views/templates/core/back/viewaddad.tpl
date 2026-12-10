<div class="content-box">
	                				
			<div class="content-box-header">
				<h3 style="cursor: s-resize;">Add Ad</h3>
			</div>
		
			<div class="content-box-content" >

<div style='position:relative;float:left;padding:10px;width:500px;' id='AdDetails'>
	<form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","ad","outer_content",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='add' />
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Slot:</div>
			<div>
				<select name='AdSlotID'>
					<option value='0'>--Select Slot--</option>
					{foreach from=$slotList item=mySlot}
						<option value='{$mySlot.AdSlotID}'>{$mySlot.SlotName}</option>
					{/foreach}
				</select>
			</div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Company:</div>
			<div>
				<select name='AdCompanyID'>
					<option value='0'>--Select Company--</option>
					{foreach from=$companyList item=myCompany}
						<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
					{/foreach}
				</select>
			</div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Image URL:</div>
			<div><input type='text' class='textbox' style='width:450px;' id='AdImageURL' name='AdImageURL' /></div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:500px;'>
			<div>Link URL:</div>
			<div><input type='text' class='textbox' style='width:450px;' name='AdLinkURL' /></div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:660px;'>
			<div>Select Categories: <!--<a href='#' onclick='return clearCatsAll();'>Clear All</a>--></div>
			<div style='position:relative;float:left;width:500px;height:20px;'></div>
			
			{foreach from=$parent1List item=myCat}
				<div style='position:relative;float:left;width:330px;'>
				<div style='font-size:9px;'>
					
						<input type='checkbox' id='selParent{$myCat.SearchCategoryID}' name='selParent{$myCat.SearchCategoryID}' /> {$myCat.CategoryName} <br />
					
				</div>
				</div>
			{/foreach}
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:660px;'>
			<div>Select Regions: <!--<a href='#' onclick='return clearRegionsAll();'>Clear All</a>--></div>
			<div style='position:relative;float:left;width:500px;height:20px;'></div>
			<div style='position:relative;float:left;width:220px;'>
				<div style='font-size:10px;'>
					<input type='checkbox' id='selRegion45' name='selRegion45' /> All <br />
				</div>
			</div>
					{foreach from=$regionList item=myRegion}
						{if $myRegion.RegionID != 45}
						<div style='position:relative;float:left;width:220px;'>
							<div style='font-size:10px;'>
						<input type='checkbox' id='selRegion{$myRegion.RegionID}' name='selRegion{$myRegion.RegionID}' /> {$myRegion.RegionCode} <br />
						</div>
						</div>
						{/if}
					{/foreach}
				
		</div>
		
		<div style='position:relative;clear:both;'></div>
		
        <div style='position:relative;width:500px;height:20px;'></div>
		<input type='submit' class='button' value='Add' />
	</form>
</div>

<div style='position:relative;clear:both;'></div>
			</div>