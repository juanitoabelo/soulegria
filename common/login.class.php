<?php
  
class Login {
	/* Custom Error Message for a field left blank */
	const ERROR_EMPTY_LOGIN = "Fill in all fields!";
	
	/* Custom Error Message for an invalid login */
	const ERROR_VALIDATE_LOGIN = "Incorrect login or password!";
	
	/* Custom Error Message when a user has 5 or more invalid logins */
	const ERROR_BANNED_LOGIN = "Too many failed attempts.";
	
	/* The username of a member */
	private $username;
	
	/* The ID of a member */
	private $userID;
	
	/* Is this a user */
	private $isUser;
	
	/* The password of a member */
	private $password; 
	
	/* Constructer. It automatically connects to the DB and checks if the IP is banned before contining */
	public function __construct() {
		if (!isset($_SESSION)) {
		    session_start();
		}
		$this->checkUserIP();  
		if(!isset($_SESSION['auth'])){
			$_SESSION['auth'] = 0;
		}  
	}
	
	/* Return the username*/
	public function getUsername() {
		return $this->username;
	}
	
	/* Return the plain text password */
	public function getPassword() {
		return $this->password;
	}
	
	/* Return the encrypted password */
	public function getEncryptedPassword() {
		return sha1($this->password);
	}
	
	/* Get a member's IP Address */
	public function getUserIP() {
		return getenv("REMOTE_ADDR");
	}
	
	/* get full name */
	public function getFullName() {
		$tempName = $_SESSION['User']['FirstName'];
		$tempName .= ($_SESSION['User']['MiddleName'] == "") ? "" : " " . $_SESSION['User']['MiddleName'];
		$tempName .= $_SESSION['User']['LastName'];
		return $tempName;
	}
	
