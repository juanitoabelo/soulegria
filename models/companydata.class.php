<?php	 	

class CompanyData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a company */
	public function getInfo($fieldName,$rowID) {
		$row = TblcompanyQuery::create()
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
	
	/* Get a piece of data from a company */
	public function getInfoAll($rowID) {
		$row = TblcompanyQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a company */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblcompanyQuery::create()
		  ->filterByCompanyID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a company */
	public function setInfoArray($data,$rowID) {
		TblcompanyQuery::create()
		  ->filterByCompanyID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Company Methods***********************
	**********************************************************/
	
	/* Get Company List */
	public function getCompanyList() {
		// run the query
		$tempList = TblcompanyQuery::create()
			->filterByCompanyType(1)
			->orderByCompanyName()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		if (isset($_SESSION['User']['Permissions']['allcompanies']) && $_SESSION['User']['Permissions']['allcompanies'] == 1) {
			return $tempList;
		}
		
		$companyList = array();
		foreach ($tempList as $myKey => $myVal) {
			if ($myVal['CompanyID'] == $_SESSION['User']['CompanyID']) {
				$companyList[$myKey] = $myVal;
			}
		}
		
		return $companyList;
	}
	
	public function getCompanyListAll() {
		// run the query
		$tempList = TblcompanyQuery::create()
			->filterByCompanyType(1)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		
		return $tempList;
		
	}
	
	public function searchCompany($searchVal) {
		// run the query
		$tempList = TblcompanyQuery::create()
			->filterByCompanyName($searchVal.'%')
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $tempList;
	}
	
	/* add company */
	public function addCompany($companyName,$companyLogo) {
			
		// create company record
		$Tblcompany = new Tblcompany();
			$Tblcompany->setCompanyName(map_entities($companyName));
			$Tblcompany->setCompanyLogo(map_entities($companyLogo));
			$Tblcompany->setEnteredBy(Yunk::getSessionUserVar('UserID'));
			$Tblcompany->save();
			
		// fetch and return new companyid
		return $Tblcompany->getCompanyID();

	}
	
	public function getReferCompanyList($companyType,$companyID) {
	
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,'-1 month');
		
		// run the query
		$tempList = TblcompanyQuery::create()
			->filterByCompanyType($companyType)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$tempCoList = array();
			
		$x = 0;
			
		// now get the number of referals from each company
		foreach ($tempList as $refCo) {
			
			$result = TblleadsQuery::create()
	  			->where('Tblleads.CompanyID = ?', $companyID)
	  			->where('Tblleads.ReferCompanyID = ?', $refCo['CompanyID'])
	  			->where('Tblleads.CreatedDate > ?', $startDate)  
				->withColumn('count(Tblleads.LeadID)', 'CountLead')
				->select(array('CountLead'))
				->find();
				
			$tempCoList[$x]['CompanyID'] = $refCo['CompanyID'];
			$tempCoList[$x]['CompanyName'] = $refCo['CompanyName'];
			$tempCoList[$x]['LeadCount'] = 0;
			foreach ($result as $myResult) {
				$tempCoList[$x]['LeadCount'] = $myResult;
			}
			
			$x++;
		}
		
		$tmp = Array(); 
		
		foreach($tempCoList as $ma) {
			$tmp[] = $ma['LeadCount']; 
		} 
		    
		array_multisort($tmp, SORT_DESC, $tempCoList); 
		
		$coList = array();
		$y = 0;
		
		$product = new ProductData();
		
		// get top 5
		foreach ($tempCoList as $tmpCo) {
		
			//if ($y < 5) {
				
				$coList[$y] = $tmpCo;
				
				$coList[$y]['ProductList'] = $product->getProductListByCompany($tmpCo['CompanyID']);
				
			//} else {
			//	return $coList;
			//}
		
			$y++;
		}
		
		return $coList;
		
	}

	/********************************************************
	*************** End Company Methods *********************
	*********************************************************/
	
}
?>