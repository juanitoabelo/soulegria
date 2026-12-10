<div style='position:relative;padding:10px;width:540px;' id='MerchantList'>
	<div class='section_head'>Activity</div>
	
	<table id='sorttable' cellspacing='1' class='tablesorter'>
        <thead>
            <tr>
            	<th>Description</th>
            	<th>Date</th>
            </tr>
        </thead>
        <tbody>
        {foreach from=$activityList item=myActivity}
            <tr>
            	<td>
            		{foreach from=$activityTypeList item=myType}
            			{if $myActivity.ActivityType == $myType.ActivityTypeID}
            				{$myType.ActivityName}
            			{/if}
            		{/foreach}
            	</td>
            	<td>
            		{$myActivity.ActivityDate}
            	</td>
            </tr>
        {/foreach}
        </tbody>
    </table>
</div>