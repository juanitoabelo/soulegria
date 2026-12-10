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
		                <td><div class='break-word'>{$myTT.TicketMessage}</div></td>
		                <td>{$myTT.TicketDate}</td>
		                <td>{$myTT.TicketStatus}</td>
		            </tr>
		            <tr>
		            	<td style='border-bottom:1px solid #E6EEEE;' colspan=3>
		            		<form class="form form-inline" id='Reply{$myTT.TroubleTicketID}' name='Reply{$myTT.TroubleTicketID}'>
			            		<div class="form-group">
		            				<input type='hidden' name='Action' value='replyticket' />
									<input type='hidden' name='TroubleTicketID' value='{$myTT.TroubleTicketID}' />
									Reply: <input type='text' class='text-input form-control' style='width:330px !important;' name='ReplyText' />
		            			</div>
		            			<input type='buttont' class='btn btn-defaul' onclick='return doHelper("Reply{$myTT.TroubleTicketID}","TroubleTicket","TTList",1,"InnerNoteList",0);' value='Reply' />
		            		</form>
		            		
		            	</td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    </div>
		</div>
		<div class='clear'></div>
	</div>
</div>