<?php

class SearchTopicData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchtopicsQuery::create()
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
		$row = TblsearchtopicsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		
		TblsearchtopicsQuery::create()
		  ->filterBySearchTopicID($rowID)
		  ->update(array($fieldName => $fieldValue,'ModDate' => $mysqlNow));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		$data['ModDate'] = $mysqlNow;
		
		TblsearchtopicsQuery::create()
		  ->filterBySearchTopicID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	*****************Start Topic Methods**********************
	**********************************************************/
	
	/* Add Topic */
	public function addTopic($topicName,$topicDesc) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
	
		$Tblsearchtopics = new Tblsearchtopics();
			$Tblsearchtopics->setTopicName(map_entities($topicName));
			$Tblsearchtopics->setTopicDesc($topicDesc);
			$Tblsearchtopics->setPostDate($mysqlNow);
			$Tblsearchtopics->setModDate($mysqlNow);
			$Tblsearchtopics->save();
			
		$topicID = $Tblsearchtopics->getSearchTopicID();
		
		return $topicID;
	}
	
	public function getTopicByName($name) {
		$row = TblsearchtopicsQuery::create()
			->filterByTopicName($name)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		return $row;
	}
	
	public function searchTopic($name) {
		
		$user = Yunk::getModel('UserData');
		
		$result = TblsearchtopicsQuery::create()
			->filterByTopicName($name.'%')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$returnList = array();
		$x = 0;
			
		foreach ($result as $row) {
			
			$returnList[$x] = $row;
			
			$userDetails = $user->getInfoAll($returnList[$x]['UserID']);
					
			$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
			$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
			$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
			
			$x++;
			
		}
			
		return $returnList;
		
	}
	
	public function searchTopicByGroup($groupID) {
		
		$user = Yunk::getModel('UserData');
		
		$result = TblsearchtopicsQuery::create()
			->filterByTopicGroup($groupID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$returnList = array();
		$x = 0;
			
		foreach ($result as $row) {
			
			$returnList[$x] = $row;
			
			$userDetails = $user->getInfoAll($returnList[$x]['UserID']);
					
			$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
			$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
			$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
			
			$x++;
			
		}
			
		return $returnList;
		
	}
	
	public function searchTopicByGroupLatest($groupID) {
		
		$user = Yunk::getModel('UserData');
		
		$result = TblsearchtopicsQuery::create()
			->filterByTopicGroup($groupID)
			->orderBySearchTopicID('desc')
			->setFormatter('PropelArrayFormatter')
			->limit(3)
			->find();
			
			
		$returnList = array();
		$x = 0;
			
		foreach ($result as $row) {
			
			$returnList[$x] = $row;
			
			$userDetails = $user->getInfoAll($returnList[$x]['UserID']);
					
			$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
			$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
			$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
			
			$x++;
			
		}
			
		return $returnList;
		
	}
	
	public function searchTopicByGroupRandom3($groupID) {
		
		$user = Yunk::getModel('UserData');
		
		$result = TblsearchtopicsQuery::create()
			->filterByTopicGroup($groupID)
			->addAscendingOrderByColumn("rand()")
			->setFormatter('PropelArrayFormatter')
			->limit(3)
			->find();
			
		$returnList = array();
		$x = 0;
			
		foreach ($result as $row) {
			
			$returnList[$x] = $row;
			
			$userDetails = $user->getInfoAll($returnList[$x]['UserID']);
					
			$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
			$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
			$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
			
			$x++;
			
		}
			
		return $returnList;
	}
	
	public function searchTopicByGroupAndSection($groupID,$sectionNum) {
		
		$user = Yunk::getModel('UserData');
		
		$result = TblsearchtopicsQuery::create()
			->filterByTopicGroup($groupID)
			->_if($sectionNum == 1)
				->filterByIsSection1(1)
			->_endif()
			->_if($sectionNum == 2)
				->filterByIsSection2(1)
			->_endif()
			->_if($sectionNum == 3)
				->filterByIsSection3(1)
			->_endif()
			->_if($sectionNum == 4)
				->filterByIsSection4(1)
			->_endif()
			->_if($sectionNum == 5)
				->filterByIsSection5(1)
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$returnList = array();
		$x = 0;
			
		foreach ($result as $row) {
			
			$returnList[$x] = $row;
			
			$userDetails = $user->getInfoAll($returnList[$x]['UserID']);
					
			$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
			$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
			$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
			
			$x++;
			
		}
			
		return $returnList;
		
	}
	
	/********************************************************
	****************** End Topic Methods ********************
	*********************************************************/
	
}
?>