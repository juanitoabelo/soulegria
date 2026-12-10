{if $permissions.clientinvoice == 1}
<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Invoices</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ClientInvoiceList'>
			
			<table id='sortable2' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		    	<thead>
		            <tr>
		                <th>Created</th>
		                <th>Amount</th>
		                <th>Attempted</th>
		                <th>Result</th>
		                <th>Refund</th>
		                <th>Chargeback</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$clientInvoiceList item=myClientInvoice}
		            <tr>
		                <td>
		                	{if $myClientInvoice.IsAttempt == 1}
		                	{$myClientInvoice.CreatedDate|date_format}
		                	{else}
		                	<form id='CreatedDateInvoice{$myClientInvoice.ClientInvoiceID}' onsubmit='return doHelper("CreatedDateInvoice{$myClientInvoice.ClientInvoiceID}","ClientInvoice","",0,"",0);' action=''>
		                    	<input type='hidden' id='Action' name='Action' value='edit' />
			    				<input type='hidden' name='ClientInvoiceID' value='{$myClientInvoice.ClientInvoiceID}' />
			    				<input type='text' class='text-input form-control form-inline' style='width:69px !important;' name='EditCreatedDate' value='{$myClientInvoice.CreatedDate|date_format}' />
			    				<input type='submit' class='button' name='save' value='Save' />
		                    </form>
		                    {/if}
		                </td>
		                <td>{$myClientInvoice.InvoiceAmount}</td>
		                <td>{$myClientInvoice.ChargeDate|date_format}</td>
		                <td>
		                	{if $myClientInvoice.IsApproved == 1}
		                    	Approved
		                    {else if $myClientInvoice.IsDeclined == 1}
		                    	Declined
		                    {else if $myClientInvoice.IsError == 1}
		                    	Error
		                    {else}
		                    	
		                    {/if}
		                </td>
		                <td>
		                	{if $myClientInvoice.IsRefund == 0}
		                        <form id='ProcessRefund{$myClientInvoice.ClientInvoiceID}' action=''>
		                        	
		                            <input type='hidden' id='MerchantID' name='MerchantID' value='{$myClientInvoice.MerchantID}' />
		                            <input type='hidden' id='InvoiceID' name='InvoiceID' value='{$myClientInvoice.ClientInvoiceID}' />
		                            {if $smarty.now|date_format:"%D" == $myClientInvoice.ChargeDate|date_format:"%D"}
		                            <input type='button' class='button' onclick='return doVoid("ProcessRefund{$myClientInvoice.ClientInvoiceID}",{$myClientInvoice.ClientID});' value='Void' />
		                            <input type='hidden' name='Action' value='void' />
		                            {else}
		                            <input type='hidden' name='Action' value='refund' />
		                            <input type='button' class='button' onclick='return doRefund("ProcessRefund{$myClientInvoice.ClientInvoiceID}",{$myClientInvoice.ClientID});' value='Refund' />
		                            {/if}
		                        </form>
		                    {else}
		                    	{$myClientInvoice.RefundDate|date_format}
		                    {/if}	
		                </td>
		                <td>
		                	{if $myClientInvoice.IsChargeback == 0}
		                        <form id='ProcessChargeback{$myClientInvoice.ClientInvoiceID}' action=''>
		                            <input type='hidden' id='Action' name='Action' value='edit' />
			    					<input type='hidden' name='ClientInvoiceID' value='{$myClientInvoice.ClientInvoiceID}' />
			    					<input type='hidden' name='EditChargebackDate' value='{$smarty.now|date_format}' />
			    					<input type='hidden' name='EditIsChargeback' value='1' />
			    					<input type='hidden' name='EditChargebackBy' value='{$userID}' />
		                            Case #: <input type='text' class='text-input form-control form-inline' style='width:65px !important;' name='EditChargebackCaseNum' value='' />
		
		                            <input type='button' class='button' onclick='return doChargeback("ProcessChargeback{$myClientInvoice.ClientInvoiceID}","ClientInvoice");' value='Mark C.B.' />
		                            
		                        </form>
		                    {else}
		                    	{$myClientInvoice.ChargebackDate|date_format}: {$myClientInvoice.ChargebackCaseNum}
		                    {/if}	
		                </td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		</div>
	</div>
</div>
{/if}