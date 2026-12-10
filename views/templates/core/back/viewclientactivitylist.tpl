{if $permissions.clientactivity == 1}
<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Client Activity</h3>
	</div>

	<div class="content-box-content col-md-12">
		<div style='position:relative;' id='ClientActivityList'>
			
			<table cellspacing='1' class='tablesorter table table-condensed table-striped'>
				<thead>
		            <tr>
		                <th>Activity Type</th>
		                <th>Activity Date</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$clientActivityList item=myClientActivity}
		        	<tr>
		                <td>{$myClientActivity.TypeName}</td>
		                <td>{$myClientActivity.CreatedDate|date_format}</td>
		            </tr>
		        {/foreach}
		        </tbody>
			</table>
		</div>
	</div>
</div>
{/if}