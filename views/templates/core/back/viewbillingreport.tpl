<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Billing Statistics</h3>
	</div>

	<div class="row">
		<div class="col-md-12">
		<div class="col-md-5">
			<table cellpadding='0' cellspacing='0' border='0' class="table table-condensed table-striped">
		    	<tr>
		            <td># Attempted: </td>
		            <td>{$billingDetails.Attempt.Number}</td>
		        </tr>
		        <tr>
		            <td>$ Attempted: </td>
		            <td>${$billingDetails.Attempt.Amount|string_format:"%.2f"}</td>
		        </tr>
		        <tr>
		        	<td>&nbsp;</td>
		        	<td>&nbsp;</td>
		        </tr>
		        <tr>
		            <td># Approved: </td>
		            <td>{$billingDetails.Approved.Number}</td>
		        </tr>
		        <tr>
		            <td>$ Approved: </td>
		            <td>${$billingDetails.Approved.Amount|string_format:"%.2f"}</td>
		        </tr>
		        <tr>
		            <td>% Approved: </td>
		            <td>{$billingDetails.Approved.Percent}%</td>
		        </tr>
		        <tr>
		        	<td>&nbsp;</td>
		        	<td>&nbsp;</td>
		        </tr>
		        <tr>
		            <td># Declined: </td>
		            <td>{$billingDetails.Declined.Number}</td>
		        </tr>
		        <tr>
		            <td>$ Declined: </td>
		            <td>${$billingDetails.Declined.Amount|string_format:"%.2f"}</td>
		        </tr>
		        <tr>
		            <td>% Declined: </td>
		            <td>{$billingDetails.Declined.Percent}%</td>
		        </tr>
		        <tr>
		        	<td>&nbsp;</td>
		        	<td>&nbsp;</td>
		        </tr>
		        <tr>
		            <td># Refunded: </td>
		            <td>{$billingDetails.Refund.Number}</td>
		        </tr>
		        <tr>
		            <td>$ Refunded: </td>
		            <td>${$billingDetails.Refund.Amount|string_format:"%.2f"}</td>
		        </tr>
				<tr>
		        	<td>&nbsp;</td>
		        	<td>&nbsp;</td>
		        </tr>
		        <tr>
		            <td># Chargeback: </td>
		            <td>{$billingDetails.Chargeback.Number}</td>
		        </tr>
		        <tr>
		            <td>$ Chargeback: </td>
		            <td>${$billingDetails.Chargeback.Amount|string_format:"%.2f"}</td>
		        </tr>	
		    </table>
		</div>
		<div class="col-md-7">
			<input type='hidden' id='FlashName' value='/flash/FCF_Pie2D.swf?chartWidth=300&chartHeight=300' />
		    <input type='hidden' id='FlashWidth' value='300' />
		    <input type='hidden' id='FlashHeight' value='300' />
		    <input type='hidden' id='FlashData' value="{$strXML}" />
		    <div id='FlashHolder'>
		        Flash is not installed
		    </div>
		</div>
		</div>
	</div>
	
</div>