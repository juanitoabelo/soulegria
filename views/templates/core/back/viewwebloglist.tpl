<div class="content-box row" style=''>
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Log</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='WebLogList'>
			
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		            	<th>Details</th>
		                <th>IP Address</th>
		                <th>Date</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$webLogList item=myLog}
		            <tr>
		            	<td>
		            		{$myLog.LogText}
		            	</td>
						<td>
		            		{$myLog.IPAddress}
		            	</td>
		            	<td>
		            		{$myLog.LogDate}
		            	</td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		</div>
	</div>
</div>