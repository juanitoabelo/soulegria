<div class="content-box row">
	<div class="{$Columns12}">
		<h3 id='mn-subhd-h3'>Edit GeoCategory Image</h3>
	</div>
  
	<div class="content-box-content {$Columns12}">
    {$FreeStockImages}
    <hr class='mgt15 mgb20' />
    
		<div style='position:relative;' id='ImageDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","seoimage","outer_content",1,"",0);'>
				<input type='hidden' id='SEOImageID' name='SEOImageID' value='{$imageDetails.SEOImageID}' />
				<input type='hidden' id='Action' name='Action' value='edit' />
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="EditCategoryID" class="">GeoCategory</label>
							<select class="form-control" name='EditCategoryID'>
								<option value='0'>None</option>
								{foreach from=$categoryList item=myCat}
								<option {if $myCat.SearchCategoryID == $imageDetails.CategoryID}SELECTED{/if} value='{$myCat.SearchCategoryID}'>{$myCat.CategoryName}</option>
								{/foreach}
							</select>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="EditRegionID" class="">Region Page</label>
							<select class="form-control" name='EditRegionID'>
								<option value='0'>None</option>
								{foreach from=$regionList item=myRegion}
								<option {if $myRegion.RegionID == $imageDetails.RegionID}SELECTED{/if} value='{$myRegion.RegionID}'>{$myRegion.RegionCode}</option>
								{/foreach}
							</select>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="EditImageHTML" class="mgb10 mgt10"><span class="emph vertalignm">Edit Image</span></label>
							<textarea name='EditImageHTML' id='EditImageHTML' class='tinymce form-control hgt200' >{$imageDetails.ImageHTML}</textarea>
						</div>
					</div>
				</div>
      
				<div class="row mgt20 mgb30">
					<div class="{$Columns12}">
						<div class="form-group">
							{$ButtonSaveUpdateO}UPDATE/SAVE IMAGE{$ButtonClose}
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>