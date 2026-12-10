{include file="core/back/backheader.tpl"}
{strip}

	<main id="lead_admin">
		<form id='AddLeadForm' name='AddLeadForm'>
			<input type='hidden' id='Action' name='Action' value='viewadd' />
		</form>
		<form id='AddLeadMedicaidForm' name='AddLeadMedicaidForm'>
			<input type='hidden' id='Action' name='Action' value='viewaddmedicaid' />
		</form>
		<form id='NoRepForm' name='NoRepForm'>
			<input type='hidden' id='Action' name='Action' value='searchnorep' />
			{if $permissions.allcompanies == 1}
			<input type='hidden' name='CompanyID' value='0' />
			{else}
			{foreach from=$companyList item=myCompany}
			<input type='hidden' name='CompanyID' value='{$myCompany.CompanyID}' />
			{/foreach}
			{/if}
		</form>
		<form id='ReferLeadForm'>
			<input type='hidden' id='Action' name='Action' value='viewrefer' />
			<input type='hidden' id='LeadID' name='LeadID' value='0' />
		</form>
		<form id='ConvertLeadForm'>
			<input type='hidden' id='Action' name='Action' value='viewconvert' />
			<input type='hidden' id='LeadID' name='LeadID' value='0' />
		</form>

		<!-- Begin Lead Admin -->
		<div id='outer_content' class=''>
			<div class='row mgb0'>
				<div class='col-md-12'>
					<h3 class='mn-subhd-h3'>Lead Admin</h3>
				</div>
			</div>
			
			<!-- Main Row -->
			<div class="row">
				<!-- Main Column -->
				<div class="col-md-12">

					<!-- Lead Search Panel -->
					<div class="panel">
						<!-- SearchForm -->
						<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Lead","main_view",1,"",1);'>
							<input type='hidden' id='Action' name='Action' value='search' />
							{if $permissions.backlinklms == 1}
							<input type='hidden' id='SearchVal2' name='SearchVal2' value='Backlink' />
							{else}
							<input type='hidden' id='SearchVal2' name='SearchVal2' value='Active' />
							{/if}
							<input type='hidden' name='SearchBy2' value='Status' />
							<input type='hidden' name='SearchVal3' value='' />
							<input type='hidden' name='SearchBy3' value='' />
							
							<!-- Panel Body -->
							<div class="panel-body">
								{if $permissions.backlinklms == 1}
								{else}
								<div class="row">
									<div class="col-md-12 col-lg-6" id="left_top">
										<button class='btn btn-outline-primary active' id='SelActive' onclick='return selStatus("Active");'>Active</button>
										{if $leadStatus1 neq ''}<button class='btn btn-outline-primary' id='Sel{$leadStatus1}' onclick='return selStatus("{$leadStatus1}");'>{$leadStatus1}</button>{/if}
										{if $leadStatus2 neq ''}<button class='btn btn-outline-primary' id='Sel{$leadStatus2}' onclick='return selStatus("{$leadStatus2}");'>{$leadStatus2}</button>{/if}
										{if $leadStatus3 neq ''}<button class='btn btn-outline-primary' id='Sel{$leadStatus3}' onclick='return selStatus("{$leadStatus3}");'>{$leadStatus3}</button>{/if}
										{if $leadStatus4 neq ''}<button class='btn btn-outline-primary' id='Sel{$leadStatus4}' onclick='return selStatus("{$leadStatus4}");'>{$leadStatus4}</button>{/if}
									</div><!-- /col -->
									
									<div class="col-md-12 col-lg-6" id="right_bot">
										{if $leadStatus5 neq ''}<button class='btn btn-outline-primary' id='Sel{$leadStatus5}' onclick='return selStatus("{$leadStatus5}");'>{$leadStatus5}</button>{/if}
										{if $leadStatus6 neq ''}<button class='btn btn-outline-primary' id='Sel{$leadStatus6}' onclick='return selStatus("{$leadStatus6}");'>{$leadStatus6}</button>{/if}
										{if $leadStatus7 neq ''}<button class='btn btn-outline-primary' id='Sel{$leadStatus7}' onclick='return selStatus("{$leadStatus7}");'>{$leadStatus7}</button>{/if}
										{if $leadStatus8 neq ''}<button class='btn btn-outline-primary' id='Sel{$leadStatus8}' onclick='return selStatus("{$leadStatus8}");'>{$leadStatus8}</button>{/if}
										<button class='btn btn-outline-primary' id='SelAll' onclick='return selStatus("");'>All</button>
									</div><!-- /col -->
								</div><!-- /row -->
								{/if}
								
								<div class="row" id="lead_filter">
									<div class="col-sm-12 col-md-4">
										<div class="form-group">
											<label for="CompanyID" class="">Company</label>
											<select class="form-control" name='CompanyID'>
												{if $permissions.allcompanies == 1}
												<option value='0'>All</option>
												{/if}
												{foreach from=$companyList item=myCompany}
												<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
												{/foreach}
											</select>
										</div>
									</div><!-- /col -->

									<!-- Search Criteria -->
									<div class="col-sm-12 col-md-4">
										<div class="form-group">
											<label for="SearchBy" class="">Search By</label>
											<select class="form-control" name="SearchBy" title="
												Disposition Search Parameters: {if $leadDisposition1 neq ''}{$leadDisposition1}=1, {/if}
												{if $leadDisposition2 neq ''}{$leadDisposition2}=2, {/if}{if $leadDisposition3 neq ''}{$leadDisposition3}=3, {/if}
												{if $leadDisposition4 neq ''}{$leadDisposition4}=4, {/if}{if $leadDisposition5 neq ''}{$leadDisposition5}=5, {/if}
												{if $leadDisposition6 neq ''}{$leadDisposition6}=6, {/if}{if $leadDisposition7 neq ''}{$leadDisposition7}=7, {/if}
												{if $leadDisposition8 neq ''}{$leadDisposition8}=8, {/if}Unassigned=0">
												<option value='FirstName'>First Name</option>
												<option value='LastName'>Last Name</option>
												<option value='Disposition'>Disposition</option>
												<option value='EmailAddress'>Email</option>
												<option value='CompanyName'>Company</option>
												<option value='HomePhone'>Home Phone</option>
												<option value='WorkPhone'>Work Phone</option>
												<option value='CellPhone'>Cell Phone</option>
											</select>
										</div>
									</div><!-- /col -->

									<!-- Search Details -->
									<div class="col-sm-12 col-md-4">
										<div class="form-group">
											<label for="SearchVal" class="">Input Text</label>
											<input type='text' class='text-input form-control' name='SearchVal' value='' />
										</div>
									</div><!-- /col -->

								</div><!-- /row -->
							</div><!-- /panel body -->
							
							<div class="row">
								<div class="col-md-12">

									<!-- View Leads Button -->
									<div class="panel-footer clearfix">
										<button type="submit" name="Go" class="btn btn-default form-inline pull-left">
										<i class="fa fa-search" aria-hidden="true"></i>View Leads</button>
									</div>
								</div><!-- /col -->
							</div><!-- /row -->
							
						</form><!-- /searchform -->
					</div><!-- /lead search panel -->
					
					<!-- Lead Results -->
					<div class="row">
						<div class="col-md-12">
							<h4 id='mn-subhd-h4' class=''>Results</h4>
						</div><!-- /col -->
					</div><!-- /row -->
					<div id="main_view"></div>

				</div><!-- /main col -->
			</div><!-- /main row -->
		</div><!-- /outer_content -->
	</main><!-- /#lead_admin -->
{/strip}
{include file="core/back/backfooter.tpl"}