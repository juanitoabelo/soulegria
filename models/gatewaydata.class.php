<?php

class GatewayData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a gateway */
	public function getInfo($fieldName,$rowID) {
		$row = TblgatewaysQuery::create()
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
	
	/* Get a piece of data from a gateway */
	public function getInfoAll($rowID) {
		$row = TblgatewaysQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a gateway */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblgatewaysQuery::create()
		  ->filterByGatewayID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a gateway */
	public function setInfoArray($data,$rowID) {
		TblgatewaysQuery::create()
		  ->filterByGatewayID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Gateway Methods***********************
	**********************************************************/
	
	/* Get Gateway List */
	public function getGatewayList() {
		$gatewayList = TblgatewaysQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $gatewayList;
	}
	
	/* add gateway */
	public function addGateway($gatewayName,$pluginName) {
		// create gateway record
		$TblGateway = new Tblgateways();
			$Tblgateways->setGatewayName(map_entities($gatewayName));
			$Tblgateways->setPluginName(map_entities($pluginName));
			$Tblgateways->save();
		
		// fetch and return new gatewayid
		return $Tblgateways->getGatewayID();
	}

	/********************************************************
	*************** End Gateway Methods *********************
	*********************************************************/
	
}
?>