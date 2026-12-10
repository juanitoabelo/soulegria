<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Campaign List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='CampaignList'>

			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		            	<th></th>
		            	<th>ID</th>
		                <th>Campaign Name</th>
		                <th>Type</th>
		                <th>Status</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$campaignList item=myCampaign}
		            <tr>
		            	<td>
		            		<a href='#' onclick='return doHelper("ViewCampaign{$myCampaign.CampaignID}","Campaign","outer_content",1,"",0);'>View/Edit</a>
		            		<form id='ViewCampaign{$myCampaign.CampaignID}' name='ViewCampaign{$myCampaign.CampaignID}'>
								<input type='hidden' id='Action' name='Action' value='view' />
								<input type='hidden' id='CampaignID' name='CampaignID' value='{$myCampaign.CampaignID}' />
							</form>
		            	</td>
		            	<td>{$myCampaign.CampaignID}</td>
		                <td>{$myCampaign.CampaignName}</td>
		                <td>
		                	{if $myCampaign.CampaignType == 1}
		                		One Time Billing
		                	{elseif $myCampaign.CampaignType == 2}
		                		Recurring Billing
		                	{elseif $myCampaign.CampaignType == 3}
		                		No Billing
		                	{/if}
		                </td>
		                <td>{$myCampaign.CampaignStatus}</td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    
		    <input type='button' class='button' onclick='return doHelper("AddCampaignForm","Campaign","outer_content",1,"",0);' value='Add Campaign' />
			
			<form id='AddCampaignForm' name='AddCampaignForm'>
				<input type='hidden' id='Action' name='Action' value='viewadd' />
				<input type='hidden' id='ProductID' name='ProductID' value='{$productDetails.ProductID}' />
				<input type='hidden' id='CompanyID' name='CompanyID' value='{$productDetails.CompanyID}' />
			</form>
		    
		</div>
	</div>
</div>