{if $permissions.merchantpage == 1}

<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Merchant Account List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='MerchantList'>

			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		            	<th>Name</th>
		                <th>Limit</th>
		                <th>Charged</th>
		                <th></th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$productMerchantList item=myMerchant}
		            <tr>
		            	<td>
		            		{$myMerchant.Merchant.MerchantName}
		            	</td>
		                <td>
		                	{$myMerchant.Merchant.LimitAmount}
		                </td>
		                <td>
		                	{$myMerchant.Merchant.ChargedAmount}
		                </td>
		                <td>
		                	<form id='Remove{$myMerchant.MerchantID}' name='Remove{$myMerchant.MerchantID}' onsubmit=''>
		                		<input type='hidden' id='Action' name='Action' value='remove' />
		                		<input type='hidden' id='ProductMerchantID' name='ProductMerchantID' value='{$myMerchant.ProductMerchantID}' />
								<input type='hidden' id='ProductID' name='ProductID' value='{$productDetails.ProductID}' />
								<a onclick='return doHelper("Remove{$myMerchant.MerchantID}","ProductMerchant","outer_content",1,"",0);' href='#'>Remove</a><!--<input type='submit' class='button' value='Remove' />-->
		                	</form>
		                </td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    
		    <form id='AddMerchantForm' name='AddMerchantForm' onsubmit='return doHelper("AddMerchantForm","ProductMerchant","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<input type='hidden' id='ProductID' name='ProductID' value='{$productDetails.ProductID}' />
				
				Account: <select name='MerchantID' class="form-control form-inline" style="width:200px;">
					{foreach from=$merchantList item=myAccount}
						<option value='{$myAccount.MerchantID}'>{$myAccount.MerchantName}</option>
					{/foreach}
				</select>
				<input type='submit' class='button' value='Add' />
			</form>
		    
		</div>
	</div>
</div>
{/if}