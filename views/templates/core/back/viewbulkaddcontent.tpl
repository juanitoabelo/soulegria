<div class="content-box row">
	<div class="{$Columns12}">
		<h3 id='mn-subhd-h3'>Add Alternate Intros in Bulk {$TipAdminGeoCatAltIntrosBulk}</h3>
	</div>
  
	<div class="content-box-content {$Columns12}">
		<div class='pos-rel' id='CatDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchcategory","outer_content",1,"",0);'>
				<input type='hidden' id='SearchCategoryID' name='SearchCategoryID' value='{$catDetails.SearchCategoryID}' />
				<input type='hidden' id='Action' name='Action' value='bulkAddContent' />
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="CatName" class="fntsz17 fntwgt5 vertalignm mgt10 mgb10">For GeoCategory Title: <span class="clr-primary">{$catDetails.CategoryName}</span></label>
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="ContentNorth" class="mgb10 fntsz16 vertalignm">City Alt Intro Content for Regions Labeled <span class="emph">Northern</span></label>
							<textarea name='ContentNorth' id='ContentNorth' class='tinymce form-control hgt200' ></textarea>
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="ContentSouth" class="mgb10 fntsz16 vertalignm">City Alt Intro Content for Regions Labeled <span class="emph">Southern</span></label>
							<textarea name='ContentSouth' id='ContentSouth' class='tinymce form-control hgt200' ></textarea>
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="ContentEast" class="mgb10 fntsz16 vertalignm">City Alt Intro Content for Regions Labeled <span class="emph">Eastern</span></label>
							<textarea name='ContentEast' id='ContentEast' class='tinymce form-control hgt200' ></textarea>
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="ContentWest" class="mgb10 fntsz16 vertalignm">City Alt Intro Content for Regions Labeled <span class="emph">Western</span></label>
							<textarea name='ContentWest' id='ContentWest' class='tinymce form-control hgt200' ></textarea>
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="ContentCentral" class="mgb10 fntsz16 vertalignm">City Alt Intro Content for Regions Labeled <span class="emph">Central</span></label>
							<textarea name='ContentCentral' id='ContentCentral' class='tinymce form-control hgt200' ></textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							{$ButtonSaveUpdateO}SAVE BULK ALT INTROS{$ButtonClose}
						</div>
					</div>
				</div>
			</form>
      {$WordCounterEmbed}
		</div>
	</div>
</div>