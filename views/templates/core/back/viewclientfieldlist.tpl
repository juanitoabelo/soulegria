<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Campaign Specific Data</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ClientFields'>
			
			<form id='EditClientFields' name='EditClientFields' onsubmit='return doHelper("EditClientFields","ClientField","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='editmulti' />
		    	<input type='hidden' name='ClientID' value='{$clientDetails.ClientID}' />
		    	
		    	{foreach from=$clientFieldList item=myField}
		    		<div class="row">
						<div class="col-md-12">
							<div class="form-group">
				        		<label for="{$myField.FieldName}" class="">{$myField.FieldDisplayName}</label>
				        		<input type='text' class='text-input form-control' name='{$myField.FieldName}' value='{$myField.FieldValue}' />
							</div>
						</div>
		    		</div>
		    	{/foreach}
		        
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