{if $leadFieldList|count == 0}{else}
<!--=== CAMPAIGN SPECIFIC DATA ===-->
<div class="content-box row" id="campaign">
	<div class="col-md-12 col-lg-8">
		<h3 class='mn-subhd-h3'>Campaign Specific Data</h3>
	</div>
  
	<div class="content-box-content col-md-12 col-lg-8">
		<div style='position:relative;' id='LeadFields'>
    
      <!-- EditLeadFields Form -->
			<form id='EditLeadFields' name='EditLeadFields' onsubmit='return doHelper("EditLeadFields","LeadField","",0,"",0);'>
				<input form='EditLeadFields' type='hidden' id='Action' name='Action' value='editmulti' />
				<input form='EditLeadFields' type='hidden' name='LeadID' value='{$leadDetails.LeadID}' />
				<input form='EditLeadFields' type='hidden' name='CampaignID' value='{$leadDetails.CampaignID}' />
				{foreach from=$leadFieldList item=myField}
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="{$myField.FieldName}" class="">{$myField.FieldDisplayName}</label>
							<input form='EditLeadFields' type='text' class='text-input form-control' name='{$myField.FieldName}' value='{$myField.FieldValue}' />
						</div>
					</div>
				</div>
				{/foreach}
			</form><!-- /editleadfields form -->
		</div>
    
    <!-- Save Button -->
    <div class="row">
      <div class="col-md-12">
        <div class="form-group save_btn">
          <button form='EditLead' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">
            <i class="fa fa-floppy-o"></i> UPDATE/SAVE {$myField.FieldDisplayName} Campaign Data
          </button>
        </div>
      </div>
    </div>
	</div><!-- /col - content-box-content -->
</div><!-- /campaign specific data -->
{/if}