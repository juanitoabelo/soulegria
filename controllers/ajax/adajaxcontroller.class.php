<?php	 	

class AdAjaxController extends YunkAjaxController 
{

	protected $ad;
	protected $adSlot;
	protected $company;
	protected $adCategory;
	protected $adRegion;
	protected $adActivity;
	protected $regions;
	protected $searchCategory;

	public function __construct() {
	
		// get model
		$this->ad = Yunk::getModel('AdData');
		$this->adSlot = Yunk::getModel('AdSlotData');
		$this->adCategory = Yunk::getModel('AdCategoryData');
		$this->adRegion = Yunk::getModel('AdRegionData');
		$this->adActivity = Yunk::getModel('AdActivityData');
		$this->regions = Yunk::getModel('RegionData');
		$this->searchCategory = Yunk::getModel('SearchCategoryData');
		$this->company = Yunk::getModel('CompanyData');
		
	}
	
	public function viewadd() {
		
		$companyList = $this->company->getCompanyList();
		$slotList = $this->adSlot->getSlotList();
		$regionList = $this->regions->getRegionList();
		
		// get list of category groups
		$catGroups = $this->searchCategory->getCategoryGroupList();
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		foreach ($catList as $myCat) {
			$parent1List[] = $myCat;
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			$parent2List[] = $myCat;
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			$parent3List[] = $myCat;
		}
		
		$this->arguments['companyList'] = $companyList;
		$this->arguments['slotList'] = $slotList;
		$this->arguments['regionList'] = $regionList;
		
		$this->arguments['catGroups'] = $catGroups;
		
		$this->arguments['parent1List'] = $parent1List;
		$this->arguments['parent2List'] = $parent2List;
		$this->arguments['parent3List'] = $parent3List;
		
		// set the template
		$this->template = "/core/back/viewaddad.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}

	public function add() {
	
		// first build parent list
		$parentList = array();
		
		$adID = $this->ad->addAd(Yunk::getPostVar('AdSlotID'),Yunk::getPostVar('AdImageURL'),Yunk::getPostVar('AdLinkURL'),Yunk::getPostVar('AdCompanyID'));
		
		$_POST['AdID'] = $adID;
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		if (Yunk::getPostVar('selParent1') != NOTSET) {
			$parentList[] = '1';
		}
		if (Yunk::getPostVar('selParent2') != NOTSET) {
			$parentList[] = '2';
		}
		if (Yunk::getPostVar('selParent3') != NOTSET) {
			$parentList[] = '3';
		}
		
		foreach ($parentList as $myParent) {
			$this->adCategory->addAdCategory($adID,$myParent);
		}
		
		$regionList = array();
		$mRegionList = $this->regions->getRegionList();
		foreach ($mRegionList as $myRegion) {
			if (Yunk::getPostVar('selRegion'.$myRegion['RegionID']) != NOTSET) {
				$regionList[] = $myRegion['RegionID'];
			}
		}
		
		foreach ($regionList as $myRegion) {
			$this->adRegion->addAdRegion($adID,$myRegion);
		}
			
		$this->view();	

	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}
		
		// send array to object
		$this->ad->setInfoArray($updateArray,Yunk::getPostVar('AdID'));
	
		$this->adCategory->clearParents(Yunk::getPostVar('AdID'));
		$this->adRegion->clearRegions(Yunk::getPostVar('AdID'));
		
		// now add selected categories
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		if (Yunk::getPostVar('selParent1') != NOTSET) {
			$parentList[] = '1';
		}
		if (Yunk::getPostVar('selParent2') != NOTSET) {
			$parentList[] = '2';
		}
		if (Yunk::getPostVar('selParent3') != NOTSET) {
			$parentList[] = '3';
		}
		
		foreach ($parentList as $myParent) {
			$this->adCategory->addAdCategory(Yunk::getPostVar('AdID'),$myParent);
		}
		
		$regionList = array();
		$mRegionList = $this->regions->getRegionList();
		foreach ($mRegionList as $myRegion) {
			if (Yunk::getPostVar('selRegion'.$myRegion['RegionID']) != NOTSET) {
				$regionList[] = $myRegion['RegionID'];
			}
		}
		
		foreach ($regionList as $myRegion) {
			$this->adRegion->addAdRegion(Yunk::getPostVar('AdID'),$myRegion);
		}
		
		$this->view();
		
	}
	
