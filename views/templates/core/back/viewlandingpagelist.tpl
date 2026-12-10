<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Landing Page List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='CampaignList'>

			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		                <th>URL</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$landingPageList item=myPage}
		            <tr>
		                <td><div class='break-word'>{$myPage.PageURL}</div></td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    
		    <form id='AddLPForm' name='AddLPForm' onsubmit='return doHelper("AddLPForm","LandingPage","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<input type='hidden' id='CampaignID' name='CampaignID' value='{$campaignDetails.CampaignID}' />
				
				URL: <input type='text' class='text-input form-control' style="width:150px;" name='PageURL' value='' /> 
				<input type='submit' class='button' value='Add' />
			</form>
		    
		</div>
	</div>
</div>