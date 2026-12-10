<div class="content-box row">
	<div class="{$Columns12}">
		<h3 id='mn-subhd-h3'>Add New GeoCategory Image {$TipAdminImageAdd}</h3>
	</div>
  
	<div class="content-box-content {$Columns12}">
    {$FreeStockImages}
    <hr class='mgt15 mgb25' />
    
		<div class='pos-rel' id='CatDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","seoimage","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="CategoryID" class="">For Which GeoCategory?
                {$TipAdminImageAddGeoCat}
              </label>
							<select class="form-control" name='CategoryID'>
								<option value='0'>None</option>
								{foreach from=$categoryList item=myCat}
								<option value='{$myCat.SearchCategoryID}'>{$myCat.CategoryName}</option>
								{/foreach}
							</select>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="RegionID" class="">For Which Region Page?
                {$TipAdminImageAddRegion}
              </label>
							<select class="form-control" name='RegionID'>
								{foreach from=$regionList item=myRegion}
								<option value='{$myRegion.RegionID}'>{$myRegion.RegionCode}</option>
								{/foreach}
							</select>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="ImageHTML" class="mgb10 mgt10"><span class="emph vertalignm">Insert Image</span>
                {$TipAdminImageAddVid}
              </label>
							<textarea name='ImageHTML' id='ImageHTML' class='tinymce form-control hgt200' ></textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							{$ButtonSaveNewO}SAVE NEW IMAGE{$ButtonClose}
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>