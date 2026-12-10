<?php

class WebHookData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a web hook item */
	public function getInfo($fieldName,$rowID) {
		$row = TblwebhooksQuery::create()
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
	
	/* Get a piece of data from a web hook item */
	public function getInfoAll($rowID) {
		$row = TblwebhooksQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a web hook item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblwebhooksQuery::create()
		  ->filterByWebhookID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a web log item */
	public function setInfoArray($data,$rowID) {
		TblwebhooksQuery::create()
		  ->filterByWebhookID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Web Hook Methods**********************
	**********************************************************/
	
	/* Get Web Hook List */
	public function getWebHookList() {
		// run the query
		$webHookList = TblwebhooksQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $webHookList;
	}
	
	/* Get Web hook List for a User */
	public function getByData1AndData2($data1ID,$data2ID) {
		// run the query
		$webLogList = TblwebhooksQuery::create()
			->filterByHookData1($data1ID)
			->filterByHookData2($data2ID)
			->filterByIsFulfilled(0)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $webLogList;
	}
	
	/* add web hook entry */
	public function add($dump,$type,$data1,$data2,$data3,$data4,$data5) {
		// get current date for database entry
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		// create web log record
		$Tblwebhook = new Tblwebhooks();
			$Tblwebhook->setWebhookDump($dump);
			$Tblwebhook->setWebhookType($type);
			$Tblwebhook->setCreatedDate($mysqlNow);
			$Tblwebhook->setHookData1($data1);
			$Tblwebhook->setHookData2($data2);
			$Tblwebhook->setHookData3($data3);
			$Tblwebhook->setHookData4($data4);
			$Tblwebhook->setHookData5($data5);
			$Tblwebhook->save();
			
		// fetch and return new id
		return $Tblwebhook->getWebhookID();

	}

	/********************************************************
	*************** End Web Hook Methods ********************
	*********************************************************/
	
}
?>