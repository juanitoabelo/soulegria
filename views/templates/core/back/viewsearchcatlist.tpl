{foreach from=$catList item=myCat}
	<a href="{$THEFULLURL}SearchResult/{$state}/{$city}/{$myCat.DomainKey}/"><div class="listcategories">{$myCat.CategoryName}</div></a>
{/foreach}