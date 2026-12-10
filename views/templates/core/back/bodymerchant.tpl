{include file="/core/back/backheader.tpl"}
	{strip}

	<form id='AddForm' name='AddForm'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>
	
	<div id='outer_content' class="mgl35 mgr35 mgb20">
		
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12">
				<h3 id='mn-subhd-h3'>Merchant by Owner Search</h3>
			</div>
		</div>
	
		<div class="panel " >
			
			<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","MerchantOwner","main_view",1,"",1);'>
				<input type='hidden' id='Action' name='Action' value='search' />
				
				<div class="panel-body">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label for="SearchVal" class="">Search For</label>
								<input type='text' class='textbox form-control' name='SearchVal' value='' />
							</div>
						</div>
						<div class="col-md-6">
							
							<div class="form-group"><label for="SearchBy" class="">By</label>
							<select class="form-control" name="SearchBy">
								<option value='FirstName'>First Name</option>
                    		<option value='LastName'>Last Name</option>
                    		<option value='EmailAddress'>Email Address</option>
                    		<option value='Zip'>Zip Code</option></select>
		                   	 </div>
							
						</div>
					</div> 
				</div> 
				
				<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-right">Search</button></div>
			</form>
		</div>
	
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12" >
				<h3 id='mn-subhd-h3'>Search Results</h3>
			</div>
			
		</div>
		
		<div id="main_view" >
		
		</div>	
	</div>
	
    {/strip}
{include file="/core/back/backfooter.tpl"}