	/* Validate an email is in the correct format e.g. someone@somewhere.com */
	public function validateEmail($email) {
		if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			return false;
		} else {
			return true;
		}
	}
	
	/* Validate login from MySQL Database. */
	public function verifyLogin($username, $password) {
		$password = trim($password);
		$this->username = $username;
		$this->password = $password;
		if(empty($username) || empty($password)) {
			 //need to delete cookie?
		    if(isset($_COOKIE['cookieusername']) && isset($_COOKIE['cookieuserpass'])){
		    	setcookie('cookieusername','',1);
		    	setcookie('cookieuserpass','',1);
		    }
			$tempLog = "failed login - user: $username";
			
			$myDate = new Date();
			$mysqlNow = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
			
		/*	$TblWebLog = new TblWebLog();
			$TblWebLog->setWebLogDate($mysqlNow);
			$TblWebLog->setWebLogText($tempLog);
			$TblWebLog->save();
			*/
		    //clear session
			session_destroy();
			throw new Exception(Login::ERROR_EMPTY_LOGIN);
		} else {       
			$tempPass = $this->getEncryptedPassword();
			
			$row = TblusersQuery::create()
  				->filterByEmailAddress($username)
				->filterByMyPassword($tempPass)
				->filterByUserStatus('Active')
				->setFormatter('PropelArrayFormatter')
  				->findOne();
			
			if ($row) { // customer
			
				$_SESSION['User']['UserID'] = $row['UserID'];
		        $_SESSION['User']['FirstName'] = $row['FirstName'];
		        $_SESSION['User']['LastName'] = $row['LastName'];
		        $_SESSION['User']['EmailAddress'] = $row['EmailAddress'];
				$_SESSION['User']['DepartmentID'] = $row['Department'];
				$_SESSION['User']['CompanyID'] = $row['CompanyID'];
				//$_SESSION['User']['PublisherID'] = $row['PublisherID'];
				$_SESSION['YunkToken'] = md5(uniqid(rand(), true));
				
				/* Get User Permissions */
				$permission = new UserPermissionData();
				$permissionList = $permission->getUserPermissions($_SESSION['User']['UserID']);
				foreach ($permissionList as $myPermission) {
					$_SESSION['User']['Permissions'][$myPermission['PermissionName']] = '1';	
				}
				
				$searchListing = new SearchListingData();
				$_SESSION['User']['SearchListingID'] = $searchListing->getListingIDForUserID($row['UserID']);
				if ($_SESSION['User']['SearchListingID']) {
					$_SESSION['User']['SearchListingImage'] = $searchListing->getInfo('CompanyImage',$_SESSION['User']['SearchListingID']);
				} else {
					$_SESSION['User']['SearchListingImage'] = $row['ImageURL'];
				}
				
		        
		     	$this->sessionVerify();

			} else {
		     	
				$_SESSION['auth'] = 0;
				//need to delete cookie?
				if(isset($_COOKIE['cookieusername']) && isset($_COOKIE['cookieuserpass'])){
					setcookie('cookieusername','',1);
					setcookie('cookieuserpass','',1);
				}
				$tempLog = "user: $username";
				
				$myDate = new Date();
				$mysqlNow = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
				
				/*$TblWebLog = new Tblweblog();
				$TblWebLog->setWebLogDate($mysqlNow);
				$TblWebLog->setWebLogText($tempLog);
				$TblWebLog->save();*/
				
				//clear session
				session_destroy();
				throw new Exception(Login::ERROR_VALIDATE_LOGIN);
				
			} 
		             
		}   
	}
	
	/* This is the function that our pages will call to see if a user has access
	        to the calling page ... it will send the name of the access level  */
	public function getHasAccess($accessName) {
        if (!$_SESSION['auth']) { return FALSE; }
        if (isset($_SESSION['User']['Permissions'][$accessName])) {
            return TRUE;
        } else {
            return FALSE;
        }
	}
	
	/* Get the current url */
	public function curPageURL() {
        $pageURL = 'http';
        if ($_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
        $pageURL .= "://";
        if ($_SERVER["SERVER_PORT"] != "80") {
            $pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
        } else {
            $pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
        }
        return $pageURL;
	}
	
	/* Compare the IP with the IPs recorded in the database.
	If the IP appears more than 5 times in the last day, display the ban message */
	public function checkUserIP() {
		$ip = $this->getUserIP();
		$myMonth = date("n");
		$myDay = date("j");
		$myDay--;
		$myYear = date("Y");
		$myTime = mktime(0,0,0,$myMonth,$myDay,$myYear);
		$myDate = date("Y-m-d H:i:s",$myTime);
		//$query = ("SELECT * FROM TblWebLog WHERE WebAction='Failed Login' AND IPAddress = '$ip' AND WebLogDT > '$myDate' LIMIT 0,5");
		//$result = $this->db->query($query);
		
		//if (mysql_num_rows($result) >= 5) {
		//	throw new Exception(Login::ERROR_BANNED_LOGIN);
		// 	exit;
		//}
	
	}
	
	/* Verify the session login. */
	public function sessionVerify() { 
		session_regenerate_id(true);
		$_SESSION['auth'] = 1;
		$_SESSION['name'] = $this->username;
	}
	
	public function setUserForOutside($user) {
		$this->username = $user;
	}
	
	/* Checks if the Session data is correct before continuing the script */
	public function verifyAccess() {
		if(isset($_SESSION['name']) && $_SESSION['auth'] == 1) {
			return true;
		}
		//need to delete cookie?
	    if(isset($_COOKIE['cookieusername']) && isset($_COOKIE['cookieuserpass'])){
	    	setcookie('cookieusername','',1);
	    	setcookie('cookieuserpass','',1);
	    }
	    //clear session
		session_destroy();
		header("Location: ".THEFULLURL."login/ErrorMessage=VerifyAccess");
		exit;
	}
	
	/* Log out and kill cookie */
	function logout(){
		$this->sessionVerify();
		//print_r($_SESSION);
		
	    //need to delete cookie?
	    
		setcookie('cookieusername','',time()-42000);
		setcookie('cookieuserpass','',time()-42000);
	    
	    //clear session
		session_unset();
		
		if (ini_get("session.use_cookies")) {
			$params = session_get_cookie_params();
			setcookie(session_name(), '', time() - 42000,
				$params["path"], $params["domain"],
				$params["secure"], $params["httponly"]
			);
		}
		
		session_destroy();
		
	}
 
}
?>