<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Field List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='CampaignList'>

			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		                <th>Field Name</th>
		                <th>Display Name</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$campaignFieldList item=myField}
		            <tr>
		                <td>{$myField.FieldName}</td>
		                <td>{$myField.FieldDisplayName}</td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
   
		    <form id='AddFieldForm' name='AddFieldForm' onsubmit='return doHelper("AddFieldForm","CampaignField","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<input type='hidden' id='CampaignID' name='CampaignID' value='{$campaignDetails.CampaignID}' />
				
				<span style='position:relative;text-align:right;width:70px;top:0px;'>Field Name: </label><input type='text' class='textbox form-control form-inline' style='margin-left:10px;width:100px;' name='FieldName' value='' />
				<span style='position:relative;text-align:right;width:70px;top:0px;margin-left:10px;'>Display Name: </label><input type='text' class='textbox form-control form-inline' style='margin-left:10px;width:100px;' name='DisplayName' value='' />
				<input type='submit' class='button' value='Add' />
			</form>
		    
		</div>
	</div>
</div>