<?php

class ContentPageController extends YunkPageController 
{
	
	public $permission = 'contentpage';
	
	/* Page specific code */
	public function makePage() {
	
		$content = Yunk::getModel('ContentData');
		$company = Yunk::getModel('CompanyData');
		$user = Yunk::getModel('UserData');
		
		if (Yunk::getRequestVar('OrderBy') != NOTSET) {
			
			if (isset($_SESSION['ContentSearch']['OrderBy']) && $_SESSION['ContentSearch']['OrderBy'] == Yunk::getRequestVar('OrderBy')) {
				if ($_SESSION['ContentSearch']['TheOrder'] == 'asc') {
					$_SESSION['ContentSearch']['TheOrder'] = 'desc';
				} else {
					$_SESSION['ContentSearch']['TheOrder'] = 'asc';
				}
			} else {
				$_SESSION['ContentSearch']['TheOrder'] = 'asc';
			}
			
			$_SESSION['ContentSearch']['OrderBy'] = Yunk::getRequestVar('OrderBy');
			
		}
		
		if (isset($_SESSION['ContentSearch']['SearchBy'])) {
			$searchBy = $_SESSION['ContentSearch']['SearchBy'];
			$searchBy2 = $_SESSION['ContentSearch']['SearchBy2'];
			$searchVal = $_SESSION['ContentSearch']['SearchVal'];
			$searchVal2 = $_SESSION['ContentSearch']['SearchVal2'];
			$limitStart = $_SESSION['ContentSearch']['LimitStart'];
			$limitEnd = $_SESSION['ContentSearch']['LimitEnd'];
		} else {
			if ($_SESSION['User']['CompanyID'] != 1) {
				$searchBy = 'CompanyID';
				$searchBy2 = '';
				$searchVal = $_SESSION['User']['CompanyID'];
				$searchVal2 = '';
				$limitStart = 0;
				$limitEnd = 20;				
			} else {
				$searchBy = 'AssignedTo';
				$searchBy2 = '';
				$searchVal = $_SESSION['User']['UserID'];
				$searchVal2 = '';
				$limitStart = 0;
				$limitEnd = 20;
			}
			
		}
		
		$nextLimit = $limitStart + 20;
		if ($limitStart < 1) {
			$prevLimit = 0;
		} else {
			$prevLimit = $limitStart - 20;
		}
		
		$contentList = $content->searchContent($searchBy,$searchVal,$searchBy2,$searchVal2,$limitStart,$limitEnd);
	
		
		if ($_SESSION['User']['CompanyID'] != 1 && !isset($_SESSION['User']['Permissions']['contentadmin'])) {
			$companyList = $company->getCompanyList();
		} else {
			$companyList = $company->getCompanyListAll();	
		}
		
		
		$userList = $user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$pageNum  = $nextLimit / 20;
		$this->arguments['pageNum'] = $pageNum;
		
		$this->arguments['companyList'] = $companyList;
		$this->arguments['userList'] = $userList;
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Content'; // name of current page
		$this->arguments['contentactive'] = '_active'; // active nav item
		$this->arguments['contentList'] = $contentList;
		$this->arguments['searchBy'] = $searchBy;
		$this->arguments['searchVal'] = $searchVal;
		$this->arguments['searchBy2'] = $searchBy2;
		$this->arguments['searchVal2'] = $searchVal2;
		$this->arguments['limitStart'] = $limitStart;
		$this->arguments['limitEnd'] = $limitEnd;
		$this->arguments['prevLimit'] = $prevLimit;
		$this->arguments['nextLimit'] = $nextLimit;
		
		$this->arguments['OrderBy'] = $_SESSION['ContentSearch']['OrderBy'];
		$this->arguments['TheOrder'] = $_SESSION['ContentSearch']['TheOrder'];
		
	
		// set template
		$this->template = '/core/back/bodycontent.tpl';
		
	}	
	
	public function makeJS() {
	
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					function doContentPrevNext(theNum) {
					
						$('#LimitStartPage').val(theNum);
						return doHelper('PagiForm','Content','outer_content',1,'',0);
						
					}
					
					function updateContentSearchBy() {
						
						var searchBy = $('#SearchBy').val();
						
						if (searchBy == 'AssignedTo') {
							$('#selUser').show();
							$('#selCompany').hide();
							$('#selSubmitted').hide();
							$('#selType').hide();
							$('#selStatus').hide();
							$('#SearchVal').val($('#selUser').val());
						} else if (searchBy == 'CompanyID') {
							$('#selUser').hide();
							$('#selCompany').show();
							$('#selSubmitted').hide();
							$('#selType').hide();
							$('#selStatus').hide();
							$('#SearchVal').val($('#selCompany').val());
						} else if (searchBy == 'IsSubmitted') {
							$('#selUser').hide();
							$('#selCompany').hide();
							$('#selSubmitted').show();
							$('#selType').hide();
							$('#selStatus').hide();
							$('#SearchVal').val($('#selSubmitted').val());
						} else if (searchBy == 'ContentType') {
							$('#selUser').hide();
							$('#selCompany').hide();
							$('#selSubmitted').hide();
							$('#selType').show();
							$('#selStatus').hide();
							$('#SearchVal').val($('#selType').val());
						} else if (searchBy == 'Status') {
							$('#selUser').hide();
							$('#selCompany').hide();
							$('#selSubmitted').hide();
							$('#selType').hide();
							$('#selStatus').show();
							$('#SearchVal').val($('#selStatus').val());
						} else if (searchBy == '') {
							$('#selUser').hide();
							$('#selCompany').hide();
							$('#selSubmitted').hide();
							$('#selType').hide();
							$('#selStatus').hide();
							$('#SearchVal').val('');
						}
						
						
						
						return false;
					}
					
					function updateContentSearchBy2() {
						
						var searchBy = $('#SearchBy2').val();
						
						if (searchBy == 'AssignedTo') {
							$('#selUser2').show();
							$('#selCompany2').hide();
							$('#selSubmitted2').hide();
							$('#selType2').hide();
							$('#selStatus2').hide();
							$('#SearchVal2').val($('#selUser2').val());
						} else if (searchBy == 'CompanyID') {
							$('#selUser2').hide();
							$('#selCompany2').show();
							$('#selSubmitted2').hide();
							$('#selType2').hide();
							$('#selStatus2').hide();
							$('#SearchVal2').val($('#selCompany2').val());
						} else if (searchBy == 'IsSubmitted') {
							$('#selUser2').hide();
							$('#selCompany2').hide();
							$('#selSubmitted2').show();
							$('#selType2').hide();
							$('#selStatus2').hide();
							$('#SearchVal2').val($('#selSubmitted2').val());
						} else if (searchBy == 'ContentType') {
							$('#selUser2').hide();
							$('#selCompany2').hide();
							$('#selSubmitted2').hide();
							$('#selType2').show();
							$('#selStatus2').hide();
							$('#SearchVal2').val($('#selType2').val());
						} else if (searchBy == 'Status') {
							$('#selUser2').hide();
							$('#selCompany2').hide();
							$('#selSubmitted2').hide();
							$('#selType2').hide();
							$('#selStatus2').show();
							$('#SearchVal2').val($('#selStatus2').val());
						} else if (searchBy == '') {
							$('#selUser2').hide();
							$('#selCompany2').hide();
							$('#selSubmitted2').hide();
							$('#selType2').hide();
							$('#selStatus2').hide();
							$('#SearchVal2').val('');
						}
						
						
						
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