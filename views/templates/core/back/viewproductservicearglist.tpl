<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Argument List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ArgList'>
			
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		                <th>Argument Name</th>
		                <th>Value</th>
		                <th>Custom Value</th>
		                <th></th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$productServiceArgList item=myArg}
		            <tr>
		                <td>{$myArg.ArgName}</td>
		                <td>{$myArg.ValFieldName}</td>
		                <td>{if $myArg.ValFieldName == 'Custom'}{$myArg.ValCustom}{else}N/A{/if}</td>
		                <td>
		                	<form id='Remove{$myArg.ProductServiceArgID}' name='Remove{$myArg.ProductServiceArgID}' onsubmit=''>
		                		<input type='hidden' id='Action' name='Action' value='remove' />
		                		<input type='hidden' id='ProductServiceID' name='ProductServiceID' value='{$productServiceDetails.ProductServiceID}' />
								<input type='hidden' id='ProductServiceArgID' name='ProductServiceArgID' value='{$myArg.ProductServiceArgID}' />
								<a onclick='return doHelper("Remove{$myArg.ProductServiceArgID}","ProductServiceArg","outer_content",1,"",0);' href='#'>Remove</a><!--<input type='submit' class='button' value='Remove' />-->
		                	</form>
		                </td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    
		    <form id='AddArgForm' name='AddArgForm' onsubmit='return doHelper("AddArgForm","ProductServiceArg","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<input type='hidden' id='ProductServiceID' name='ProductServiceID' value='{$productServiceDetails.ProductServiceID}' />
				
				<span style='position:relative;text-align:right;width:70px;top:0px;'>Name:</span> <input type='text' class='text-input form-control form-inline' style='margin-left:10px;width:100px;' name='ArgName' value='' />
				<span style='position:relative;text-align:right;width:70px;top:0px;margin-left:10px;'>Value:</span> <select class="form-control form-inline" style='margin-left:10px; width:100px;' name='ValFieldName'>
						<option value='ClientID'>Client ID</option>
						<option value='FirstName'>First Name</option>
						<option value='LastName'>Last Name</option>
						<option value='EmailAddress'>Email Address</option>
						<option value='HomePhone'>Home Phone</option>
						<option value='WorkPhone'>Work Phone</option>
						<option value='CellPhone'>Cell Phone</option>
						<option value='ShippingAddress1'>Shipping Address</option>
						<option value='ShippingCity'>Shipping City</option>
						<option value='ShippingState'>Shipping State</option>
						<option value='ShippingZip'>Shipping Zip</option>
						<option value='BillAddress'>Billing Address</option>
						<option value='BillCity'>Billing City</option>
						<option value='BillState'>Billing State</option>
						<option value='BillZip'>Billing Zip</option>
						<option value='IPAddress'>IP Address</option>
						<option value='PublisherID'>Publisher</option>
						<option value='FFID'>Fulfillment ID</option>
						<option value='Custom'>Custom</option>
					</select>
				<span style='position:relative;text-align:right;width:70px;top:0px;margin-left:10px;'>Custom:</label> <input type='text' class='text-input form-control form-inline' style='margin-left:10px;width:100px;' name='ValCustom' value='' />
				<input type='submit' class='button' value='Add' />
			</form>
		    
		</div>
	</div>
</div>