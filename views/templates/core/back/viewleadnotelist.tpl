<!--=== LEAD NOTES LIST ===-->
<div class="content-box row" id="notes">
	<div class="col-md-12 col-lg-8">
		<h3 class='mn-subhd-h3'>Lead Notes</h3>
	</div>
  
	<div class="content-box-content col-md-12 col-lg-8">
		<div style='position:relative;' id='LeadNoteList'>
			<div id='InnerNoteList'>

        <!-- AddNote Form -->
        <label form="AddNote" for="NoteText" class="add_new">
          Add a new lead note for {$leadDetails.FirstName} {$leadDetails.LastName}
        </label>
        
        <form id='AddNote' name='AddNote'>
          <input form='AddNote' type='hidden' id='Action' name='Action' value='add' />
          <input form='AddNote' type='hidden' name='LeadID' value='{$leadDetails.LeadID}' />
          <input form='AddNote' type='hidden' name='EnteredBy' value='{$userID}' />

          {if $permissions.backlinklms == 1}
          <input form='AddNote' type='hidden' name='NoteType' value='1' />
          {else}
          {/if}
          
          <div class="row">
            <div class="col-xs-12 col-sm-9 col-md-9 col-lg-10">
              {if $permissions.backlinklms == 1}
              <input form='AddNote' type='text' class='text-input form-control form-inline' style='width:240px;' name='NoteText' />
              <select form='AddNote' name='NoteType'>
                <option value='1'>Note</option>
                <option value='9'>Link</option>
              </select>
              <input form='AddNote' type='button' class='button' onclick='return doHelper("AddNote","LeadNote","LeadNoteList",1,"InnerNoteList",0);' value='Add' />
              {else}
              <!-- NoteText -->
              <input form='AddNote' type='text' class='note_text text-input form-control form-inline' name='NoteText' />
            </div><!-- /col -->
            
            <div class="col-xs-12 col-sm-3 col-md-3 col-lg-2">
              <!-- Add Note Button -->
              <input form='AddNote' type='button' class='btn btn-warning' onclick='return doHelper("AddNote","LeadNote","LeadNoteList",1,"InnerNoteList",0);' value='+ Add Note' />
              {/if}
            </div><!-- /col -->
          </div><!-- /row -->

        </form><!-- /addnote form -->

        <h4 class='mn-subhd-h4'>Lead Notes List</h4>
        
				<!-- Lead Notes Table -->
				<table id='sorttable_one' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
					<thead class='thead-default'>
						<tr>
							<th>Entered By</th>
							<th>Date</th>
							<th>Note</th>
							{if $permissions.backlinklms == 1}
							<th>Link?</th>
							{/if}
						</tr>
					</thead>
          
					<tbody>
						{foreach from=$leadNoteList item=myLeadNote}
						<tr>
							<td>{$myLeadNote.EnteredByName}</td>
							<td>{$myLeadNote.EnteredDate|date_format:'%m/%d/%Y'}</td>
							<td>{$myLeadNote.NoteText|wordwrap:120:'<br />'}</td>
							{if $permissions.backlinklms == 1}
							<td>{if $myLeadNote.NoteType == 9}Yes{else}No{/if}</td>
							{/if}
						</tr>
						{/foreach}
					</tbody>
				</table><!-- /lead notes table -->
        
			</div><!-- /innernotelist -->
		</div><!-- /leadnotelist -->
    
    <!-- Save Button -->
    <div class="row">
      <div class="col-md-12">
        <div class="form-group save_btn">
          <button form='EditLead' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">
            <i class="fa fa-floppy-o"></i> UPDATE/SAVE Lead Notes
          </button>
        </div>
      </div>
    </div>
	</div><!-- /col - content-box-content -->

</div><!-- /lead notes list -->