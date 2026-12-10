<?php

class RegionData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an item */
	public function getInfo($fieldName,$rowID) {
		$row = TblregionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		
		if ($row) {
			if (array_key_exists($fieldName,$row)) {
				$tempData = $row[$fieldName];
			} else {
				$tempData = "";
			}
		} else {
			$tempData = "";
		}
		return $tempData;
	}
	
	/* Get a piece of data from an item */
	public function getInfoAll($rowID) {
		$row = TblregionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblregionsQuery::create()
		  ->filterByRegionID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for an item */
	public function setInfoArray($data,$rowID) {
		TblregionsQuery::create()
		  ->filterByRegionID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Region Methods************************
	**********************************************************/
	
	/* Get List */
	public function getRegionList() {
		
		// run the query
		$regionList = TblregionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->orderByRegionCode()
			->find();
		
		return $regionList;
		
	}
	
	public function getRegionListRecent() {
		
		// run the query
		$regionList = TblregionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->orderByRegionID('desc')
			->limit(30)
			->find();
		
		return $regionList;
		
	}
	
	public function getRegionStateList() {
		
		// run the query
		$regionList = TblregionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->filterByRegionCity('')
			->orderByRegionCode()
			->find();
		
		return $regionList;
		
	}
	
	public function getRegionByKey($key) {
		// run the query
		$regionList = TblregionsQuery::create()
			->filterByDomainKey($key)
			->setFormatter('PropelArrayFormatter')
			->orderByRegionCode()
			->findOne();
		
		return $regionList;
	}
	
	public function getRegionListByState($state) {
	
		// run the query
		$regionList = TblregionsQuery::create()
			->filterByRegionState($state)
			->setFormatter('PropelArrayFormatter')
			->orderByRegionCode()
			->find();
		
		return $regionList;
	
	}
	
	public function getRegionListByStateNoCity($state) {
	
		// run the query
		$regionList = TblregionsQuery::create()
			->filterByRegionState($state)
			->setFormatter('PropelArrayFormatter')
			->orderByRegionCity()
			->find();
			
		foreach ($regionList as $myRegion) {
			if ($myRegion['RegionCity'] == '' || is_null($myRegion['RegionCity'])) {
				return $myRegion;
			}
		}
		
		return false;
	
	}
	
	public function getRegionListByStateAndCity($state,$city) {
	
		// run the query
		$regionList = TblregionsQuery::create()
			->filterByRegionState($state)
			->filterByRegionCity($city)
			->setFormatter('PropelArrayFormatter')
			->orderByRegionCode()
			->find();
		
		return $regionList;
	
	}
	
	public function getRegionByStateAndCity($state,$city) {
	
		// run the query
		$regionList = TblregionsQuery::create()
			->filterByRegionState($state)
			->filterByRegionCity($city)
			->setFormatter('PropelArrayFormatter')
			->orderByRegionCode()
			->findOne();
		
		return $regionList;
	
	}
	
	public function addRegion($state,$city) {
		
		$regionCode = $state.' '.$city;
		$regionCode = trim($regionCode);
		
		$Tblregions = new Tblregions();
			$Tblregions->setRegionState(map_entities($state));
			$Tblregions->setRegionCity(map_entities($city));
			$Tblregions->setRegionCode(map_entities($regionCode));
			$Tblregions->save();	
			
		$regionID = $Tblregions->getRegionID();
		
		$this->makeRegionKey($regionID);
		
		return $regionID;
		
	}
	
	public function makeRegionKey($regionID) {
		
		$regionData = $this->getInfoAll($regionID);
		
		$stateShort = trim($regionData['RegionState']);
		$city = trim($regionData['RegionCity']);
		$city = str_ireplace('.', '', $city);
		$city = str_ireplace('-', ' ', $city);
		$city = str_ireplace('   ', ' ', $city);
		$city = str_ireplace('  ', ' ', $city);
		$city = str_ireplace(' ', '-', $city);
		$stateLong = $this->twoToFull($stateShort);
		$stateLong = str_ireplace(' ', '-', $stateLong);
		
		$domainKey = $city;
		
		if (strlen($domainKey)) {
			$domainKey .= '-';
		}
		if ($stateLong == $stateShort) {
			$domainKey .= $stateLong;
		} else {
			$domainKey .= $stateLong.'-'.$stateShort;
		}
		
		$this->setInfo('DomainKey',$domainKey,$regionID);
		
		return $domainKey;
		
	}
	
	public function genRegionKey($regionID) {
		
		$regionData = $this->getInfoAll($regionID);
		
		$stateShort = trim($regionData['RegionState']);
		$city = trim($regionData['RegionCity']);
		$city = str_ireplace('.', '', $city);
		$city = str_ireplace('-', ' ', $city);
		$city = str_ireplace('   ', ' ', $city);
		$city = str_ireplace('  ', ' ', $city);
		$city = str_ireplace(' ', '-', $city);
		$stateLong = $this->twoToFull($stateShort);
		$stateLong = str_ireplace(' ', '-', $stateLong);
		
		$domainKey = $city;
		
		if (strlen($domainKey)) {
			$domainKey .= '-';
		}
		if ($stateLong == $stateShort) {
			$domainKey .= $stateLong;
		} else {
			$domainKey .= $stateLong.'-'.$stateShort;
		}
				
		return $domainKey;
		
	}
	
	public function twoToFull($two) {
		$states = $this->getBaseStateList();
		foreach ($states as $info) {
			if ($info[0] == $two) {
				return $info[1];
			}
		}
		return '';
	}
	
	public function getBaseStateList() {
		$states = array(
         array("AL", "Alabama"),
         array("AK", "Alaska"),
         array("AZ","Arizona"),
         array("AR","Arkansas"),
         array("CA","California"),
         array("CO","Colorado"),
         array("CT","Connecticut"),
         array("DE","Delaware"),
         array("FL","Florida"),
         array("GA","Georgia"),
         array("HI","Hawaii"),
         array("ID","Idaho"),
         array("IL","Illinois"),
         array("IN","Indiana"),
         array("IA","Iowa"),
         array("KS","Kansas"),
         array("KY","Kentucky"),
         array("LA","Louisiana"),
         array("ME","Maine"),
         array("MD","Maryland"),
         array("MA","Massachusetts"),
         array("MI","Michigan"),
         array("MN","Minnesota"),
         array("MS","Mississippi"),
         array("MO","Missouri"),
         array("MT","Montana"),
         array("NE","Nebraska"),
         array("NV","Nevada"),
         array("NH","New Hampshire"),
         array("NJ","New Jersey"),
         array("NM","New Mexico"),
         array("NY","New York"),
         array("NC","North Carolina"),
         array("ND","North Dakota"),
         array("OH","Ohio"),
         array("OK","Oklahoma"),
         array("OR","Oregon"),
         array("PA","Pennsylvania"),
         array("RI","Rhode Island"),
         array("SC","South Carolina"),
         array("SD","South Dakota"),
         array("TN","Tennessee"),
         array("TX","Texas"),
         array("UT","Utah"),
         array("VT","Vermont"),
         array("VA","Virginia"),
         array("WA","Washington"),
         array("WV","West Virginia"),
         array("WI","Wisconsin"),
         array("WY","Wyoming"),
         array("DC","Washington DC")
         );
         
        return $states;
	}

	/********************************************************
	*************** End Region Methods **********************
	*********************************************************/
	
}
?>