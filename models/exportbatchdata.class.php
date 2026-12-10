<?php

class ExportBatchData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a Export batch */
	public function getInfo($fieldName,$rowID) {
		$row = TblexportbatchQuery::create()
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
	
	/* Get a piece of data from a Export batch */
	public function getInfoAll($rowID) {
		$row = TblexportbatchQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a Export batch */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblexportbatchQuery::create()
		  ->filterByExportBatchID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a Export batch */
	public function setInfoArray($data,$rowID) {
		TblexportbatchQuery::create()
		  ->filterByExportBatchID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Export Batch Methods********************
	**********************************************************/
	
	/* Get Export Batch List */
	public function getExportBatchList($productID) {
		$ExportBatchList = TblexportbatchQuery::create()
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $ExportBatchList;
	}
	
	/* add Export batch */
	public function addExportBatch($createdBy,$sentTo,$ExportCount,$productID,$isPartial) {
		// get current date
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
	
		// create Export batch record
		$Tblexportbatch = new Tblexportbatch();
			$Tblexportbatch->setCreatedDT($mysqlNow);
			$Tblexportbatch->setCreatedBy($createdBy);
			$Tblexportbatch->setSentTo(map_entities($sentTo));
			$Tblexportbatch->setExportCount($ExportCount);
			$Tblexportbatch->setProductID($productID);
			$Tblexportbatch->setIsPartial($isPartial);
			$Tblexportbatch->save();
		
		// fetch and return new Export batch id
		return $Tblexportbatch->getExportBatchID();
	}

	/********************************************************
	*************** End Export Batch Methods ******************
	*********************************************************/
	
}
?>