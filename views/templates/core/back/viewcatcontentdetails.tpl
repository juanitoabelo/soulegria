<div class="content-box row">
	<form id='CatBackForm' name='CatBackForm' onsubmit='return doHelper("CatBackForm","searchcategory","outer_content",1,"",0);'>
		<input type='hidden' id='CatID' name='CatID' value='{$catDetails.SearchCategoryID}' />
		<input type='hidden' id='Action' name='Action' value='view' />
	</form>
	<div class="{$Columns12}">
    <span class='fntsz16 mgt20 mgb10'><a onclick="{literal}$('#CatBackForm').submit();return false;{/literal}" href='#' class='btn btn-danger'>
    <i class="fa fa-caret-left" aria-hidden="true"></i>&nbsp; Back to {$catDetails.CategoryName} GeoCategory</a></span>
		<h3 id='mn-subhd-h3' class=''>Edit Alternate Intro</h3>
	</div>
  
	<div class="content-box-content {$Columns12}" >
		<div class='pos-rel' id='CatDetails'>
			<form id='EditContentForm{$contentDetails.ContentID}' name='EditContentForm{$contentDetails.ContentID}' onsubmit='return doHelper("EditContentForm{$contentDetails.ContentID}","searchcategory","outer_content",1,"",0);'>
				<input type='hidden' name='Action' value='editContent' />
				<input type='hidden' name='ContentID' value='{$contentDetails.ContentID}' />
				<input type='hidden' name='EditSearchCategoryID' value='{$contentDetails.SearchCategoryID}' />
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="EditRegionState" class="">State</label>
							<select name='EditRegionState' class="form-control">
							{foreach from=$stateList item=myState}
							<option {if $myState == $contentDetails.RegionState}SELECTED{/if} value='{$myState}'>{$myState}</option>
							{/foreach}
							</select>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="EditRegionStatePart" class="">Geographical Area</label>
							<select class="form-control" name='EditRegionStatePart'>
							<option {if $contentDetails.RegionStatePart == ''}SELECTED{/if} value=''>--None--</option>
							<option {if $contentDetails.RegionStatePart == 'Northern'}SELECTED{/if} value='Northern'>Northern</option>
							<option {if $contentDetails.RegionStatePart == 'Southern'}SELECTED{/if} value='Southern'>Southern</option>
							<option {if $contentDetails.RegionStatePart == 'Eastern'}SELECTED{/if} value='Eastern'>Eastern</option>
							<option {if $contentDetails.RegionStatePart == 'Western'}SELECTED{/if} value='Western'>Western</option>
							<option {if $contentDetails.RegionStatePart == 'Central'}SELECTED{/if} value='Central'>Central</option>
							</select>
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="EditCustomText" class="mgb10"><span class="emph vertalignm">Alt Intro Content</span></label>
							<textarea name='EditCustomText' class='tinymce form-control hgt200' >{$contentDetails.CustomText}</textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							{$ButtonSaveUpdateO}UPDATE/SAVE ALT INTRO{$ButtonClose}
						</div>
					</div>
				</div>
			</form>
      {$WordCounterEmbed}
		</div>
	</div>
</div>
<div class='pos-rel clearboth'></div>