<?php

class SearchCategoryPageController extends YunkPageController 
{

	public $permission = 'searchcategorypage';
	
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
		
		// get list of category groups
		$catGroups = $searchCategory->getCategoryGroupList();
		
		// get list of parent cats for this listing
		$listingParentList = $searchListingParent->getListingParentList(Yunk::getSessionUserVar('SearchListingID'));
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $searchCategory->getCategoriesByParent(1,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parent1List[$x] = $myCat;
			$parent1List[$x]['IsSelected'] = 0;
			foreach ($listingParentList as $myParent) {
				if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
					$parent1List[$x]['IsSelected'] = 1;
				}
			}
			$x++;
		}
		$catList = $searchCategory->getCategoriesByParent(2,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parent2List[$x] = $myCat;
			$parent2List[$x]['IsSelected'] = 0;
			foreach ($listingParentList as $myParent) {
				if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
					$parent2List[$x]['IsSelected'] = 1;
				}
			}
			$x++;
		}
		$catList = $searchCategory->getCategoriesByParent(3,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parent3List[$x] = $myCat;
			$parent3List[$x]['IsSelected'] = 0;
			foreach ($listingParentList as $myParent) {
				if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
					$parent3List[$x]['IsSelected'] = 1;
				}
			}
			$x++;
		}
		
		$this->arguments['companyList'] = $companyList;
		
		$this->arguments['catGroups'] = $catGroups;
		
		$this->arguments['parent1List'] = $parent1List;
		$this->arguments['parent2List'] = $parent2List;
		$this->arguments['parent3List'] = $parent3List;
		
		$this->arguments['listingDetails'] = $listingDetails;
		
		$this->arguments['catList'] = $catList;
		$this->arguments['pagename'] = 'Categories'; // name of current page
		$this->arguments['searchcategoryactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodysearchcategory.tpl';
		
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