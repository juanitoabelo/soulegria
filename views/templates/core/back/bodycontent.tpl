{include file="/core/back/backheader.tpl"}
	{strip}

	<form id='AddContentForm' name='AddContentForm'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>
	
	<div id='outer_content' style="margin-left:35px;">
		
		{include file="/core/back/viewcontentlist.tpl"}
		
	</div>

    {/strip}
{include file="/core/back/backfooter.tpl"}