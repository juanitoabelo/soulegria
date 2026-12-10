<?php

class PageData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblpagesQuery::create()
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
		$row = TblpagesQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		
		TblpagesQuery::create()
		  ->filterByPageID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;
			
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		$data['ModifiedDate'] = $mysqlNow;
		
		TblpagesQuery::create()
		  ->filterByPageID($rowID)
		  ->update($data);
		  
		return 1;
		
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	******************Start page Methods**********************
	**********************************************************/
	
	/* Add  */
	public function add($title, $userID, $meta, $other, $pageHTML, $status) {
	
		$title = trim($title);
	
		$safeForURL = $this->filterForURL($title);
		
		$baseSafeForURL = $safeForURL;
			
		// check to make sure domain key doesnt exist
		$x = 1;
		while ($this->checkPageByDomainKey($safeForURL)) {
			$x++;
			$safeForURL = $baseSafeForURL.'-'.$x;
		}
	
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		
		$Tblpages = new Tblpages();
			$Tblpages->setPageTitle(map_entities($title));
			$Tblpages->setPageHTML($pageHTML);
			$Tblpages->setMetaDesc(map_entities($meta));
			$Tblpages->setOtherTags($other);
			$Tblpages->setCreatedBy($userID);
			$Tblpages->setDomainKey($safeForURL);
			$Tblpages->setCreatedDate($mysqlNow);
			$Tblpages->setModifiedDate($mysqlNow);
			$Tblpages->setPageStatus($status);
			$Tblpages->save();
			
		$pageID = $Tblpages->getPageID();
		
		return $pageID;
		
	}
	
	public function redoDomainKey($pageID,$dkey) {
	
		$title = trim($dkey);
		
		$safeForURL = $this->filterForURL($title);
		
		$dkey = $safeForURL;	

		$x = 0;
		$baseSafeForURL = $dkey;
		
		$x = 1;
		while ($this->checkPageByDomainKeyNotPage($dkey, $pageID)) {
			$x++;
			$dkey = $baseSafeForURL.'-'.$x;
		}
		
		return $dkey;
		
	}
	
	public function getPageByDomainKey($dkey) {
		
		$row = TblpagesQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->findOne();
			
		return $row;
		
	}
	
	public function checkPageByDomainKey($dkey) {
		
		$row = TblpagesQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($row as $item) {
			return true;
		}
		
		return false;
		
	}
	
	public function checkPageByDomainKeyNotPage($dkey,$pageID) {
		
		$row = TblpagesQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($row as $item) {
			if ($item['PageID'] != $pageID) {
				return true;
			}
		}
		
		return false;
		
	}
	
	public function getPagesByUser($userID) {
		
		$row = TblpagesQuery::create()
			->filterByCreatedBy($userID)
			->orderByPageID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getPagesByStatus($status) {
		
		$row = TblpagesQuery::create()
			->filterByPageStatus($status)
			->orderByPageID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}

	public function deletePage($pageID) {
		
		TblpagesQuery::create()
			->filterByPageID($pageID)
			->delete();
			
		return true;
	}
	
	
	/********************************************************
	*************** End page Methods ********************
	*********************************************************/
	
}
?>