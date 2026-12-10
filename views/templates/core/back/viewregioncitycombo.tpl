City: 
	<select id='RegionCity' style='position:relative;top:-2px;' onchange='updateAfterRegionSel(false);'>
		<option value='ALL'>All Cities</option>
		{foreach from=$regionList item=myRegion}
			{if $myRegion.RegionCity != ''}
			<option value='{$myRegion.RegionCity}'>{$myRegion.RegionCity}</option>
			{/if}
		{/foreach}
	</select>