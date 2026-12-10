<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Notes</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ClientNoteList'>
			<div id='InnerNoteList'>
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		                <th>Date</th>
		                <th>Entered By</th>
		                <th>Note</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$clientNoteList item=myClientNote}
		            <tr>
		                <td>{$myClientNote.EnteredDate}</td>
		                <td>{$myClientNote.EnteredByName}</td>
		                <td><div class='break-word'>{$myClientNote.NoteText}</div></td>
		            </tr>
		        {/foreach}
		        <tr>
		            <td>{$smarty.now|date_format:"%b %e, %Y"}</td>
		            <td>{$userName}</td>
		            <td>
		            	<form id='AddNote' name='AddNote'>
		                    <input type='hidden' id='Action' name='Action' value='add' />
		                    <input type='hidden' name='ClientID' value='{$clientDetails.ClientID}' />
		                    <input type='hidden' name='EnteredBy' value='{$userID}' />
		                    <input type='hidden' name='NoteType' value='1' />
		                    <input type='text' class='text-input form-control form-inline' style='width:300px;' name='NoteText' />
		                    <input type='button' class='button' onclick='return doHelper("AddNote","ClientNote","ClientNoteList",1,"InnerNoteList",0);' value='Add Note' />
		                </form>
		            </td>
		        </tr>
		        </tbody>
		    </table>
		    </div>
		</div>
	</div>
</div>