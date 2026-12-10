<div class="content-box">
	                				
	<div class="content-box-header">
		<h3 style="cursor: s-resize;">Trouble Tickets</h3>
	</div>

	<div class="content-box-content" style='min-height:100px;'>
		<div style='position:relative;' id='TTList'>
			<div id='InnerNoteList'>
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		                <th>Message</th>
		                <th>Sent</th>
		                <th>Status</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$troubleTicketList item=myTT}
		            <tr>
		                <td><div  class='break-word'>{$myTT.TicketMessage}</div></td>
		                <td>{$myTT.TicketDate}</td>
		                <td>{$myTT.TicketStatus}</td>
		            </tr>
		            <tr>
		            	<td style='border-bottom:1px solid #E6EEEE;' colspan=3>
		            		Reply: {$myTT.TicketReply}
		            	</td>
		            </tr>
		        {/foreach}
		        <tr>
		            <td colspan=4>
		            	<form class="form form-inline" id='AddNote' name='AddNote'>
			            	<div class="form-group">
		                    	<input type='hidden' id='Action' name='Action' value='add' />
								<input type='hidden' name='UserID' value='{$userID}' />
								<input type='hidden' name='CompanyID' value='1' />
								<input type='text' class='text-input form-control' style='width:430px !important;' name='TicketMessage' />
			            	</div>
		                    <input type='button' class='btn btn-default' onclick='return doHelper("AddNote","TroubleTicket","TTList",1,"InnerNoteList",0);' value='Add Ticket' />
		                </form>
		            </td>
		        </tr>
		        </tbody>
		    </table>
		    </div>
		</div>
		<div class='clear'></div>
	</div>
</div>