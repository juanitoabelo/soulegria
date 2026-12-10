<?php

class ExportBatchItemData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a Export batch Item */
	public function getInfo($fieldName,$rowID) {
		$row = TblexportbatchitemsQuery::create()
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
	
	/* Get a piece of data from a Export batch Item */
	public function getInfoAll($rowID) {
		$row = TblexportbatchitemsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a Export batch Item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblexportbatchitemsQuery::create()
		  ->filterByExportBatchItemID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a Export batch Item */
	public function setInfoArray($data,$rowID) {
		TblexportbatchitemsQuery::create()
		  ->filterByExportBatchItemID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Export Batch Item Methods*************
	**********************************************************/
	
	/* Get Export Batch Item List */
	public function getExportBatchItemList($batchID) {
		$ExportBatchList = TblexportbatchitemsQuery::create()
			->filterByExportBatchID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$Item = new ItemData();
		$ItemList = array();
		foreach ($ExportBatchList as $myExport) {
			$ItemList[] = $Item->getInfoAll($myExport['ItemID']);
		}
		
		return $ItemList;
	}
	
	/* add Export batch Item */
	public function addExportBatchItem($batchID,$ItemID) {	
		// create Export batch Item record
		$Tblexportbatchitems = new Tblexportbatchitems();
			$Tblexportbatchitems->setExportBatchID($batchID);
			$Tblexportbatchitems->setItemID($ItemID);
			$Tblexportbatchitems->save();
		
		// fetch and return new Export batch Item id
		return $Tblexportbatchitems->getExportBatchItemID();
	}

	/********************************************************
	*************** End Export Batch Item Methods ***********
	*********************************************************/
	
}
?>