<?php

class MenuBuilderData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblmenubuilderQuery::create()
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
		$row = TblmenubuilderQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		
		TblmenubuilderQuery::create()
		  ->filterByMenuBuilderID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;
			
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		
		TblmenubuilderQuery::create()
		  ->filterByMenuBuilderID($rowID)
		  ->update($data);
		  
		return 1;
		
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	******************Start menu Methods**********************
	**********************************************************/
	
	/* Add  */
	public function add($parentID, $displayText, $link) { // sorting v2
		
		$Tblmenubuilder = new Tblmenubuilder();
			$Tblmenubuilder->setDisplayText(map_entities($displayText));
			$Tblmenubuilder->setParentID($parentID);
			$Tblmenubuilder->setLink(map_entities($link));
			//$Tblmenubuilder->setSort($sort);
			$Tblmenubuilder->save();
			
		$mID = $Tblmenubuilder->getMenuBuilderID();
		
		return $mID;
		
	}
	
	public function getByParent($pID) {
		
		$row = TblmenubuilderQuery::create()
			->filterByParentID($pID)
			->orderBySort()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getAll() {
		
		$row = TblmenubuilderQuery::create()
			->orderBySort()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function buildMenuFeed($feedID,$feedCount,$parentID,$theMenu) {
		
		$feedListing = Yunk::getModel('FeedListingData');
		
		$theList = $feedListing->getListByFeed($feedID,$feedCount,0);
		
		foreach ($theList as $myItem) {
			
			if ($myItem['FeedItemTitle'] != '') {
				$theMenu[$parentID.'~F'.$feedID.'~'.$myItem['FeedListingID']]['Details'] = array(
					'MenuBuilderID' => 0,
					'ParentID' => $parentID,
					'DisplayText' => $myItem['FeedItemTitle'],
					'Link' => $myItem['FeedItemURL'],
					'Sort' => 0,
					'MenuType' => 'LINK',
					'FeedID' => 0,
					'FeedCount' => 0
				);
				
				$theMenu[$parentID.'~F'.$feedID.'~'.$myItem['FeedListingID']]['Children'] = false;
				$theMenu[$parentID.'~F'.$feedID.'~'.$myItem['FeedListingID']]['HasChildren'] = 0;
			}
			
			
			
		}
		//var_dump($theMenu);
		return $theMenu;
		
	}
	
	public function buildMenu($parentID, $theMenu) {
		
		$menuDetails = $this->getByParent($parentID);
		
		foreach ($menuDetails as $menuItem) {
			
			$theMenu[$menuItem['MenuBuilderID']]['Details'] = $menuItem;
			
			if ($menuItem['MenuType'] == 'FEED') {
				$theMenu[$menuItem['MenuBuilderID']]['Children'] = $this->buildMenuFeed($menuItem['FeedID'],$menuItem['FeedCount'],$menuItem['MenuBuilderID'], array());
			} else {
				$theMenu[$menuItem['MenuBuilderID']]['Children'] = $this->buildMenu($menuItem['MenuBuilderID'], array());
			}
			
			if (count($theMenu[$menuItem['MenuBuilderID']]['Children'])) {
				$theMenu[$menuItem['MenuBuilderID']]['HasChildren'] = 1;
			} else {
				$theMenu[$menuItem['MenuBuilderID']]['HasChildren'] = 0;
			}
			
		}
		
		return $theMenu;
		
	}

	public function deleteMenu($menuBuilderID) {
		
		TblmenubuilderQuery::create()
			->filterByMenuBuilderID($menuBuilderID)
			->delete();
			
		return true;
	}
	
	
	/********************************************************
	*************** End menu Methods ********************
	*********************************************************/
	
}
?>