<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Conversion Statistics</h3>
	</div>

	<div class="row">
		<div class="col-md-12">
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
			    <thead>
			        <tr>
			        	<th>Name</th>
			            <th>Clicks</th>
			            <th>Partials</th>
			            <th>Sales</th>
			        </tr>
			    </thead>
			    <tbody>
	    			{foreach from=$conversionDetails key=myKey item=myConv}
	    				{if $myKey != 'Total'}
	    				<tr>
	    					<td>{$myKey}</td>
	    					<td>{$myConv.Clicks}</td>
	    					<td>{$myConv.Partials}</td>
	    					<td>{$myConv.Sales}</td>
	    				</tr>
	    				{/if}
	    			{/foreach}
	    			<tr>
	    				<td>Totals:</td>
	    				<td>{$conversionDetails.Total.Clicks}</td>
	    				<td>{$conversionDetails.Total.Partials}</td>
	    				<td>{$conversionDetails.Total.Sales}</td>
	    			</tr>
	    		</tbody>
	    	</table>
		</div>
		
	</div>
	
</div>