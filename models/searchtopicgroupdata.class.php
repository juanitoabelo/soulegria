<?php

class SearchTopicGroupData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchtopicgroupsQuery::create()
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
	
	/* Get a piece of data from a record */
	public function getInfoAll($rowID) {
		$row = TblsearchtopicgroupsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		
		TblsearchtopicgroupsQuery::create()
		  ->filterByTopicGroupID($rowID)
		  ->update(array($fieldName => $fieldValue,'ModDate' => $mysqlNow));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		$data['ModDate'] = $mysqlNow;
		
		TblsearchtopicgroupsQuery::create()
		  ->filterByTopicGroupID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	*****************Start Topic Methods**********************
	**********************************************************/
	
	/* Add  */
	public function add($topicName,$topicDesc) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
	
		$topicName = trim($topicName);
	
		$safeForURL = $topicName;
		
		$safeForURL = str_ireplace('&', '', $safeForURL);
		$safeForURL = str_ireplace('/', '', $safeForURL);
		$safeForURL = str_ireplace('\\', '', $safeForURL);
		$safeForURL = str_ireplace('|', '', $safeForURL);
		$safeForURL = str_ireplace('.', '', $safeForURL);
		$safeForURL = str_ireplace(',', '', $safeForURL);
		$safeForURL = str_ireplace(' ', '-', $safeForURL);
		$safeForURL = str_ireplace('--', '-', $safeForURL);
		$safeForURL = str_ireplace('?', '', $safeForURL);
		$safeForURL = str_ireplace(':', '', $safeForURL);
		$safeForURL = str_ireplace("'", '', $safeForURL);
		$safeForURL = str_ireplace('"', '', $safeForURL);
		$safeForURL = str_ireplace('(', '', $safeForURL);
		$safeForURL = str_ireplace(')', '', $safeForURL);
		$safeForURL = str_ireplace(';', '', $safeForURL);
		$safeForURL = str_ireplace('`', '', $safeForURL);
		$safeForURL = str_ireplace('*', '', $safeForURL);
		$safeForURL = str_ireplace('â', '', $safeForURL);
		
		$safeForURL = trim($safeForURL);
			
		// check to make sure domain key doesnt exist
		$x = 1;
		while ($this->checkByDomainKey($safeForURL)) {
			$x++;
			$safeForURL = $baseSafeForURL.'-'.$x;
		}
	
		$Tblsearchtopics = new Tblsearchtopicgroups();
			$Tblsearchtopics->setGroupName(map_entities($topicName));
			$Tblsearchtopics->setGroupDesc($topicDesc);
			$Tblsearchtopics->setDomainKey($safeForURL);
			$Tblsearchtopics->setPostDate($mysqlNow);
			$Tblsearchtopics->setModDate($mysqlNow);
			$Tblsearchtopics->save();
			
		$topicID = $Tblsearchtopics->getTopicGroupID();
		
		return $topicID;
	}
	
	public function checkByDomainKey($dkey) {
		$row = TblsearchtopicgroupsQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->find();
		foreach ($row as $item) {
			return true;
		}
		return false;
	}
	
	public function getByDomainKey($dkey) {
		$row = TblsearchtopicgroupsQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		return $row;
	}
	
	public function getGroupByName($name) {
		$row = TblsearchtopicgroupsQuery::create()
			->filterByGroupName($name)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		return $row;
	}
	
	public function searchGroup($name) {
		$result = TblsearchtopicgroupsQuery::create()
			->filterByGroupName($name.'%')
			->setFormatter('PropelArrayFormatter')
			->find();
		return $result;
	}
	
	public function searchGroupByCat($catID) {
		$result = TblsearchtopicgroupsQuery::create()
			->filterBySearchCategoryID($catID)
			->setFormatter('PropelArrayFormatter')
			->find();
		return $result;
	}
	
	/********************************************************
	****************** End Topic Methods ********************
	*********************************************************/
	
}
?>