<?php

class SEOImageAjaxController extends YunkAjaxController 
{

	protected $seoImage;

	public function __construct() {
	
		// get model
		$this->seoImage = Yunk::getModel('SEOImageData');
		
	}

	public function add() {
		
		$seoImageID = $this->seoImage->add(Yunk::getPostVar('CategoryID'),Yunk::getPostVar('RegionID'),Yunk::getPostVar('ImageHTML'));
		
		$_REQUEST['SEOImageID'] = $seoImageID;
		
		$this->view();
	
	}
	
	public function addbulk() {
		
		$addCount = 17;
		$useCount = $addCount + 1;
		
		$stateImageList = array();
		$cityImageList = array();
		$regionStateList = array();
		$regionCityList = array();
		
		for ($x=1;$x < $useCount;$x++) {
			
			if (Yunk::getPostVar('ImageURLState'.$x) != NOTSET && Yunk::getPostVar('ImageURLState'.$x) != '') {
				$stateImageList[] = '<img src="'.Yunk::getPostVar('ImageURLState'.$x).'" alt="'.Yunk::getPostVar('DescriptionState'.$x).'" title="'.Yunk::getPostVar('DescriptionState'.$x).'" class="'.Yunk::getPostVar('StyleState'.$x).'" />';
			}
			
			if (Yunk::getPostVar('ImageURLCity'.$x) != NOTSET && Yunk::getPostVar('ImageURLCity'.$x) != '') {
				$cityImageList[] = '<img src="'.Yunk::getPostVar('ImageURLCity'.$x).'" alt="'.Yunk::getPostVar('DescriptionCity'.$x).'" title="'.Yunk::getPostVar('DescriptionCity'.$x).'" class="'.Yunk::getPostVar('StyleCity'.$x).'" />';
			}
			
		}
		
		$region = Yunk::getModel('RegionData');
		
		// get list of states that still need seo images
		$stateList = $region->getRegionStateList();
		
		foreach ($stateList as $myState) {
			
			$testImage = $this->seoImage->getHTMLByCatAndRegion(Yunk::getPostVar('CategoryID'),$myState['RegionID']);
			
			// does state have an image?
			if ($testImage == '') {
				$regionStateList[] = $myState['RegionID'];
			}
			
			// get list of cities that still need seo images
			$cityList = $region->getRegionListByState($myState['RegionState']);
			
			foreach ($cityList as $myCity) {
				$testImage = $this->seoImage->getHTMLByCatAndRegion(Yunk::getPostVar('CategoryID'),$myCity['RegionID']);
				
				// does city have an image?
				if ($testImage == '') {
					$regionCityList[] = $myCity['RegionID'];
				}
			}
		}
		
		// do states
		$s = 0;
		$sMax = $addCount - 1;
		
		foreach ($regionStateList as $regionID) {
			
			$seoImageID = $this->seoImage->add(Yunk::getPostVar('CategoryID'),$regionID,$stateImageList[$s]);
			
			$s++;
			if ($s > $sMax) {
				$s = 0;
			}
			
		}
		
		// do cities
		$c = 0;
		$cMax = $addCount - 1;
		
		foreach ($regionCityList as $regionID) {
			
			$seoImageID = $this->seoImage->add(Yunk::getPostVar('CategoryID'),$regionID,$cityImageList[$c]);
			
			$c++;
			if ($c > $cMax) {
				$c = 0;
			}
			
		}
		
		$this->viewaddbulk();
	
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
		$this->seoImage->setInfoArray($updateArray,Yunk::getPostVar('SEOImageID'));
		
		$_REQUEST['SEOImageID'] = Yunk::getPostVar('SEOImageID');
		
		$this->view();
		
	}
	
	
	public function searchadmin() {
		
		$category = Yunk::getModel('SearchCategoryData');
		
		$categoryName = $category->getInfo('CategoryName',Yunk::getPostVar('CategoryID'));
		
		// do the search
		$imageList = $this->seoImage->searchByCat(Yunk::getPostVar('CategoryID'));

		// assign search results to template variables
		$this->arguments['imageList'] = $imageList;
		$this->arguments['categoryName'] = $categoryName;

		// set the template
		$this->template = "/core/back/viewsearchimagelistadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewsearch() {
	
		$region = Yunk::getModel('RegionData');
		$category = Yunk::getModel('SearchCategoryData');
		
		$regionList = $region->getRegionList();
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $category->getCategoriesByParent(1,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		
		$this->arguments['regionList'] = $regionList;
		$this->arguments['categoryList'] = $parentList;
		
		// set the template
		$this->template = "/core/back/viewsearchimage.tpl";
			
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
	
		$region = Yunk::getModel('RegionData');
		$category = Yunk::getModel('SearchCategoryData');
		
		$regionList = $region->getRegionList();
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $category->getCategoriesByParent(1,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		
		$this->arguments['regionList'] = $regionList;
		$this->arguments['categoryList'] = $parentList;
		
		// set the template
		$this->template = "/core/back/viewimageadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewaddbulk() {
	
		$region = Yunk::getModel('RegionData');
		$category = Yunk::getModel('SearchCategoryData');
		
		$regionList = $region->getRegionList();
		
		$addCount = 17;
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $category->getCategoriesByParent(1,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		
		$this->arguments['regionList'] = $regionList;
		$this->arguments['categoryList'] = $parentList;
		$this->arguments['addCount'] = $addCount;
		
		// set the template
		$this->template = "/core/back/viewimageaddbulk.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		$region = Yunk::getModel('RegionData');
		$category = Yunk::getModel('SearchCategoryData');
		
		$regionList = $region->getRegionList();
	
		$imageDetails = $this->seoImage->getInfoAll(Yunk::getRequestVar('SEOImageID'));
		
		
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $category->getCategoriesByParent(1,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		
		
		$this->arguments['imageDetails'] = $imageDetails;
		$this->arguments['regionList'] = $regionList;
		$this->arguments['categoryList'] = $parentList;
		
		// set the template
		$this->template = "/core/back/viewimagedetails.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		 
	}
	
}

?>