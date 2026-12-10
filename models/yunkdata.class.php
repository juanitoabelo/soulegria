<?php

// yunkdata is the parent class to all of our *Data classes

abstract class YunkData
{
	protected $myDate; //date object
	
	protected $myCache; //memcache object
	
	protected $myMail; //mailer object
	
	protected $myLogin; //login object
	
	public $errorMessage; //error message
	
	/********************************************************
	*************** Start YunkData Methods ******************
	*********************************************************/
	
	/* Constructer. Initialize all objects */
	public function __construct() {
		if (!isset($_SESSION)) {
		    session_start();
		}
		$this->createDate(); 
		$this->createCache();
	}
	
	/* Create Date Object */
	public function createDate($ts = "") {
		$this->myDate = new Date($ts); 
	}
	
	/* Create memcache object */
	public function createCache() {
		//$this->myCache = new Memcache;
		//$this->myCache->connect(CACHE_HOST, CACHE_PORT);
	}
	
	/* Create Login Object */
	public function createLogin() {
		try {
		    $this->myLogin = new Login;
		}
		catch(Exception $error) {
			$this->errorMessage = $error->getMessage();
		}
	}
	
	/* Create Mail Object */
	public function createMail() {
		$this->myMail = new PHPMailer(); 
	}
	
	public function filterForURL($string) {
		$safeForURL = $string;
		
		$safeForURL = str_ireplace('&', '', $safeForURL);
		$safeForURL = str_ireplace('/', '', $safeForURL);
		$safeForURL = str_ireplace('\\', '', $safeForURL);
		$safeForURL = str_ireplace('|', '', $safeForURL);
		$safeForURL = str_ireplace('.', '', $safeForURL);
		$safeForURL = str_ireplace(',', '', $safeForURL);
		$safeForURL = str_ireplace(' ', '-', $safeForURL);
		$safeForURL = str_ireplace('--', '-', $safeForURL);
		$safeForURL = str_ireplace('?', '', $safeForURL);
		$safeForURL = str_ireplace(':', '', $safeForURL);
		$safeForURL = str_ireplace("'", '', $safeForURL);
		$safeForURL = str_ireplace('"', '', $safeForURL);
		$safeForURL = str_ireplace('(', '', $safeForURL);
		$safeForURL = str_ireplace(')', '', $safeForURL);
		$safeForURL = str_ireplace(';', '', $safeForURL);
		$safeForURL = str_ireplace('`', '', $safeForURL);
		$safeForURL = str_ireplace('*', '', $safeForURL);
		$safeForURL = str_ireplace('â', '', $safeForURL);
		
		$safeForURL = trim($safeForURL);
		
		return $safeForURL;
	}
	
	/* abstract methods to be implemented by all child classes */
	abstract public function getInfo($fieldName,$rowID);
	abstract public function getInfoAll($rowID);
	abstract public function setInfo($fieldName,$fieldValue,$rowID);
	abstract public function setInfoArray($data,$rowID);
	
	/********************************************************
	************** End YunkData Methods *********************
	*********************************************************/
}
?>