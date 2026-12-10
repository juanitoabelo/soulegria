<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Content Statistics</h3>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="col-md-12">
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		    <thead>
		        <tr>
		            <th>FrontEndURL</th>
		        </tr>
		    </thead>
		    <tbody>
				{foreach from=$contentList item=myContent}
					<tr>
						
		                <td>{$myContent.FrontEndURL}</td>
		                
		            </tr>
		        {/foreach}
		    </tbody>
			</table>
			</div>
		</div>
		
	</div>
	
</div>