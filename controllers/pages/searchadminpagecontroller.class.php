<?php

class SearchAdminPageController extends YunkPageController 
{

	public $permission = 'searchadminpage';
	
	/* Page specific code */
	public function makePage() {
	
		$params = explode('/',Yunk::getGetVar('var'));
		
		// get category list 
		$categoryList = Yunk::getModel('SearchCategoryData');
		
		$tab1List = $categoryList->getCategoriesByParent(1);
		$tab2List = $categoryList->getCategoriesByParent(2);
		$tab3List = $categoryList->getCategoriesByParent(3);
		
		$catList = array_merge($tab1List,$tab2List,$tab3List);
		
		$this->arguments['catList'] = $catList;
		$this->arguments['pagename'] = 'Search Admin'; // name of current page
		$this->arguments['searchadmin'.$params[1].'active'] = '_active'; // active nav item
		
		if (isset($params[1])) {
			$this->arguments['subpage'] = $params[1];
		} else {
			$this->arguments['subpage'] = 'no';
		}
		
		// set template
		$this->template = '/core/back/bodysearchadmin.tpl';
		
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