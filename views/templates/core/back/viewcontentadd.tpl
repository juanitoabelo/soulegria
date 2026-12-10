<div class="content-box row" style=''>
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add Content - <a href='http://www.therapyinsider.com/protected/content/'>Back to Search</a></h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ContentDetails'>
			<form id='EditContent' name='EditContent' onsubmit='return doHelper("EditContent","Content","outer_content",1,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='add' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="CompanyID" class="">School/Company</label>
		        		<select name='CompanyID' class="form-control">
		        			<option value='0'>--Select Company--</option>
			        		{foreach $companyList as $myCompany}
			        			<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
			        		{/foreach}
		        		</select>
						</div>
		        	</div>
				</div>
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="AssignedTo" class="">Assigned To</label>
		        		<select name='AssignedTo' class="form-control">
		        			<option value='0'>--Select Employee--</option>
		        			{foreach $userList as $myUser}
							<option value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
							{/foreach}
		        		</select>
		        		</div>
		        	</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="ContentType" class="">Type</label>
		                <select name='ContentType' class="form-control">
		            		<option value='Article'>Article</option>
			        		<option value='Blog'>Blog</option>
			        		<option value='Parent Page'>Parent Page</option>
			        		<option value='Foundational Page'>Foundational Page</option>
			        		<option value='Landing Page'>Landing Page</option>
			        		<option value='Specialty Page'>Specialty Page</option>
		            	</select>
	                	</div>
		        	</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="ContentTitle" class="">Title</label>
		        		<input type='text' class='text-input form-control' id='ContentTitle' name='ContentTitle' value='' />
		        		</div>
		        	</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="FrontEndURL" class="">Front End URL</label>
		        		<input type='text' class='text-input form-control' id='FrontEndURL' name='FrontEndURL' value='' />
		        		</div>
		        	</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="BackEndURL" class="">Back End URL</label>
		        		<input type='text' class='text-input form-control' id='BackEndURL' name='BackEndURL' value='' />
		        		</div>
		        	</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="Status" class="">Status</label>
		                <select name='Status' class="form-control">
		                	<option value=''>--Select Status--</option>
		            		<option value='Assigned'>Assigned</option>
		            		<option value='Awaiting Changes'>Awaiting Changes</option>
		            		<option value='Completed'>Completed</option>
		            	</select>
	                	</div>
		        	</div>
				</div>
				
				{if $permissions.contentadmin == 1}
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="CompletedDate" class="">Completed Date</label>
		        		<input type='text' class='text-input form-control' id='CompletedDate' name='CompletedDate' value='' />
		        		<script type='text/javascript'>
		        		$('#CompletedDate').datepicker({ dateFormat: 'yy-mm-dd' });
		        		</script>
		        		</div>
		        	</div>
				</div>
				{else}
				<input type='hidden' name='CompletedDate' value='' />
				{/if}
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="IsSubmitted" class="">Submitted?</label>
		                <select name='IsSubmitted' class="form-control">
		            		<option value='1' >Yes</option>
		            		<option value='0' SELECTED>No</option>
		            	</select>
	                	</div>
		        	</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="ContentManagerNotes" class="">Manager Notes</label>
		        		<textarea name='ContentManagerNotes' class="form-control"></textarea>
		        		</div>
		        	</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="ContentWriterNotes" class="">Writer Notes</label>
		        		<textarea name='ContentWriterNotes' class="form-control"></textarea>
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

