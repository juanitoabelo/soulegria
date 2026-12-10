<form id='ReferLeadForm'>
	<input type='hidden' id='Action' name='Action' value='viewrefer' />
	<input type='hidden' id='LeadID' name='LeadID' value='{$leadID}' />
</form>

<form id='DoRefer'>
	<input type='hidden' id='Action' name='Action' value='dorefer' />
	<input type='hidden' id='LeadID' name='LeadID' value='{$leadID}' />
	<input type='hidden' id='CompanyID' name='CompanyID' value='0' />
	<input type='hidden' id='ProductID' name='ProductID' value='0' />
</form>

<form id='GetReferCo'>
	<input type='hidden' id='Action' name='Action' value='getrefercompanybytype' />
	<input type='hidden' id='CompanyType' name='CompanyType' value='1' />
</form>

<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Refer Lead</h3>
	</div>

	<div class="content-box-content col-md-12">
		
		<div style='position:relative;' id='ReferLeadDetails'>
			
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="ChangeCoTypeID" class="">Industry</label>
		                <select id='ChangeCoTypeID' name='ChangeCoTypeID' onchange='return changeCoType();'>
		                	<option value='0'>--Select Industry--</option>
		            		{foreach from=$companyTypeList item=myType}
		            			<option value='{$myType.CompanyTypeID}'>{$myType.CompanyTypeDesc}</option>
			            	{/foreach}
		            	</select>
						</div>
					</div>
		        </div>
				
				<div id='SelectCompanyHold'>
				
				</div>
		       
		</div>
		
	</div>
</div>