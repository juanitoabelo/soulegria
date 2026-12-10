<?php

class PublisherPageController extends YunkPageController 
{
	
	public $permission = 'publisherpage';
	
	/* Page specific code */
	public function makePage() {
		
		$company = Yunk::getModel('CompanyData');
		$companyList = $company->getCompanyList();
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Publishers'; // name of current page
		$this->arguments['publisheractive'] = '_active'; // active nav item
		$this->arguments['companyList'] = $companyList;
		
		// set template
		$this->template = '/core/back/bodypublisher.tpl';
		
	}
	
	public function makeJS() {
	
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					function makeLandingPageList() {
						var formdata = 'Action=combo&CampaignID='+$('#CampaignID').val();
						formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['IGOToken']."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
						$('#AddLandingPageHolder').html(tempsection);
					
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/landingpagehelper/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								$('#AddLandingPageHolder').html(data);
							}
						});
						return false;
					}
					
					";
		

		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));

		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>