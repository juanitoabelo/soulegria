{include file="/core/back/backheader.tpl"}
{strip}

	<form id='AddImageForm' name='AddImageForm'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>

	<form id='AddImageBulkForm' name='AddImageBulkForm'>
		<input type='hidden' id='Action' name='Action' value='viewaddbulk' />
	</form>

	<div id='outer_content' class=''>
		{include file="/core/back/viewsearchimage.tpl"}
	</div>
{/strip}
{include file="/core/back/backfooter.tpl"}