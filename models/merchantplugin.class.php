<?php

// merchantdata is the parent class to all of our Merchant Plugins

abstract class MerchantPlugin
{
	protected $myDate; //date object
	
	protected $myCache; //memcache object
	
	protected $myMail; //mailer object
	
	public $errorMessage; //error message
	
	/********************************************************
	*************** Start MerchantPlugin Methods ************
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
	
	/* Create Mail Object */
	public function createMail() {
		$this->myMail = new PHPMailer(); 
	}
	
	/* abstract methods to be implemented by all child classes */
	abstract public function doCharge($paymentInfo,$merchantInfo);
	abstract public function doVoid($paymentInfo,$merchantInfo);
	abstract public function doRefund($paymentInfo,$merchantInfo);
	
	/********************************************************
	************** End MerchantPlugin Methods ***************
	*********************************************************/
}
?>