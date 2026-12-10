<?php

class UserData extends YunkData
{	
	/* Override Constructer. Initialize all objects */
	public function __construct() {
		if (!isset($_SESSION)) {
		    session_start();
		}
		$this->createLogin();
		$this->createDate();
		$this->createMail();  
		$this->createCache();
	}
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a user */
	public function getInfo($fieldName,$rowID) {
		$row = TblusersQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		
		if ($row) {
			switch ($fieldName) {
			case "fullname":
				$tempData = $row['FirstName'] . " " . $row['LastName'];
			break;
			default:
				if (array_key_exists($fieldName,$row)) {
					$tempData = $row[$fieldName];
				} else {
					$tempData = "";
				}
			break;
			}
		} else {
			$tempData = "";
		}
		return $tempData;
	}
	
	/* Get a piece of data from a user */
	public function getInfoAll($rowID) {
		$row = TblusersQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a user */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblusersQuery::create()
		  ->filterByUserID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a user */
	public function setInfoArray($data,$rowID) {
		TblusersQuery::create()
		  ->filterByUserID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start User Methods**************************
	**********************************************************/

	/* update user password */
	function doChangePassword($userID,$myPassword) {
		$dbPassword = sha1($myPassword);
		TblusersQuery::create()
		  ->filterByUserID($userID)
		  ->update(array('MyPassword' => $dbPassword));
    	return 1;
	}
	
	/* send the user a reset password e-mail */
	function sendChangePasswordLink($userEmail) {
		$userID = $this->getUserIDFromEmail($userEmail);
	
		$securePass = $this->getInfo('MyPassword',$userID);
		
		
		// send e-mail for new lead
		$myMail = Yunk::getObject('PHPMailer');
	
		$emailSubject = RFC_CO_NAME." Password Recovery";
		
		$emailText = '
		Please click on or paste the following link into your browser to update your password:
		
		'.THEFULLURL.'changepass/&ui='.$userID.'&sp='.$securePass.'

		Thanks,
		The '.RFC_CO_NAME.' Team		
		';
		
		$myMail->AddReplyTo(DefaultEmailFromEmail,DefaultEmailFromName);
		$myMail->SetFrom(DefaultEmailFromEmail, DefaultEmailFromName);

		$myMail->AddAddress($userEmail, "");
	
		$myMail->Subject = $emailSubject;
		$myMail->IsHTML(false);
		$myMail->Body = $emailText;
		$myMail->Send();
		$myMail = NULL;
		
	}
	
	/* get a userid from a provided email address */
	public function getUserIDFromEmail($email) {
		$row = TblusersQuery::create()
			->filterByEmailAddress($email)
			->setFormatter('PropelArrayFormatter')
			->findOne();
			
		if ($row) {
			return $row['UserID'];
		} 
		
		return 0;
	}
	
	/* Search User List */
	public function searchUserList($searchVal,$departmentID) {
	 	if ($departmentID == 0) {
			$tempList = TblusersQuery::create()
				->filterByEmailAddress($searchVal.'%')
				->filterByDepartment(1)
				->orderByFirstName()
				->setFormatter('PropelArrayFormatter')
  				->find();
		} else {
			$tempList = TblusersQuery::create()
  				->filterByDepartment($departmentID)
				->filterByEmailAddress($searchVal.'%')
				->orderByFirstName()
				->setFormatter('PropelArrayFormatter')
  				->find();
		}
		
		// do i have access to view all companies
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			return $tempList;
		}
		
		$userList = array();
		foreach ($tempList as $myKey => $myVal) {
			if ($myVal['CompanyID'] == $_SESSION['User']['CompanyID']) {
				$userList[$myKey] = $myVal;
			}
		}
		
		return $userList;
	}
	
	public function searchUserByCompany($companyID) {
	 	
		$tempList = TblusersQuery::create()
			->filterByDepartment(1)
			->filterByCompanyID($companyID)
			->filterByUserStatus('Active')
			->orderByFirstName()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $tempList;
		
	}
	
	public function searchAllActive() {
	 	
		$tempList = TblusersQuery::create()
			->filterByUserStatus('Active')
			->orderByFirstName()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $tempList;
		
	}
	
	public function searchAllActiveStaff() {
	 	
		$tempList = TblusersQuery::create()
			->filterByUserStatus('Active')
			->filterByStaffPage(1)
			->orderByFirstName()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $tempList;
		
	}
	
	public function searchUserReport() {
	 	
		$tempList = TblusersQuery::create()
			->filterByDepartment(1)
			->filterByUserStatus('Active')
			->condition('cond0', 'Tblusers.IsCloser = ?', 1)
			->condition('cond1', 'Tblusers.IsRep = ?', 1)
			->where(array('cond0', 'cond1'), 'or')
			->orderByFirstName()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $tempList;
		
	}
	
	public function getAuthorFeed() {
		$tempList = TblusersQuery::create()
			->filterByAuthorURL(null, Criteria::NOT_EQUAL)
			->filterByImageURL(null, Criteria::NOT_EQUAL)
			->filterByGPlusURL(null, Criteria::NOT_EQUAL)
			->filterByFacebookURL(null, Criteria::NOT_EQUAL)
			->filterByAuthorURL('', Criteria::NOT_EQUAL)
			->filterByImageURL('', Criteria::NOT_EQUAL)
			->filterByGPlusURL('', Criteria::NOT_EQUAL)
			->filterByFacebookURL('', Criteria::NOT_EQUAL)
			->filterByUserStatus('Active')
			->addAscendingOrderByColumn("rand()")
			->limit(8)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $tempList;
	}
	
	/* add user */
	public function addUser($firstName,$lastName,$emailAddress,$password,$departmentID,$companyID) {
		
		// does this user already exist?
		$row = TblusersQuery::create()
			->filterByEmailAddress($emailAddress)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		if ($row) {
			return "Error: User already exists for this email address.";
		}
			
		// encrypt password for storage
		$dbPassword = sha1($password);
		
		// create user record
		$Tblusers = new Tblusers();
			$Tblusers->setFirstName(map_entities($firstName));
			$Tblusers->setLastName(map_entities($lastName));
			$Tblusers->setEmailAddress(map_entities($emailAddress));
			$Tblusers->setMyPassword($dbPassword);
			$Tblusers->setUserStatus('Active');
			$Tblusers->setDepartment($departmentID);
			$Tblusers->setCompanyID($companyID);
			$Tblusers->save();
			
		$authorURL = THEFULLURL.'Author/'.$firstName.'-'.$lastName.'-'.$Tblusers->getUserID().'/';
		$this->setInfo('AuthorURL',$authorURL,$Tblusers->getUserID());
		
		// fetch and return new userid
		return $Tblusers->getUserID();
	}
	
	/********************************************************
	*************** End User Methods ************************
	*********************************************************/
	
}
?>