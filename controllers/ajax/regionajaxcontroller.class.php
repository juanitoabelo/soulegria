<?php

class RegionAjaxController extends YunkAjaxController 
{

	protected $region;

	public function __construct() {
	
		// get model
		$this->region = Yunk::getModel('RegionData');
		
	}
	
	public function search() {
	
		$state = Yunk::getPostVar('State');
		
		if ($state == 'ALL') {
			$tempList = $this->region->getRegionList();
		} elseif ($state == 'MOSTRECENT') {
			$tempList = $this->region->getRegionListRecent();
		} else {
			$tempList = $this->region->getRegionListByState($state);
		}
		
		$regionList = array();
		
		foreach ($tempList as $item) {
			if ($item['RegionCity'] != 'ALL') {
				$regionList[] = $item;
			}
		}
		
		$this->arguments['regionList'] = $regionList;

		// set the template
		$this->template = "/core/back/viewsearchregionlistadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		$regionDetails = $this->region->getInfoAll(Yunk::getRequestVar('RegionID'));
		
		$tstateList = $this->region->getBaseStateList();
		$stateList = array();
		
		foreach ($tstateList as $state) {
			$stateList[] = $state[0];
		}
		
		$this->arguments['stateList'] = $stateList;
		
		$this->arguments['regionDetails'] = $regionDetails;
				
		// set the template
		$this->template = "/core/back/viewregion.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function viewadd() {
	
		$tstateList = $this->region->getBaseStateList();
		$stateList = array();
		
		foreach ($tstateList as $state) {
			$stateList[] = $state[0];
		}
		
		$this->arguments['stateList'] = $stateList;
	
		// set the template
		$this->template = "/core/back/viewregionadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function add() {
	
		$regionID = $this->region->addRegion(Yunk::getPostVar('State'),Yunk::getPostVar('City'));
		
		$_REQUEST['RegionID'] = $regionID;
		
		$updateDetails = array();
		$updateDetails['Custom1'] = Yunk::getRequestVar('Custom1');
		$updateDetails['Custom2'] = Yunk::getRequestVar('Custom2');
		$this->region->setInfoArray($updateDetails,$regionID);
		
		$this->view();
		
	}
	
	public function edit() {
		
		$state = Yunk::getRequestVar('State');
		$city = Yunk::getRequestVar('City');
		
		$regionCode = $state.' '.$city;
		$regionCode = trim($regionCode);
		
		$updateDetails = array();
		$updateDetails['RegionState'] = $state;
		$updateDetails['RegionCity'] = $city;
		$updateDetails['RegionCode'] = $regionCode;
		$updateDetails['RegionStatePart'] = Yunk::getRequestVar('RegionStatePart');
		$updateDetails['Custom1'] = Yunk::getRequestVar('Custom1');
		$updateDetails['Custom2'] = Yunk::getRequestVar('Custom2');
		
		$this->region->setInfoArray($updateDetails,Yunk::getRequestVar('RegionID'));
		
		$this->view();
		
	}

	public function getsel() {
	
		$state = Yunk::getPostVar('State');
		
		$tempList = $this->region->getRegionListByState($state);
		
		$regionList = array();
		
		foreach ($tempList as $item) {
			if ($item['RegionCity'] != 'ALL') {
				$regionList[] = $item;
			}
		}
	
		$this->arguments['regionList'] = $regionList;

		// set the template
		$this->template = "/core/back/viewregioncitycombo.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function getselframe() {
	
		$state = Yunk::getPostVar('State');
		
		$tempList = $this->region->getRegionListByState($state);
		
		$regionList = array();
		
		foreach ($tempList as $item) {
			if ($item['RegionCity'] != 'ALL') {
				$regionList[] = $item;
			}
		}
	
		$this->arguments['regionList'] = $regionList;

		// set the template
		$this->template = "/core/back/viewregioncitycomboframe.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
}

?>