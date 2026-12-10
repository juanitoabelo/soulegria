{foreach from=$backLinks key=key item=backLink}

<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>{$key}</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='LeadNoteList'>
			<div id='InnerNoteList'>
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		                <th>Link</th>
		                <th>Date</th>
		                <th>By</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$backLink item=myLink}
		            <tr>
		                <td>{$myLink.Link}</td>
		                <td>{$myLink.LinkDate}</td>
		                <td>{$myLink.LinkBy}</td>
		            </tr>
		        {/foreach}
		       
		        </tbody>
		    </table>
		    </div>
		</div>
	</div>
</div>

{/foreach}