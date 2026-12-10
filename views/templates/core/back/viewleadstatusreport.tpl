<div style='position: relative; height: 28px; width: 660px;text-align:center;'>
    <div style='position: relative; top: 4px;text-align:center;'>Lead Status - By Lead Status Date</div>
</div>
<br>
<div align='center'>
    <div style='width:660px; overflow:auto;' align='center'>
    <div style='position:relative;width:600px;'>
    
    
    	    
    	<table id='sorttable1' cellspacing='1' class='tablesorter'>
		    <thead>
		        <tr>
		        	<th>Employee</th>
		            <th>Started</th>
		            <th>Assigned</th>
		            <th>Prospect</th>
		            <th>Applicant</th>
		            <th>Referred</th>
		            <th>Enrolled</th>
		            <th>Buyer</th>
		            <th>Filed</th>
		            <th>Deactivated</th>
		        </tr>
		    </thead>
		    <tbody>
    			{foreach from=$leadDetails key=myKey item=myConv}
    				<tr>
    					<td>
    						{$myKey}
    					</td>
    					<td>{$myConv.Start}</td>
    					<td>{$myConv.Assigned}</td>
    					<td>{$myConv.Prospect}</td>
    					<td>{$myConv.Applicant}</td>
    					<td>{$myConv.Referred}</td>
    					<td>{$myConv.Enrolled}</td>
    					<td>{$myConv.Buyer}</td>
    					<td>{$myConv.Filed}</td>
    					<td>{$myConv.Deactivated}</td>
    				</tr>
    			{/foreach}
    		</tbody>
    	</table>
    	
    	{literal}
    	<script type='text/javascript'>
    	
		    $('#sorttable1').dataTable( {
		    	"bPaginate": false,
		        "sDom": 'T<"clear">lfrtip',
		        "oTableTools": {
		            "sSwfPath": "/swf/copy_csv_xls_pdf.swf"
		        }
		    } );
		
    	</script>
    	{/literal}
    
    </div>
    </div>
</div>
