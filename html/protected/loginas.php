<?php
	
// get core include files, this includes all classes and configuration needed to run
require_once("../../controllers/core/core.class.php");

Yunk::setRoot();
            
// auth here
Yunk::auth();

// do I have the correct permissions?
if (isset($_SESSION['User']['Permissions']['searchadminpage']) && $_SESSION['User']['Permissions']['searchadminpage'] == 1) {
	
} else {
	die('forbidden1');
}

$row = TblusersQuery::create()
	->filterByUserID($_POST['UserID'])
	->filterByUserStatus('Active')
	->setFormatter('PropelArrayFormatter')
	->findOne();
			
if ($row) { // customer
	
	session_destroy();
	session_start();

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
		die('forbidden2');
	}
	
    $login = new Login;
    $login->setUserForOutside($row['EmailAddress']);
 	$login->sessionVerify();
 	
 	if (Yunk::$login->getHasAccess('clientpage')) {
		header("Location: ".CLIENTPAGE);
	} elseif (Yunk::$login->getHasAccess('reportpage')) {
		header("Location: ".REPORTPAGE);
	} elseif (Yunk::$login->getHasAccess('productpage')) {
		header("Location: ".PRODUCTPAGE);
	} elseif (Yunk::$login->getHasAccess('merchantpage')) {
		header("Location: ".MERCHANTPAGE);
	} elseif (Yunk::$login->getHasAccess('userpage')) {
		header("Location: ".USERPAGE);
	} elseif (Yunk::$login->getHasAccess('publisherpage')) {
		header("Location: ".PUBLISHERPAGE);
	} elseif (Yunk::$login->getHasAccess('telesalepage')) {
		header("Location: ".TELESALEPAGE);
	} elseif (Yunk::$login->getHasAccess('searchadminpage')) {
		header("Location: ".SEARCHADMINPAGE);
	} elseif (Yunk::$login->getHasAccess('dashboardpage')) {
		header("Location: ".DASHPAGE);
	} elseif (Yunk::$login->getHasAccess('leadpage')) {
		header("Location: ".LEADPAGE);
	} elseif (Yunk::$login->getHasAccess('contentpage')) {
		header("Location: ".CONTENTPAGE);
	} elseif (Yunk::$login->getHasAccess('searchprofilepage')) {
		header("Location: ".SEARCHPROFILEPAGE);
	} else {
		//var_dump($_SESSION);
		die('Forbidden3');
	}
	die();

} else {
 	
	die('forbidden4');
	
} 
	
?>