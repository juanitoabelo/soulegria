<div style='position:relative;padding:10px;width:540px;' id='MerchantList'>
	<div class='section_head'>Payment List</div>
	
	<table id='sorttable' cellspacing='1' class='tablesorter'>
        <thead>
            <tr>
            	<th>Amount</th>
            	<th>Date</th>
            </tr>
        </thead>
        <tbody>
        {foreach from=$merchantOwnerPaymentList item=myPayment}
            <tr>
            	<td>
            		{$myPayment.PaymentAmount}
            	</td>
            	<td>
            		{$myPayment.PaymentDate}
            	</td>
            </tr>
        {/foreach}
        </tbody>
    </table>
</div>