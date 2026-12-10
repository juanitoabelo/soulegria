<select id="RegionCityFH" style="width:200px;border: 1px solid #000000;color: #777;height:50px;background: transparent;border-radius: 0;line-height:1;margin:0px;" onchange="updateAfterRegionSelFrame(false);">
	<option value="ALL">Select a City</option>
	<option value='ALL'>All Cities</option>
	{foreach from=$regionList item=myRegion}
		{if $myRegion.RegionCity != ''}
		<option value='{$myRegion.RegionCity}'>{$myRegion.RegionCity}</option>
		{/if}
	{/foreach}
</select>