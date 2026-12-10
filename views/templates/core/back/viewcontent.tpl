<div class="content-box row" style=''>
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Content ({$contentDetails.ContentID}) - <a href='http://www.therapyinsider.com/protected/content/'>Back to Search</a> {if $permissions.contentadmin == 1} - <a href='#' onclick='return doHelper("DeleteContent","Content","",0,"",0);'>Delete Record</a>{/if}</h3>
	</div>

	<div class="content-box-content col-md-12">

		<form id='ViewContent' name='ViewContent'>
			<input type='hidden' id='Action' name='Action' value='view' />
			<input type='hidden' id='ContentID' name='ContentID' value='{$contentDetails.ContentID}' />
		</form>
		{if $permissions.contentadmin == 1}
		<form id='DeleteContent' name='DeleteContent'>
			<input type='hidden' id='Action' name='Action' value='delete' />
			<input type='hidden' id='ContentID' name='ContentID' value='{$contentDetails.ContentID}' />
		</form>
		{/if}
		<script type='text/javascript'>
			//initProfileUploader({$companyDetails.CompanyID});
		</script>
		<div style='position:relative;' id='ContentDetails'>
			<form id='EditContent' name='EditContent' onsubmit='return doHelper("EditContent","Content","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='ContentID' value='{$contentDetails.ContentID}' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EnteredBy" class="">Entered By</label>
		        		{foreach $userList as $myUser}
						{if $contentDetails.EnteredBy == $myUser.UserID}
						{$myUser.FirstName} {$myUser.LastName}
						{/if}
						{/foreach}
		            	</div>
					</div>
				</div>
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EnteredDate" class="">Entered Date</label>
		        		{$contentDetails.EnteredDate}
		            	</div>
					</div>
				</div>
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditAssignedTo" class="">Assigned To</label>
		        		<select name='EditAssignedTo' class="form-control">
		        			<option value='0'>None</option>
		        			{foreach $userList as $myUser}
							<option {if $contentDetails.AssignedTo == $myUser.UserID}SELECTED{/if} value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
							{/foreach}
		        		</select>
		        		</div>
					</div>
				</div>
				
				{if $permissions.contentadmin == 1}
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditCompletedDate" class="">Completed Date</label>
		        		<input type='text' class='text-input form-control' id='EditCompletedDate' name='EditCompletedDate' value='{$contentDetails.CompletedDate}' />
		        		<script type='text/javascript'>
		        		$('#EditCompletedDate').datepicker({ dateFormat: 'yy-mm-dd' });
		        		</script>
		        		</div>
					</div>
				</div>
				{/if}
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditIsSubmitted" class="">Submitted?</label>
		                <select name='EditIsSubmitted' class="form-control">
		            		<option {if $contentDetails.IsSubmitted == 1}SELECTED{/if} value='1' >Yes</option>
		            		<option value='0' {if $contentDetails.IsSubmitted == 0}SELECTED{/if}>No</option>
		            	</select>
	                	</div>
					</div>
				</div>
				
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditContentType" class="">Type</label>
		                <select name='EditContentType' class="form-control">
		            		<option {if $contentDetails.ContentType == 'Article'}SELECTED{/if} value='Article'>Article</option>
			        		<option {if $contentDetails.ContentType == 'Blog'}SELECTED{/if} value='Blog'>Blog</option>
			        		<option {if $contentDetails.ContentType == 'Parent Page'}SELECTED{/if} value='Parent Page'>Parent Page</option>
			        		<option {if $contentDetails.ContentType == 'Foundational Page'}SELECTED{/if} value='Foundational Page'>Foundational Page</option>
			        		<option {if $contentDetails.ContentType == 'Landing Page'}SELECTED{/if} value='Landing Page'>Landing Page</option>
			        		<option {if $contentDetails.ContentType == 'Specialty Page'}SELECTED{/if} value='Specialty Page'>Specialty Page</option>
		            	</select>
	                	</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditContentTitle" class="">Title</label>
		        		<input type='text' class='text-input form-control' id='EditContentTitle' name='EditContentTitle' value='{$contentDetails.ContentTitle}' />
		        		</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditFrontEndURL" class="">Front End URL</label>
		        		<input type='text' class='text-input form-control' id='EditFrontEndURL' name='EditFrontEndURL' value='{$contentDetails.FrontEndURL}' />
		        		</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditBackEndURL" class="">Back End URL</label>
		        		<input type='text' class='text-input form-control' id='EditBackEndURL' name='EditBackEndURL' value='{$contentDetails.BackEndURL}' />
		        		</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditCompanyID" class="">School/Company</label>
		        		<select name='EditCompanyID' class="form-control">
		        			<option value='0'>--Select Company--</option>
			        		{foreach $companyList as $myCompany}
			        			<option {if $contentDetails.CompanyID == $myCompany.CompanyID}SELECTED{/if} value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
			        		{/foreach}
		        		</select>
		        		</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditStatus" class="">Status</label>
		                <select name='EditStatus' class="form-control">
		                	<option {if $contentDetails.Status == ''}SELECTED{/if} value=''></option>
		            		<option {if $contentDetails.Status == 'Assigned'}SELECTED{/if} value='Assigned'>Assigned</option>
		            		<option {if $contentDetails.Status == 'Awaiting Changes'}SELECTED{/if} value='Awaiting Changes'>Awaiting Changes</option>
		            		<option {if $contentDetails.Status == 'Completed'}SELECTED{/if} value='Completed'>Completed</option>
		            	</select>
	                	</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditContentManagerNotes" class="">Manager Notes</label>
		        		{if $permissions.contentadmin == 1}
		        		<textarea name='EditContentManagerNotes' class="form-control">{$contentDetails.ContentManagerNotes}</textarea>
		        		{else}
		        		{$contentDetails.ContentManagerNotes}
		        		{/if}
		        		</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditContentWriterNotes" class="">Writer Notes</label>
		        		<textarea name='EditContentWriterNotes' class="form-control">{$contentDetails.ContentWriterNotes}</textarea>
		        		</div>
					</div>
				</div>
						        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<button type="submit" name="Go" class="btn btn-primary form-inline pull-right">Save</button>
						</div>
					</div>
				</div>
		        
		    </form>
		</div>
	</div>
</div>

<div style='position:relative;clear:both;'></div>

<script type='text/javascript'>
		initProfileUploader({$companyDetails.CompanyID});
	</script>
