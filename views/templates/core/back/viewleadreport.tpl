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
			        	<th>Service Name</th>
			            <th>Active</th>
			            <th>Prospect</th>
			            <th>Applicant</th>
			            <th>Enrolled</th>
			            <th>Buyer</th>
			            <th>Filed</th>
			            <th>Deactivated</th>
			            <th>Referred</th>
			        </tr>
			    </thead>
			    <tbody>
	    			{foreach from=$leadDetails key=myKey item=myConv}
	    				{if $myKey != 'Total'}
	    				<tr>
	    					<td>{$myKey}</td>
	    					<td>{$myConv.Active}</td>
	    					<td>{$myConv.Prospect}</td>
	    					<td>{$myConv.Applicant}</td>
	    					<td>{$myConv.Enrolled}</td>
	    					<td>{$myConv.Buyer}</td>
	    					<td>{$myConv.Filed}</td>
	    					<td>{$myConv.Deactivated}</td>
	    					<td>{$myConv.Referred}</td>
	    				</tr>
	    				{/if}
	    			{/foreach}
	    			<tr>
	    				<td>Totals:</td>
	    				<td>{$leadDetails.Total.Active}</td>
	    				<td>{$leadDetails.Total.Prospect}</td>
	    				<td>{$leadDetails.Total.Applicant}</td>
	    				<td>{$leadDetails.Total.Enrolled}</td>
	    				<td>{$leadDetails.Total.Buyer}</td>
	    				<td>{$leadDetails.Total.Filed}</td>
	    				<td>{$leadDetails.Total.Deactivated}</td>
	    				<td>{$leadDetails.Total.Referred}</td>
	    			</tr>
	    		</tbody>
	    	</table>
			</div>
		</div>
		
	</div>
	
</div>