	public function searchadmin() {
		
		// do the search
		$adList = $this->ad->getAdListBySlot(Yunk::getPostVar('SlotID'),'Active');
		$companyList = $this->company->getCompanyList();

		// assign search results to template variables
		$this->arguments['adList'] = $adList;
		$this->arguments['companyList'] = $companyList;

		// set the template
		$this->template = "/core/back/viewadlistadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function search() {
		
		// do the search
		$adList = $this->ad->getAdListByCompany(Yunk::getPostVar('CompanyID'));

		// assign search results to template variables
		$this->arguments['adList'] = $adList;

		// set the template
		$this->template = "/core/back/viewadlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewsearch() {
	
		$slotList = $this->adSlot->getSlotList();
		
		$this->arguments['slotList'] = $slotList;
		
		// set the template
		$this->template = "/core/back/viewsearchads.tpl";
			
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		$companyList = $this->company->getCompanyList();
		$slotList = $this->adSlot->getSlotList();
		$regionList = $this->regions->getRegionList();
		
		// get ad details
		$adDetails = $this->ad->getInfoAll(Yunk::getPostVar('AdID'));
		
		// get list of category groups
		$catGroups = $this->searchCategory->getCategoryGroupList();
		
		// first build parent list
		$parentList = array();
		
		// get list of assigned categories
		$listingParentList = $this->adCategory->getCategoryList(Yunk::getPostVar('AdID'));
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parent1List[$x] = $myCat;
			$parent1List[$x]['IsSelected'] = 0;
			foreach ($listingParentList as $myParent) {
				if ($myParent['CategoryID'] == $myCat['SearchCategoryID']) {
					$parent1List[$x]['IsSelected'] = 1;
				}
			}
			$x++;
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parent2List[$x] = $myCat;
			$parent2List[$x]['IsSelected'] = 0;
			foreach ($listingParentList as $myParent) {
				if ($myParent['CategoryID'] == $myCat['SearchCategoryID']) {
					$parent2List[$x]['IsSelected'] = 1;
				}
			}
			$x++;
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parent3List[$x] = $myCat;
			$parent3List[$x]['IsSelected'] = 0;
			foreach ($listingParentList as $myParent) {
				if ($myParent['CategoryID'] == $myCat['SearchCategoryID']) {
					$parent3List[$x]['IsSelected'] = 1;
				}
			}
			$x++;
		}
		
		$listingRegionList = $this->adRegion->getAdRegionList(Yunk::getPostVar('AdID'));
		$regionList = array();
		$mRegionList = $this->regions->getRegionList();
		$x = 0;
		foreach ($mRegionList as $myRegion) {
			$regionList[$x] = $myRegion;
			$regionList[$x]['IsSelected'] = 0;
			foreach ($listingRegionList as $selListing) {
				if ($myRegion['RegionID'] == $selListing['RegionID']) {
					$regionList[$x]['IsSelected'] = 1;
				}
			}
			$x++;
		}
		
		$this->arguments['companyList'] = $companyList;
		$this->arguments['slotList'] = $slotList;
		$this->arguments['regionList'] = $regionList;
		
		$this->arguments['catGroups'] = $catGroups;
		
		$this->arguments['parent1List'] = $parent1List;
		$this->arguments['parent2List'] = $parent2List;
		$this->arguments['parent3List'] = $parent3List;
		
		$this->arguments['adDetails'] = $adDetails;
	
		// set the template
		$this->template = "/core/back/viewadadmin.tpl";
			
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>