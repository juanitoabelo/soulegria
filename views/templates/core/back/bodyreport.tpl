{include file="/core/back/backheader.tpl"}
	{strip}
	
	<div id='outer_content' class="mgl35 mgr35 mgb20">
		
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12">
				<h3 id='mn-subhd-h3'>Report Criteria</h3>
			</div>
		</div>
	
		<div class="panel " >
			
			<form id='ReportForm' name='ReportForm' onsubmit='return doReport("ReportForm","main_view",1,"",0,1);'>
				<input type='hidden' id='LimitBy' name='LimitBy' value='' />
				<input type='hidden' id='LimitVal' name='LimitVal' value='' />
				<input type='hidden' id='Breakdown' name='Breakdown' value='Campaign' />
				<input type='hidden' id='RunReport' name='RunReport' value='billing' />
				<input type='hidden' id='Action' name='Action' value='report' />
				
				<div class="panel-body">
					
					<div class="row" id='HoldSelBreakdown' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="SelBreakdownBy" class="">
				            	Breakdown By
				            	</label>
				            	<select id='SelBreakdownBy' class="form-control" onchange='$("#Breakdown").val($("#SelBreakdownBy").val());'>
									<option value='Campaign'>Campaign</option>
									<option value='Product'>Product</option>
									<option value='Publisher'>Publisher</option>
									<option value='SubID'>SubID</option>
								</select>
							</div>
		                </div>
					</div>
					<div class="row" id='SelProductControl' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="ProductID" class="">
				            	Service
				            	</label>
				            	<select id='ProductID' class="form-control" name='ProductID'>
									<option value=''>--Select Service--</option>
									{foreach from=$productList item=myProduct}
										<option value='{$myProduct.ProductID}'>{$myProduct.ProductName}</option>
									{/foreach}
								</select>
							</div>
		            	</div>
					</div>
					<div class="row" id='HoldSelLimitBy' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="SelLimitBy" class="">
				            	Limit By
				            	</label>
				            	<select id='SelLimitBy' class="form-control" onchange='doLimitBy();'>
									<option value=''>All</option>
									<option value='ProductID'>Product</option>
									<option value='CampaignID'>Campaign</option>
									{if $permissions.merchantpage == 1}<option value='MerchantID'>Merchant</option>{/if}
								</select>
							</div>
		            	</div>
					</div>
					<div class="row" id='ProductIDControl' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="SelProductID" class="">
				            	Service
				            	</label>
				            	<select id='SelProductID' class="form-control" onchange='$("#LimitVal").val($("#SelProductID").val());'>
									<option value=''>--Select Service--</option>
									{foreach from=$productList item=myProduct}
										<option value='{$myProduct.ProductID}'>{$myProduct.ProductName}</option>
									{/foreach}
								</select>
							</div>
		            	</div>
					</div>
					<div class="row" id='CampaignIDControl' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="SelCampaignID" class="">
				            	Campaign
				            	</label>
				            	<select id='SelCampaignID' name='CampaignID' class="form-control" onchange='$("#LimitVal").val($("#SelCampaignID").val());'>
									<option value=''>--Select Campaign--</option>
									{foreach from=$campaignList item=myCampaign}
										<option value='{$myCampaign.CampaignID}'>{$myCampaign.CampaignName}</option>
									{/foreach}
								</select>
							</div>
		            	</div>
					</div>
					<div class="row" id='UserIDControl' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="SelUserID" class="">
				            	Service
				            	</label>
				            	<select id='SelUserID' class="form-control" onchange='$("#LimitVal").val($("#SelUserID").val());'>
									<option value=''>--Select Employee--</option>
									{foreach from=$employeeList item=myUser}
										<option value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
									{/foreach}
								</select>
							</div>
		            	</div>
					</div>
					{if $permissions.merchantpage == 1}
					<div class="row" id='MerchantIDControl' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="SelMerchantID" class="">
				            	Merchant
				            	</label>
				            	<select id='SelMerchantID' class="form-control" onchange='$("#LimitVal").val($("#SelMerchantID").val());'>
									<option value=''>--Select Merchant--</option>
									{foreach from=$merchantList item=myMerchant}
										<option value='{$myMerchant.MerchantID}'>{$myMerchant.MerchantName}</option>
									{/foreach}
								</select>
							</div>
		            	</div>
					</div>
					{/if}
					<div class="row" id='PublisherIDControl' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="SelPublisherID" class="">
				            	Publisher
				            	</label>
				            	<select id='SelPublisherID' class="form-control" onchange='$("#LimitVal").val($("#SelPublisherID").val());'>
									<option value=''>--Select Publisher--</option>
									{foreach from=$publisherList item=myPublisher}
										<option value='{$myPublisher.PublisherID}'>{$myPublisher.PublisherName}</option>
									{/foreach}
								</select>
							</div>
		            	</div>
					</div>
					<div class="row" id='OnCharge' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="ChargeNum" class="">
				            	On Charge
				            	</label>
				            	<select id='ChargeNum' class="form-control" name='ChargeNum'>
									<option value='0'>All</option>
									<option value='1'>First Charge</option>
									<option value='2'>First Recurring</option>
									<option value='3'>Recurring</option>
								</select>
							</div>
		            	</div>
					</div>
					<div class="row" id='CompanyIDControl' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="SelCompanyID" class="">
				            	Company
				            	</label>
				            	<select id='SelCompanyID' name='CompanyID' class="form-control" onchange='$("#LimitVal").val($("#SelCompanyID").val());'>
									<option value=''>--Select Company--</option>
									{foreach from=$companyList item=myCompany}
										<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
									{/foreach}
								</select>
							</div>
		            	</div>
					</div>
					<div class="row" id='LimitCheckBoxes' style='display:none;'>
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="ChargeNum" class="">
				            	Limit to Adopted?&nbsp;&nbsp;&nbsp;
				            	</label>
				            	<input type='checkbox' name='LimitAdopt' />
							</div>
		            	</div>
		            	<div class="col-md-12">
							<div class="form-group">
				            	<label for="ChargeNum" class="">
				            	Limit to Adults?&nbsp;&nbsp;&nbsp;
				            	</label>
				            	<input type='checkbox' name='LimitAdult' />
							</div>
		            	</div>
					</div>
					<div class="row">
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="StartDate" class="">
				            	Start Date
				            	</label>
				            	<input type='text' class='text-input form-control' id='StartDate' name='StartDate' />
							</div>
		            	</div>
					</div>
					<div class="row">
		                <div class="col-md-12">
							<div class="form-group">
				            	<label for="EndDate" class="">
				            	End Date
				            	</label>
				            	<input type='text' class='text-input form-control' id='EndDate' name='EndDate' />
							</div>
		            	</div>
					</div>
					
				</div> 
				
				<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-right">Run Report</button></div>
			</form>
		</div>
	
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12" >
				<h3 id='mn-subhd-h3'>Report</h3>
			</div>
			
		</div>
		
		<div id="main_view" >
		
		</div>	
	</div>
	 
    {/strip}
{include file="/core/back/backfooter.tpl"}