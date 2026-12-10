<select id="SearchReason" style='width:400px;border: 1px solid #000000;color: #777;height:50px;background: transparent;border-radius: 0;line-height:1;margin:0px;'>
	<option value="#">Select a Category</option>
	{foreach from=$catList item=myCat}
		{if $myCat.SearchCategoryID == 413 || $myCat.SearchCategoryID == 389 || $myCat.SearchCategoryID == 391 || $myCat.SearchCategoryID == 367 || $myCat.SearchCategoryID == 260 || $myCat.SearchCategoryID == 275}
		<option value="{$THEFULLURL}{$myCat.DomainKey}/{if $domainKey != ''}{$domainKey}/{/if}">{if $myCat.SearchCategoryID == 391}Psychiatrists{elseif $myCat.SearchCategoryID == 389}Psychologists{elseif $myCat.SearchCategoryID == 367}Residential Treatment Centers{elseif $myCat.SearchCategoryID == 260}Therapeutic Boarding Schools{elseif $myCat.SearchCategoryID == 275}Wilderness Therapy Programs{else}{$myCat.CategoryName}{/if}</option>
		{/if}
	{/foreach}
</select>