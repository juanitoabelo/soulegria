<div class="content-box">
	                				
	<div class="content-box-header">
		<h3 style="cursor: s-resize;">Ad Search</h3>
	</div>

	<div class="content-box-content" style='height:100px;'>
					
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Ad","main_view",1,"",1);'>
			<input type='hidden' id='Action' name='Action' value='searchadmin' />
			
			<div class="palms-form" style='position:relative;float:left;width:350px;height:60px;'>
            	
            	<p id="message-wrapper" class="palmsForm-field palmsForm-field-text">
            	<label for="SlotID" class="">
            	Slot 
            	</label>
            
                <select name='SlotID'>
                	{foreach from=$slotList item=mySlot}
                		<option value='{$mySlot.AdSlotID}'>{$mySlot.SlotName}</option>
                	{/foreach}
                </select>
                </p>
			
			</div>
			
			<div style='clear:both;'></div>
			
			<div class="palms-form" style='position:relative;float:left;width:300px;height:50px;'>
				<p id="submit-wrapper" class="palmsForm-field palmsForm-field-submit"><input type='submit' class='button' name='ShowAds' value='Show Ads' /></p> 
			</div>
			
			<div class="palms-form" style='position:relative;float:left;width:300px;height:50px;'>
			
			</div>
		</form>		
	
	</div>				
</div>

<div class="content-box">
        				
	<div class="content-box-header">
		<h3 style="cursor: s-resize;">Search Results</h3>
	</div>

	<div id='main_view' class="content-box-content">
	
	</div>
</div>