<?php

class SearchRegionPageController extends YunkPageController 
{

	public $permission = 'searchregionpage';
	
	/* Page specific code */
	public function makePage() {
		
		$searchListing = Yunk::getModel('SearchListingData');
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$company = Yunk::getModel('CompanyData');
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		$region = Yunk::getModel('RegionData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$topic = Yunk::getModel('SearchTopicData');
		
		$searchListing = Yunk::getModel('SearchListingData');
		
		$listingDetails = $searchListing->getInfoAll(Yunk::getSessionUserVar('SearchListingID'));
		
		$companyList = $company->getCompanyList();
		
		$listingRegionList = $searchListingRegion->getListingRegionList(Yunk::getSessionUserVar('SearchListingID'));
		$regionList = array();
		$mRegionList = $region->getRegionList();
		$x = 0;
		foreach ($mRegionList as $myRegion) {
			$fullState = $region->twoToFull($myRegion['RegionState']);
			if ($fullState == $listingDetails['CompanyState']) {
				$regionList[$x] = $myRegion;
				$regionList[$x]['IsSelected'] = 0;
				foreach ($listingRegionList as $selListing) {
					if ($myRegion['RegionID'] == $selListing['RegionID']) {
						$regionList[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			} else {
				foreach ($listingRegionList as $selListing) {
					if ($myRegion['RegionID'] == $selListing['RegionID']) {
						$regionList[$x] = $myRegion;
						$regionList[$x]['IsSelected'] = 1;
						$x++;
						break;
					}
				}
			}
			
		}
		
		$this->arguments['companyList'] = $companyList;
		
		$this->arguments['regionList'] = $regionList;
		
		$this->arguments['listingDetails'] = $listingDetails;
		
		$this->arguments['catList'] = $catList;
		$this->arguments['pagename'] = 'Regions'; // name of current page
		$this->arguments['searchregionactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodysearchregion.tpl';
		
	}	
	
	public function makeJS() {
		
		$category = Yunk::getModel('SearchCategoryData');
		
		// get list of category groups
		$catGroups = $category->getCategoryGroupList();
		
		$groupJS = '';
		$remJS = '';
		
		foreach ($catGroups as $myGroup) {
			$groupJS .= "case '{$myGroup['GroupID']}':";
			
			$catList = explode(',',$myGroup['GroupCatList']);
			foreach ($catList as $myCat) {
				$groupJS .= "
								$('#selParent{$myCat}').attr('checked','checked');";
				$remJS .= "
						$('#selParent{$myCat}').removeAttr('checked');";
			}
			$groupJS .= "
							break;";
		}
		
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					function getmeta() {
						var url = $('#ListingURL').val();
						formdata = 'url='+url+'&Action=getmeta&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/SearchListing/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								
								var the_array = eval('('+data+')');
								
								
								var keywords = the_array.keywords;
								var description = the_array.description;
								var title = the_array.title;
								
								$('#ListingTitle').val(title);
								$('#ListingDesc').val(description);
								$('#ListingKeywords').val(keywords);
								
							}
						});
						return false;
					}
					
					function getlandingmeta() {
						var url = $('#CompanyURL').val();
						formdata = 'url='+url+'&Action=getmeta&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/SearchListing/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								
								var the_array = eval('('+data+')');
								
								
								var keywords = the_array.keywords;
								var description = the_array.description;
								var title = the_array.title;
								
								$('#ListingTitle').val(title);
								$('#ListingDesc').val(description);
								$('#ListingKeywords').val(keywords);
								
							}
						});
						return false;
					}
					
					function selCatGroup() {
						var groupID = $('#PickCatGroup').val();
						
						switch (groupID) {
							{$groupJS}
							default:
							break;
						}
						
						return false;
					}
					
					function clearCatsAll() {
						{$remJS}
						
						return false;
					}
					
					function selRegionAllCheck() {
						$('.regioncheck').attr('checked','checked');
						 
						return false;
					}
					
					function clearRegionCheck() {
						$('.regioncheck').removeAttr('checked');
					
						return false;
					}
					
					function selRegionAllCheckState(st) {
						$('.regioncheck'+st).attr('checked','checked');
						 
						return false;
					}
					
					function clearRegionCheckState(st) {
						$('.regioncheck'+st).removeAttr('checked');
					
						return false;
					}
					
					function showCityHold(st) {
						$('#CityHold'+st).show();
						
						return false;
					}
					
					function hideCityHold(st) {
						$('#CityHold'+st).hide();
						
						return false;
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