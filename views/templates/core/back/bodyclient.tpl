{include file="/core/back/backheader.tpl"}
	{strip}
	
	<form id='AddClientForm' name='AddClientForm'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>
	
	
	<div id='outer_content' style="margin-left:35px;margin-bottom:20px;">
		
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12">
				<h3 id='mn-subhd-h3'>Client Search</h3>
			</div>
		</div>
	
		<div class="panel " >
			
			<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Client","main_view",1,"",1);'>
				<input type='hidden' id='Action' name='Action' value='search' />
				<input type='hidden' name='SearchVal2' value='' />
				<input type='hidden' name='SearchBy2' value='' />
				<input type='hidden' name='SearchVal3' value='' />
				<input type='hidden' name='SearchBy3' value='' />
				
				<div class="panel-body">
					
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="CompanyID" class="">Company</label>
								<select class="form-control" name='CompanyID'>
				            		{foreach from=$companyList item=myCompany}
				                	<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
				                	{/foreach}
				                </select>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="SearchVal" class="">Search For</label>
								<input type='text' class='text-input form-control' name='SearchVal' value='' />
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="SearchBy" class="">By</label>
								<select class="form-control" name='SearchBy'>
				                	<option value='EmailAddress'>Email</option>
				                    <option value='FirstName'>First Name</option>
				                    <option value='LastName'>Last Name</option>
				                    <option value='HomePhone'>Home Phone</option>
				                    <option value='WorkPhone'>WorkPhone</option>
				                    <option value='CellPhone'>CellPhone</option>
				                    <option value='First4'>First 4</option>
				                    <option value='Last4'>Last 4</option>
				                </select>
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