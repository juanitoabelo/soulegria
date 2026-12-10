<?php

class ReportPageController extends YunkPageController 
{
	
	public $permission = 'reportpage';
	
	/* Page specific code */
	public function makePage() {
	
		// create needed objects
		$product = Yunk::getModel('ProductData');
		$campaign = Yunk::getModel('CampaignData');
		$merchant = Yunk::getModel('MerchantData');
		$publisher = Yunk::getModel('PublisherData');
		$publisherCampaign = Yunk::getModel('PublisherCampaignData');
		$company = Yunk::getModel('CompanyData');
		$user = Yunk::getModel('UserData');
		
		$productList = $product->getProductList();
		$campaignList = $campaign->getCampaignList();
		$merchantList = $merchant->getMerchantList();
		$publisherList = $publisher->getPublisherList();
		$employeeList = $user->searchUserReport();
		
		if ($_SESSION['User']['CompanyID'] != 1 && !isset($_SESSION['User']['Permissions']['contentadmin'])) {
			$companyList = $company->getCompanyList();
		} else {
			$companyList = $company->getCompanyListAll();	
		}
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Reports'; // name of current page
		$this->arguments['reportactive'] = '_active'; // active nav item
		$this->arguments['productList'] = $productList;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['merchantList'] = $merchantList;
		$this->arguments['publisherList'] = $publisherList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['employeeList'] = $employeeList;

		// set template
		$this->template = 'bodyreport.tpl';
		
	}
	
	public function makeJS() {
	
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
			$(window).load(function() { 
				jQuery.fx.off = true;
				
				$('#StartDate').datepicker({ dateFormat: 'MM d, yy' });
				$('#EndDate').datepicker({ dateFormat: 'MM d, yy' });
				
				reportControlShow('billing');
			});
			
			function reportControlShow(reportName) {
				$('#RunReport').val(reportName);
			
				// first we hide all controls
				$('#OnCharge').css('display','none');
				$('#HoldSelBreakdown').css('display','none');
				$('#HoldSelLimitBy').css('display','none');
				$('#SelProductControl').css('display','none');
				$('#CompanyIDControl').css('display','none');
				$('#OWCampaignIDControl').css('display','none');
				$('#CampaignIDControl').css('display','none');
				$('#UserIDControl').css('display','none');
				$('#LimitCheckBoxes').css('display','none');
				
				switch (reportName) {
					case 'billing':
						$('#HoldSelLimitBy').css('display','block');
						$('#OnCharge').css('display','block');
					break;
					case 'conversion':
						$('#HoldSelBreakdown').css('display','block');
						$('#SelProductControl').css('display','block');
					break;
					case 'content':
						$('#CompanyIDControl').css('display','block');
					break;
					case 'leadbyco':
						$('#CampaignIDControl').css('display','block');
					break;
					case 'clientbyco':
						$('#CampaignIDControl').css('display','block');
					break;
					case 'employee':
						$('#UserIDControl').css('display','block');
					break;
					case 'leadexport':
						$('#LimitCheckBoxes').css('display','block');
					break;
					case 'leadexportcustom':
						$('#CompanyIDControl').css('display','block');
					break;
				}
			}
			
			function doLimitBy() {
				$('#ProductIDControl').css('display','none');
				$('#CampaignIDControl').css('display','none');
				$('#MerchantIDControl').css('display','none');
				$('#PublisherIDControl').css('display','none');
			
				var doLimit = $('#SelLimitBy').val();
				$('#LimitBy').val($('#SelLimitBy').val());
				
				if (doLimit != '') {
					$('#'+doLimit+'Control').css('display','block');
				}
				
			}
			
			";
		

		// pack the javascript 
		//$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));

		//$packed = $packer->pack();
		
		//$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>