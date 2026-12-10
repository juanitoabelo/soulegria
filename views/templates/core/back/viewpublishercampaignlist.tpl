<div style='position:relative;padding:10px;width:540px;' id='MerchantList'>
	<div class='section_head'>Publisher Campaign List</div>
	
	<form id='AddCForm' name='AddCForm' onsubmit='return doHelper("AddCForm","publishercampaign","main_view",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='add' />
		<input type='hidden' id='PublisherID' name='PublisherID' value='{$publisherDetails.PublisherID}' />
		
		Campaign: <select id='CampaignID' name='CampaignID' onchange='return makeLandingPageList();'>
				<option value=''>..Select Campaign..</option>
				{foreach from=$campaignList item=myCampaign}
					<option value='{$myCampaign.CampaignID}'>{$myCampaign.CampaignName}</option>
				{/foreach}
			</select>
		<span id='AddLandingPageHolder'>
			<input type='hidden' id='LandingPageID' name='LandingPageID' value='0' />
		</span>
		<input type='submit' class='button' value='Add' />
	</form>
	
	
	<table id='sorttable' cellspacing='1' class='tablesorter'>
        <thead>
            <tr>
            	<th>Product Name</th>
            	<th>Campaign Name</th>
                <th>Landing Page</th>
                <th>Use URL</th>
            </tr>
        </thead>
        <tbody>
        {foreach from=$publisherCampaignList item=myPublisherCampaign}
            <tr>
            	<td>
            		{$myPublisherCampaign.Product.ProductName}
            	</td>
            	<td>
            		{$myPublisherCampaign.Campaign.CampaignName}
            	</td>
            	<td>
            		<div style='width:300px;' class='break-word'>
                	{$myPublisherCampaign.LandingPage.PageURL}
                	</div>
                </td>
                <td>
                	<div style='width:200px;' class='break-word'>
                	https://www.mediahub.bz/api/landing/&pc={$myPublisherCampaign.PublisherCampaignID}&sid=subid&sid2=subid2
                	</div>
                </td>
            </tr>
        {/foreach}
        </tbody>
    </table>
</div>