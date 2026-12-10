<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Merchant Account List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='MerchantList'>
			
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		            	<th></th>
		            	<th>Name</th>
		                <th>Limit</th>
		                <th>Charged</th>
		                <th>Refunded</th>
		                <th>Chargeback</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$merchantList item=myMerchant}
		            <tr>
		            	<td>
		            		<a href='#' onclick='return doHelper("ViewMerchant{$myMerchant.MerchantID}","Merchant","outer_content",1,"",0);'>View/Edit</a>
		            		<form id='ViewMerchant{$myMerchant.MerchantID}' name='ViewMerchant{$myMerchant.MerchantID}'>
								<input type='hidden' id='Action' name='Action' value='view' />
								<input type='hidden' id='MerchantID' name='MerchantID' value='{$myMerchant.MerchantID}' />
							</form>
		            	</td>
		            	<td>
		            		{$myMerchant.MerchantName}
		            	</td>
		                <td>
		                	{$myMerchant.LimitAmount}
		                </td>
		                <td>
		                	{$myMerchant.ChargedAmount}
		                </td>
		                <td>
		                	{$myMerchant.RefundAmount}
		                </td>
		                <td>
		                	{$myMerchant.ChargebackAmount}
		                </td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    
		    <form id='AddMForm' name='AddMForm' onsubmit='return doHelper("AddMForm","Merchant","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<input type='hidden' id='OwnerID' name='OwnerID' value='{$merchantOwnerDetails.MerchantOwnerID}' />
				<input type='hidden' id='Buffer' name='Buffer' value='0' />
				
				<span style='position:relative;text-align:right;width:70px;'>Name: </span><input type='text' class='text-input form-control form-inline' style='margin-left:10px;width:100px;' name='MerchantName' />
				<span style='position:relative;text-align:right;width:70px;margin-left:10px;'>Gateway: </span><select class="form-control form-inline" style='margin-left:10px;width:100px;' name='GatewayID'>
						{foreach from=$gatewayList item=myGateway}
							<option value='{$myGateway.GatewayID}'>{$myGateway.GatewayName}</option>
						{/foreach}
					</select>
				<span style='position:relative;text-align:right;width:70px;margin-left:10px;'>Limit: </span><input type='text' class='text-input form-control form-inline' style='margin-left:10px;width:80px;' name='LimitAmount' />
				<input type='submit' class='button' value='Add' />
			</form>
		    
		</div>
	</div>
</div>