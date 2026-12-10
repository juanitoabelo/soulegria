<?php


/**
 * Base class that represents a row from the 'tblLeads' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblleads extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblleadsPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblleadsPeer
	 */
	protected static $peer;

	/**
	 * The value for the leadid field.
	 * @var        int
	 */
	protected $leadid;

	/**
	 * The value for the firstname field.
	 * @var        string
	 */
	protected $firstname;

	/**
	 * The value for the lastname field.
	 * @var        string
	 */
	protected $lastname;

	/**
	 * The value for the emailaddress field.
	 * @var        string
	 */
	protected $emailaddress;

	/**
	 * The value for the homephone field.
	 * @var        string
	 */
	protected $homephone;

	/**
	 * The value for the workphone field.
	 * @var        string
	 */
	protected $workphone;

	/**
	 * The value for the cellphone field.
	 * @var        string
	 */
	protected $cellphone;

	/**
	 * The value for the shippingaddress1 field.
	 * @var        string
	 */
	protected $shippingaddress1;

	/**
	 * The value for the shippingaddress2 field.
	 * @var        string
	 */
	protected $shippingaddress2;

	/**
	 * The value for the shippingcity field.
	 * @var        string
	 */
	protected $shippingcity;

	/**
	 * The value for the shippingstate field.
	 * @var        string
	 */
	protected $shippingstate;

	/**
	 * The value for the shippingzip field.
	 * @var        string
	 */
	protected $shippingzip;

	/**
	 * The value for the billaddress1 field.
	 * @var        string
	 */
	protected $billaddress1;

	/**
	 * The value for the billaddress2 field.
	 * @var        string
	 */
	protected $billaddress2;

	/**
	 * The value for the billcity field.
	 * @var        string
	 */
	protected $billcity;

	/**
	 * The value for the billstate field.
	 * @var        string
	 */
	protected $billstate;

	/**
	 * The value for the billzip field.
	 * @var        string
	 */
	protected $billzip;

	/**
	 * The value for the createddate field.
	 * @var        string
	 */
	protected $createddate;

	/**
	 * The value for the ipaddress field.
	 * @var        string
	 */
	protected $ipaddress;

	/**
	 * The value for the publisherid field.
	 * @var        int
	 */
	protected $publisherid;

	/**
	 * The value for the subid field.
	 * @var        string
	 */
	protected $subid;

	/**
	 * The value for the companyid field.
	 * @var        int
	 */
	protected $companyid;

	/**
	 * The value for the clickid field.
	 * @var        int
	 */
	protected $clickid;

	/**
	 * The value for the landingpageid field.
	 * @var        int
	 */
	protected $landingpageid;

	/**
	 * The value for the productid field.
	 * @var        int
	 */
	protected $productid;

	/**
	 * The value for the campaignid field.
	 * @var        int
	 */
	protected $campaignid;

	/**
	 * The value for the health field.
	 * @var        string
	 */
	protected $health;

	/**
	 * The value for the refercompanyid field.
	 * @var        int
	 */
	protected $refercompanyid;

	/**
	 * The value for the shippingcountry field.
	 * @var        string
	 */
	protected $shippingcountry;

	/**
	 * The value for the status field.
	 * Note: this column has a database default value of: 'Active'
	 * @var        string
	 */
	protected $status;

	/**
	 * The value for the statusdate field.
	 * @var        string
	 */
	protected $statusdate;

	/**
	 * The value for the companyname field.
	 * @var        string
	 */
	protected $companyname;

	/**
	 * The value for the csuserid field.
	 * @var        int
	 */
	protected $csuserid;

	/**
	 * The value for the closeuserid field.
	 * @var        int
	 */
	protected $closeuserid;

	/**
	 * The value for the disposition field.
	 * @var        int
	 */
	protected $disposition;

	/**
	 * The value for the initialdisposition field.
	 * @var        int
	 */
	protected $initialdisposition;

	/**
	 * The value for the lastmodifieddate field.
	 * @var        string
	 */
	protected $lastmodifieddate;

	/**
	 * The value for the patientname field.
	 * @var        string
	 */
	protected $patientname;

	/**
	 * The value for the patientage field.
	 * @var        int
	 */
	protected $patientage;

	/**
	 * The value for the patientdob field.
	 * @var        string
	 */
	protected $patientdob;

	/**
	 * The value for the patientgender field.
	 * @var        string
	 */
	protected $patientgender;

	/**
	 * The value for the insuranceprovider field.
	 * @var        string
	 */
	protected $insuranceprovider;

	/**
	 * The value for the medications field.
	 * @var        string
	 */
	protected $medications;

	/**
	 * The value for the diagnosis field.
	 * @var        string
	 */
	protected $diagnosis;

	/**
	 * The value for the behaviors field.
	 * @var        string
	 */
	protected $behaviors;

	/**
	 * The value for the pasttreatments field.
	 * @var        string
	 */
	protected $pasttreatments;

	/**
	 * The value for the treatmentresponse field.
	 * @var        string
	 */
	protected $treatmentresponse;

	/**
	 * The value for the pasttrauma field.
	 * @var        string
	 */
	protected $pasttrauma;

	/**
	 * The value for the isadopted field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isadopted;

	/**
	 * The value for the grades field.
	 * @var        string
	 */
	protected $grades;

	/**
	 * The value for the isdruguse field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isdruguse;

	/**
	 * The value for the issexuallyactive field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $issexuallyactive;

	/**
	 * The value for the isviolent field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isviolent;

	/**
	 * The value for the iscourtordered field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $iscourtordered;

	/**
	 * The value for the criminalrecord field.
	 * @var        string
	 */
	protected $criminalrecord;

	/**
	 * The value for the nextcourtdate field.
	 * @var        string
	 */
	protected $nextcourtdate;

	/**
	 * The value for the leadsource field.
	 * @var        string
	 */
	protected $leadsource;

	/**
	 * The value for the financialstatus field.
	 * @var        string
	 */
	protected $financialstatus;

	/**
	 * The value for the goalachieve field.
	 * @var        string
	 */
	protected $goalachieve;

	/**
	 * The value for the desiredtreatment field.
	 * @var        string
	 */
	protected $desiredtreatment;

	/**
	 * The value for the bothparents field.
	 * @var        string
	 */
	protected $bothparents;

	/**
	 * The value for the knowchildright field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $knowchildright;

	/**
	 * The value for the genderspecific field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $genderspecific;

	/**
	 * The value for the christianprogram field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $christianprogram;

	/**
	 * The value for the bestcontact field.
	 * @var        string
	 */
	protected $bestcontact;

	/**
	 * The value for the leadpassword field.
	 * @var        string
	 */
	protected $leadpassword;

	/**
	 * The value for the passcode field.
	 * @var        string
	 */
	protected $passcode;

	/**
	 * The value for the passcodedate field.
	 * @var        string
	 */
	protected $passcodedate;

	/**
	 * The value for the insurancetype field.
	 * @var        string
	 */
	protected $insurancetype;

	/**
	 * The value for the website field.
	 * @var        string
	 */
	protected $website;

	/**
	 * The value for the isbacklinked field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isbacklinked;

	/**
	 * The value for the backlinkdate field.
	 * @var        string
	 */
	protected $backlinkdate;

	/**
	 * Flag to prevent endless save loop, if this object is referenced
	 * by another object which falls in this transaction.
	 * @var        boolean
	 */
	protected $alreadyInSave = false;

	/**
	 * Flag to prevent endless validation loop, if this object is referenced
	 * by another object which falls in this transaction.
	 * @var        boolean
	 */
	protected $alreadyInValidation = false;

	/**
	 * Applies default values to this object.
	 * This method should be called from the object's constructor (or
	 * equivalent initialization method).
	 * @see        __construct()
	 */
	public function applyDefaultValues()
	{
		$this->status = 'Active';
		$this->isadopted = 0;
		$this->isdruguse = 0;
		$this->issexuallyactive = 0;
		$this->isviolent = 0;
		$this->iscourtordered = 0;
		$this->knowchildright = 0;
		$this->genderspecific = 0;
		$this->christianprogram = 0;
		$this->isbacklinked = 0;
	}

	/**
	 * Initializes internal state of BaseTblleads object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [leadid] column value.
	 * 
	 * @return     int
	 */
	public function getLeadID()
	{
		return $this->leadid;
	}

	/**
	 * Get the [firstname] column value.
	 * 
	 * @return     string
	 */
	public function getFirstName()
	{
		return $this->firstname;
	}

	/**
	 * Get the [lastname] column value.
	 * 
	 * @return     string
	 */
	public function getLastName()
	{
		return $this->lastname;
	}

	/**
	 * Get the [emailaddress] column value.
	 * 
	 * @return     string
	 */
	public function getEmailAddress()
	{
		return $this->emailaddress;
	}

	/**
	 * Get the [homephone] column value.
	 * 
	 * @return     string
	 */
	public function getHomePhone()
	{
		return $this->homephone;
	}

	/**
	 * Get the [workphone] column value.
	 * 
	 * @return     string
	 */
	public function getWorkPhone()
	{
		return $this->workphone;
	}

	/**
	 * Get the [cellphone] column value.
	 * 
	 * @return     string
	 */
	public function getCellPhone()
	{
		return $this->cellphone;
	}

	/**
	 * Get the [shippingaddress1] column value.
	 * 
	 * @return     string
	 */
	public function getShippingAddress1()
	{
		return $this->shippingaddress1;
	}

	/**
	 * Get the [shippingaddress2] column value.
	 * 
	 * @return     string
	 */
	public function getShippingAddress2()
	{
		return $this->shippingaddress2;
	}

	/**
	 * Get the [shippingcity] column value.
	 * 
	 * @return     string
	 */
	public function getShippingCity()
	{
		return $this->shippingcity;
	}

	/**
	 * Get the [shippingstate] column value.
	 * 
	 * @return     string
	 */
	public function getShippingState()
	{
		return $this->shippingstate;
	}

	/**
	 * Get the [shippingzip] column value.
	 * 
	 * @return     string
	 */
	public function getShippingZip()
	{
		return $this->shippingzip;
	}

	/**
	 * Get the [billaddress1] column value.
	 * 
	 * @return     string
	 */
	public function getBillAddress1()
	{
		return $this->billaddress1;
	}

	/**
	 * Get the [billaddress2] column value.
	 * 
	 * @return     string
	 */
	public function getBillAddress2()
	{
		return $this->billaddress2;
	}

	/**
	 * Get the [billcity] column value.
	 * 
	 * @return     string
	 */
	public function getBillCity()
	{
		return $this->billcity;
	}

	/**
	 * Get the [billstate] column value.
	 * 
	 * @return     string
	 */
	public function getBillState()
	{
		return $this->billstate;
	}

	/**
	 * Get the [billzip] column value.
	 * 
	 * @return     string
	 */
	public function getBillZip()
	{
		return $this->billzip;
	}

	/**
	 * Get the [optionally formatted] temporal [createddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getCreatedDate($format = 'Y-m-d H:i:s')
	{
		if ($this->createddate === null) {
			return null;
		}


		if ($this->createddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->createddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->createddate, true), $x);
			}
		}

		if ($format === null) {
			// Because propel.useDateTimeClass is TRUE, we return a DateTime object.
			return $dt;
		} elseif (strpos($format, '%') !== false) {
			return strftime($format, $dt->format('U'));
		} else {
			return $dt->format($format);
		}
	}

	/**
	 * Get the [ipaddress] column value.
	 * 
	 * @return     string
	 */
	public function getIPAddress()
	{
		return $this->ipaddress;
	}

	/**
	 * Get the [publisherid] column value.
	 * 
	 * @return     int
	 */
	public function getPublisherID()
	{
		return $this->publisherid;
	}

	/**
	 * Get the [subid] column value.
	 * 
	 * @return     string
	 */
	public function getSubID()
	{
		return $this->subid;
	}

	/**
	 * Get the [companyid] column value.
	 * 
	 * @return     int
	 */
	public function getCompanyID()
	{
		return $this->companyid;
	}

	/**
	 * Get the [clickid] column value.
	 * 
	 * @return     int
	 */
	public function getClickID()
	{
		return $this->clickid;
	}

	/**
	 * Get the [landingpageid] column value.
	 * 
	 * @return     int
	 */
	public function getLandingPageID()
	{
		return $this->landingpageid;
	}

	/**
	 * Get the [productid] column value.
	 * 
	 * @return     int
	 */
	public function getProductID()
	{
		return $this->productid;
	}

	/**
	 * Get the [campaignid] column value.
	 * 
	 * @return     int
	 */
	public function getCampaignID()
	{
		return $this->campaignid;
	}

	/**
	 * Get the [health] column value.
	 * 
	 * @return     string
	 */
	public function getHealth()
	{
		return $this->health;
	}

	/**
	 * Get the [refercompanyid] column value.
	 * 
	 * @return     int
	 */
	public function getReferCompanyID()
	{
		return $this->refercompanyid;
	}

	/**
	 * Get the [shippingcountry] column value.
	 * 
	 * @return     string
	 */
	public function getShippingCountry()
	{
		return $this->shippingcountry;
	}

	/**
	 * Get the [status] column value.
	 * 
	 * @return     string
	 */
	public function getStatus()
	{
		return $this->status;
	}

	/**
	 * Get the [optionally formatted] temporal [statusdate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getStatusDate($format = 'Y-m-d H:i:s')
	{
		if ($this->statusdate === null) {
			return null;
		}


		if ($this->statusdate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->statusdate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->statusdate, true), $x);
			}
		}

		if ($format === null) {
			// Because propel.useDateTimeClass is TRUE, we return a DateTime object.
			return $dt;
		} elseif (strpos($format, '%') !== false) {
			return strftime($format, $dt->format('U'));
		} else {
			return $dt->format($format);
		}
	}

	/**
	 * Get the [companyname] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyName()
	{
		return $this->companyname;
	}

	/**
	 * Get the [csuserid] column value.
	 * 
	 * @return     int
	 */
	public function getCSUserID()
	{
		return $this->csuserid;
	}

	/**
	 * Get the [closeuserid] column value.
	 * 
	 * @return     int
	 */
	public function getCloseUserID()
	{
		return $this->closeuserid;
	}

	/**
	 * Get the [disposition] column value.
	 * 
	 * @return     int
	 */
	public function getDisposition()
	{
		return $this->disposition;
	}

	/**
	 * Get the [initialdisposition] column value.
	 * 
	 * @return     int
	 */
	public function getInitialDisposition()
	{
		return $this->initialdisposition;
	}

	/**
	 * Get the [optionally formatted] temporal [lastmodifieddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getLastModifiedDate($format = 'Y-m-d H:i:s')
	{
		if ($this->lastmodifieddate === null) {
			return null;
		}


		if ($this->lastmodifieddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->lastmodifieddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->lastmodifieddate, true), $x);
			}
		}

		if ($format === null) {
			// Because propel.useDateTimeClass is TRUE, we return a DateTime object.
			return $dt;
		} elseif (strpos($format, '%') !== false) {
			return strftime($format, $dt->format('U'));
		} else {
			return $dt->format($format);
		}
	}

	/**
	 * Get the [patientname] column value.
	 * 
	 * @return     string
	 */
	public function getPatientName()
	{
		return $this->patientname;
	}

	/**
	 * Get the [patientage] column value.
	 * 
	 * @return     int
	 */
	public function getPatientAge()
	{
		return $this->patientage;
	}

	/**
	 * Get the [patientdob] column value.
	 * 
	 * @return     string
	 */
	public function getPatientDOB()
	{
		return $this->patientdob;
	}

	/**
	 * Get the [patientgender] column value.
	 * 
	 * @return     string
	 */
	public function getPatientGender()
	{
		return $this->patientgender;
	}

	/**
	 * Get the [insuranceprovider] column value.
	 * 
	 * @return     string
	 */
	public function getInsuranceProvider()
	{
		return $this->insuranceprovider;
	}

	/**
	 * Get the [medications] column value.
	 * 
	 * @return     string
	 */
	public function getMedications()
	{
		return $this->medications;
	}

	/**
	 * Get the [diagnosis] column value.
	 * 
	 * @return     string
	 */
	public function getDiagnosis()
	{
		return $this->diagnosis;
	}

	/**
	 * Get the [behaviors] column value.
	 * 
	 * @return     string
	 */
	public function getBehaviors()
	{
		return $this->behaviors;
	}

	/**
	 * Get the [pasttreatments] column value.
	 * 
	 * @return     string
	 */
	public function getPastTreatments()
	{
		return $this->pasttreatments;
	}

	/**
	 * Get the [treatmentresponse] column value.
	 * 
	 * @return     string
	 */
	public function getTreatmentResponse()
	{
		return $this->treatmentresponse;
	}

	/**
	 * Get the [pasttrauma] column value.
	 * 
	 * @return     string
	 */
	public function getPastTrauma()
	{
		return $this->pasttrauma;
	}

	/**
	 * Get the [isadopted] column value.
	 * 
	 * @return     int
	 */
	public function getIsAdopted()
	{
		return $this->isadopted;
	}

	/**
	 * Get the [grades] column value.
	 * 
	 * @return     string
	 */
	public function getGrades()
	{
		return $this->grades;
	}

	/**
	 * Get the [isdruguse] column value.
	 * 
	 * @return     int
	 */
	public function getIsDrugUse()
	{
		return $this->isdruguse;
	}

	/**
	 * Get the [issexuallyactive] column value.
	 * 
	 * @return     int
	 */
	public function getIsSexuallyActive()
	{
		return $this->issexuallyactive;
	}

	/**
	 * Get the [isviolent] column value.
	 * 
	 * @return     int
	 */
	public function getIsViolent()
	{
		return $this->isviolent;
	}

	/**
	 * Get the [iscourtordered] column value.
	 * 
	 * @return     int
	 */
	public function getIsCourtOrdered()
	{
		return $this->iscourtordered;
	}

	/**
	 * Get the [criminalrecord] column value.
	 * 
	 * @return     string
	 */
	public function getCriminalRecord()
	{
		return $this->criminalrecord;
	}

	/**
	 * Get the [nextcourtdate] column value.
	 * 
	 * @return     string
	 */
	public function getNextCourtDate()
	{
		return $this->nextcourtdate;
	}

	/**
	 * Get the [leadsource] column value.
	 * 
	 * @return     string
	 */
	public function getLeadSource()
	{
		return $this->leadsource;
	}

	/**
	 * Get the [financialstatus] column value.
	 * 
	 * @return     string
	 */
	public function getFinancialStatus()
	{
		return $this->financialstatus;
	}

	/**
	 * Get the [goalachieve] column value.
	 * 
	 * @return     string
	 */
	public function getGoalAchieve()
	{
		return $this->goalachieve;
	}

	/**
	 * Get the [desiredtreatment] column value.
	 * 
	 * @return     string
	 */
	public function getDesiredTreatment()
	{
		return $this->desiredtreatment;
	}

	/**
	 * Get the [bothparents] column value.
	 * 
	 * @return     string
	 */
	public function getBothParents()
	{
		return $this->bothparents;
	}

	/**
	 * Get the [knowchildright] column value.
	 * 
	 * @return     int
	 */
	public function getKnowChildRight()
	{
		return $this->knowchildright;
	}

	/**
	 * Get the [genderspecific] column value.
	 * 
	 * @return     int
	 */
	public function getGenderSpecific()
	{
		return $this->genderspecific;
	}

	/**
	 * Get the [christianprogram] column value.
	 * 
	 * @return     int
	 */
	public function getChristianProgram()
	{
		return $this->christianprogram;
	}

	/**
	 * Get the [bestcontact] column value.
	 * 
	 * @return     string
	 */
	public function getBestContact()
	{
		return $this->bestcontact;
	}

	/**
	 * Get the [leadpassword] column value.
	 * 
	 * @return     string
	 */
	public function getLeadPassword()
	{
		return $this->leadpassword;
	}

	/**
	 * Get the [passcode] column value.
	 * 
	 * @return     string
	 */
	public function getPassCode()
	{
		return $this->passcode;
	}

	/**
	 * Get the [optionally formatted] temporal [passcodedate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getPassCodeDate($format = 'Y-m-d H:i:s')
	{
		if ($this->passcodedate === null) {
			return null;
		}


		if ($this->passcodedate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->passcodedate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->passcodedate, true), $x);
			}
		}

		if ($format === null) {
			// Because propel.useDateTimeClass is TRUE, we return a DateTime object.
			return $dt;
		} elseif (strpos($format, '%') !== false) {
			return strftime($format, $dt->format('U'));
		} else {
			return $dt->format($format);
		}
	}

	/**
	 * Get the [insurancetype] column value.
	 * 
	 * @return     string
	 */
	public function getInsuranceType()
	{
		return $this->insurancetype;
	}

	/**
	 * Get the [website] column value.
	 * 
	 * @return     string
	 */
	public function getWebsite()
	{
		return $this->website;
	}

	/**
	 * Get the [isbacklinked] column value.
	 * 
	 * @return     int
	 */
	public function getIsBacklinked()
	{
		return $this->isbacklinked;
	}

	/**
	 * Get the [optionally formatted] temporal [backlinkdate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getBacklinkDate($format = 'Y-m-d H:i:s')
	{
		if ($this->backlinkdate === null) {
			return null;
		}


		if ($this->backlinkdate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->backlinkdate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->backlinkdate, true), $x);
			}
		}

		if ($format === null) {
			// Because propel.useDateTimeClass is TRUE, we return a DateTime object.
			return $dt;
		} elseif (strpos($format, '%') !== false) {
			return strftime($format, $dt->format('U'));
		} else {
			return $dt->format($format);
		}
	}

	/**
	 * Set the value of [leadid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setLeadID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->leadid !== $v) {
			$this->leadid = $v;
			$this->modifiedColumns[] = TblleadsPeer::LEADID;
		}

		return $this;
	} // setLeadID()

	/**
	 * Set the value of [firstname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setFirstName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->firstname !== $v) {
			$this->firstname = $v;
			$this->modifiedColumns[] = TblleadsPeer::FIRSTNAME;
		}

		return $this;
	} // setFirstName()

	/**
	 * Set the value of [lastname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setLastName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->lastname !== $v) {
			$this->lastname = $v;
			$this->modifiedColumns[] = TblleadsPeer::LASTNAME;
		}

		return $this;
	} // setLastName()

	/**
	 * Set the value of [emailaddress] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setEmailAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->emailaddress !== $v) {
			$this->emailaddress = $v;
			$this->modifiedColumns[] = TblleadsPeer::EMAILADDRESS;
		}

		return $this;
	} // setEmailAddress()

	/**
	 * Set the value of [homephone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setHomePhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->homephone !== $v) {
			$this->homephone = $v;
			$this->modifiedColumns[] = TblleadsPeer::HOMEPHONE;
		}

		return $this;
	} // setHomePhone()

	/**
	 * Set the value of [workphone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setWorkPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->workphone !== $v) {
			$this->workphone = $v;
			$this->modifiedColumns[] = TblleadsPeer::WORKPHONE;
		}

		return $this;
	} // setWorkPhone()

	/**
	 * Set the value of [cellphone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCellPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->cellphone !== $v) {
			$this->cellphone = $v;
			$this->modifiedColumns[] = TblleadsPeer::CELLPHONE;
		}

		return $this;
	} // setCellPhone()

	/**
	 * Set the value of [shippingaddress1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setShippingAddress1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingaddress1 !== $v) {
			$this->shippingaddress1 = $v;
			$this->modifiedColumns[] = TblleadsPeer::SHIPPINGADDRESS1;
		}

		return $this;
	} // setShippingAddress1()

	/**
	 * Set the value of [shippingaddress2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setShippingAddress2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingaddress2 !== $v) {
			$this->shippingaddress2 = $v;
			$this->modifiedColumns[] = TblleadsPeer::SHIPPINGADDRESS2;
		}

		return $this;
	} // setShippingAddress2()

	/**
	 * Set the value of [shippingcity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setShippingCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingcity !== $v) {
			$this->shippingcity = $v;
			$this->modifiedColumns[] = TblleadsPeer::SHIPPINGCITY;
		}

		return $this;
	} // setShippingCity()

	/**
	 * Set the value of [shippingstate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setShippingState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingstate !== $v) {
			$this->shippingstate = $v;
			$this->modifiedColumns[] = TblleadsPeer::SHIPPINGSTATE;
		}

		return $this;
	} // setShippingState()

	/**
	 * Set the value of [shippingzip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setShippingZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingzip !== $v) {
			$this->shippingzip = $v;
			$this->modifiedColumns[] = TblleadsPeer::SHIPPINGZIP;
		}

		return $this;
	} // setShippingZip()

	/**
	 * Set the value of [billaddress1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBillAddress1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billaddress1 !== $v) {
			$this->billaddress1 = $v;
			$this->modifiedColumns[] = TblleadsPeer::BILLADDRESS1;
		}

		return $this;
	} // setBillAddress1()

	/**
	 * Set the value of [billaddress2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBillAddress2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billaddress2 !== $v) {
			$this->billaddress2 = $v;
			$this->modifiedColumns[] = TblleadsPeer::BILLADDRESS2;
		}

		return $this;
	} // setBillAddress2()

	/**
	 * Set the value of [billcity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBillCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billcity !== $v) {
			$this->billcity = $v;
			$this->modifiedColumns[] = TblleadsPeer::BILLCITY;
		}

		return $this;
	} // setBillCity()

	/**
	 * Set the value of [billstate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBillState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billstate !== $v) {
			$this->billstate = $v;
			$this->modifiedColumns[] = TblleadsPeer::BILLSTATE;
		}

		return $this;
	} // setBillState()

	/**
	 * Set the value of [billzip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBillZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billzip !== $v) {
			$this->billzip = $v;
			$this->modifiedColumns[] = TblleadsPeer::BILLZIP;
		}

		return $this;
	} // setBillZip()

	/**
	 * Sets the value of [createddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCreatedDate($v)
	{
		// we treat '' as NULL for temporal objects because DateTime('') == DateTime('now')
		// -- which is unexpected, to say the least.
		if ($v === null || $v === '') {
			$dt = null;
		} elseif ($v instanceof DateTime) {
			$dt = $v;
		} else {
			// some string/numeric value passed; we normalize that so that we can
			// validate it.
			try {
				if (is_numeric($v)) { // if it's a unix timestamp
					$dt = new DateTime('@'.$v, new DateTimeZone('UTC'));
					// We have to explicitly specify and then change the time zone because of a
					// DateTime bug: http://bugs.php.net/bug.php?id=43003
					$dt->setTimeZone(new DateTimeZone(date_default_timezone_get()));
				} else {
					$dt = new DateTime($v);
				}
			} catch (Exception $x) {
				throw new PropelException('Error parsing date/time value: ' . var_export($v, true), $x);
			}
		}

		if ( $this->createddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->createddate !== null && $tmpDt = new DateTime($this->createddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->createddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblleadsPeer::CREATEDDATE;
			}
		} // if either are not null

		return $this;
	} // setCreatedDate()

	/**
	 * Set the value of [ipaddress] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIPAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ipaddress !== $v) {
			$this->ipaddress = $v;
			$this->modifiedColumns[] = TblleadsPeer::IPADDRESS;
		}

		return $this;
	} // setIPAddress()

	/**
	 * Set the value of [publisherid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPublisherID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->publisherid !== $v) {
			$this->publisherid = $v;
			$this->modifiedColumns[] = TblleadsPeer::PUBLISHERID;
		}

		return $this;
	} // setPublisherID()

	/**
	 * Set the value of [subid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSubID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->subid !== $v) {
			$this->subid = $v;
			$this->modifiedColumns[] = TblleadsPeer::SUBID;
		}

		return $this;
	} // setSubID()

	/**
	 * Set the value of [companyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companyid !== $v) {
			$this->companyid = $v;
			$this->modifiedColumns[] = TblleadsPeer::COMPANYID;
		}

		return $this;
	} // setCompanyID()

	/**
	 * Set the value of [clickid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setClickID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clickid !== $v) {
			$this->clickid = $v;
			$this->modifiedColumns[] = TblleadsPeer::CLICKID;
		}

		return $this;
	} // setClickID()

	/**
	 * Set the value of [landingpageid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setLandingPageID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->landingpageid !== $v) {
			$this->landingpageid = $v;
			$this->modifiedColumns[] = TblleadsPeer::LANDINGPAGEID;
		}

		return $this;
	} // setLandingPageID()

	/**
	 * Set the value of [productid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setProductID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->productid !== $v) {
			$this->productid = $v;
			$this->modifiedColumns[] = TblleadsPeer::PRODUCTID;
		}

		return $this;
	} // setProductID()

	/**
	 * Set the value of [campaignid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCampaignID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->campaignid !== $v) {
			$this->campaignid = $v;
			$this->modifiedColumns[] = TblleadsPeer::CAMPAIGNID;
		}

		return $this;
	} // setCampaignID()

	/**
	 * Set the value of [health] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setHealth($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->health !== $v) {
			$this->health = $v;
			$this->modifiedColumns[] = TblleadsPeer::HEALTH;
		}

		return $this;
	} // setHealth()

	/**
	 * Set the value of [refercompanyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setReferCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->refercompanyid !== $v) {
			$this->refercompanyid = $v;
			$this->modifiedColumns[] = TblleadsPeer::REFERCOMPANYID;
		}

		return $this;
	} // setReferCompanyID()

	/**
	 * Set the value of [shippingcountry] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setShippingCountry($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingcountry !== $v) {
			$this->shippingcountry = $v;
			$this->modifiedColumns[] = TblleadsPeer::SHIPPINGCOUNTRY;
		}

		return $this;
	} // setShippingCountry()

	/**
	 * Set the value of [status] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->status !== $v || $this->isNew()) {
			$this->status = $v;
			$this->modifiedColumns[] = TblleadsPeer::STATUS;
		}

		return $this;
	} // setStatus()

	/**
	 * Sets the value of [statusdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setStatusDate($v)
	{
		// we treat '' as NULL for temporal objects because DateTime('') == DateTime('now')
		// -- which is unexpected, to say the least.
		if ($v === null || $v === '') {
			$dt = null;
		} elseif ($v instanceof DateTime) {
			$dt = $v;
		} else {
			// some string/numeric value passed; we normalize that so that we can
			// validate it.
			try {
				if (is_numeric($v)) { // if it's a unix timestamp
					$dt = new DateTime('@'.$v, new DateTimeZone('UTC'));
					// We have to explicitly specify and then change the time zone because of a
					// DateTime bug: http://bugs.php.net/bug.php?id=43003
					$dt->setTimeZone(new DateTimeZone(date_default_timezone_get()));
				} else {
					$dt = new DateTime($v);
				}
			} catch (Exception $x) {
				throw new PropelException('Error parsing date/time value: ' . var_export($v, true), $x);
			}
		}

		if ( $this->statusdate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->statusdate !== null && $tmpDt = new DateTime($this->statusdate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->statusdate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblleadsPeer::STATUSDATE;
			}
		} // if either are not null

		return $this;
	} // setStatusDate()

	/**
	 * Set the value of [companyname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCompanyName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyname !== $v) {
			$this->companyname = $v;
			$this->modifiedColumns[] = TblleadsPeer::COMPANYNAME;
		}

		return $this;
	} // setCompanyName()

	/**
	 * Set the value of [csuserid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCSUserID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->csuserid !== $v) {
			$this->csuserid = $v;
			$this->modifiedColumns[] = TblleadsPeer::CSUSERID;
		}

		return $this;
	} // setCSUserID()

	/**
	 * Set the value of [closeuserid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCloseUserID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->closeuserid !== $v) {
			$this->closeuserid = $v;
			$this->modifiedColumns[] = TblleadsPeer::CLOSEUSERID;
		}

		return $this;
	} // setCloseUserID()

	/**
	 * Set the value of [disposition] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setDisposition($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->disposition !== $v) {
			$this->disposition = $v;
			$this->modifiedColumns[] = TblleadsPeer::DISPOSITION;
		}

		return $this;
	} // setDisposition()

	/**
	 * Set the value of [initialdisposition] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInitialDisposition($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->initialdisposition !== $v) {
			$this->initialdisposition = $v;
			$this->modifiedColumns[] = TblleadsPeer::INITIALDISPOSITION;
		}

		return $this;
	} // setInitialDisposition()

	/**
	 * Sets the value of [lastmodifieddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setLastModifiedDate($v)
	{
		// we treat '' as NULL for temporal objects because DateTime('') == DateTime('now')
		// -- which is unexpected, to say the least.
		if ($v === null || $v === '') {
			$dt = null;
		} elseif ($v instanceof DateTime) {
			$dt = $v;
		} else {
			// some string/numeric value passed; we normalize that so that we can
			// validate it.
			try {
				if (is_numeric($v)) { // if it's a unix timestamp
					$dt = new DateTime('@'.$v, new DateTimeZone('UTC'));
					// We have to explicitly specify and then change the time zone because of a
					// DateTime bug: http://bugs.php.net/bug.php?id=43003
					$dt->setTimeZone(new DateTimeZone(date_default_timezone_get()));
				} else {
					$dt = new DateTime($v);
				}
			} catch (Exception $x) {
				throw new PropelException('Error parsing date/time value: ' . var_export($v, true), $x);
			}
		}

		if ( $this->lastmodifieddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->lastmodifieddate !== null && $tmpDt = new DateTime($this->lastmodifieddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->lastmodifieddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblleadsPeer::LASTMODIFIEDDATE;
			}
		} // if either are not null

		return $this;
	} // setLastModifiedDate()

	/**
	 * Set the value of [patientname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPatientName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->patientname !== $v) {
			$this->patientname = $v;
			$this->modifiedColumns[] = TblleadsPeer::PATIENTNAME;
		}

		return $this;
	} // setPatientName()

	/**
	 * Set the value of [patientage] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPatientAge($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->patientage !== $v) {
			$this->patientage = $v;
			$this->modifiedColumns[] = TblleadsPeer::PATIENTAGE;
		}

		return $this;
	} // setPatientAge()

	/**
	 * Set the value of [patientdob] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPatientDOB($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->patientdob !== $v) {
			$this->patientdob = $v;
			$this->modifiedColumns[] = TblleadsPeer::PATIENTDOB;
		}

		return $this;
	} // setPatientDOB()

	/**
	 * Set the value of [patientgender] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPatientGender($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->patientgender !== $v) {
			$this->patientgender = $v;
			$this->modifiedColumns[] = TblleadsPeer::PATIENTGENDER;
		}

		return $this;
	} // setPatientGender()

	/**
	 * Set the value of [insuranceprovider] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInsuranceProvider($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->insuranceprovider !== $v) {
			$this->insuranceprovider = $v;
			$this->modifiedColumns[] = TblleadsPeer::INSURANCEPROVIDER;
		}

		return $this;
	} // setInsuranceProvider()

	/**
	 * Set the value of [medications] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setMedications($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->medications !== $v) {
			$this->medications = $v;
			$this->modifiedColumns[] = TblleadsPeer::MEDICATIONS;
		}

		return $this;
	} // setMedications()

	/**
	 * Set the value of [diagnosis] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setDiagnosis($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->diagnosis !== $v) {
			$this->diagnosis = $v;
			$this->modifiedColumns[] = TblleadsPeer::DIAGNOSIS;
		}

		return $this;
	} // setDiagnosis()

	/**
	 * Set the value of [behaviors] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBehaviors($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->behaviors !== $v) {
			$this->behaviors = $v;
			$this->modifiedColumns[] = TblleadsPeer::BEHAVIORS;
		}

		return $this;
	} // setBehaviors()

	/**
	 * Set the value of [pasttreatments] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPastTreatments($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pasttreatments !== $v) {
			$this->pasttreatments = $v;
			$this->modifiedColumns[] = TblleadsPeer::PASTTREATMENTS;
		}

		return $this;
	} // setPastTreatments()

	/**
	 * Set the value of [treatmentresponse] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setTreatmentResponse($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->treatmentresponse !== $v) {
			$this->treatmentresponse = $v;
			$this->modifiedColumns[] = TblleadsPeer::TREATMENTRESPONSE;
		}

		return $this;
	} // setTreatmentResponse()

	/**
	 * Set the value of [pasttrauma] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPastTrauma($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pasttrauma !== $v) {
			$this->pasttrauma = $v;
			$this->modifiedColumns[] = TblleadsPeer::PASTTRAUMA;
		}

		return $this;
	} // setPastTrauma()

	/**
	 * Set the value of [isadopted] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsAdopted($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isadopted !== $v || $this->isNew()) {
			$this->isadopted = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISADOPTED;
		}

		return $this;
	} // setIsAdopted()

	/**
	 * Set the value of [grades] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGrades($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->grades !== $v) {
			$this->grades = $v;
			$this->modifiedColumns[] = TblleadsPeer::GRADES;
		}

		return $this;
	} // setGrades()

	/**
	 * Set the value of [isdruguse] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsDrugUse($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isdruguse !== $v || $this->isNew()) {
			$this->isdruguse = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISDRUGUSE;
		}

		return $this;
	} // setIsDrugUse()

	/**
	 * Set the value of [issexuallyactive] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsSexuallyActive($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->issexuallyactive !== $v || $this->isNew()) {
			$this->issexuallyactive = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISSEXUALLYACTIVE;
		}

		return $this;
	} // setIsSexuallyActive()

	/**
	 * Set the value of [isviolent] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsViolent($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isviolent !== $v || $this->isNew()) {
			$this->isviolent = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISVIOLENT;
		}

		return $this;
	} // setIsViolent()

	/**
	 * Set the value of [iscourtordered] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsCourtOrdered($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->iscourtordered !== $v || $this->isNew()) {
			$this->iscourtordered = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISCOURTORDERED;
		}

		return $this;
	} // setIsCourtOrdered()

	/**
	 * Set the value of [criminalrecord] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCriminalRecord($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->criminalrecord !== $v) {
			$this->criminalrecord = $v;
			$this->modifiedColumns[] = TblleadsPeer::CRIMINALRECORD;
		}

		return $this;
	} // setCriminalRecord()

	/**
	 * Set the value of [nextcourtdate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setNextCourtDate($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->nextcourtdate !== $v) {
			$this->nextcourtdate = $v;
			$this->modifiedColumns[] = TblleadsPeer::NEXTCOURTDATE;
		}

		return $this;
	} // setNextCourtDate()

	/**
	 * Set the value of [leadsource] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setLeadSource($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->leadsource !== $v) {
			$this->leadsource = $v;
			$this->modifiedColumns[] = TblleadsPeer::LEADSOURCE;
		}

		return $this;
	} // setLeadSource()

	/**
	 * Set the value of [financialstatus] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setFinancialStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->financialstatus !== $v) {
			$this->financialstatus = $v;
			$this->modifiedColumns[] = TblleadsPeer::FINANCIALSTATUS;
		}

		return $this;
	} // setFinancialStatus()

	/**
	 * Set the value of [goalachieve] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGoalAchieve($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->goalachieve !== $v) {
			$this->goalachieve = $v;
			$this->modifiedColumns[] = TblleadsPeer::GOALACHIEVE;
		}

		return $this;
	} // setGoalAchieve()

	/**
	 * Set the value of [desiredtreatment] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setDesiredTreatment($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->desiredtreatment !== $v) {
			$this->desiredtreatment = $v;
			$this->modifiedColumns[] = TblleadsPeer::DESIREDTREATMENT;
		}

		return $this;
	} // setDesiredTreatment()

	/**
	 * Set the value of [bothparents] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBothParents($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->bothparents !== $v) {
			$this->bothparents = $v;
			$this->modifiedColumns[] = TblleadsPeer::BOTHPARENTS;
		}

		return $this;
	} // setBothParents()

	/**
	 * Set the value of [knowchildright] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setKnowChildRight($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->knowchildright !== $v || $this->isNew()) {
			$this->knowchildright = $v;
			$this->modifiedColumns[] = TblleadsPeer::KNOWCHILDRIGHT;
		}

		return $this;
	} // setKnowChildRight()

	/**
	 * Set the value of [genderspecific] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGenderSpecific($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->genderspecific !== $v || $this->isNew()) {
			$this->genderspecific = $v;
			$this->modifiedColumns[] = TblleadsPeer::GENDERSPECIFIC;
		}

		return $this;
	} // setGenderSpecific()

	/**
	 * Set the value of [christianprogram] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setChristianProgram($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->christianprogram !== $v || $this->isNew()) {
			$this->christianprogram = $v;
			$this->modifiedColumns[] = TblleadsPeer::CHRISTIANPROGRAM;
		}

		return $this;
	} // setChristianProgram()

	/**
	 * Set the value of [bestcontact] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBestContact($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->bestcontact !== $v) {
			$this->bestcontact = $v;
			$this->modifiedColumns[] = TblleadsPeer::BESTCONTACT;
		}

		return $this;
	} // setBestContact()

	/**
	 * Set the value of [leadpassword] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setLeadPassword($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->leadpassword !== $v) {
			$this->leadpassword = $v;
			$this->modifiedColumns[] = TblleadsPeer::LEADPASSWORD;
		}

		return $this;
	} // setLeadPassword()

	/**
	 * Set the value of [passcode] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPassCode($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->passcode !== $v) {
			$this->passcode = $v;
			$this->modifiedColumns[] = TblleadsPeer::PASSCODE;
		}

		return $this;
	} // setPassCode()

	/**
	 * Sets the value of [passcodedate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPassCodeDate($v)
	{
		// we treat '' as NULL for temporal objects because DateTime('') == DateTime('now')
		// -- which is unexpected, to say the least.
		if ($v === null || $v === '') {
			$dt = null;
		} elseif ($v instanceof DateTime) {
			$dt = $v;
		} else {
			// some string/numeric value passed; we normalize that so that we can
			// validate it.
			try {
				if (is_numeric($v)) { // if it's a unix timestamp
					$dt = new DateTime('@'.$v, new DateTimeZone('UTC'));
					// We have to explicitly specify and then change the time zone because of a
					// DateTime bug: http://bugs.php.net/bug.php?id=43003
					$dt->setTimeZone(new DateTimeZone(date_default_timezone_get()));
				} else {
					$dt = new DateTime($v);
				}
			} catch (Exception $x) {
				throw new PropelException('Error parsing date/time value: ' . var_export($v, true), $x);
			}
		}

		if ( $this->passcodedate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->passcodedate !== null && $tmpDt = new DateTime($this->passcodedate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->passcodedate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblleadsPeer::PASSCODEDATE;
			}
		} // if either are not null

		return $this;
	} // setPassCodeDate()

	/**
	 * Set the value of [insurancetype] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInsuranceType($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->insurancetype !== $v) {
			$this->insurancetype = $v;
			$this->modifiedColumns[] = TblleadsPeer::INSURANCETYPE;
		}

		return $this;
	} // setInsuranceType()

	/**
	 * Set the value of [website] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setWebsite($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->website !== $v) {
			$this->website = $v;
			$this->modifiedColumns[] = TblleadsPeer::WEBSITE;
		}

		return $this;
	} // setWebsite()

	/**
	 * Set the value of [isbacklinked] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsBacklinked($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isbacklinked !== $v || $this->isNew()) {
			$this->isbacklinked = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISBACKLINKED;
		}

		return $this;
	} // setIsBacklinked()

	/**
	 * Sets the value of [backlinkdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setBacklinkDate($v)
	{
		// we treat '' as NULL for temporal objects because DateTime('') == DateTime('now')
		// -- which is unexpected, to say the least.
		if ($v === null || $v === '') {
			$dt = null;
		} elseif ($v instanceof DateTime) {
			$dt = $v;
		} else {
			// some string/numeric value passed; we normalize that so that we can
			// validate it.
			try {
				if (is_numeric($v)) { // if it's a unix timestamp
					$dt = new DateTime('@'.$v, new DateTimeZone('UTC'));
					// We have to explicitly specify and then change the time zone because of a
					// DateTime bug: http://bugs.php.net/bug.php?id=43003
					$dt->setTimeZone(new DateTimeZone(date_default_timezone_get()));
				} else {
					$dt = new DateTime($v);
				}
			} catch (Exception $x) {
				throw new PropelException('Error parsing date/time value: ' . var_export($v, true), $x);
			}
		}

		if ( $this->backlinkdate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->backlinkdate !== null && $tmpDt = new DateTime($this->backlinkdate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->backlinkdate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblleadsPeer::BACKLINKDATE;
			}
		} // if either are not null

		return $this;
	} // setBacklinkDate()

	/**
	 * Indicates whether the columns in this object are only set to default values.
	 *
	 * This method can be used in conjunction with isModified() to indicate whether an object is both
	 * modified _and_ has some values set which are non-default.
	 *
	 * @return     boolean Whether the columns in this object are only been set with default values.
	 */
	public function hasOnlyDefaultValues()
	{
			if ($this->status !== 'Active') {
				return false;
			}

			if ($this->isadopted !== 0) {
				return false;
			}

			if ($this->isdruguse !== 0) {
				return false;
			}

			if ($this->issexuallyactive !== 0) {
				return false;
			}

			if ($this->isviolent !== 0) {
				return false;
			}

			if ($this->iscourtordered !== 0) {
				return false;
			}

			if ($this->knowchildright !== 0) {
				return false;
			}

			if ($this->genderspecific !== 0) {
				return false;
			}

			if ($this->christianprogram !== 0) {
				return false;
			}

			if ($this->isbacklinked !== 0) {
				return false;
			}

		// otherwise, everything was equal, so return TRUE
		return true;
	} // hasOnlyDefaultValues()

	/**
	 * Hydrates (populates) the object variables with values from the database resultset.
	 *
	 * An offset (0-based "start column") is specified so that objects can be hydrated
	 * with a subset of the columns in the resultset rows.  This is needed, for example,
	 * for results of JOIN queries where the resultset row includes columns from two or
	 * more tables.
	 *
	 * @param      array $row The row returned by PDOStatement->fetch(PDO::FETCH_NUM)
	 * @param      int $startcol 0-based offset column which indicates which restultset column to start with.
	 * @param      boolean $rehydrate Whether this object is being re-hydrated from the database.
	 * @return     int next starting column
	 * @throws     PropelException  - Any caught Exception will be rewrapped as a PropelException.
	 */
	public function hydrate($row, $startcol = 0, $rehydrate = false)
	{
		try {

			$this->leadid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->firstname = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->lastname = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->emailaddress = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->homephone = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->workphone = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->cellphone = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->shippingaddress1 = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->shippingaddress2 = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->shippingcity = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->shippingstate = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->shippingzip = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->billaddress1 = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->billaddress2 = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->billcity = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->billstate = ($row[$startcol + 15] !== null) ? (string) $row[$startcol + 15] : null;
			$this->billzip = ($row[$startcol + 16] !== null) ? (string) $row[$startcol + 16] : null;
			$this->createddate = ($row[$startcol + 17] !== null) ? (string) $row[$startcol + 17] : null;
			$this->ipaddress = ($row[$startcol + 18] !== null) ? (string) $row[$startcol + 18] : null;
			$this->publisherid = ($row[$startcol + 19] !== null) ? (int) $row[$startcol + 19] : null;
			$this->subid = ($row[$startcol + 20] !== null) ? (string) $row[$startcol + 20] : null;
			$this->companyid = ($row[$startcol + 21] !== null) ? (int) $row[$startcol + 21] : null;
			$this->clickid = ($row[$startcol + 22] !== null) ? (int) $row[$startcol + 22] : null;
			$this->landingpageid = ($row[$startcol + 23] !== null) ? (int) $row[$startcol + 23] : null;
			$this->productid = ($row[$startcol + 24] !== null) ? (int) $row[$startcol + 24] : null;
			$this->campaignid = ($row[$startcol + 25] !== null) ? (int) $row[$startcol + 25] : null;
			$this->health = ($row[$startcol + 26] !== null) ? (string) $row[$startcol + 26] : null;
			$this->refercompanyid = ($row[$startcol + 27] !== null) ? (int) $row[$startcol + 27] : null;
			$this->shippingcountry = ($row[$startcol + 28] !== null) ? (string) $row[$startcol + 28] : null;
			$this->status = ($row[$startcol + 29] !== null) ? (string) $row[$startcol + 29] : null;
			$this->statusdate = ($row[$startcol + 30] !== null) ? (string) $row[$startcol + 30] : null;
			$this->companyname = ($row[$startcol + 31] !== null) ? (string) $row[$startcol + 31] : null;
			$this->csuserid = ($row[$startcol + 32] !== null) ? (int) $row[$startcol + 32] : null;
			$this->closeuserid = ($row[$startcol + 33] !== null) ? (int) $row[$startcol + 33] : null;
			$this->disposition = ($row[$startcol + 34] !== null) ? (int) $row[$startcol + 34] : null;
			$this->initialdisposition = ($row[$startcol + 35] !== null) ? (int) $row[$startcol + 35] : null;
			$this->lastmodifieddate = ($row[$startcol + 36] !== null) ? (string) $row[$startcol + 36] : null;
			$this->patientname = ($row[$startcol + 37] !== null) ? (string) $row[$startcol + 37] : null;
			$this->patientage = ($row[$startcol + 38] !== null) ? (int) $row[$startcol + 38] : null;
			$this->patientdob = ($row[$startcol + 39] !== null) ? (string) $row[$startcol + 39] : null;
			$this->patientgender = ($row[$startcol + 40] !== null) ? (string) $row[$startcol + 40] : null;
			$this->insuranceprovider = ($row[$startcol + 41] !== null) ? (string) $row[$startcol + 41] : null;
			$this->medications = ($row[$startcol + 42] !== null) ? (string) $row[$startcol + 42] : null;
			$this->diagnosis = ($row[$startcol + 43] !== null) ? (string) $row[$startcol + 43] : null;
			$this->behaviors = ($row[$startcol + 44] !== null) ? (string) $row[$startcol + 44] : null;
			$this->pasttreatments = ($row[$startcol + 45] !== null) ? (string) $row[$startcol + 45] : null;
			$this->treatmentresponse = ($row[$startcol + 46] !== null) ? (string) $row[$startcol + 46] : null;
			$this->pasttrauma = ($row[$startcol + 47] !== null) ? (string) $row[$startcol + 47] : null;
			$this->isadopted = ($row[$startcol + 48] !== null) ? (int) $row[$startcol + 48] : null;
			$this->grades = ($row[$startcol + 49] !== null) ? (string) $row[$startcol + 49] : null;
			$this->isdruguse = ($row[$startcol + 50] !== null) ? (int) $row[$startcol + 50] : null;
			$this->issexuallyactive = ($row[$startcol + 51] !== null) ? (int) $row[$startcol + 51] : null;
			$this->isviolent = ($row[$startcol + 52] !== null) ? (int) $row[$startcol + 52] : null;
			$this->iscourtordered = ($row[$startcol + 53] !== null) ? (int) $row[$startcol + 53] : null;
			$this->criminalrecord = ($row[$startcol + 54] !== null) ? (string) $row[$startcol + 54] : null;
			$this->nextcourtdate = ($row[$startcol + 55] !== null) ? (string) $row[$startcol + 55] : null;
			$this->leadsource = ($row[$startcol + 56] !== null) ? (string) $row[$startcol + 56] : null;
			$this->financialstatus = ($row[$startcol + 57] !== null) ? (string) $row[$startcol + 57] : null;
			$this->goalachieve = ($row[$startcol + 58] !== null) ? (string) $row[$startcol + 58] : null;
			$this->desiredtreatment = ($row[$startcol + 59] !== null) ? (string) $row[$startcol + 59] : null;
			$this->bothparents = ($row[$startcol + 60] !== null) ? (string) $row[$startcol + 60] : null;
			$this->knowchildright = ($row[$startcol + 61] !== null) ? (int) $row[$startcol + 61] : null;
			$this->genderspecific = ($row[$startcol + 62] !== null) ? (int) $row[$startcol + 62] : null;
			$this->christianprogram = ($row[$startcol + 63] !== null) ? (int) $row[$startcol + 63] : null;
			$this->bestcontact = ($row[$startcol + 64] !== null) ? (string) $row[$startcol + 64] : null;
			$this->leadpassword = ($row[$startcol + 65] !== null) ? (string) $row[$startcol + 65] : null;
			$this->passcode = ($row[$startcol + 66] !== null) ? (string) $row[$startcol + 66] : null;
			$this->passcodedate = ($row[$startcol + 67] !== null) ? (string) $row[$startcol + 67] : null;
			$this->insurancetype = ($row[$startcol + 68] !== null) ? (string) $row[$startcol + 68] : null;
			$this->website = ($row[$startcol + 69] !== null) ? (string) $row[$startcol + 69] : null;
			$this->isbacklinked = ($row[$startcol + 70] !== null) ? (int) $row[$startcol + 70] : null;
			$this->backlinkdate = ($row[$startcol + 71] !== null) ? (string) $row[$startcol + 71] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 72; // 72 = TblleadsPeer::NUM_COLUMNS - TblleadsPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblleads object", $e);
		}
	}

	/**
	 * Checks and repairs the internal consistency of the object.
	 *
	 * This method is executed after an already-instantiated object is re-hydrated
	 * from the database.  It exists to check any foreign keys to make sure that
	 * the objects related to the current object are correct based on foreign key.
	 *
	 * You can override this method in the stub class, but you should always invoke
	 * the base method from the overridden method (i.e. parent::ensureConsistency()),
	 * in case your model changes.
	 *
	 * @throws     PropelException
	 */
	public function ensureConsistency()
	{

	} // ensureConsistency

	/**
	 * Reloads this object from datastore based on primary key and (optionally) resets all associated objects.
	 *
	 * This will only work if the object has been saved and has a valid primary key set.
	 *
	 * @param      boolean $deep (optional) Whether to also de-associated any related objects.
	 * @param      PropelPDO $con (optional) The PropelPDO connection to use.
	 * @return     void
	 * @throws     PropelException - if this object is deleted, unsaved or doesn't have pk match in db
	 */
	public function reload($deep = false, PropelPDO $con = null)
	{
		if ($this->isDeleted()) {
			throw new PropelException("Cannot reload a deleted object.");
		}

		if ($this->isNew()) {
			throw new PropelException("Cannot reload an unsaved object.");
		}

		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblleadsPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
		$row = $stmt->fetch(PDO::FETCH_NUM);
		$stmt->closeCursor();
		if (!$row) {
			throw new PropelException('Cannot find matching row in the database to reload object values.');
		}
		$this->hydrate($row, 0, true); // rehydrate

		if ($deep) {  // also de-associate any related objects?

		} // if (deep)
	}

	/**
	 * Removes this object from datastore and sets delete attribute.
	 *
	 * @param      PropelPDO $con
	 * @return     void
	 * @throws     PropelException
	 * @see        BaseObject::setDeleted()
	 * @see        BaseObject::isDeleted()
	 */
	public function delete(PropelPDO $con = null)
	{
		if ($this->isDeleted()) {
			throw new PropelException("This object has already been deleted.");
		}

		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblleadsQuery::create()
					->filterByPrimaryKey($this->getPrimaryKey())
					->delete($con);
				$this->postDelete($con);
				$con->commit();
				$this->setDeleted(true);
			} else {
				$con->commit();
			}
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Persists this object to the database.
	 *
	 * If the object is new, it inserts it; otherwise an update is performed.
	 * All modified related objects will also be persisted in the doSave()
	 * method.  This method wraps all precipitate database operations in a
	 * single transaction.
	 *
	 * @param      PropelPDO $con
	 * @return     int The number of rows affected by this insert/update and any referring fk objects' save() operations.
	 * @throws     PropelException
	 * @see        doSave()
	 */
	public function save(PropelPDO $con = null)
	{
		if ($this->isDeleted()) {
			throw new PropelException("You cannot save an object that has been deleted.");
		}

		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		$isInsert = $this->isNew();
		try {
			$ret = $this->preSave($con);
			if ($isInsert) {
				$ret = $ret && $this->preInsert($con);
			} else {
				$ret = $ret && $this->preUpdate($con);
			}
			if ($ret) {
				$affectedRows = $this->doSave($con);
				if ($isInsert) {
					$this->postInsert($con);
				} else {
					$this->postUpdate($con);
				}
				$this->postSave($con);
				TblleadsPeer::addInstanceToPool($this);
			} else {
				$affectedRows = 0;
			}
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Performs the work of inserting or updating the row in the database.
	 *
	 * If the object is new, it inserts it; otherwise an update is performed.
	 * All related objects are also updated in this method.
	 *
	 * @param      PropelPDO $con
	 * @return     int The number of rows affected by this insert/update and any referring fk objects' save() operations.
	 * @throws     PropelException
	 * @see        save()
	 */
	protected function doSave(PropelPDO $con)
	{
		$affectedRows = 0; // initialize var to track total num of affected rows
		if (!$this->alreadyInSave) {
			$this->alreadyInSave = true;

			if ($this->isNew() ) {
				$this->modifiedColumns[] = TblleadsPeer::LEADID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblleadsPeer::LEADID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblleadsPeer::LEADID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setLeadID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblleadsPeer::doUpdate($this, $con);
				}

				$this->resetModified(); // [HL] After being saved an object is no longer 'modified'
			}

			$this->alreadyInSave = false;

		}
		return $affectedRows;
	} // doSave()

	/**
	 * Array of ValidationFailed objects.
	 * @var        array ValidationFailed[]
	 */
	protected $validationFailures = array();

	/**
	 * Gets any ValidationFailed objects that resulted from last call to validate().
	 *
	 *
	 * @return     array ValidationFailed[]
	 * @see        validate()
	 */
	public function getValidationFailures()
	{
		return $this->validationFailures;
	}

	/**
	 * Validates the objects modified field values and all objects related to this table.
	 *
	 * If $columns is either a column name or an array of column names
	 * only those columns are validated.
	 *
	 * @param      mixed $columns Column name or an array of column names.
	 * @return     boolean Whether all columns pass validation.
	 * @see        doValidate()
	 * @see        getValidationFailures()
	 */
	public function validate($columns = null)
	{
		$res = $this->doValidate($columns);
		if ($res === true) {
			$this->validationFailures = array();
			return true;
		} else {
			$this->validationFailures = $res;
			return false;
		}
	}

	/**
	 * This function performs the validation work for complex object models.
	 *
	 * In addition to checking the current object, all related objects will
	 * also be validated.  If all pass then <code>true</code> is returned; otherwise
	 * an aggreagated array of ValidationFailed objects will be returned.
	 *
	 * @param      array $columns Array of column names to validate.
	 * @return     mixed <code>true</code> if all validations pass; array of <code>ValidationFailed</code> objets otherwise.
	 */
	protected function doValidate($columns = null)
	{
		if (!$this->alreadyInValidation) {
			$this->alreadyInValidation = true;
			$retval = null;

			$failureMap = array();


			if (($retval = TblleadsPeer::doValidate($this, $columns)) !== true) {
				$failureMap = array_merge($failureMap, $retval);
			}



			$this->alreadyInValidation = false;
		}

		return (!empty($failureMap) ? $failureMap : true);
	}

	/**
	 * Retrieves a field from the object by name passed in as a string.
	 *
	 * @param      string $name name
	 * @param      string $type The type of fieldname the $name is of:
	 *                     one of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                     BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @return     mixed Value of field.
	 */
	public function getByName($name, $type = BasePeer::TYPE_PHPNAME)
	{
		$pos = TblleadsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
		$field = $this->getByPosition($pos);
		return $field;
	}

	/**
	 * Retrieves a field from the object by Position as specified in the xml schema.
	 * Zero-based.
	 *
	 * @param      int $pos position in xml schema
	 * @return     mixed Value of field at $pos
	 */
	public function getByPosition($pos)
	{
		switch($pos) {
			case 0:
				return $this->getLeadID();
				break;
			case 1:
				return $this->getFirstName();
				break;
			case 2:
				return $this->getLastName();
				break;
			case 3:
				return $this->getEmailAddress();
				break;
			case 4:
				return $this->getHomePhone();
				break;
			case 5:
				return $this->getWorkPhone();
				break;
			case 6:
				return $this->getCellPhone();
				break;
			case 7:
				return $this->getShippingAddress1();
				break;
			case 8:
				return $this->getShippingAddress2();
				break;
			case 9:
				return $this->getShippingCity();
				break;
			case 10:
				return $this->getShippingState();
				break;
			case 11:
				return $this->getShippingZip();
				break;
			case 12:
				return $this->getBillAddress1();
				break;
			case 13:
				return $this->getBillAddress2();
				break;
			case 14:
				return $this->getBillCity();
				break;
			case 15:
				return $this->getBillState();
				break;
			case 16:
				return $this->getBillZip();
				break;
			case 17:
				return $this->getCreatedDate();
				break;
			case 18:
				return $this->getIPAddress();
				break;
			case 19:
				return $this->getPublisherID();
				break;
			case 20:
				return $this->getSubID();
				break;
			case 21:
				return $this->getCompanyID();
				break;
			case 22:
				return $this->getClickID();
				break;
			case 23:
				return $this->getLandingPageID();
				break;
			case 24:
				return $this->getProductID();
				break;
			case 25:
				return $this->getCampaignID();
				break;
			case 26:
				return $this->getHealth();
				break;
			case 27:
				return $this->getReferCompanyID();
				break;
			case 28:
				return $this->getShippingCountry();
				break;
			case 29:
				return $this->getStatus();
				break;
			case 30:
				return $this->getStatusDate();
				break;
			case 31:
				return $this->getCompanyName();
				break;
			case 32:
				return $this->getCSUserID();
				break;
			case 33:
				return $this->getCloseUserID();
				break;
			case 34:
				return $this->getDisposition();
				break;
			case 35:
				return $this->getInitialDisposition();
				break;
			case 36:
				return $this->getLastModifiedDate();
				break;
			case 37:
				return $this->getPatientName();
				break;
			case 38:
				return $this->getPatientAge();
				break;
			case 39:
				return $this->getPatientDOB();
				break;
			case 40:
				return $this->getPatientGender();
				break;
			case 41:
				return $this->getInsuranceProvider();
				break;
			case 42:
				return $this->getMedications();
				break;
			case 43:
				return $this->getDiagnosis();
				break;
			case 44:
				return $this->getBehaviors();
				break;
			case 45:
				return $this->getPastTreatments();
				break;
			case 46:
				return $this->getTreatmentResponse();
				break;
			case 47:
				return $this->getPastTrauma();
				break;
			case 48:
				return $this->getIsAdopted();
				break;
			case 49:
				return $this->getGrades();
				break;
			case 50:
				return $this->getIsDrugUse();
				break;
			case 51:
				return $this->getIsSexuallyActive();
				break;
			case 52:
				return $this->getIsViolent();
				break;
			case 53:
				return $this->getIsCourtOrdered();
				break;
			case 54:
				return $this->getCriminalRecord();
				break;
			case 55:
				return $this->getNextCourtDate();
				break;
			case 56:
				return $this->getLeadSource();
				break;
			case 57:
				return $this->getFinancialStatus();
				break;
			case 58:
				return $this->getGoalAchieve();
				break;
			case 59:
				return $this->getDesiredTreatment();
				break;
			case 60:
				return $this->getBothParents();
				break;
			case 61:
				return $this->getKnowChildRight();
				break;
			case 62:
				return $this->getGenderSpecific();
				break;
			case 63:
				return $this->getChristianProgram();
				break;
			case 64:
				return $this->getBestContact();
				break;
			case 65:
				return $this->getLeadPassword();
				break;
			case 66:
				return $this->getPassCode();
				break;
			case 67:
				return $this->getPassCodeDate();
				break;
			case 68:
				return $this->getInsuranceType();
				break;
			case 69:
				return $this->getWebsite();
				break;
			case 70:
				return $this->getIsBacklinked();
				break;
			case 71:
				return $this->getBacklinkDate();
				break;
			default:
				return null;
				break;
		} // switch()
	}

	/**
	 * Exports the object as an array.
	 *
	 * You can specify the key type of the array by passing one of the class
	 * type constants.
	 *
	 * @param     string  $keyType (optional) One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME,
	 *                    BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM.
	 *                    Defaults to BasePeer::TYPE_PHPNAME.
	 * @param     boolean $includeLazyLoadColumns (optional) Whether to include lazy loaded columns. Defaults to TRUE.
	 *
	 * @return    array an associative array containing the field names (as keys) and field values
	 */
	public function toArray($keyType = BasePeer::TYPE_PHPNAME, $includeLazyLoadColumns = true)
	{
		$keys = TblleadsPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getLeadID(),
			$keys[1] => $this->getFirstName(),
			$keys[2] => $this->getLastName(),
			$keys[3] => $this->getEmailAddress(),
			$keys[4] => $this->getHomePhone(),
			$keys[5] => $this->getWorkPhone(),
			$keys[6] => $this->getCellPhone(),
			$keys[7] => $this->getShippingAddress1(),
			$keys[8] => $this->getShippingAddress2(),
			$keys[9] => $this->getShippingCity(),
			$keys[10] => $this->getShippingState(),
			$keys[11] => $this->getShippingZip(),
			$keys[12] => $this->getBillAddress1(),
			$keys[13] => $this->getBillAddress2(),
			$keys[14] => $this->getBillCity(),
			$keys[15] => $this->getBillState(),
			$keys[16] => $this->getBillZip(),
			$keys[17] => $this->getCreatedDate(),
			$keys[18] => $this->getIPAddress(),
			$keys[19] => $this->getPublisherID(),
			$keys[20] => $this->getSubID(),
			$keys[21] => $this->getCompanyID(),
			$keys[22] => $this->getClickID(),
			$keys[23] => $this->getLandingPageID(),
			$keys[24] => $this->getProductID(),
			$keys[25] => $this->getCampaignID(),
			$keys[26] => $this->getHealth(),
			$keys[27] => $this->getReferCompanyID(),
			$keys[28] => $this->getShippingCountry(),
			$keys[29] => $this->getStatus(),
			$keys[30] => $this->getStatusDate(),
			$keys[31] => $this->getCompanyName(),
			$keys[32] => $this->getCSUserID(),
			$keys[33] => $this->getCloseUserID(),
			$keys[34] => $this->getDisposition(),
			$keys[35] => $this->getInitialDisposition(),
			$keys[36] => $this->getLastModifiedDate(),
			$keys[37] => $this->getPatientName(),
			$keys[38] => $this->getPatientAge(),
			$keys[39] => $this->getPatientDOB(),
			$keys[40] => $this->getPatientGender(),
			$keys[41] => $this->getInsuranceProvider(),
			$keys[42] => $this->getMedications(),
			$keys[43] => $this->getDiagnosis(),
			$keys[44] => $this->getBehaviors(),
			$keys[45] => $this->getPastTreatments(),
			$keys[46] => $this->getTreatmentResponse(),
			$keys[47] => $this->getPastTrauma(),
			$keys[48] => $this->getIsAdopted(),
			$keys[49] => $this->getGrades(),
			$keys[50] => $this->getIsDrugUse(),
			$keys[51] => $this->getIsSexuallyActive(),
			$keys[52] => $this->getIsViolent(),
			$keys[53] => $this->getIsCourtOrdered(),
			$keys[54] => $this->getCriminalRecord(),
			$keys[55] => $this->getNextCourtDate(),
			$keys[56] => $this->getLeadSource(),
			$keys[57] => $this->getFinancialStatus(),
			$keys[58] => $this->getGoalAchieve(),
			$keys[59] => $this->getDesiredTreatment(),
			$keys[60] => $this->getBothParents(),
			$keys[61] => $this->getKnowChildRight(),
			$keys[62] => $this->getGenderSpecific(),
			$keys[63] => $this->getChristianProgram(),
			$keys[64] => $this->getBestContact(),
			$keys[65] => $this->getLeadPassword(),
			$keys[66] => $this->getPassCode(),
			$keys[67] => $this->getPassCodeDate(),
			$keys[68] => $this->getInsuranceType(),
			$keys[69] => $this->getWebsite(),
			$keys[70] => $this->getIsBacklinked(),
			$keys[71] => $this->getBacklinkDate(),
		);
		return $result;
	}

	/**
	 * Sets a field from the object by name passed in as a string.
	 *
	 * @param      string $name peer name
	 * @param      mixed $value field value
	 * @param      string $type The type of fieldname the $name is of:
	 *                     one of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                     BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @return     void
	 */
	public function setByName($name, $value, $type = BasePeer::TYPE_PHPNAME)
	{
		$pos = TblleadsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
		return $this->setByPosition($pos, $value);
	}

	/**
	 * Sets a field from the object by Position as specified in the xml schema.
	 * Zero-based.
	 *
	 * @param      int $pos position in xml schema
	 * @param      mixed $value field value
	 * @return     void
	 */
	public function setByPosition($pos, $value)
	{
		switch($pos) {
			case 0:
				$this->setLeadID($value);
				break;
			case 1:
				$this->setFirstName($value);
				break;
			case 2:
				$this->setLastName($value);
				break;
			case 3:
				$this->setEmailAddress($value);
				break;
			case 4:
				$this->setHomePhone($value);
				break;
			case 5:
				$this->setWorkPhone($value);
				break;
			case 6:
				$this->setCellPhone($value);
				break;
			case 7:
				$this->setShippingAddress1($value);
				break;
			case 8:
				$this->setShippingAddress2($value);
				break;
			case 9:
				$this->setShippingCity($value);
				break;
			case 10:
				$this->setShippingState($value);
				break;
			case 11:
				$this->setShippingZip($value);
				break;
			case 12:
				$this->setBillAddress1($value);
				break;
			case 13:
				$this->setBillAddress2($value);
				break;
			case 14:
				$this->setBillCity($value);
				break;
			case 15:
				$this->setBillState($value);
				break;
			case 16:
				$this->setBillZip($value);
				break;
			case 17:
				$this->setCreatedDate($value);
				break;
			case 18:
				$this->setIPAddress($value);
				break;
			case 19:
				$this->setPublisherID($value);
				break;
			case 20:
				$this->setSubID($value);
				break;
			case 21:
				$this->setCompanyID($value);
				break;
			case 22:
				$this->setClickID($value);
				break;
			case 23:
				$this->setLandingPageID($value);
				break;
			case 24:
				$this->setProductID($value);
				break;
			case 25:
				$this->setCampaignID($value);
				break;
			case 26:
				$this->setHealth($value);
				break;
			case 27:
				$this->setReferCompanyID($value);
				break;
			case 28:
				$this->setShippingCountry($value);
				break;
			case 29:
				$this->setStatus($value);
				break;
			case 30:
				$this->setStatusDate($value);
				break;
			case 31:
				$this->setCompanyName($value);
				break;
			case 32:
				$this->setCSUserID($value);
				break;
			case 33:
				$this->setCloseUserID($value);
				break;
			case 34:
				$this->setDisposition($value);
				break;
			case 35:
				$this->setInitialDisposition($value);
				break;
			case 36:
				$this->setLastModifiedDate($value);
				break;
			case 37:
				$this->setPatientName($value);
				break;
			case 38:
				$this->setPatientAge($value);
				break;
			case 39:
				$this->setPatientDOB($value);
				break;
			case 40:
				$this->setPatientGender($value);
				break;
			case 41:
				$this->setInsuranceProvider($value);
				break;
			case 42:
				$this->setMedications($value);
				break;
			case 43:
				$this->setDiagnosis($value);
				break;
			case 44:
				$this->setBehaviors($value);
				break;
			case 45:
				$this->setPastTreatments($value);
				break;
			case 46:
				$this->setTreatmentResponse($value);
				break;
			case 47:
				$this->setPastTrauma($value);
				break;
			case 48:
				$this->setIsAdopted($value);
				break;
			case 49:
				$this->setGrades($value);
				break;
			case 50:
				$this->setIsDrugUse($value);
				break;
			case 51:
				$this->setIsSexuallyActive($value);
				break;
			case 52:
				$this->setIsViolent($value);
				break;
			case 53:
				$this->setIsCourtOrdered($value);
				break;
			case 54:
				$this->setCriminalRecord($value);
				break;
			case 55:
				$this->setNextCourtDate($value);
				break;
			case 56:
				$this->setLeadSource($value);
				break;
			case 57:
				$this->setFinancialStatus($value);
				break;
			case 58:
				$this->setGoalAchieve($value);
				break;
			case 59:
				$this->setDesiredTreatment($value);
				break;
			case 60:
				$this->setBothParents($value);
				break;
			case 61:
				$this->setKnowChildRight($value);
				break;
			case 62:
				$this->setGenderSpecific($value);
				break;
			case 63:
				$this->setChristianProgram($value);
				break;
			case 64:
				$this->setBestContact($value);
				break;
			case 65:
				$this->setLeadPassword($value);
				break;
			case 66:
				$this->setPassCode($value);
				break;
			case 67:
				$this->setPassCodeDate($value);
				break;
			case 68:
				$this->setInsuranceType($value);
				break;
			case 69:
				$this->setWebsite($value);
				break;
			case 70:
				$this->setIsBacklinked($value);
				break;
			case 71:
				$this->setBacklinkDate($value);
				break;
		} // switch()
	}

	/**
	 * Populates the object using an array.
	 *
	 * This is particularly useful when populating an object from one of the
	 * request arrays (e.g. $_POST).  This method goes through the column
	 * names, checking to see whether a matching key exists in populated
	 * array. If so the setByName() method is called for that column.
	 *
	 * You can specify the key type of the array by additionally passing one
	 * of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME,
	 * BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM.
	 * The default key type is the column's phpname (e.g. 'AuthorId')
	 *
	 * @param      array  $arr     An array to populate the object from.
	 * @param      string $keyType The type of keys the array uses.
	 * @return     void
	 */
	public function fromArray($arr, $keyType = BasePeer::TYPE_PHPNAME)
	{
		$keys = TblleadsPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setLeadID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setFirstName($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setLastName($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setEmailAddress($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setHomePhone($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setWorkPhone($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setCellPhone($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setShippingAddress1($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setShippingAddress2($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setShippingCity($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setShippingState($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setShippingZip($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setBillAddress1($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setBillAddress2($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setBillCity($arr[$keys[14]]);
		if (array_key_exists($keys[15], $arr)) $this->setBillState($arr[$keys[15]]);
		if (array_key_exists($keys[16], $arr)) $this->setBillZip($arr[$keys[16]]);
		if (array_key_exists($keys[17], $arr)) $this->setCreatedDate($arr[$keys[17]]);
		if (array_key_exists($keys[18], $arr)) $this->setIPAddress($arr[$keys[18]]);
		if (array_key_exists($keys[19], $arr)) $this->setPublisherID($arr[$keys[19]]);
		if (array_key_exists($keys[20], $arr)) $this->setSubID($arr[$keys[20]]);
		if (array_key_exists($keys[21], $arr)) $this->setCompanyID($arr[$keys[21]]);
		if (array_key_exists($keys[22], $arr)) $this->setClickID($arr[$keys[22]]);
		if (array_key_exists($keys[23], $arr)) $this->setLandingPageID($arr[$keys[23]]);
		if (array_key_exists($keys[24], $arr)) $this->setProductID($arr[$keys[24]]);
		if (array_key_exists($keys[25], $arr)) $this->setCampaignID($arr[$keys[25]]);
		if (array_key_exists($keys[26], $arr)) $this->setHealth($arr[$keys[26]]);
		if (array_key_exists($keys[27], $arr)) $this->setReferCompanyID($arr[$keys[27]]);
		if (array_key_exists($keys[28], $arr)) $this->setShippingCountry($arr[$keys[28]]);
		if (array_key_exists($keys[29], $arr)) $this->setStatus($arr[$keys[29]]);
		if (array_key_exists($keys[30], $arr)) $this->setStatusDate($arr[$keys[30]]);
		if (array_key_exists($keys[31], $arr)) $this->setCompanyName($arr[$keys[31]]);
		if (array_key_exists($keys[32], $arr)) $this->setCSUserID($arr[$keys[32]]);
		if (array_key_exists($keys[33], $arr)) $this->setCloseUserID($arr[$keys[33]]);
		if (array_key_exists($keys[34], $arr)) $this->setDisposition($arr[$keys[34]]);
		if (array_key_exists($keys[35], $arr)) $this->setInitialDisposition($arr[$keys[35]]);
		if (array_key_exists($keys[36], $arr)) $this->setLastModifiedDate($arr[$keys[36]]);
		if (array_key_exists($keys[37], $arr)) $this->setPatientName($arr[$keys[37]]);
		if (array_key_exists($keys[38], $arr)) $this->setPatientAge($arr[$keys[38]]);
		if (array_key_exists($keys[39], $arr)) $this->setPatientDOB($arr[$keys[39]]);
		if (array_key_exists($keys[40], $arr)) $this->setPatientGender($arr[$keys[40]]);
		if (array_key_exists($keys[41], $arr)) $this->setInsuranceProvider($arr[$keys[41]]);
		if (array_key_exists($keys[42], $arr)) $this->setMedications($arr[$keys[42]]);
		if (array_key_exists($keys[43], $arr)) $this->setDiagnosis($arr[$keys[43]]);
		if (array_key_exists($keys[44], $arr)) $this->setBehaviors($arr[$keys[44]]);
		if (array_key_exists($keys[45], $arr)) $this->setPastTreatments($arr[$keys[45]]);
		if (array_key_exists($keys[46], $arr)) $this->setTreatmentResponse($arr[$keys[46]]);
		if (array_key_exists($keys[47], $arr)) $this->setPastTrauma($arr[$keys[47]]);
		if (array_key_exists($keys[48], $arr)) $this->setIsAdopted($arr[$keys[48]]);
		if (array_key_exists($keys[49], $arr)) $this->setGrades($arr[$keys[49]]);
		if (array_key_exists($keys[50], $arr)) $this->setIsDrugUse($arr[$keys[50]]);
		if (array_key_exists($keys[51], $arr)) $this->setIsSexuallyActive($arr[$keys[51]]);
		if (array_key_exists($keys[52], $arr)) $this->setIsViolent($arr[$keys[52]]);
		if (array_key_exists($keys[53], $arr)) $this->setIsCourtOrdered($arr[$keys[53]]);
		if (array_key_exists($keys[54], $arr)) $this->setCriminalRecord($arr[$keys[54]]);
		if (array_key_exists($keys[55], $arr)) $this->setNextCourtDate($arr[$keys[55]]);
		if (array_key_exists($keys[56], $arr)) $this->setLeadSource($arr[$keys[56]]);
		if (array_key_exists($keys[57], $arr)) $this->setFinancialStatus($arr[$keys[57]]);
		if (array_key_exists($keys[58], $arr)) $this->setGoalAchieve($arr[$keys[58]]);
		if (array_key_exists($keys[59], $arr)) $this->setDesiredTreatment($arr[$keys[59]]);
		if (array_key_exists($keys[60], $arr)) $this->setBothParents($arr[$keys[60]]);
		if (array_key_exists($keys[61], $arr)) $this->setKnowChildRight($arr[$keys[61]]);
		if (array_key_exists($keys[62], $arr)) $this->setGenderSpecific($arr[$keys[62]]);
		if (array_key_exists($keys[63], $arr)) $this->setChristianProgram($arr[$keys[63]]);
		if (array_key_exists($keys[64], $arr)) $this->setBestContact($arr[$keys[64]]);
		if (array_key_exists($keys[65], $arr)) $this->setLeadPassword($arr[$keys[65]]);
		if (array_key_exists($keys[66], $arr)) $this->setPassCode($arr[$keys[66]]);
		if (array_key_exists($keys[67], $arr)) $this->setPassCodeDate($arr[$keys[67]]);
		if (array_key_exists($keys[68], $arr)) $this->setInsuranceType($arr[$keys[68]]);
		if (array_key_exists($keys[69], $arr)) $this->setWebsite($arr[$keys[69]]);
		if (array_key_exists($keys[70], $arr)) $this->setIsBacklinked($arr[$keys[70]]);
		if (array_key_exists($keys[71], $arr)) $this->setBacklinkDate($arr[$keys[71]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblleadsPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblleadsPeer::LEADID)) $criteria->add(TblleadsPeer::LEADID, $this->leadid);
		if ($this->isColumnModified(TblleadsPeer::FIRSTNAME)) $criteria->add(TblleadsPeer::FIRSTNAME, $this->firstname);
		if ($this->isColumnModified(TblleadsPeer::LASTNAME)) $criteria->add(TblleadsPeer::LASTNAME, $this->lastname);
		if ($this->isColumnModified(TblleadsPeer::EMAILADDRESS)) $criteria->add(TblleadsPeer::EMAILADDRESS, $this->emailaddress);
		if ($this->isColumnModified(TblleadsPeer::HOMEPHONE)) $criteria->add(TblleadsPeer::HOMEPHONE, $this->homephone);
		if ($this->isColumnModified(TblleadsPeer::WORKPHONE)) $criteria->add(TblleadsPeer::WORKPHONE, $this->workphone);
		if ($this->isColumnModified(TblleadsPeer::CELLPHONE)) $criteria->add(TblleadsPeer::CELLPHONE, $this->cellphone);
		if ($this->isColumnModified(TblleadsPeer::SHIPPINGADDRESS1)) $criteria->add(TblleadsPeer::SHIPPINGADDRESS1, $this->shippingaddress1);
		if ($this->isColumnModified(TblleadsPeer::SHIPPINGADDRESS2)) $criteria->add(TblleadsPeer::SHIPPINGADDRESS2, $this->shippingaddress2);
		if ($this->isColumnModified(TblleadsPeer::SHIPPINGCITY)) $criteria->add(TblleadsPeer::SHIPPINGCITY, $this->shippingcity);
		if ($this->isColumnModified(TblleadsPeer::SHIPPINGSTATE)) $criteria->add(TblleadsPeer::SHIPPINGSTATE, $this->shippingstate);
		if ($this->isColumnModified(TblleadsPeer::SHIPPINGZIP)) $criteria->add(TblleadsPeer::SHIPPINGZIP, $this->shippingzip);
		if ($this->isColumnModified(TblleadsPeer::BILLADDRESS1)) $criteria->add(TblleadsPeer::BILLADDRESS1, $this->billaddress1);
		if ($this->isColumnModified(TblleadsPeer::BILLADDRESS2)) $criteria->add(TblleadsPeer::BILLADDRESS2, $this->billaddress2);
		if ($this->isColumnModified(TblleadsPeer::BILLCITY)) $criteria->add(TblleadsPeer::BILLCITY, $this->billcity);
		if ($this->isColumnModified(TblleadsPeer::BILLSTATE)) $criteria->add(TblleadsPeer::BILLSTATE, $this->billstate);
		if ($this->isColumnModified(TblleadsPeer::BILLZIP)) $criteria->add(TblleadsPeer::BILLZIP, $this->billzip);
		if ($this->isColumnModified(TblleadsPeer::CREATEDDATE)) $criteria->add(TblleadsPeer::CREATEDDATE, $this->createddate);
		if ($this->isColumnModified(TblleadsPeer::IPADDRESS)) $criteria->add(TblleadsPeer::IPADDRESS, $this->ipaddress);
		if ($this->isColumnModified(TblleadsPeer::PUBLISHERID)) $criteria->add(TblleadsPeer::PUBLISHERID, $this->publisherid);
		if ($this->isColumnModified(TblleadsPeer::SUBID)) $criteria->add(TblleadsPeer::SUBID, $this->subid);
		if ($this->isColumnModified(TblleadsPeer::COMPANYID)) $criteria->add(TblleadsPeer::COMPANYID, $this->companyid);
		if ($this->isColumnModified(TblleadsPeer::CLICKID)) $criteria->add(TblleadsPeer::CLICKID, $this->clickid);
		if ($this->isColumnModified(TblleadsPeer::LANDINGPAGEID)) $criteria->add(TblleadsPeer::LANDINGPAGEID, $this->landingpageid);
		if ($this->isColumnModified(TblleadsPeer::PRODUCTID)) $criteria->add(TblleadsPeer::PRODUCTID, $this->productid);
		if ($this->isColumnModified(TblleadsPeer::CAMPAIGNID)) $criteria->add(TblleadsPeer::CAMPAIGNID, $this->campaignid);
		if ($this->isColumnModified(TblleadsPeer::HEALTH)) $criteria->add(TblleadsPeer::HEALTH, $this->health);
		if ($this->isColumnModified(TblleadsPeer::REFERCOMPANYID)) $criteria->add(TblleadsPeer::REFERCOMPANYID, $this->refercompanyid);
		if ($this->isColumnModified(TblleadsPeer::SHIPPINGCOUNTRY)) $criteria->add(TblleadsPeer::SHIPPINGCOUNTRY, $this->shippingcountry);
		if ($this->isColumnModified(TblleadsPeer::STATUS)) $criteria->add(TblleadsPeer::STATUS, $this->status);
		if ($this->isColumnModified(TblleadsPeer::STATUSDATE)) $criteria->add(TblleadsPeer::STATUSDATE, $this->statusdate);
		if ($this->isColumnModified(TblleadsPeer::COMPANYNAME)) $criteria->add(TblleadsPeer::COMPANYNAME, $this->companyname);
		if ($this->isColumnModified(TblleadsPeer::CSUSERID)) $criteria->add(TblleadsPeer::CSUSERID, $this->csuserid);
		if ($this->isColumnModified(TblleadsPeer::CLOSEUSERID)) $criteria->add(TblleadsPeer::CLOSEUSERID, $this->closeuserid);
		if ($this->isColumnModified(TblleadsPeer::DISPOSITION)) $criteria->add(TblleadsPeer::DISPOSITION, $this->disposition);
		if ($this->isColumnModified(TblleadsPeer::INITIALDISPOSITION)) $criteria->add(TblleadsPeer::INITIALDISPOSITION, $this->initialdisposition);
		if ($this->isColumnModified(TblleadsPeer::LASTMODIFIEDDATE)) $criteria->add(TblleadsPeer::LASTMODIFIEDDATE, $this->lastmodifieddate);
		if ($this->isColumnModified(TblleadsPeer::PATIENTNAME)) $criteria->add(TblleadsPeer::PATIENTNAME, $this->patientname);
		if ($this->isColumnModified(TblleadsPeer::PATIENTAGE)) $criteria->add(TblleadsPeer::PATIENTAGE, $this->patientage);
		if ($this->isColumnModified(TblleadsPeer::PATIENTDOB)) $criteria->add(TblleadsPeer::PATIENTDOB, $this->patientdob);
		if ($this->isColumnModified(TblleadsPeer::PATIENTGENDER)) $criteria->add(TblleadsPeer::PATIENTGENDER, $this->patientgender);
		if ($this->isColumnModified(TblleadsPeer::INSURANCEPROVIDER)) $criteria->add(TblleadsPeer::INSURANCEPROVIDER, $this->insuranceprovider);
		if ($this->isColumnModified(TblleadsPeer::MEDICATIONS)) $criteria->add(TblleadsPeer::MEDICATIONS, $this->medications);
		if ($this->isColumnModified(TblleadsPeer::DIAGNOSIS)) $criteria->add(TblleadsPeer::DIAGNOSIS, $this->diagnosis);
		if ($this->isColumnModified(TblleadsPeer::BEHAVIORS)) $criteria->add(TblleadsPeer::BEHAVIORS, $this->behaviors);
		if ($this->isColumnModified(TblleadsPeer::PASTTREATMENTS)) $criteria->add(TblleadsPeer::PASTTREATMENTS, $this->pasttreatments);
		if ($this->isColumnModified(TblleadsPeer::TREATMENTRESPONSE)) $criteria->add(TblleadsPeer::TREATMENTRESPONSE, $this->treatmentresponse);
		if ($this->isColumnModified(TblleadsPeer::PASTTRAUMA)) $criteria->add(TblleadsPeer::PASTTRAUMA, $this->pasttrauma);
		if ($this->isColumnModified(TblleadsPeer::ISADOPTED)) $criteria->add(TblleadsPeer::ISADOPTED, $this->isadopted);
		if ($this->isColumnModified(TblleadsPeer::GRADES)) $criteria->add(TblleadsPeer::GRADES, $this->grades);
		if ($this->isColumnModified(TblleadsPeer::ISDRUGUSE)) $criteria->add(TblleadsPeer::ISDRUGUSE, $this->isdruguse);
		if ($this->isColumnModified(TblleadsPeer::ISSEXUALLYACTIVE)) $criteria->add(TblleadsPeer::ISSEXUALLYACTIVE, $this->issexuallyactive);
		if ($this->isColumnModified(TblleadsPeer::ISVIOLENT)) $criteria->add(TblleadsPeer::ISVIOLENT, $this->isviolent);
		if ($this->isColumnModified(TblleadsPeer::ISCOURTORDERED)) $criteria->add(TblleadsPeer::ISCOURTORDERED, $this->iscourtordered);
		if ($this->isColumnModified(TblleadsPeer::CRIMINALRECORD)) $criteria->add(TblleadsPeer::CRIMINALRECORD, $this->criminalrecord);
		if ($this->isColumnModified(TblleadsPeer::NEXTCOURTDATE)) $criteria->add(TblleadsPeer::NEXTCOURTDATE, $this->nextcourtdate);
		if ($this->isColumnModified(TblleadsPeer::LEADSOURCE)) $criteria->add(TblleadsPeer::LEADSOURCE, $this->leadsource);
		if ($this->isColumnModified(TblleadsPeer::FINANCIALSTATUS)) $criteria->add(TblleadsPeer::FINANCIALSTATUS, $this->financialstatus);
		if ($this->isColumnModified(TblleadsPeer::GOALACHIEVE)) $criteria->add(TblleadsPeer::GOALACHIEVE, $this->goalachieve);
		if ($this->isColumnModified(TblleadsPeer::DESIREDTREATMENT)) $criteria->add(TblleadsPeer::DESIREDTREATMENT, $this->desiredtreatment);
		if ($this->isColumnModified(TblleadsPeer::BOTHPARENTS)) $criteria->add(TblleadsPeer::BOTHPARENTS, $this->bothparents);
		if ($this->isColumnModified(TblleadsPeer::KNOWCHILDRIGHT)) $criteria->add(TblleadsPeer::KNOWCHILDRIGHT, $this->knowchildright);
		if ($this->isColumnModified(TblleadsPeer::GENDERSPECIFIC)) $criteria->add(TblleadsPeer::GENDERSPECIFIC, $this->genderspecific);
		if ($this->isColumnModified(TblleadsPeer::CHRISTIANPROGRAM)) $criteria->add(TblleadsPeer::CHRISTIANPROGRAM, $this->christianprogram);
		if ($this->isColumnModified(TblleadsPeer::BESTCONTACT)) $criteria->add(TblleadsPeer::BESTCONTACT, $this->bestcontact);
		if ($this->isColumnModified(TblleadsPeer::LEADPASSWORD)) $criteria->add(TblleadsPeer::LEADPASSWORD, $this->leadpassword);
		if ($this->isColumnModified(TblleadsPeer::PASSCODE)) $criteria->add(TblleadsPeer::PASSCODE, $this->passcode);
		if ($this->isColumnModified(TblleadsPeer::PASSCODEDATE)) $criteria->add(TblleadsPeer::PASSCODEDATE, $this->passcodedate);
		if ($this->isColumnModified(TblleadsPeer::INSURANCETYPE)) $criteria->add(TblleadsPeer::INSURANCETYPE, $this->insurancetype);
		if ($this->isColumnModified(TblleadsPeer::WEBSITE)) $criteria->add(TblleadsPeer::WEBSITE, $this->website);
		if ($this->isColumnModified(TblleadsPeer::ISBACKLINKED)) $criteria->add(TblleadsPeer::ISBACKLINKED, $this->isbacklinked);
		if ($this->isColumnModified(TblleadsPeer::BACKLINKDATE)) $criteria->add(TblleadsPeer::BACKLINKDATE, $this->backlinkdate);

		return $criteria;
	}

	/**
	 * Builds a Criteria object containing the primary key for this object.
	 *
	 * Unlike buildCriteria() this method includes the primary key values regardless
	 * of whether or not they have been modified.
	 *
	 * @return     Criteria The Criteria object containing value(s) for primary key(s).
	 */
	public function buildPkeyCriteria()
	{
		$criteria = new Criteria(TblleadsPeer::DATABASE_NAME);
		$criteria->add(TblleadsPeer::LEADID, $this->leadid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getLeadID();
	}

	/**
	 * Generic method to set the primary key (leadid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setLeadID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getLeadID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblleads (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setFirstName($this->firstname);
		$copyObj->setLastName($this->lastname);
		$copyObj->setEmailAddress($this->emailaddress);
		$copyObj->setHomePhone($this->homephone);
		$copyObj->setWorkPhone($this->workphone);
		$copyObj->setCellPhone($this->cellphone);
		$copyObj->setShippingAddress1($this->shippingaddress1);
		$copyObj->setShippingAddress2($this->shippingaddress2);
		$copyObj->setShippingCity($this->shippingcity);
		$copyObj->setShippingState($this->shippingstate);
		$copyObj->setShippingZip($this->shippingzip);
		$copyObj->setBillAddress1($this->billaddress1);
		$copyObj->setBillAddress2($this->billaddress2);
		$copyObj->setBillCity($this->billcity);
		$copyObj->setBillState($this->billstate);
		$copyObj->setBillZip($this->billzip);
		$copyObj->setCreatedDate($this->createddate);
		$copyObj->setIPAddress($this->ipaddress);
		$copyObj->setPublisherID($this->publisherid);
		$copyObj->setSubID($this->subid);
		$copyObj->setCompanyID($this->companyid);
		$copyObj->setClickID($this->clickid);
		$copyObj->setLandingPageID($this->landingpageid);
		$copyObj->setProductID($this->productid);
		$copyObj->setCampaignID($this->campaignid);
		$copyObj->setHealth($this->health);
		$copyObj->setReferCompanyID($this->refercompanyid);
		$copyObj->setShippingCountry($this->shippingcountry);
		$copyObj->setStatus($this->status);
		$copyObj->setStatusDate($this->statusdate);
		$copyObj->setCompanyName($this->companyname);
		$copyObj->setCSUserID($this->csuserid);
		$copyObj->setCloseUserID($this->closeuserid);
		$copyObj->setDisposition($this->disposition);
		$copyObj->setInitialDisposition($this->initialdisposition);
		$copyObj->setLastModifiedDate($this->lastmodifieddate);
		$copyObj->setPatientName($this->patientname);
		$copyObj->setPatientAge($this->patientage);
		$copyObj->setPatientDOB($this->patientdob);
		$copyObj->setPatientGender($this->patientgender);
		$copyObj->setInsuranceProvider($this->insuranceprovider);
		$copyObj->setMedications($this->medications);
		$copyObj->setDiagnosis($this->diagnosis);
		$copyObj->setBehaviors($this->behaviors);
		$copyObj->setPastTreatments($this->pasttreatments);
		$copyObj->setTreatmentResponse($this->treatmentresponse);
		$copyObj->setPastTrauma($this->pasttrauma);
		$copyObj->setIsAdopted($this->isadopted);
		$copyObj->setGrades($this->grades);
		$copyObj->setIsDrugUse($this->isdruguse);
		$copyObj->setIsSexuallyActive($this->issexuallyactive);
		$copyObj->setIsViolent($this->isviolent);
		$copyObj->setIsCourtOrdered($this->iscourtordered);
		$copyObj->setCriminalRecord($this->criminalrecord);
		$copyObj->setNextCourtDate($this->nextcourtdate);
		$copyObj->setLeadSource($this->leadsource);
		$copyObj->setFinancialStatus($this->financialstatus);
		$copyObj->setGoalAchieve($this->goalachieve);
		$copyObj->setDesiredTreatment($this->desiredtreatment);
		$copyObj->setBothParents($this->bothparents);
		$copyObj->setKnowChildRight($this->knowchildright);
		$copyObj->setGenderSpecific($this->genderspecific);
		$copyObj->setChristianProgram($this->christianprogram);
		$copyObj->setBestContact($this->bestcontact);
		$copyObj->setLeadPassword($this->leadpassword);
		$copyObj->setPassCode($this->passcode);
		$copyObj->setPassCodeDate($this->passcodedate);
		$copyObj->setInsuranceType($this->insurancetype);
		$copyObj->setWebsite($this->website);
		$copyObj->setIsBacklinked($this->isbacklinked);
		$copyObj->setBacklinkDate($this->backlinkdate);

		$copyObj->setNew(true);
		$copyObj->setLeadID(NULL); // this is a auto-increment column, so set to default value
	}

	/**
	 * Makes a copy of this object that will be inserted as a new row in table when saved.
	 * It creates a new object filling in the simple attributes, but skipping any primary
	 * keys that are defined for the table.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @return     Tblleads Clone of current object.
	 * @throws     PropelException
	 */
	public function copy($deepCopy = false)
	{
		// we use get_class(), because this might be a subclass
		$clazz = get_class($this);
		$copyObj = new $clazz();
		$this->copyInto($copyObj, $deepCopy);
		return $copyObj;
	}

	/**
	 * Returns a peer instance associated with this om.
	 *
	 * Since Peer classes are not to have any instance attributes, this method returns the
	 * same instance for all member of this class. The method could therefore
	 * be static, but this would prevent one from overriding the behavior.
	 *
	 * @return     TblleadsPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblleadsPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->leadid = null;
		$this->firstname = null;
		$this->lastname = null;
		$this->emailaddress = null;
		$this->homephone = null;
		$this->workphone = null;
		$this->cellphone = null;
		$this->shippingaddress1 = null;
		$this->shippingaddress2 = null;
		$this->shippingcity = null;
		$this->shippingstate = null;
		$this->shippingzip = null;
		$this->billaddress1 = null;
		$this->billaddress2 = null;
		$this->billcity = null;
		$this->billstate = null;
		$this->billzip = null;
		$this->createddate = null;
		$this->ipaddress = null;
		$this->publisherid = null;
		$this->subid = null;
		$this->companyid = null;
		$this->clickid = null;
		$this->landingpageid = null;
		$this->productid = null;
		$this->campaignid = null;
		$this->health = null;
		$this->refercompanyid = null;
		$this->shippingcountry = null;
		$this->status = null;
		$this->statusdate = null;
		$this->companyname = null;
		$this->csuserid = null;
		$this->closeuserid = null;
		$this->disposition = null;
		$this->initialdisposition = null;
		$this->lastmodifieddate = null;
		$this->patientname = null;
		$this->patientage = null;
		$this->patientdob = null;
		$this->patientgender = null;
		$this->insuranceprovider = null;
		$this->medications = null;
		$this->diagnosis = null;
		$this->behaviors = null;
		$this->pasttreatments = null;
		$this->treatmentresponse = null;
		$this->pasttrauma = null;
		$this->isadopted = null;
		$this->grades = null;
		$this->isdruguse = null;
		$this->issexuallyactive = null;
		$this->isviolent = null;
		$this->iscourtordered = null;
		$this->criminalrecord = null;
		$this->nextcourtdate = null;
		$this->leadsource = null;
		$this->financialstatus = null;
		$this->goalachieve = null;
		$this->desiredtreatment = null;
		$this->bothparents = null;
		$this->knowchildright = null;
		$this->genderspecific = null;
		$this->christianprogram = null;
		$this->bestcontact = null;
		$this->leadpassword = null;
		$this->passcode = null;
		$this->passcodedate = null;
		$this->insurancetype = null;
		$this->website = null;
		$this->isbacklinked = null;
		$this->backlinkdate = null;
		$this->alreadyInSave = false;
		$this->alreadyInValidation = false;
		$this->clearAllReferences();
		$this->applyDefaultValues();
		$this->resetModified();
		$this->setNew(true);
		$this->setDeleted(false);
	}

	/**
	 * Resets all collections of referencing foreign keys.
	 *
	 * This method is a user-space workaround for PHP's inability to garbage collect objects
	 * with circular references.  This is currently necessary when using Propel in certain
	 * daemon or large-volumne/high-memory operations.
	 *
	 * @param      boolean $deep Whether to also clear the references on all associated objects.
	 */
	public function clearAllReferences($deep = false)
	{
		if ($deep) {
		} // if ($deep)

	}

	/**
	 * Catches calls to virtual methods
	 */
	public function __call($name, $params)
	{
		if (preg_match('/get(\w+)/', $name, $matches)) {
			$virtualColumn = $matches[1];
			if ($this->hasVirtualColumn($virtualColumn)) {
				return $this->getVirtualColumn($virtualColumn);
			}
			// no lcfirst in php<5.3...
			$virtualColumn[0] = strtolower($virtualColumn[0]);
			if ($this->hasVirtualColumn($virtualColumn)) {
				return $this->getVirtualColumn($virtualColumn);
			}
		}
		return parent::__call($name, $params);
	}

} // BaseTblleads
