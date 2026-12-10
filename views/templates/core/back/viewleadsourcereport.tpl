<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Lead Statistics</h3>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="col-md-12">
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
			    <thead>
			        <tr>
			        	<th>Product</th>
			        	<th>Missed Calls</th>
			            <th>Phone Calls</th>
			            <th>Form Fills</th>
			            <th>Other</th>
			        </tr>
			    </thead>
			    <tbody>
	    			{foreach from=$leadDetails key=myKey item=myConv}
	    				{if $myKey != 'Total'}
	    				<tr>
	    					<td>{$myKey}</td>
	    					<td>{$myConv.Missed}</td>
	    					<td>{$myConv.Phone}</td>
	    					<td>{$myConv.Form}</td>
	    					<td>{$myConv.Other}</td>
	    				</tr>
	    				{/if}
	    			{/foreach}
	    			<tr>
	    				<td>Totals:</td>
	    				<td>{$leadDetails.Total.Missed}</td>
	    				<td>{$leadDetails.Total.Phone}</td>
	    				<td>{$leadDetails.Total.Form}</td>
	    				<td>{$leadDetails.Total.Other}</td>
	    			</tr>
	    		</tbody>
	    	</table>
			</div>
		</div>
		
	</div>
	
</div>