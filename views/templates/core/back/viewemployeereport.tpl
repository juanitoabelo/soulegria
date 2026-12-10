<div class="content-box row" >
        
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Info for {$employeeName}</h3>
	</div>
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>To Do Statistics</h3>
	</div>

	<div class="row">
		<div class="col-md-12">
		<div class="col-md-6">
			<table id='sorttable' style="position:relative;top:15px;" cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <tr>
		        	<th>Done</th>
		        	<td>{$toDoData.DoneCount}</td>
		        </tr>
		        <tr>
			        <th>Active</th>
		            <td>{$toDoData.ActiveCount}</td>
		        </tr>
		        <tr>
			        <th>New</th>
			        <td>{$toDoData.NewCount}</td>
		        </tr>
		        <tr>
			        <th>Past Due</th>
			        <td>{$toDoData.PastDueCount}</td>
		        </tr>
	    	</table>
		</div>
		<div class="col-md-6">
			
			<input type='hidden' id='FlashName' value='/flash/FCF_Bar2D.swf?chartWidth=270&chartHeight=160' />
		    <input type='hidden' id='FlashWidth' value='300' />
		    <input type='hidden' id='FlashHeight' value='160' />
		    <input type='hidden' id='FlashData' value="<graph caption='' xAxisName='' yAxisName='' decimalPrecision='0' formatNumberScale='0' showValues='0' showNames='1'><set name='Done' value='{$toDoData.DoneCount}' color='00C654' /><set name='Active' value='{$toDoData.ActiveCount}' color='00CED1' /><set name='New' value='{$toDoData.NewCount}' color='FFA500' /><set name='Past Due' value='{$toDoData.PastDueCount}' color='003366' /></graph>" />
		    <div id='FlashHolder'>
		        Flash is not installed
		    </div>
			
		</div>
		</div>
		
	</div>
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Lead Statistics</h3>
	</div>


	<div class="row">
		<div class="col-md-12">
		<div class="col-md-6">
			<table id='sorttable' style="position:relative;top:15px;" cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <tr>
		        	<th>New</th>
		        	<td>{$leadData.New}</td>
		        </tr>
		        <tr>
			        <th>Assigned</th>
		            <td>{$leadData.Assigned}</td>
		        </tr>
		        <tr>
			        <th>Prospect</th>
			        <td>{$leadData.Prospect}</td>
		        </tr>
		        <tr>
			        <th>Applicant</th>
			        <td>{$leadData.Applicant}</td>
		        </tr>
		        <tr>
			        <th>Referred</th>
			        <td>{$leadData.Referred}</td>
		        </tr>
		        <tr>
			        <th>Enrolled</th>
			        <td>{$leadData.Enrolled}</td>
		        </tr>
		        <tr>
			        <th>Filed</th>
			        <td>{$leadData.Filed}</td>
		        </tr>
		        <tr>
			        <th>Buyer</th>
			        <td>{$leadData.Buyer}</td>
		        </tr>
		        <tr>
			        <th>Deactivated</th>
			        <td>{$leadData.Deactivated}</td>
		        </tr>
		        <tr>
			        <th>Notes</th>
			        <td>{$leadNoteData}</td>
		        </tr>
	    	</table>
		</div>
		<div class="col-md-6">
			
			<input type='hidden' id='FlashName2' value='/flash/FCF_Bar2D.swf?chartWidth=270&chartHeight=300' />
		    <input type='hidden' id='FlashWidth2' value='300' />
		    <input type='hidden' id='FlashHeight2' value='340' />
		    <input type='hidden' id='FlashData2' value="<graph caption='' xAxisName='' yAxisName='' decimalPrecision='0' formatNumberScale='0' showValues='0' showNames='1'><set name='New' value='{$leadData.New}' color='00C654' /><set name='Assigned' value='{$leadData.Assigned}' color='00CED1' /><set name='Prospect' value='{$leadData.Prospect}' color='FFA500' /><set name='Applicant' value='{$leadData.Applicant}' color='003366' /><set name='Referred' value='{$leadData.Referred}' color='003366' /><set name='Enrolled' value='{$leadData.Enrolled}' color='808080' /><set name='Filed' value='{$leadData.Filed}' color='cbbeb5' /><set name='Buyer' value='{$leadData.Buyer}' color='daa520' /><set name='Deactivated' value='{$leadData.Deactivated}' color='458b74' /><set name='Notes' value='{$leadNoteData}' color='ff6699' /></graph>" />
		    <div id='FlashHolder2'>
		        Flash is not installed
		    </div>
		    
		    {literal}
		    <script type='text/javascript'>
		    var flashname = $('#FlashName2').val();
			var flashwidth = $('#FlashWidth2').val();
			var flashheight = $('#FlashHeight2').val();
			var flashdata = $('#FlashData2').val();
			$('#FlashHolder2').flash({
				swf: flashname,
				width: flashwidth,
				height: flashheight,
				// these arguments will be passed into the flash document
				flashvars: {dataXML: flashdata}
			});
		    </script>
		    {/literal}
			
		</div>
		</div>
		
	</div>
	
</div>