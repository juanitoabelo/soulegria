<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Campaign/Service List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ClientCampaignList'>
			<div id='InnerCampaignList'>
			
			
			<table cellspacing='1' class='tablesorter table table-condensed table-striped'>
				<thead>
		            <tr>
		                <th>Name</th>
		                <th>Type</th>
		                <th>Fulfillment ID</th>
		                <th>Tracking #</th>
		                <th>Date</th>
		                <th>Status</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$clientCampaignList item=myClientCampaign}
		        	<tr>
		                <td>{$myClientCampaign.Campaign.CampaignName}</td>
		                <td>{$myClientCampaign.Campaign.CampaignType}</td>
		                <td>{$myClientCampaign.FulfillmentID}</td>
		                <td>
		                	{if $permissions.clienteditcampaign == 1}
			                	<form id='TrackingCampaign{$myClientCampaign.ClientCampaignID}' onsubmit='return doHelper("TrackingCampaign{$myClientCampaign.ClientCampaignID}","ClientCampaign","",0,"",0);' action=''>
			                    	<input type='hidden' id='Action' name='Action' value='edit' />
				    				<input type='hidden' name='ClientCampaignID' value='{$myClientCampaign.ClientCampaignID}' />
				    				<input type='text' class='text-input form-control form-inline' name='EditTrackingNumber' style='width:100px !important;' value='{$myClientCampaign.TrackingNumber}' />
				    				<input type='submit' class='button' name='save' value='Save' />
			                    </form>
		                    {else}
		                    	{$myClientCampaign.TrackingNumber}
		                    {/if}
		                </td>
		                <td>{$myClientCampaign.CreatedDate|date_format}</td>
		                <td>
		                	<span id='Status{$myClientCampaign.ClientCampaignID}'>{$myClientCampaign.Status}</span>
		                	&nbsp;
		                	{if $myClientCampaign.Status == 'Active' && $permissions.clienteditcampaign == 1}
		                    <a href='#' onclick='doHelper("CancelCampaign{$myClientCampaign.ClientCampaignID}","ClientCampaign","",0,"",0);$("#Status{$myClientCampaign.ClientCampaignID}").html("InActive");return false;'>Cancel</a>
		                    <form id='CancelCampaign{$myClientCampaign.ClientCampaignID}' action=''>
		                    	<input type='hidden' id='Action' name='Action' value='cancel' />
			    				<input type='hidden' name='ClientCampaignID' value='{$myClientCampaign.ClientCampaignID}' />
		                    </form>
		                    {/if}            		
		                </td>
		            </tr>
		        {/foreach}
		        </tbody>
			</table>
			
			{if $permissions.clientupsale == 1}
			<div style='position:relative;'>
				<form id='UpgradeCampaign' onsubmit='return doHelper("UpgradeCampaign","ClientCampaign","ClientCampaignList",1,"InnerCampaignList",0);' action=''>
		        	<input type='hidden' id='Action' name='Action' value='add' />
			    	<input type='hidden' name='ClientID' value='{$clientDetails.ClientID}' />
			    	<select class="form-control form-inline" name='CampaignID' style='width:250px;'>
			    		<option value='0'>--Select Campaign--</option>
			    		{foreach from=$campaignList item=myCampaign}
			    			<option value='{$myCampaign.CampaignID}'>{$myCampaign.CampaignName}</option>
			    		{/foreach}
			    	</select>
			    	<input type='submit' class='button' name='save' value='Save' />
		        </form>
			</div>
			{/if}
			
			</div>
		</div>
	</div>
</div>