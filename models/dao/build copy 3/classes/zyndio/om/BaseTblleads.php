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
	 * The value for the sourceurl field.
	 * @var        string
	 */
	protected $sourceurl;

	/**
	 * The value for the source800num field.
	 * @var        string
	 */
	protected $source800num;

	/**
	 * The value for the ssn field.
	 * @var        string
	 */
	protected $ssn;

	/**
	 * The value for the expecttoenrolldate field.
	 * @var        string
	 */
	protected $expecttoenrolldate;

	/**
	 * The value for the ethinicity field.
	 * @var        string
	 */
	protected $ethinicity;

	/**
	 * The value for the height field.
	 * @var        string
	 */
	protected $height;

	/**
	 * The value for the weight field.
	 * @var        string
	 */
	protected $weight;

	/**
	 * The value for the eyecolor field.
	 * @var        string
	 */
	protected $eyecolor;

	/**
	 * The value for the haircolor field.
	 * @var        string
	 */
	protected $haircolor;

	/**
	 * The value for the shoesize field.
	 * @var        string
	 */
	protected $shoesize;

	/**
	 * The value for the shirtsize field.
	 * @var        string
	 */
	protected $shirtsize;

	/**
	 * The value for the waistsize field.
	 * @var        string
	 */
	protected $waistsize;

	/**
	 * The value for the schoolgrade field.
	 * @var        string
	 */
	protected $schoolgrade;

	/**
	 * The value for the religion field.
	 * @var        string
	 */
	protected $religion;

	/**
	 * The value for the ecname field.
	 * @var        string
	 */
	protected $ecname;

	/**
	 * The value for the ecrelationship field.
	 * @var        string
	 */
	protected $ecrelationship;

	/**
	 * The value for the ecphone field.
	 * @var        string
	 */
	protected $ecphone;

	/**
	 * The value for the ecaddress field.
	 * @var        string
	 */
	protected $ecaddress;

	/**
	 * The value for the eccity field.
	 * @var        string
	 */
	protected $eccity;

	/**
	 * The value for the ecstate field.
	 * @var        string
	 */
	protected $ecstate;

	/**
	 * The value for the eczip field.
	 * @var        string
	 */
	protected $eczip;

	/**
	 * The value for the guardrelationship field.
	 * @var        string
	 */
	protected $guardrelationship;

	/**
	 * The value for the guardname field.
	 * @var        string
	 */
	protected $guardname;

	/**
	 * The value for the guardaddress field.
	 * @var        string
	 */
	protected $guardaddress;

	/**
	 * The value for the guardcity field.
	 * @var        string
	 */
	protected $guardcity;

	/**
	 * The value for the guardstate field.
	 * @var        string
	 */
	protected $guardstate;

	/**
	 * The value for the guardzip field.
	 * @var        string
	 */
	protected $guardzip;

	/**
	 * The value for the guardhomephone field.
	 * @var        string
	 */
	protected $guardhomephone;

	/**
	 * The value for the guardmobilephone field.
	 * @var        string
	 */
	protected $guardmobilephone;

	/**
	 * The value for the guardemail field.
	 * @var        string
	 */
	protected $guardemail;

	/**
	 * The value for the guardfax field.
	 * @var        string
	 */
	protected $guardfax;

	/**
	 * The value for the guardmethod field.
	 * @var        string
	 */
	protected $guardmethod;

	/**
	 * The value for the guardsponsor field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $guardsponsor;

	/**
	 * The value for the guardlegalcust field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $guardlegalcust;

	/**
	 * The value for the guardphyscust field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $guardphyscust;

	/**
	 * The value for the guardec field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $guardec;

	/**
	 * The value for the guardpg field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $guardpg;

	/**
	 * The value for the guarddob field.
	 * @var        string
	 */
	protected $guarddob;

	/**
	 * The value for the guardssn field.
	 * @var        string
	 */
	protected $guardssn;

	/**
	 * The value for the guardjobtitle field.
	 * @var        string
	 */
	protected $guardjobtitle;

	/**
	 * The value for the guardemployer field.
	 * @var        string
	 */
	protected $guardemployer;

	/**
	 * The value for the guardworkphone field.
	 * @var        string
	 */
	protected $guardworkphone;

	/**
	 * The value for the guardworkemail field.
	 * @var        string
	 */
	protected $guardworkemail;

	/**
	 * The value for the guardworkfax field.
	 * @var        string
	 */
	protected $guardworkfax;

	/**
	 * The value for the guardreligion field.
	 * @var        string
	 */
	protected $guardreligion;

	/**
	 * The value for the guardreldesc field.
	 * @var        string
	 */
	protected $guardreldesc;

	/**
	 * The value for the howhear field.
	 * @var        string
	 */
	protected $howhear;

	/**
	 * The value for the refsource field.
	 * @var        string
	 */
	protected $refsource;

	/**
	 * The value for the refreason field.
	 * @var        string
	 */
	protected $refreason;

	/**
	 * The value for the preappfilepath field.
	 * @var        string
	 */
	protected $preappfilepath;

	/**
	 * The value for the externalid field.
	 * @var        string
	 */
	protected $externalid;

	/**
	 * The value for the childname field.
	 * @var        string
	 */
	protected $childname;

	/**
	 * The value for the monthlybudget field.
	 * @var        string
	 */
	protected $monthlybudget;

	/**
	 * The value for the servicesprefered field.
	 * @var        string
	 */
	protected $servicesprefered;

	/**
	 * The value for the insurancephone field.
	 * @var        string
	 */
	protected $insurancephone;

	/**
	 * The value for the insurancememberid field.
	 * @var        string
	 */
	protected $insurancememberid;

	/**
	 * The value for the insurancegroupid field.
	 * @var        string
	 */
	protected $insurancegroupid;

	/**
	 * The value for the insurancepolicyid field.
	 * @var        string
	 */
	protected $insurancepolicyid;

	/**
	 * The value for the inquiryreason field.
	 * @var        string
	 */
	protected $inquiryreason;

	/**
	 * The value for the isemergency field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isemergency;

	/**
	 * The value for the childreadinglevel field.
	 * @var        string
	 */
	protected $childreadinglevel;

	/**
	 * The value for the suicidal field.
	 * @var        string
	 */
	protected $suicidal;

	/**
	 * The value for the pastsuicidaldesc field.
	 * @var        string
	 */
	protected $pastsuicidaldesc;

	/**
	 * The value for the suicideattemptdesc field.
	 * @var        string
	 */
	protected $suicideattemptdesc;

	/**
	 * The value for the selfharmdesc field.
	 * @var        string
	 */
	protected $selfharmdesc;

	/**
	 * The value for the suicidedocnotes field.
	 * @var        string
	 */
	protected $suicidedocnotes;

	/**
	 * The value for the historyviolence field.
	 * @var        string
	 */
	protected $historyviolence;

	/**
	 * The value for the legaldesc field.
	 * @var        string
	 */
	protected $legaldesc;

	/**
	 * The value for the arresteddesc field.
	 * @var        string
	 */
	protected $arresteddesc;

	/**
	 * The value for the probationdesc field.
	 * @var        string
	 */
	protected $probationdesc;

	/**
	 * The value for the courtorderdesc field.
	 * @var        string
	 */
	protected $courtorderdesc;

	/**
	 * The value for the therapydesc field.
	 * @var        string
	 */
	protected $therapydesc;

	/**
	 * The value for the diagnosisdesc field.
	 * @var        string
	 */
	protected $diagnosisdesc;

	/**
	 * The value for the meddesc field.
	 * @var        string
	 */
	protected $meddesc;

	/**
	 * The value for the mentalillnessdesc field.
	 * @var        string
	 */
	protected $mentalillnessdesc;

	/**
	 * The value for the risktimeline field.
	 * @var        string
	 */
	protected $risktimeline;

	/**
	 * The value for the schoolhelp field.
	 * @var        string
	 */
	protected $schoolhelp;

	/**
	 * The value for the iepor504 field.
	 * @var        string
	 */
	protected $iepor504;

	/**
	 * The value for the areasrequiringhelp field.
	 * @var        string
	 */
	protected $areasrequiringhelp;

	/**
	 * The value for the isrunaway field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isrunaway;

	/**
	 * The value for the runawayoutcome field.
	 * @var        string
	 */
	protected $runawayoutcome;

	/**
	 * The value for the alcoholormarijuana field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $alcoholormarijuana;

	/**
	 * The value for the experimentorabuse field.
	 * @var        string
	 */
	protected $experimentorabuse;

	/**
	 * The value for the drughistory field.
	 * @var        string
	 */
	protected $drughistory;

	/**
	 * The value for the relhistory field.
	 * @var        string
	 */
	protected $relhistory;

	/**
	 * The value for the deviancehistory field.
	 * @var        string
	 */
	protected $deviancehistory;

	/**
	 * The value for the internethistory field.
	 * @var        string
	 */
	protected $internethistory;

	/**
	 * The value for the healthissues field.
	 * @var        string
	 */
	protected $healthissues;

	/**
	 * The value for the allergyhistory field.
	 * @var        string
	 */
	protected $allergyhistory;

	/**
	 * The value for the schoolontrack field.
	 * @var        string
	 */
	protected $schoolontrack;

	/**
	 * The value for the expelhistory field.
	 * @var        string
	 */
	protected $expelhistory;

	/**
	 * The value for the arsonhistory field.
	 * @var        string
	 */
	protected $arsonhistory;

	/**
	 * The value for the iq field.
	 * @var        string
	 */
	protected $iq;

	/**
	 * The value for the physicallimits field.
	 * @var        string
	 */
	protected $physicallimits;

	/**
	 * The value for the awareoftreatmentcosts field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $awareoftreatmentcosts;

	/**
	 * The value for the resourceplan field.
	 * @var        string
	 */
	protected $resourceplan;

	/**
	 * The value for the termsapproveddate field.
	 * @var        string
	 */
	protected $termsapproveddate;

	/**
	 * The value for the termsapprovedmethod field.
	 * @var        string
	 */
	protected $termsapprovedmethod;

	/**
	 * The value for the termsapprovedby field.
	 * @var        int
	 */
	protected $termsapprovedby;

	/**
	 * The value for the ismentalhealth field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $ismentalhealth;

	/**
	 * The value for the isdd field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isdd;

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
		$this->guardsponsor = 0;
		$this->guardlegalcust = 0;
		$this->guardphyscust = 0;
		$this->guardec = 0;
		$this->guardpg = 0;
		$this->isemergency = 0;
		$this->isrunaway = 0;
		$this->alcoholormarijuana = 0;
		$this->awareoftreatmentcosts = 0;
		$this->ismentalhealth = 0;
		$this->isdd = 0;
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
	 * Get the [sourceurl] column value.
	 * 
	 * @return     string
	 */
	public function getSourceURL()
	{
		return $this->sourceurl;
	}

	/**
	 * Get the [source800num] column value.
	 * 
	 * @return     string
	 */
	public function getSource800Num()
	{
		return $this->source800num;
	}

	/**
	 * Get the [ssn] column value.
	 * 
	 * @return     string
	 */
	public function getSSN()
	{
		return $this->ssn;
	}

	/**
	 * Get the [optionally formatted] temporal [expecttoenrolldate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getExpectToEnrollDate($format = 'Y-m-d H:i:s')
	{
		if ($this->expecttoenrolldate === null) {
			return null;
		}


		if ($this->expecttoenrolldate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->expecttoenrolldate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->expecttoenrolldate, true), $x);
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
	 * Get the [ethinicity] column value.
	 * 
	 * @return     string
	 */
	public function getEthinicity()
	{
		return $this->ethinicity;
	}

	/**
	 * Get the [height] column value.
	 * 
	 * @return     string
	 */
	public function getHeight()
	{
		return $this->height;
	}

	/**
	 * Get the [weight] column value.
	 * 
	 * @return     string
	 */
	public function getWeight()
	{
		return $this->weight;
	}

	/**
	 * Get the [eyecolor] column value.
	 * 
	 * @return     string
	 */
	public function getEyeColor()
	{
		return $this->eyecolor;
	}

	/**
	 * Get the [haircolor] column value.
	 * 
	 * @return     string
	 */
	public function getHairColor()
	{
		return $this->haircolor;
	}

	/**
	 * Get the [shoesize] column value.
	 * 
	 * @return     string
	 */
	public function getShoeSize()
	{
		return $this->shoesize;
	}

	/**
	 * Get the [shirtsize] column value.
	 * 
	 * @return     string
	 */
	public function getShirtSize()
	{
		return $this->shirtsize;
	}

	/**
	 * Get the [waistsize] column value.
	 * 
	 * @return     string
	 */
	public function getWaistSize()
	{
		return $this->waistsize;
	}

	/**
	 * Get the [schoolgrade] column value.
	 * 
	 * @return     string
	 */
	public function getSchoolGrade()
	{
		return $this->schoolgrade;
	}

	/**
	 * Get the [religion] column value.
	 * 
	 * @return     string
	 */
	public function getReligion()
	{
		return $this->religion;
	}

	/**
	 * Get the [ecname] column value.
	 * 
	 * @return     string
	 */
	public function getECName()
	{
		return $this->ecname;
	}

	/**
	 * Get the [ecrelationship] column value.
	 * 
	 * @return     string
	 */
	public function getECRelationship()
	{
		return $this->ecrelationship;
	}

	/**
	 * Get the [ecphone] column value.
	 * 
	 * @return     string
	 */
	public function getECPhone()
	{
		return $this->ecphone;
	}

	/**
	 * Get the [ecaddress] column value.
	 * 
	 * @return     string
	 */
	public function getECAddress()
	{
		return $this->ecaddress;
	}

	/**
	 * Get the [eccity] column value.
	 * 
	 * @return     string
	 */
	public function getECCity()
	{
		return $this->eccity;
	}

	/**
	 * Get the [ecstate] column value.
	 * 
	 * @return     string
	 */
	public function getECState()
	{
		return $this->ecstate;
	}

	/**
	 * Get the [eczip] column value.
	 * 
	 * @return     string
	 */
	public function getECZip()
	{
		return $this->eczip;
	}

	/**
	 * Get the [guardrelationship] column value.
	 * 
	 * @return     string
	 */
	public function getGuardRelationship()
	{
		return $this->guardrelationship;
	}

	/**
	 * Get the [guardname] column value.
	 * 
	 * @return     string
	 */
	public function getGuardName()
	{
		return $this->guardname;
	}

	/**
	 * Get the [guardaddress] column value.
	 * 
	 * @return     string
	 */
	public function getGuardAddress()
	{
		return $this->guardaddress;
	}

	/**
	 * Get the [guardcity] column value.
	 * 
	 * @return     string
	 */
	public function getGuardCity()
	{
		return $this->guardcity;
	}

	/**
	 * Get the [guardstate] column value.
	 * 
	 * @return     string
	 */
	public function getGuardState()
	{
		return $this->guardstate;
	}

	/**
	 * Get the [guardzip] column value.
	 * 
	 * @return     string
	 */
	public function getGuardZip()
	{
		return $this->guardzip;
	}

	/**
	 * Get the [guardhomephone] column value.
	 * 
	 * @return     string
	 */
	public function getGuardHomePhone()
	{
		return $this->guardhomephone;
	}

	/**
	 * Get the [guardmobilephone] column value.
	 * 
	 * @return     string
	 */
	public function getGuardMobilePhone()
	{
		return $this->guardmobilephone;
	}

	/**
	 * Get the [guardemail] column value.
	 * 
	 * @return     string
	 */
	public function getGuardEmail()
	{
		return $this->guardemail;
	}

	/**
	 * Get the [guardfax] column value.
	 * 
	 * @return     string
	 */
	public function getGuardFax()
	{
		return $this->guardfax;
	}

	/**
	 * Get the [guardmethod] column value.
	 * 
	 * @return     string
	 */
	public function getGuardMethod()
	{
		return $this->guardmethod;
	}

	/**
	 * Get the [guardsponsor] column value.
	 * 
	 * @return     int
	 */
	public function getGuardSponsor()
	{
		return $this->guardsponsor;
	}

	/**
	 * Get the [guardlegalcust] column value.
	 * 
	 * @return     int
	 */
	public function getGuardLegalCust()
	{
		return $this->guardlegalcust;
	}

	/**
	 * Get the [guardphyscust] column value.
	 * 
	 * @return     int
	 */
	public function getGuardPhysCust()
	{
		return $this->guardphyscust;
	}

	/**
	 * Get the [guardec] column value.
	 * 
	 * @return     int
	 */
	public function getGuardEC()
	{
		return $this->guardec;
	}

	/**
	 * Get the [guardpg] column value.
	 * 
	 * @return     int
	 */
	public function getGuardPG()
	{
		return $this->guardpg;
	}

	/**
	 * Get the [optionally formatted] temporal [guarddob] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getGuardDOB($format = 'Y-m-d H:i:s')
	{
		if ($this->guarddob === null) {
			return null;
		}


		if ($this->guarddob === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->guarddob);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->guarddob, true), $x);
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
	 * Get the [guardssn] column value.
	 * 
	 * @return     string
	 */
	public function getGuardSSN()
	{
		return $this->guardssn;
	}

	/**
	 * Get the [guardjobtitle] column value.
	 * 
	 * @return     string
	 */
	public function getGuardJobTitle()
	{
		return $this->guardjobtitle;
	}

	/**
	 * Get the [guardemployer] column value.
	 * 
	 * @return     string
	 */
	public function getGuardEmployer()
	{
		return $this->guardemployer;
	}

	/**
	 * Get the [guardworkphone] column value.
	 * 
	 * @return     string
	 */
	public function getGuardWorkPhone()
	{
		return $this->guardworkphone;
	}

	/**
	 * Get the [guardworkemail] column value.
	 * 
	 * @return     string
	 */
	public function getGuardWorkEmail()
	{
		return $this->guardworkemail;
	}

	/**
	 * Get the [guardworkfax] column value.
	 * 
	 * @return     string
	 */
	public function getGuardWorkFax()
	{
		return $this->guardworkfax;
	}

	/**
	 * Get the [guardreligion] column value.
	 * 
	 * @return     string
	 */
	public function getGuardReligion()
	{
		return $this->guardreligion;
	}

	/**
	 * Get the [guardreldesc] column value.
	 * 
	 * @return     string
	 */
	public function getGuardRelDesc()
	{
		return $this->guardreldesc;
	}

	/**
	 * Get the [howhear] column value.
	 * 
	 * @return     string
	 */
	public function getHowHear()
	{
		return $this->howhear;
	}

	/**
	 * Get the [refsource] column value.
	 * 
	 * @return     string
	 */
	public function getRefSource()
	{
		return $this->refsource;
	}

	/**
	 * Get the [refreason] column value.
	 * 
	 * @return     string
	 */
	public function getRefReason()
	{
		return $this->refreason;
	}

	/**
	 * Get the [preappfilepath] column value.
	 * 
	 * @return     string
	 */
	public function getPreAppFilePath()
	{
		return $this->preappfilepath;
	}

	/**
	 * Get the [externalid] column value.
	 * 
	 * @return     string
	 */
	public function getExternalID()
	{
		return $this->externalid;
	}

	/**
	 * Get the [childname] column value.
	 * 
	 * @return     string
	 */
	public function getChildName()
	{
		return $this->childname;
	}

	/**
	 * Get the [monthlybudget] column value.
	 * 
	 * @return     string
	 */
	public function getMonthlyBudget()
	{
		return $this->monthlybudget;
	}

	/**
	 * Get the [servicesprefered] column value.
	 * 
	 * @return     string
	 */
	public function getServicesPrefered()
	{
		return $this->servicesprefered;
	}

	/**
	 * Get the [insurancephone] column value.
	 * 
	 * @return     string
	 */
	public function getInsurancePhone()
	{
		return $this->insurancephone;
	}

	/**
	 * Get the [insurancememberid] column value.
	 * 
	 * @return     string
	 */
	public function getInsuranceMemberID()
	{
		return $this->insurancememberid;
	}

	/**
	 * Get the [insurancegroupid] column value.
	 * 
	 * @return     string
	 */
	public function getInsuranceGroupID()
	{
		return $this->insurancegroupid;
	}

	/**
	 * Get the [insurancepolicyid] column value.
	 * 
	 * @return     string
	 */
	public function getInsurancePolicyID()
	{
		return $this->insurancepolicyid;
	}

	/**
	 * Get the [inquiryreason] column value.
	 * 
	 * @return     string
	 */
	public function getInquiryReason()
	{
		return $this->inquiryreason;
	}

	/**
	 * Get the [isemergency] column value.
	 * 
	 * @return     int
	 */
	public function getIsEmergency()
	{
		return $this->isemergency;
	}

	/**
	 * Get the [childreadinglevel] column value.
	 * 
	 * @return     string
	 */
	public function getChildReadingLevel()
	{
		return $this->childreadinglevel;
	}

	/**
	 * Get the [suicidal] column value.
	 * 
	 * @return     string
	 */
	public function getSuicidal()
	{
		return $this->suicidal;
	}

	/**
	 * Get the [pastsuicidaldesc] column value.
	 * 
	 * @return     string
	 */
	public function getPastSuicidalDesc()
	{
		return $this->pastsuicidaldesc;
	}

	/**
	 * Get the [suicideattemptdesc] column value.
	 * 
	 * @return     string
	 */
	public function getSuicideAttemptDesc()
	{
		return $this->suicideattemptdesc;
	}

	/**
	 * Get the [selfharmdesc] column value.
	 * 
	 * @return     string
	 */
	public function getSelfHarmDesc()
	{
		return $this->selfharmdesc;
	}

	/**
	 * Get the [suicidedocnotes] column value.
	 * 
	 * @return     string
	 */
	public function getSuicideDocNotes()
	{
		return $this->suicidedocnotes;
	}

	/**
	 * Get the [historyviolence] column value.
	 * 
	 * @return     string
	 */
	public function getHistoryViolence()
	{
		return $this->historyviolence;
	}

	/**
	 * Get the [legaldesc] column value.
	 * 
	 * @return     string
	 */
	public function getLegalDesc()
	{
		return $this->legaldesc;
	}

	/**
	 * Get the [arresteddesc] column value.
	 * 
	 * @return     string
	 */
	public function getArrestedDesc()
	{
		return $this->arresteddesc;
	}

	/**
	 * Get the [probationdesc] column value.
	 * 
	 * @return     string
	 */
	public function getProbationDesc()
	{
		return $this->probationdesc;
	}

	/**
	 * Get the [courtorderdesc] column value.
	 * 
	 * @return     string
	 */
	public function getCourtOrderDesc()
	{
		return $this->courtorderdesc;
	}

	/**
	 * Get the [therapydesc] column value.
	 * 
	 * @return     string
	 */
	public function getTherapyDesc()
	{
		return $this->therapydesc;
	}

	/**
	 * Get the [diagnosisdesc] column value.
	 * 
	 * @return     string
	 */
	public function getDiagnosisDesc()
	{
		return $this->diagnosisdesc;
	}

	/**
	 * Get the [meddesc] column value.
	 * 
	 * @return     string
	 */
	public function getMedDesc()
	{
		return $this->meddesc;
	}

	/**
	 * Get the [mentalillnessdesc] column value.
	 * 
	 * @return     string
	 */
	public function getMentalIllnessDesc()
	{
		return $this->mentalillnessdesc;
	}

	/**
	 * Get the [risktimeline] column value.
	 * 
	 * @return     string
	 */
	public function getRiskTimeline()
	{
		return $this->risktimeline;
	}

	/**
	 * Get the [schoolhelp] column value.
	 * 
	 * @return     string
	 */
	public function getSchoolHelp()
	{
		return $this->schoolhelp;
	}

	/**
	 * Get the [iepor504] column value.
	 * 
	 * @return     string
	 */
	public function getIEPOr504()
	{
		return $this->iepor504;
	}

	/**
	 * Get the [areasrequiringhelp] column value.
	 * 
	 * @return     string
	 */
	public function getAreasRequiringHelp()
	{
		return $this->areasrequiringhelp;
	}

	/**
	 * Get the [isrunaway] column value.
	 * 
	 * @return     int
	 */
	public function getIsRunaway()
	{
		return $this->isrunaway;
	}

	/**
	 * Get the [runawayoutcome] column value.
	 * 
	 * @return     string
	 */
	public function getRunawayOutcome()
	{
		return $this->runawayoutcome;
	}

	/**
	 * Get the [alcoholormarijuana] column value.
	 * 
	 * @return     int
	 */
	public function getAlcoholOrMarijuana()
	{
		return $this->alcoholormarijuana;
	}

	/**
	 * Get the [experimentorabuse] column value.
	 * 
	 * @return     string
	 */
	public function getExperimentOrAbuse()
	{
		return $this->experimentorabuse;
	}

	/**
	 * Get the [drughistory] column value.
	 * 
	 * @return     string
	 */
	public function getDrugHistory()
	{
		return $this->drughistory;
	}

	/**
	 * Get the [relhistory] column value.
	 * 
	 * @return     string
	 */
	public function getRelHistory()
	{
		return $this->relhistory;
	}

	/**
	 * Get the [deviancehistory] column value.
	 * 
	 * @return     string
	 */
	public function getDevianceHistory()
	{
		return $this->deviancehistory;
	}

	/**
	 * Get the [internethistory] column value.
	 * 
	 * @return     string
	 */
	public function getInternetHistory()
	{
		return $this->internethistory;
	}

	/**
	 * Get the [healthissues] column value.
	 * 
	 * @return     string
	 */
	public function getHealthIssues()
	{
		return $this->healthissues;
	}

	/**
	 * Get the [allergyhistory] column value.
	 * 
	 * @return     string
	 */
	public function getAllergyHistory()
	{
		return $this->allergyhistory;
	}

	/**
	 * Get the [schoolontrack] column value.
	 * 
	 * @return     string
	 */
	public function getSchoolOnTrack()
	{
		return $this->schoolontrack;
	}

	/**
	 * Get the [expelhistory] column value.
	 * 
	 * @return     string
	 */
	public function getExpelHistory()
	{
		return $this->expelhistory;
	}

	/**
	 * Get the [arsonhistory] column value.
	 * 
	 * @return     string
	 */
	public function getArsonHistory()
	{
		return $this->arsonhistory;
	}

	/**
	 * Get the [iq] column value.
	 * 
	 * @return     string
	 */
	public function getIQ()
	{
		return $this->iq;
	}

	/**
	 * Get the [physicallimits] column value.
	 * 
	 * @return     string
	 */
	public function getPhysicalLimits()
	{
		return $this->physicallimits;
	}

	/**
	 * Get the [awareoftreatmentcosts] column value.
	 * 
	 * @return     int
	 */
	public function getAwareOfTreatmentCosts()
	{
		return $this->awareoftreatmentcosts;
	}

	/**
	 * Get the [resourceplan] column value.
	 * 
	 * @return     string
	 */
	public function getResourcePlan()
	{
		return $this->resourceplan;
	}

	/**
	 * Get the [optionally formatted] temporal [termsapproveddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getTermsApprovedDate($format = 'Y-m-d H:i:s')
	{
		if ($this->termsapproveddate === null) {
			return null;
		}


		if ($this->termsapproveddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->termsapproveddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->termsapproveddate, true), $x);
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
	 * Get the [termsapprovedmethod] column value.
	 * 
	 * @return     string
	 */
	public function getTermsApprovedMethod()
	{
		return $this->termsapprovedmethod;
	}

	/**
	 * Get the [termsapprovedby] column value.
	 * 
	 * @return     int
	 */
	public function getTermsApprovedBy()
	{
		return $this->termsapprovedby;
	}

	/**
	 * Get the [ismentalhealth] column value.
	 * 
	 * @return     int
	 */
	public function getIsMentalHealth()
	{
		return $this->ismentalhealth;
	}

	/**
	 * Get the [isdd] column value.
	 * 
	 * @return     int
	 */
	public function getIsDD()
	{
		return $this->isdd;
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
	 * Set the value of [sourceurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSourceURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->sourceurl !== $v) {
			$this->sourceurl = $v;
			$this->modifiedColumns[] = TblleadsPeer::SOURCEURL;
		}

		return $this;
	} // setSourceURL()

	/**
	 * Set the value of [source800num] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSource800Num($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->source800num !== $v) {
			$this->source800num = $v;
			$this->modifiedColumns[] = TblleadsPeer::SOURCE800NUM;
		}

		return $this;
	} // setSource800Num()

	/**
	 * Set the value of [ssn] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSSN($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ssn !== $v) {
			$this->ssn = $v;
			$this->modifiedColumns[] = TblleadsPeer::SSN;
		}

		return $this;
	} // setSSN()

	/**
	 * Sets the value of [expecttoenrolldate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setExpectToEnrollDate($v)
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

		if ( $this->expecttoenrolldate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->expecttoenrolldate !== null && $tmpDt = new DateTime($this->expecttoenrolldate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->expecttoenrolldate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblleadsPeer::EXPECTTOENROLLDATE;
			}
		} // if either are not null

		return $this;
	} // setExpectToEnrollDate()

	/**
	 * Set the value of [ethinicity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setEthinicity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ethinicity !== $v) {
			$this->ethinicity = $v;
			$this->modifiedColumns[] = TblleadsPeer::ETHINICITY;
		}

		return $this;
	} // setEthinicity()

	/**
	 * Set the value of [height] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setHeight($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->height !== $v) {
			$this->height = $v;
			$this->modifiedColumns[] = TblleadsPeer::HEIGHT;
		}

		return $this;
	} // setHeight()

	/**
	 * Set the value of [weight] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setWeight($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->weight !== $v) {
			$this->weight = $v;
			$this->modifiedColumns[] = TblleadsPeer::WEIGHT;
		}

		return $this;
	} // setWeight()

	/**
	 * Set the value of [eyecolor] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setEyeColor($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->eyecolor !== $v) {
			$this->eyecolor = $v;
			$this->modifiedColumns[] = TblleadsPeer::EYECOLOR;
		}

		return $this;
	} // setEyeColor()

	/**
	 * Set the value of [haircolor] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setHairColor($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->haircolor !== $v) {
			$this->haircolor = $v;
			$this->modifiedColumns[] = TblleadsPeer::HAIRCOLOR;
		}

		return $this;
	} // setHairColor()

	/**
	 * Set the value of [shoesize] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setShoeSize($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shoesize !== $v) {
			$this->shoesize = $v;
			$this->modifiedColumns[] = TblleadsPeer::SHOESIZE;
		}

		return $this;
	} // setShoeSize()

	/**
	 * Set the value of [shirtsize] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setShirtSize($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shirtsize !== $v) {
			$this->shirtsize = $v;
			$this->modifiedColumns[] = TblleadsPeer::SHIRTSIZE;
		}

		return $this;
	} // setShirtSize()

	/**
	 * Set the value of [waistsize] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setWaistSize($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->waistsize !== $v) {
			$this->waistsize = $v;
			$this->modifiedColumns[] = TblleadsPeer::WAISTSIZE;
		}

		return $this;
	} // setWaistSize()

	/**
	 * Set the value of [schoolgrade] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSchoolGrade($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->schoolgrade !== $v) {
			$this->schoolgrade = $v;
			$this->modifiedColumns[] = TblleadsPeer::SCHOOLGRADE;
		}

		return $this;
	} // setSchoolGrade()

	/**
	 * Set the value of [religion] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setReligion($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->religion !== $v) {
			$this->religion = $v;
			$this->modifiedColumns[] = TblleadsPeer::RELIGION;
		}

		return $this;
	} // setReligion()

	/**
	 * Set the value of [ecname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setECName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ecname !== $v) {
			$this->ecname = $v;
			$this->modifiedColumns[] = TblleadsPeer::ECNAME;
		}

		return $this;
	} // setECName()

	/**
	 * Set the value of [ecrelationship] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setECRelationship($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ecrelationship !== $v) {
			$this->ecrelationship = $v;
			$this->modifiedColumns[] = TblleadsPeer::ECRELATIONSHIP;
		}

		return $this;
	} // setECRelationship()

	/**
	 * Set the value of [ecphone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setECPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ecphone !== $v) {
			$this->ecphone = $v;
			$this->modifiedColumns[] = TblleadsPeer::ECPHONE;
		}

		return $this;
	} // setECPhone()

	/**
	 * Set the value of [ecaddress] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setECAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ecaddress !== $v) {
			$this->ecaddress = $v;
			$this->modifiedColumns[] = TblleadsPeer::ECADDRESS;
		}

		return $this;
	} // setECAddress()

	/**
	 * Set the value of [eccity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setECCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->eccity !== $v) {
			$this->eccity = $v;
			$this->modifiedColumns[] = TblleadsPeer::ECCITY;
		}

		return $this;
	} // setECCity()

	/**
	 * Set the value of [ecstate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setECState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ecstate !== $v) {
			$this->ecstate = $v;
			$this->modifiedColumns[] = TblleadsPeer::ECSTATE;
		}

		return $this;
	} // setECState()

	/**
	 * Set the value of [eczip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setECZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->eczip !== $v) {
			$this->eczip = $v;
			$this->modifiedColumns[] = TblleadsPeer::ECZIP;
		}

		return $this;
	} // setECZip()

	/**
	 * Set the value of [guardrelationship] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardRelationship($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardrelationship !== $v) {
			$this->guardrelationship = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDRELATIONSHIP;
		}

		return $this;
	} // setGuardRelationship()

	/**
	 * Set the value of [guardname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardname !== $v) {
			$this->guardname = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDNAME;
		}

		return $this;
	} // setGuardName()

	/**
	 * Set the value of [guardaddress] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardaddress !== $v) {
			$this->guardaddress = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDADDRESS;
		}

		return $this;
	} // setGuardAddress()

	/**
	 * Set the value of [guardcity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardcity !== $v) {
			$this->guardcity = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDCITY;
		}

		return $this;
	} // setGuardCity()

	/**
	 * Set the value of [guardstate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardstate !== $v) {
			$this->guardstate = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDSTATE;
		}

		return $this;
	} // setGuardState()

	/**
	 * Set the value of [guardzip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardzip !== $v) {
			$this->guardzip = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDZIP;
		}

		return $this;
	} // setGuardZip()

	/**
	 * Set the value of [guardhomephone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardHomePhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardhomephone !== $v) {
			$this->guardhomephone = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDHOMEPHONE;
		}

		return $this;
	} // setGuardHomePhone()

	/**
	 * Set the value of [guardmobilephone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardMobilePhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardmobilephone !== $v) {
			$this->guardmobilephone = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDMOBILEPHONE;
		}

		return $this;
	} // setGuardMobilePhone()

	/**
	 * Set the value of [guardemail] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardEmail($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardemail !== $v) {
			$this->guardemail = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDEMAIL;
		}

		return $this;
	} // setGuardEmail()

	/**
	 * Set the value of [guardfax] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardFax($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardfax !== $v) {
			$this->guardfax = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDFAX;
		}

		return $this;
	} // setGuardFax()

	/**
	 * Set the value of [guardmethod] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardMethod($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardmethod !== $v) {
			$this->guardmethod = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDMETHOD;
		}

		return $this;
	} // setGuardMethod()

	/**
	 * Set the value of [guardsponsor] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardSponsor($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->guardsponsor !== $v || $this->isNew()) {
			$this->guardsponsor = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDSPONSOR;
		}

		return $this;
	} // setGuardSponsor()

	/**
	 * Set the value of [guardlegalcust] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardLegalCust($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->guardlegalcust !== $v || $this->isNew()) {
			$this->guardlegalcust = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDLEGALCUST;
		}

		return $this;
	} // setGuardLegalCust()

	/**
	 * Set the value of [guardphyscust] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardPhysCust($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->guardphyscust !== $v || $this->isNew()) {
			$this->guardphyscust = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDPHYSCUST;
		}

		return $this;
	} // setGuardPhysCust()

	/**
	 * Set the value of [guardec] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardEC($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->guardec !== $v || $this->isNew()) {
			$this->guardec = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDEC;
		}

		return $this;
	} // setGuardEC()

	/**
	 * Set the value of [guardpg] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardPG($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->guardpg !== $v || $this->isNew()) {
			$this->guardpg = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDPG;
		}

		return $this;
	} // setGuardPG()

	/**
	 * Sets the value of [guarddob] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardDOB($v)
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

		if ( $this->guarddob !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->guarddob !== null && $tmpDt = new DateTime($this->guarddob)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->guarddob = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblleadsPeer::GUARDDOB;
			}
		} // if either are not null

		return $this;
	} // setGuardDOB()

	/**
	 * Set the value of [guardssn] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardSSN($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardssn !== $v) {
			$this->guardssn = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDSSN;
		}

		return $this;
	} // setGuardSSN()

	/**
	 * Set the value of [guardjobtitle] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardJobTitle($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardjobtitle !== $v) {
			$this->guardjobtitle = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDJOBTITLE;
		}

		return $this;
	} // setGuardJobTitle()

	/**
	 * Set the value of [guardemployer] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardEmployer($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardemployer !== $v) {
			$this->guardemployer = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDEMPLOYER;
		}

		return $this;
	} // setGuardEmployer()

	/**
	 * Set the value of [guardworkphone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardWorkPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardworkphone !== $v) {
			$this->guardworkphone = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDWORKPHONE;
		}

		return $this;
	} // setGuardWorkPhone()

	/**
	 * Set the value of [guardworkemail] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardWorkEmail($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardworkemail !== $v) {
			$this->guardworkemail = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDWORKEMAIL;
		}

		return $this;
	} // setGuardWorkEmail()

	/**
	 * Set the value of [guardworkfax] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardWorkFax($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardworkfax !== $v) {
			$this->guardworkfax = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDWORKFAX;
		}

		return $this;
	} // setGuardWorkFax()

	/**
	 * Set the value of [guardreligion] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardReligion($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardreligion !== $v) {
			$this->guardreligion = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDRELIGION;
		}

		return $this;
	} // setGuardReligion()

	/**
	 * Set the value of [guardreldesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setGuardRelDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guardreldesc !== $v) {
			$this->guardreldesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::GUARDRELDESC;
		}

		return $this;
	} // setGuardRelDesc()

	/**
	 * Set the value of [howhear] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setHowHear($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->howhear !== $v) {
			$this->howhear = $v;
			$this->modifiedColumns[] = TblleadsPeer::HOWHEAR;
		}

		return $this;
	} // setHowHear()

	/**
	 * Set the value of [refsource] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setRefSource($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->refsource !== $v) {
			$this->refsource = $v;
			$this->modifiedColumns[] = TblleadsPeer::REFSOURCE;
		}

		return $this;
	} // setRefSource()

	/**
	 * Set the value of [refreason] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setRefReason($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->refreason !== $v) {
			$this->refreason = $v;
			$this->modifiedColumns[] = TblleadsPeer::REFREASON;
		}

		return $this;
	} // setRefReason()

	/**
	 * Set the value of [preappfilepath] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPreAppFilePath($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->preappfilepath !== $v) {
			$this->preappfilepath = $v;
			$this->modifiedColumns[] = TblleadsPeer::PREAPPFILEPATH;
		}

		return $this;
	} // setPreAppFilePath()

	/**
	 * Set the value of [externalid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setExternalID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->externalid !== $v) {
			$this->externalid = $v;
			$this->modifiedColumns[] = TblleadsPeer::EXTERNALID;
		}

		return $this;
	} // setExternalID()

	/**
	 * Set the value of [childname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setChildName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->childname !== $v) {
			$this->childname = $v;
			$this->modifiedColumns[] = TblleadsPeer::CHILDNAME;
		}

		return $this;
	} // setChildName()

	/**
	 * Set the value of [monthlybudget] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setMonthlyBudget($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->monthlybudget !== $v) {
			$this->monthlybudget = $v;
			$this->modifiedColumns[] = TblleadsPeer::MONTHLYBUDGET;
		}

		return $this;
	} // setMonthlyBudget()

	/**
	 * Set the value of [servicesprefered] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setServicesPrefered($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->servicesprefered !== $v) {
			$this->servicesprefered = $v;
			$this->modifiedColumns[] = TblleadsPeer::SERVICESPREFERED;
		}

		return $this;
	} // setServicesPrefered()

	/**
	 * Set the value of [insurancephone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInsurancePhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->insurancephone !== $v) {
			$this->insurancephone = $v;
			$this->modifiedColumns[] = TblleadsPeer::INSURANCEPHONE;
		}

		return $this;
	} // setInsurancePhone()

	/**
	 * Set the value of [insurancememberid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInsuranceMemberID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->insurancememberid !== $v) {
			$this->insurancememberid = $v;
			$this->modifiedColumns[] = TblleadsPeer::INSURANCEMEMBERID;
		}

		return $this;
	} // setInsuranceMemberID()

	/**
	 * Set the value of [insurancegroupid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInsuranceGroupID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->insurancegroupid !== $v) {
			$this->insurancegroupid = $v;
			$this->modifiedColumns[] = TblleadsPeer::INSURANCEGROUPID;
		}

		return $this;
	} // setInsuranceGroupID()

	/**
	 * Set the value of [insurancepolicyid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInsurancePolicyID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->insurancepolicyid !== $v) {
			$this->insurancepolicyid = $v;
			$this->modifiedColumns[] = TblleadsPeer::INSURANCEPOLICYID;
		}

		return $this;
	} // setInsurancePolicyID()

	/**
	 * Set the value of [inquiryreason] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInquiryReason($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->inquiryreason !== $v) {
			$this->inquiryreason = $v;
			$this->modifiedColumns[] = TblleadsPeer::INQUIRYREASON;
		}

		return $this;
	} // setInquiryReason()

	/**
	 * Set the value of [isemergency] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsEmergency($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isemergency !== $v || $this->isNew()) {
			$this->isemergency = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISEMERGENCY;
		}

		return $this;
	} // setIsEmergency()

	/**
	 * Set the value of [childreadinglevel] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setChildReadingLevel($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->childreadinglevel !== $v) {
			$this->childreadinglevel = $v;
			$this->modifiedColumns[] = TblleadsPeer::CHILDREADINGLEVEL;
		}

		return $this;
	} // setChildReadingLevel()

	/**
	 * Set the value of [suicidal] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSuicidal($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->suicidal !== $v) {
			$this->suicidal = $v;
			$this->modifiedColumns[] = TblleadsPeer::SUICIDAL;
		}

		return $this;
	} // setSuicidal()

	/**
	 * Set the value of [pastsuicidaldesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPastSuicidalDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pastsuicidaldesc !== $v) {
			$this->pastsuicidaldesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::PASTSUICIDALDESC;
		}

		return $this;
	} // setPastSuicidalDesc()

	/**
	 * Set the value of [suicideattemptdesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSuicideAttemptDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->suicideattemptdesc !== $v) {
			$this->suicideattemptdesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::SUICIDEATTEMPTDESC;
		}

		return $this;
	} // setSuicideAttemptDesc()

	/**
	 * Set the value of [selfharmdesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSelfHarmDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->selfharmdesc !== $v) {
			$this->selfharmdesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::SELFHARMDESC;
		}

		return $this;
	} // setSelfHarmDesc()

	/**
	 * Set the value of [suicidedocnotes] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSuicideDocNotes($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->suicidedocnotes !== $v) {
			$this->suicidedocnotes = $v;
			$this->modifiedColumns[] = TblleadsPeer::SUICIDEDOCNOTES;
		}

		return $this;
	} // setSuicideDocNotes()

	/**
	 * Set the value of [historyviolence] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setHistoryViolence($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->historyviolence !== $v) {
			$this->historyviolence = $v;
			$this->modifiedColumns[] = TblleadsPeer::HISTORYVIOLENCE;
		}

		return $this;
	} // setHistoryViolence()

	/**
	 * Set the value of [legaldesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setLegalDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->legaldesc !== $v) {
			$this->legaldesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::LEGALDESC;
		}

		return $this;
	} // setLegalDesc()

	/**
	 * Set the value of [arresteddesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setArrestedDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->arresteddesc !== $v) {
			$this->arresteddesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::ARRESTEDDESC;
		}

		return $this;
	} // setArrestedDesc()

	/**
	 * Set the value of [probationdesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setProbationDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->probationdesc !== $v) {
			$this->probationdesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::PROBATIONDESC;
		}

		return $this;
	} // setProbationDesc()

	/**
	 * Set the value of [courtorderdesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setCourtOrderDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->courtorderdesc !== $v) {
			$this->courtorderdesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::COURTORDERDESC;
		}

		return $this;
	} // setCourtOrderDesc()

	/**
	 * Set the value of [therapydesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setTherapyDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->therapydesc !== $v) {
			$this->therapydesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::THERAPYDESC;
		}

		return $this;
	} // setTherapyDesc()

	/**
	 * Set the value of [diagnosisdesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setDiagnosisDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->diagnosisdesc !== $v) {
			$this->diagnosisdesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::DIAGNOSISDESC;
		}

		return $this;
	} // setDiagnosisDesc()

	/**
	 * Set the value of [meddesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setMedDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->meddesc !== $v) {
			$this->meddesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::MEDDESC;
		}

		return $this;
	} // setMedDesc()

	/**
	 * Set the value of [mentalillnessdesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setMentalIllnessDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->mentalillnessdesc !== $v) {
			$this->mentalillnessdesc = $v;
			$this->modifiedColumns[] = TblleadsPeer::MENTALILLNESSDESC;
		}

		return $this;
	} // setMentalIllnessDesc()

	/**
	 * Set the value of [risktimeline] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setRiskTimeline($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->risktimeline !== $v) {
			$this->risktimeline = $v;
			$this->modifiedColumns[] = TblleadsPeer::RISKTIMELINE;
		}

		return $this;
	} // setRiskTimeline()

	/**
	 * Set the value of [schoolhelp] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSchoolHelp($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->schoolhelp !== $v) {
			$this->schoolhelp = $v;
			$this->modifiedColumns[] = TblleadsPeer::SCHOOLHELP;
		}

		return $this;
	} // setSchoolHelp()

	/**
	 * Set the value of [iepor504] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIEPOr504($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->iepor504 !== $v) {
			$this->iepor504 = $v;
			$this->modifiedColumns[] = TblleadsPeer::IEPOR504;
		}

		return $this;
	} // setIEPOr504()

	/**
	 * Set the value of [areasrequiringhelp] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setAreasRequiringHelp($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->areasrequiringhelp !== $v) {
			$this->areasrequiringhelp = $v;
			$this->modifiedColumns[] = TblleadsPeer::AREASREQUIRINGHELP;
		}

		return $this;
	} // setAreasRequiringHelp()

	/**
	 * Set the value of [isrunaway] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsRunaway($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isrunaway !== $v || $this->isNew()) {
			$this->isrunaway = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISRUNAWAY;
		}

		return $this;
	} // setIsRunaway()

	/**
	 * Set the value of [runawayoutcome] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setRunawayOutcome($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->runawayoutcome !== $v) {
			$this->runawayoutcome = $v;
			$this->modifiedColumns[] = TblleadsPeer::RUNAWAYOUTCOME;
		}

		return $this;
	} // setRunawayOutcome()

	/**
	 * Set the value of [alcoholormarijuana] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setAlcoholOrMarijuana($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->alcoholormarijuana !== $v || $this->isNew()) {
			$this->alcoholormarijuana = $v;
			$this->modifiedColumns[] = TblleadsPeer::ALCOHOLORMARIJUANA;
		}

		return $this;
	} // setAlcoholOrMarijuana()

	/**
	 * Set the value of [experimentorabuse] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setExperimentOrAbuse($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->experimentorabuse !== $v) {
			$this->experimentorabuse = $v;
			$this->modifiedColumns[] = TblleadsPeer::EXPERIMENTORABUSE;
		}

		return $this;
	} // setExperimentOrAbuse()

	/**
	 * Set the value of [drughistory] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setDrugHistory($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->drughistory !== $v) {
			$this->drughistory = $v;
			$this->modifiedColumns[] = TblleadsPeer::DRUGHISTORY;
		}

		return $this;
	} // setDrugHistory()

	/**
	 * Set the value of [relhistory] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setRelHistory($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->relhistory !== $v) {
			$this->relhistory = $v;
			$this->modifiedColumns[] = TblleadsPeer::RELHISTORY;
		}

		return $this;
	} // setRelHistory()

	/**
	 * Set the value of [deviancehistory] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setDevianceHistory($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->deviancehistory !== $v) {
			$this->deviancehistory = $v;
			$this->modifiedColumns[] = TblleadsPeer::DEVIANCEHISTORY;
		}

		return $this;
	} // setDevianceHistory()

	/**
	 * Set the value of [internethistory] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setInternetHistory($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->internethistory !== $v) {
			$this->internethistory = $v;
			$this->modifiedColumns[] = TblleadsPeer::INTERNETHISTORY;
		}

		return $this;
	} // setInternetHistory()

	/**
	 * Set the value of [healthissues] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setHealthIssues($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->healthissues !== $v) {
			$this->healthissues = $v;
			$this->modifiedColumns[] = TblleadsPeer::HEALTHISSUES;
		}

		return $this;
	} // setHealthIssues()

	/**
	 * Set the value of [allergyhistory] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setAllergyHistory($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->allergyhistory !== $v) {
			$this->allergyhistory = $v;
			$this->modifiedColumns[] = TblleadsPeer::ALLERGYHISTORY;
		}

		return $this;
	} // setAllergyHistory()

	/**
	 * Set the value of [schoolontrack] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setSchoolOnTrack($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->schoolontrack !== $v) {
			$this->schoolontrack = $v;
			$this->modifiedColumns[] = TblleadsPeer::SCHOOLONTRACK;
		}

		return $this;
	} // setSchoolOnTrack()

	/**
	 * Set the value of [expelhistory] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setExpelHistory($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->expelhistory !== $v) {
			$this->expelhistory = $v;
			$this->modifiedColumns[] = TblleadsPeer::EXPELHISTORY;
		}

		return $this;
	} // setExpelHistory()

	/**
	 * Set the value of [arsonhistory] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setArsonHistory($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->arsonhistory !== $v) {
			$this->arsonhistory = $v;
			$this->modifiedColumns[] = TblleadsPeer::ARSONHISTORY;
		}

		return $this;
	} // setArsonHistory()

	/**
	 * Set the value of [iq] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIQ($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->iq !== $v) {
			$this->iq = $v;
			$this->modifiedColumns[] = TblleadsPeer::IQ;
		}

		return $this;
	} // setIQ()

	/**
	 * Set the value of [physicallimits] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setPhysicalLimits($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->physicallimits !== $v) {
			$this->physicallimits = $v;
			$this->modifiedColumns[] = TblleadsPeer::PHYSICALLIMITS;
		}

		return $this;
	} // setPhysicalLimits()

	/**
	 * Set the value of [awareoftreatmentcosts] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setAwareOfTreatmentCosts($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->awareoftreatmentcosts !== $v || $this->isNew()) {
			$this->awareoftreatmentcosts = $v;
			$this->modifiedColumns[] = TblleadsPeer::AWAREOFTREATMENTCOSTS;
		}

		return $this;
	} // setAwareOfTreatmentCosts()

	/**
	 * Set the value of [resourceplan] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setResourcePlan($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->resourceplan !== $v) {
			$this->resourceplan = $v;
			$this->modifiedColumns[] = TblleadsPeer::RESOURCEPLAN;
		}

		return $this;
	} // setResourcePlan()

	/**
	 * Sets the value of [termsapproveddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setTermsApprovedDate($v)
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

		if ( $this->termsapproveddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->termsapproveddate !== null && $tmpDt = new DateTime($this->termsapproveddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->termsapproveddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblleadsPeer::TERMSAPPROVEDDATE;
			}
		} // if either are not null

		return $this;
	} // setTermsApprovedDate()

	/**
	 * Set the value of [termsapprovedmethod] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setTermsApprovedMethod($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->termsapprovedmethod !== $v) {
			$this->termsapprovedmethod = $v;
			$this->modifiedColumns[] = TblleadsPeer::TERMSAPPROVEDMETHOD;
		}

		return $this;
	} // setTermsApprovedMethod()

	/**
	 * Set the value of [termsapprovedby] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setTermsApprovedBy($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->termsapprovedby !== $v) {
			$this->termsapprovedby = $v;
			$this->modifiedColumns[] = TblleadsPeer::TERMSAPPROVEDBY;
		}

		return $this;
	} // setTermsApprovedBy()

	/**
	 * Set the value of [ismentalhealth] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsMentalHealth($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ismentalhealth !== $v || $this->isNew()) {
			$this->ismentalhealth = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISMENTALHEALTH;
		}

		return $this;
	} // setIsMentalHealth()

	/**
	 * Set the value of [isdd] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblleads The current object (for fluent API support)
	 */
	public function setIsDD($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isdd !== $v || $this->isNew()) {
			$this->isdd = $v;
			$this->modifiedColumns[] = TblleadsPeer::ISDD;
		}

		return $this;
	} // setIsDD()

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

			if ($this->guardsponsor !== 0) {
				return false;
			}

			if ($this->guardlegalcust !== 0) {
				return false;
			}

			if ($this->guardphyscust !== 0) {
				return false;
			}

			if ($this->guardec !== 0) {
				return false;
			}

			if ($this->guardpg !== 0) {
				return false;
			}

			if ($this->isemergency !== 0) {
				return false;
			}

			if ($this->isrunaway !== 0) {
				return false;
			}

			if ($this->alcoholormarijuana !== 0) {
				return false;
			}

			if ($this->awareoftreatmentcosts !== 0) {
				return false;
			}

			if ($this->ismentalhealth !== 0) {
				return false;
			}

			if ($this->isdd !== 0) {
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
			$this->sourceurl = ($row[$startcol + 72] !== null) ? (string) $row[$startcol + 72] : null;
			$this->source800num = ($row[$startcol + 73] !== null) ? (string) $row[$startcol + 73] : null;
			$this->ssn = ($row[$startcol + 74] !== null) ? (string) $row[$startcol + 74] : null;
			$this->expecttoenrolldate = ($row[$startcol + 75] !== null) ? (string) $row[$startcol + 75] : null;
			$this->ethinicity = ($row[$startcol + 76] !== null) ? (string) $row[$startcol + 76] : null;
			$this->height = ($row[$startcol + 77] !== null) ? (string) $row[$startcol + 77] : null;
			$this->weight = ($row[$startcol + 78] !== null) ? (string) $row[$startcol + 78] : null;
			$this->eyecolor = ($row[$startcol + 79] !== null) ? (string) $row[$startcol + 79] : null;
			$this->haircolor = ($row[$startcol + 80] !== null) ? (string) $row[$startcol + 80] : null;
			$this->shoesize = ($row[$startcol + 81] !== null) ? (string) $row[$startcol + 81] : null;
			$this->shirtsize = ($row[$startcol + 82] !== null) ? (string) $row[$startcol + 82] : null;
			$this->waistsize = ($row[$startcol + 83] !== null) ? (string) $row[$startcol + 83] : null;
			$this->schoolgrade = ($row[$startcol + 84] !== null) ? (string) $row[$startcol + 84] : null;
			$this->religion = ($row[$startcol + 85] !== null) ? (string) $row[$startcol + 85] : null;
			$this->ecname = ($row[$startcol + 86] !== null) ? (string) $row[$startcol + 86] : null;
			$this->ecrelationship = ($row[$startcol + 87] !== null) ? (string) $row[$startcol + 87] : null;
			$this->ecphone = ($row[$startcol + 88] !== null) ? (string) $row[$startcol + 88] : null;
			$this->ecaddress = ($row[$startcol + 89] !== null) ? (string) $row[$startcol + 89] : null;
			$this->eccity = ($row[$startcol + 90] !== null) ? (string) $row[$startcol + 90] : null;
			$this->ecstate = ($row[$startcol + 91] !== null) ? (string) $row[$startcol + 91] : null;
			$this->eczip = ($row[$startcol + 92] !== null) ? (string) $row[$startcol + 92] : null;
			$this->guardrelationship = ($row[$startcol + 93] !== null) ? (string) $row[$startcol + 93] : null;
			$this->guardname = ($row[$startcol + 94] !== null) ? (string) $row[$startcol + 94] : null;
			$this->guardaddress = ($row[$startcol + 95] !== null) ? (string) $row[$startcol + 95] : null;
			$this->guardcity = ($row[$startcol + 96] !== null) ? (string) $row[$startcol + 96] : null;
			$this->guardstate = ($row[$startcol + 97] !== null) ? (string) $row[$startcol + 97] : null;
			$this->guardzip = ($row[$startcol + 98] !== null) ? (string) $row[$startcol + 98] : null;
			$this->guardhomephone = ($row[$startcol + 99] !== null) ? (string) $row[$startcol + 99] : null;
			$this->guardmobilephone = ($row[$startcol + 100] !== null) ? (string) $row[$startcol + 100] : null;
			$this->guardemail = ($row[$startcol + 101] !== null) ? (string) $row[$startcol + 101] : null;
			$this->guardfax = ($row[$startcol + 102] !== null) ? (string) $row[$startcol + 102] : null;
			$this->guardmethod = ($row[$startcol + 103] !== null) ? (string) $row[$startcol + 103] : null;
			$this->guardsponsor = ($row[$startcol + 104] !== null) ? (int) $row[$startcol + 104] : null;
			$this->guardlegalcust = ($row[$startcol + 105] !== null) ? (int) $row[$startcol + 105] : null;
			$this->guardphyscust = ($row[$startcol + 106] !== null) ? (int) $row[$startcol + 106] : null;
			$this->guardec = ($row[$startcol + 107] !== null) ? (int) $row[$startcol + 107] : null;
			$this->guardpg = ($row[$startcol + 108] !== null) ? (int) $row[$startcol + 108] : null;
			$this->guarddob = ($row[$startcol + 109] !== null) ? (string) $row[$startcol + 109] : null;
			$this->guardssn = ($row[$startcol + 110] !== null) ? (string) $row[$startcol + 110] : null;
			$this->guardjobtitle = ($row[$startcol + 111] !== null) ? (string) $row[$startcol + 111] : null;
			$this->guardemployer = ($row[$startcol + 112] !== null) ? (string) $row[$startcol + 112] : null;
			$this->guardworkphone = ($row[$startcol + 113] !== null) ? (string) $row[$startcol + 113] : null;
			$this->guardworkemail = ($row[$startcol + 114] !== null) ? (string) $row[$startcol + 114] : null;
			$this->guardworkfax = ($row[$startcol + 115] !== null) ? (string) $row[$startcol + 115] : null;
			$this->guardreligion = ($row[$startcol + 116] !== null) ? (string) $row[$startcol + 116] : null;
			$this->guardreldesc = ($row[$startcol + 117] !== null) ? (string) $row[$startcol + 117] : null;
			$this->howhear = ($row[$startcol + 118] !== null) ? (string) $row[$startcol + 118] : null;
			$this->refsource = ($row[$startcol + 119] !== null) ? (string) $row[$startcol + 119] : null;
			$this->refreason = ($row[$startcol + 120] !== null) ? (string) $row[$startcol + 120] : null;
			$this->preappfilepath = ($row[$startcol + 121] !== null) ? (string) $row[$startcol + 121] : null;
			$this->externalid = ($row[$startcol + 122] !== null) ? (string) $row[$startcol + 122] : null;
			$this->childname = ($row[$startcol + 123] !== null) ? (string) $row[$startcol + 123] : null;
			$this->monthlybudget = ($row[$startcol + 124] !== null) ? (string) $row[$startcol + 124] : null;
			$this->servicesprefered = ($row[$startcol + 125] !== null) ? (string) $row[$startcol + 125] : null;
			$this->insurancephone = ($row[$startcol + 126] !== null) ? (string) $row[$startcol + 126] : null;
			$this->insurancememberid = ($row[$startcol + 127] !== null) ? (string) $row[$startcol + 127] : null;
			$this->insurancegroupid = ($row[$startcol + 128] !== null) ? (string) $row[$startcol + 128] : null;
			$this->insurancepolicyid = ($row[$startcol + 129] !== null) ? (string) $row[$startcol + 129] : null;
			$this->inquiryreason = ($row[$startcol + 130] !== null) ? (string) $row[$startcol + 130] : null;
			$this->isemergency = ($row[$startcol + 131] !== null) ? (int) $row[$startcol + 131] : null;
			$this->childreadinglevel = ($row[$startcol + 132] !== null) ? (string) $row[$startcol + 132] : null;
			$this->suicidal = ($row[$startcol + 133] !== null) ? (string) $row[$startcol + 133] : null;
			$this->pastsuicidaldesc = ($row[$startcol + 134] !== null) ? (string) $row[$startcol + 134] : null;
			$this->suicideattemptdesc = ($row[$startcol + 135] !== null) ? (string) $row[$startcol + 135] : null;
			$this->selfharmdesc = ($row[$startcol + 136] !== null) ? (string) $row[$startcol + 136] : null;
			$this->suicidedocnotes = ($row[$startcol + 137] !== null) ? (string) $row[$startcol + 137] : null;
			$this->historyviolence = ($row[$startcol + 138] !== null) ? (string) $row[$startcol + 138] : null;
			$this->legaldesc = ($row[$startcol + 139] !== null) ? (string) $row[$startcol + 139] : null;
			$this->arresteddesc = ($row[$startcol + 140] !== null) ? (string) $row[$startcol + 140] : null;
			$this->probationdesc = ($row[$startcol + 141] !== null) ? (string) $row[$startcol + 141] : null;
			$this->courtorderdesc = ($row[$startcol + 142] !== null) ? (string) $row[$startcol + 142] : null;
			$this->therapydesc = ($row[$startcol + 143] !== null) ? (string) $row[$startcol + 143] : null;
			$this->diagnosisdesc = ($row[$startcol + 144] !== null) ? (string) $row[$startcol + 144] : null;
			$this->meddesc = ($row[$startcol + 145] !== null) ? (string) $row[$startcol + 145] : null;
			$this->mentalillnessdesc = ($row[$startcol + 146] !== null) ? (string) $row[$startcol + 146] : null;
			$this->risktimeline = ($row[$startcol + 147] !== null) ? (string) $row[$startcol + 147] : null;
			$this->schoolhelp = ($row[$startcol + 148] !== null) ? (string) $row[$startcol + 148] : null;
			$this->iepor504 = ($row[$startcol + 149] !== null) ? (string) $row[$startcol + 149] : null;
			$this->areasrequiringhelp = ($row[$startcol + 150] !== null) ? (string) $row[$startcol + 150] : null;
			$this->isrunaway = ($row[$startcol + 151] !== null) ? (int) $row[$startcol + 151] : null;
			$this->runawayoutcome = ($row[$startcol + 152] !== null) ? (string) $row[$startcol + 152] : null;
			$this->alcoholormarijuana = ($row[$startcol + 153] !== null) ? (int) $row[$startcol + 153] : null;
			$this->experimentorabuse = ($row[$startcol + 154] !== null) ? (string) $row[$startcol + 154] : null;
			$this->drughistory = ($row[$startcol + 155] !== null) ? (string) $row[$startcol + 155] : null;
			$this->relhistory = ($row[$startcol + 156] !== null) ? (string) $row[$startcol + 156] : null;
			$this->deviancehistory = ($row[$startcol + 157] !== null) ? (string) $row[$startcol + 157] : null;
			$this->internethistory = ($row[$startcol + 158] !== null) ? (string) $row[$startcol + 158] : null;
			$this->healthissues = ($row[$startcol + 159] !== null) ? (string) $row[$startcol + 159] : null;
			$this->allergyhistory = ($row[$startcol + 160] !== null) ? (string) $row[$startcol + 160] : null;
			$this->schoolontrack = ($row[$startcol + 161] !== null) ? (string) $row[$startcol + 161] : null;
			$this->expelhistory = ($row[$startcol + 162] !== null) ? (string) $row[$startcol + 162] : null;
			$this->arsonhistory = ($row[$startcol + 163] !== null) ? (string) $row[$startcol + 163] : null;
			$this->iq = ($row[$startcol + 164] !== null) ? (string) $row[$startcol + 164] : null;
			$this->physicallimits = ($row[$startcol + 165] !== null) ? (string) $row[$startcol + 165] : null;
			$this->awareoftreatmentcosts = ($row[$startcol + 166] !== null) ? (int) $row[$startcol + 166] : null;
			$this->resourceplan = ($row[$startcol + 167] !== null) ? (string) $row[$startcol + 167] : null;
			$this->termsapproveddate = ($row[$startcol + 168] !== null) ? (string) $row[$startcol + 168] : null;
			$this->termsapprovedmethod = ($row[$startcol + 169] !== null) ? (string) $row[$startcol + 169] : null;
			$this->termsapprovedby = ($row[$startcol + 170] !== null) ? (int) $row[$startcol + 170] : null;
			$this->ismentalhealth = ($row[$startcol + 171] !== null) ? (int) $row[$startcol + 171] : null;
			$this->isdd = ($row[$startcol + 172] !== null) ? (int) $row[$startcol + 172] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 173; // 173 = TblleadsPeer::NUM_COLUMNS - TblleadsPeer::NUM_LAZY_LOAD_COLUMNS).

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
			case 72:
				return $this->getSourceURL();
				break;
			case 73:
				return $this->getSource800Num();
				break;
			case 74:
				return $this->getSSN();
				break;
			case 75:
				return $this->getExpectToEnrollDate();
				break;
			case 76:
				return $this->getEthinicity();
				break;
			case 77:
				return $this->getHeight();
				break;
			case 78:
				return $this->getWeight();
				break;
			case 79:
				return $this->getEyeColor();
				break;
			case 80:
				return $this->getHairColor();
				break;
			case 81:
				return $this->getShoeSize();
				break;
			case 82:
				return $this->getShirtSize();
				break;
			case 83:
				return $this->getWaistSize();
				break;
			case 84:
				return $this->getSchoolGrade();
				break;
			case 85:
				return $this->getReligion();
				break;
			case 86:
				return $this->getECName();
				break;
			case 87:
				return $this->getECRelationship();
				break;
			case 88:
				return $this->getECPhone();
				break;
			case 89:
				return $this->getECAddress();
				break;
			case 90:
				return $this->getECCity();
				break;
			case 91:
				return $this->getECState();
				break;
			case 92:
				return $this->getECZip();
				break;
			case 93:
				return $this->getGuardRelationship();
				break;
			case 94:
				return $this->getGuardName();
				break;
			case 95:
				return $this->getGuardAddress();
				break;
			case 96:
				return $this->getGuardCity();
				break;
			case 97:
				return $this->getGuardState();
				break;
			case 98:
				return $this->getGuardZip();
				break;
			case 99:
				return $this->getGuardHomePhone();
				break;
			case 100:
				return $this->getGuardMobilePhone();
				break;
			case 101:
				return $this->getGuardEmail();
				break;
			case 102:
				return $this->getGuardFax();
				break;
			case 103:
				return $this->getGuardMethod();
				break;
			case 104:
				return $this->getGuardSponsor();
				break;
			case 105:
				return $this->getGuardLegalCust();
				break;
			case 106:
				return $this->getGuardPhysCust();
				break;
			case 107:
				return $this->getGuardEC();
				break;
			case 108:
				return $this->getGuardPG();
				break;
			case 109:
				return $this->getGuardDOB();
				break;
			case 110:
				return $this->getGuardSSN();
				break;
			case 111:
				return $this->getGuardJobTitle();
				break;
			case 112:
				return $this->getGuardEmployer();
				break;
			case 113:
				return $this->getGuardWorkPhone();
				break;
			case 114:
				return $this->getGuardWorkEmail();
				break;
			case 115:
				return $this->getGuardWorkFax();
				break;
			case 116:
				return $this->getGuardReligion();
				break;
			case 117:
				return $this->getGuardRelDesc();
				break;
			case 118:
				return $this->getHowHear();
				break;
			case 119:
				return $this->getRefSource();
				break;
			case 120:
				return $this->getRefReason();
				break;
			case 121:
				return $this->getPreAppFilePath();
				break;
			case 122:
				return $this->getExternalID();
				break;
			case 123:
				return $this->getChildName();
				break;
			case 124:
				return $this->getMonthlyBudget();
				break;
			case 125:
				return $this->getServicesPrefered();
				break;
			case 126:
				return $this->getInsurancePhone();
				break;
			case 127:
				return $this->getInsuranceMemberID();
				break;
			case 128:
				return $this->getInsuranceGroupID();
				break;
			case 129:
				return $this->getInsurancePolicyID();
				break;
			case 130:
				return $this->getInquiryReason();
				break;
			case 131:
				return $this->getIsEmergency();
				break;
			case 132:
				return $this->getChildReadingLevel();
				break;
			case 133:
				return $this->getSuicidal();
				break;
			case 134:
				return $this->getPastSuicidalDesc();
				break;
			case 135:
				return $this->getSuicideAttemptDesc();
				break;
			case 136:
				return $this->getSelfHarmDesc();
				break;
			case 137:
				return $this->getSuicideDocNotes();
				break;
			case 138:
				return $this->getHistoryViolence();
				break;
			case 139:
				return $this->getLegalDesc();
				break;
			case 140:
				return $this->getArrestedDesc();
				break;
			case 141:
				return $this->getProbationDesc();
				break;
			case 142:
				return $this->getCourtOrderDesc();
				break;
			case 143:
				return $this->getTherapyDesc();
				break;
			case 144:
				return $this->getDiagnosisDesc();
				break;
			case 145:
				return $this->getMedDesc();
				break;
			case 146:
				return $this->getMentalIllnessDesc();
				break;
			case 147:
				return $this->getRiskTimeline();
				break;
			case 148:
				return $this->getSchoolHelp();
				break;
			case 149:
				return $this->getIEPOr504();
				break;
			case 150:
				return $this->getAreasRequiringHelp();
				break;
			case 151:
				return $this->getIsRunaway();
				break;
			case 152:
				return $this->getRunawayOutcome();
				break;
			case 153:
				return $this->getAlcoholOrMarijuana();
				break;
			case 154:
				return $this->getExperimentOrAbuse();
				break;
			case 155:
				return $this->getDrugHistory();
				break;
			case 156:
				return $this->getRelHistory();
				break;
			case 157:
				return $this->getDevianceHistory();
				break;
			case 158:
				return $this->getInternetHistory();
				break;
			case 159:
				return $this->getHealthIssues();
				break;
			case 160:
				return $this->getAllergyHistory();
				break;
			case 161:
				return $this->getSchoolOnTrack();
				break;
			case 162:
				return $this->getExpelHistory();
				break;
			case 163:
				return $this->getArsonHistory();
				break;
			case 164:
				return $this->getIQ();
				break;
			case 165:
				return $this->getPhysicalLimits();
				break;
			case 166:
				return $this->getAwareOfTreatmentCosts();
				break;
			case 167:
				return $this->getResourcePlan();
				break;
			case 168:
				return $this->getTermsApprovedDate();
				break;
			case 169:
				return $this->getTermsApprovedMethod();
				break;
			case 170:
				return $this->getTermsApprovedBy();
				break;
			case 171:
				return $this->getIsMentalHealth();
				break;
			case 172:
				return $this->getIsDD();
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
			$keys[72] => $this->getSourceURL(),
			$keys[73] => $this->getSource800Num(),
			$keys[74] => $this->getSSN(),
			$keys[75] => $this->getExpectToEnrollDate(),
			$keys[76] => $this->getEthinicity(),
			$keys[77] => $this->getHeight(),
			$keys[78] => $this->getWeight(),
			$keys[79] => $this->getEyeColor(),
			$keys[80] => $this->getHairColor(),
			$keys[81] => $this->getShoeSize(),
			$keys[82] => $this->getShirtSize(),
			$keys[83] => $this->getWaistSize(),
			$keys[84] => $this->getSchoolGrade(),
			$keys[85] => $this->getReligion(),
			$keys[86] => $this->getECName(),
			$keys[87] => $this->getECRelationship(),
			$keys[88] => $this->getECPhone(),
			$keys[89] => $this->getECAddress(),
			$keys[90] => $this->getECCity(),
			$keys[91] => $this->getECState(),
			$keys[92] => $this->getECZip(),
			$keys[93] => $this->getGuardRelationship(),
			$keys[94] => $this->getGuardName(),
			$keys[95] => $this->getGuardAddress(),
			$keys[96] => $this->getGuardCity(),
			$keys[97] => $this->getGuardState(),
			$keys[98] => $this->getGuardZip(),
			$keys[99] => $this->getGuardHomePhone(),
			$keys[100] => $this->getGuardMobilePhone(),
			$keys[101] => $this->getGuardEmail(),
			$keys[102] => $this->getGuardFax(),
			$keys[103] => $this->getGuardMethod(),
			$keys[104] => $this->getGuardSponsor(),
			$keys[105] => $this->getGuardLegalCust(),
			$keys[106] => $this->getGuardPhysCust(),
			$keys[107] => $this->getGuardEC(),
			$keys[108] => $this->getGuardPG(),
			$keys[109] => $this->getGuardDOB(),
			$keys[110] => $this->getGuardSSN(),
			$keys[111] => $this->getGuardJobTitle(),
			$keys[112] => $this->getGuardEmployer(),
			$keys[113] => $this->getGuardWorkPhone(),
			$keys[114] => $this->getGuardWorkEmail(),
			$keys[115] => $this->getGuardWorkFax(),
			$keys[116] => $this->getGuardReligion(),
			$keys[117] => $this->getGuardRelDesc(),
			$keys[118] => $this->getHowHear(),
			$keys[119] => $this->getRefSource(),
			$keys[120] => $this->getRefReason(),
			$keys[121] => $this->getPreAppFilePath(),
			$keys[122] => $this->getExternalID(),
			$keys[123] => $this->getChildName(),
			$keys[124] => $this->getMonthlyBudget(),
			$keys[125] => $this->getServicesPrefered(),
			$keys[126] => $this->getInsurancePhone(),
			$keys[127] => $this->getInsuranceMemberID(),
			$keys[128] => $this->getInsuranceGroupID(),
			$keys[129] => $this->getInsurancePolicyID(),
			$keys[130] => $this->getInquiryReason(),
			$keys[131] => $this->getIsEmergency(),
			$keys[132] => $this->getChildReadingLevel(),
			$keys[133] => $this->getSuicidal(),
			$keys[134] => $this->getPastSuicidalDesc(),
			$keys[135] => $this->getSuicideAttemptDesc(),
			$keys[136] => $this->getSelfHarmDesc(),
			$keys[137] => $this->getSuicideDocNotes(),
			$keys[138] => $this->getHistoryViolence(),
			$keys[139] => $this->getLegalDesc(),
			$keys[140] => $this->getArrestedDesc(),
			$keys[141] => $this->getProbationDesc(),
			$keys[142] => $this->getCourtOrderDesc(),
			$keys[143] => $this->getTherapyDesc(),
			$keys[144] => $this->getDiagnosisDesc(),
			$keys[145] => $this->getMedDesc(),
			$keys[146] => $this->getMentalIllnessDesc(),
			$keys[147] => $this->getRiskTimeline(),
			$keys[148] => $this->getSchoolHelp(),
			$keys[149] => $this->getIEPOr504(),
			$keys[150] => $this->getAreasRequiringHelp(),
			$keys[151] => $this->getIsRunaway(),
			$keys[152] => $this->getRunawayOutcome(),
			$keys[153] => $this->getAlcoholOrMarijuana(),
			$keys[154] => $this->getExperimentOrAbuse(),
			$keys[155] => $this->getDrugHistory(),
			$keys[156] => $this->getRelHistory(),
			$keys[157] => $this->getDevianceHistory(),
			$keys[158] => $this->getInternetHistory(),
			$keys[159] => $this->getHealthIssues(),
			$keys[160] => $this->getAllergyHistory(),
			$keys[161] => $this->getSchoolOnTrack(),
			$keys[162] => $this->getExpelHistory(),
			$keys[163] => $this->getArsonHistory(),
			$keys[164] => $this->getIQ(),
			$keys[165] => $this->getPhysicalLimits(),
			$keys[166] => $this->getAwareOfTreatmentCosts(),
			$keys[167] => $this->getResourcePlan(),
			$keys[168] => $this->getTermsApprovedDate(),
			$keys[169] => $this->getTermsApprovedMethod(),
			$keys[170] => $this->getTermsApprovedBy(),
			$keys[171] => $this->getIsMentalHealth(),
			$keys[172] => $this->getIsDD(),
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
			case 72:
				$this->setSourceURL($value);
				break;
			case 73:
				$this->setSource800Num($value);
				break;
			case 74:
				$this->setSSN($value);
				break;
			case 75:
				$this->setExpectToEnrollDate($value);
				break;
			case 76:
				$this->setEthinicity($value);
				break;
			case 77:
				$this->setHeight($value);
				break;
			case 78:
				$this->setWeight($value);
				break;
			case 79:
				$this->setEyeColor($value);
				break;
			case 80:
				$this->setHairColor($value);
				break;
			case 81:
				$this->setShoeSize($value);
				break;
			case 82:
				$this->setShirtSize($value);
				break;
			case 83:
				$this->setWaistSize($value);
				break;
			case 84:
				$this->setSchoolGrade($value);
				break;
			case 85:
				$this->setReligion($value);
				break;
			case 86:
				$this->setECName($value);
				break;
			case 87:
				$this->setECRelationship($value);
				break;
			case 88:
				$this->setECPhone($value);
				break;
			case 89:
				$this->setECAddress($value);
				break;
			case 90:
				$this->setECCity($value);
				break;
			case 91:
				$this->setECState($value);
				break;
			case 92:
				$this->setECZip($value);
				break;
			case 93:
				$this->setGuardRelationship($value);
				break;
			case 94:
				$this->setGuardName($value);
				break;
			case 95:
				$this->setGuardAddress($value);
				break;
			case 96:
				$this->setGuardCity($value);
				break;
			case 97:
				$this->setGuardState($value);
				break;
			case 98:
				$this->setGuardZip($value);
				break;
			case 99:
				$this->setGuardHomePhone($value);
				break;
			case 100:
				$this->setGuardMobilePhone($value);
				break;
			case 101:
				$this->setGuardEmail($value);
				break;
			case 102:
				$this->setGuardFax($value);
				break;
			case 103:
				$this->setGuardMethod($value);
				break;
			case 104:
				$this->setGuardSponsor($value);
				break;
			case 105:
				$this->setGuardLegalCust($value);
				break;
			case 106:
				$this->setGuardPhysCust($value);
				break;
			case 107:
				$this->setGuardEC($value);
				break;
			case 108:
				$this->setGuardPG($value);
				break;
			case 109:
				$this->setGuardDOB($value);
				break;
			case 110:
				$this->setGuardSSN($value);
				break;
			case 111:
				$this->setGuardJobTitle($value);
				break;
			case 112:
				$this->setGuardEmployer($value);
				break;
			case 113:
				$this->setGuardWorkPhone($value);
				break;
			case 114:
				$this->setGuardWorkEmail($value);
				break;
			case 115:
				$this->setGuardWorkFax($value);
				break;
			case 116:
				$this->setGuardReligion($value);
				break;
			case 117:
				$this->setGuardRelDesc($value);
				break;
			case 118:
				$this->setHowHear($value);
				break;
			case 119:
				$this->setRefSource($value);
				break;
			case 120:
				$this->setRefReason($value);
				break;
			case 121:
				$this->setPreAppFilePath($value);
				break;
			case 122:
				$this->setExternalID($value);
				break;
			case 123:
				$this->setChildName($value);
				break;
			case 124:
				$this->setMonthlyBudget($value);
				break;
			case 125:
				$this->setServicesPrefered($value);
				break;
			case 126:
				$this->setInsurancePhone($value);
				break;
			case 127:
				$this->setInsuranceMemberID($value);
				break;
			case 128:
				$this->setInsuranceGroupID($value);
				break;
			case 129:
				$this->setInsurancePolicyID($value);
				break;
			case 130:
				$this->setInquiryReason($value);
				break;
			case 131:
				$this->setIsEmergency($value);
				break;
			case 132:
				$this->setChildReadingLevel($value);
				break;
			case 133:
				$this->setSuicidal($value);
				break;
			case 134:
				$this->setPastSuicidalDesc($value);
				break;
			case 135:
				$this->setSuicideAttemptDesc($value);
				break;
			case 136:
				$this->setSelfHarmDesc($value);
				break;
			case 137:
				$this->setSuicideDocNotes($value);
				break;
			case 138:
				$this->setHistoryViolence($value);
				break;
			case 139:
				$this->setLegalDesc($value);
				break;
			case 140:
				$this->setArrestedDesc($value);
				break;
			case 141:
				$this->setProbationDesc($value);
				break;
			case 142:
				$this->setCourtOrderDesc($value);
				break;
			case 143:
				$this->setTherapyDesc($value);
				break;
			case 144:
				$this->setDiagnosisDesc($value);
				break;
			case 145:
				$this->setMedDesc($value);
				break;
			case 146:
				$this->setMentalIllnessDesc($value);
				break;
			case 147:
				$this->setRiskTimeline($value);
				break;
			case 148:
				$this->setSchoolHelp($value);
				break;
			case 149:
				$this->setIEPOr504($value);
				break;
			case 150:
				$this->setAreasRequiringHelp($value);
				break;
			case 151:
				$this->setIsRunaway($value);
				break;
			case 152:
				$this->setRunawayOutcome($value);
				break;
			case 153:
				$this->setAlcoholOrMarijuana($value);
				break;
			case 154:
				$this->setExperimentOrAbuse($value);
				break;
			case 155:
				$this->setDrugHistory($value);
				break;
			case 156:
				$this->setRelHistory($value);
				break;
			case 157:
				$this->setDevianceHistory($value);
				break;
			case 158:
				$this->setInternetHistory($value);
				break;
			case 159:
				$this->setHealthIssues($value);
				break;
			case 160:
				$this->setAllergyHistory($value);
				break;
			case 161:
				$this->setSchoolOnTrack($value);
				break;
			case 162:
				$this->setExpelHistory($value);
				break;
			case 163:
				$this->setArsonHistory($value);
				break;
			case 164:
				$this->setIQ($value);
				break;
			case 165:
				$this->setPhysicalLimits($value);
				break;
			case 166:
				$this->setAwareOfTreatmentCosts($value);
				break;
			case 167:
				$this->setResourcePlan($value);
				break;
			case 168:
				$this->setTermsApprovedDate($value);
				break;
			case 169:
				$this->setTermsApprovedMethod($value);
				break;
			case 170:
				$this->setTermsApprovedBy($value);
				break;
			case 171:
				$this->setIsMentalHealth($value);
				break;
			case 172:
				$this->setIsDD($value);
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
		if (array_key_exists($keys[72], $arr)) $this->setSourceURL($arr[$keys[72]]);
		if (array_key_exists($keys[73], $arr)) $this->setSource800Num($arr[$keys[73]]);
		if (array_key_exists($keys[74], $arr)) $this->setSSN($arr[$keys[74]]);
		if (array_key_exists($keys[75], $arr)) $this->setExpectToEnrollDate($arr[$keys[75]]);
		if (array_key_exists($keys[76], $arr)) $this->setEthinicity($arr[$keys[76]]);
		if (array_key_exists($keys[77], $arr)) $this->setHeight($arr[$keys[77]]);
		if (array_key_exists($keys[78], $arr)) $this->setWeight($arr[$keys[78]]);
		if (array_key_exists($keys[79], $arr)) $this->setEyeColor($arr[$keys[79]]);
		if (array_key_exists($keys[80], $arr)) $this->setHairColor($arr[$keys[80]]);
		if (array_key_exists($keys[81], $arr)) $this->setShoeSize($arr[$keys[81]]);
		if (array_key_exists($keys[82], $arr)) $this->setShirtSize($arr[$keys[82]]);
		if (array_key_exists($keys[83], $arr)) $this->setWaistSize($arr[$keys[83]]);
		if (array_key_exists($keys[84], $arr)) $this->setSchoolGrade($arr[$keys[84]]);
		if (array_key_exists($keys[85], $arr)) $this->setReligion($arr[$keys[85]]);
		if (array_key_exists($keys[86], $arr)) $this->setECName($arr[$keys[86]]);
		if (array_key_exists($keys[87], $arr)) $this->setECRelationship($arr[$keys[87]]);
		if (array_key_exists($keys[88], $arr)) $this->setECPhone($arr[$keys[88]]);
		if (array_key_exists($keys[89], $arr)) $this->setECAddress($arr[$keys[89]]);
		if (array_key_exists($keys[90], $arr)) $this->setECCity($arr[$keys[90]]);
		if (array_key_exists($keys[91], $arr)) $this->setECState($arr[$keys[91]]);
		if (array_key_exists($keys[92], $arr)) $this->setECZip($arr[$keys[92]]);
		if (array_key_exists($keys[93], $arr)) $this->setGuardRelationship($arr[$keys[93]]);
		if (array_key_exists($keys[94], $arr)) $this->setGuardName($arr[$keys[94]]);
		if (array_key_exists($keys[95], $arr)) $this->setGuardAddress($arr[$keys[95]]);
		if (array_key_exists($keys[96], $arr)) $this->setGuardCity($arr[$keys[96]]);
		if (array_key_exists($keys[97], $arr)) $this->setGuardState($arr[$keys[97]]);
		if (array_key_exists($keys[98], $arr)) $this->setGuardZip($arr[$keys[98]]);
		if (array_key_exists($keys[99], $arr)) $this->setGuardHomePhone($arr[$keys[99]]);
		if (array_key_exists($keys[100], $arr)) $this->setGuardMobilePhone($arr[$keys[100]]);
		if (array_key_exists($keys[101], $arr)) $this->setGuardEmail($arr[$keys[101]]);
		if (array_key_exists($keys[102], $arr)) $this->setGuardFax($arr[$keys[102]]);
		if (array_key_exists($keys[103], $arr)) $this->setGuardMethod($arr[$keys[103]]);
		if (array_key_exists($keys[104], $arr)) $this->setGuardSponsor($arr[$keys[104]]);
		if (array_key_exists($keys[105], $arr)) $this->setGuardLegalCust($arr[$keys[105]]);
		if (array_key_exists($keys[106], $arr)) $this->setGuardPhysCust($arr[$keys[106]]);
		if (array_key_exists($keys[107], $arr)) $this->setGuardEC($arr[$keys[107]]);
		if (array_key_exists($keys[108], $arr)) $this->setGuardPG($arr[$keys[108]]);
		if (array_key_exists($keys[109], $arr)) $this->setGuardDOB($arr[$keys[109]]);
		if (array_key_exists($keys[110], $arr)) $this->setGuardSSN($arr[$keys[110]]);
		if (array_key_exists($keys[111], $arr)) $this->setGuardJobTitle($arr[$keys[111]]);
		if (array_key_exists($keys[112], $arr)) $this->setGuardEmployer($arr[$keys[112]]);
		if (array_key_exists($keys[113], $arr)) $this->setGuardWorkPhone($arr[$keys[113]]);
		if (array_key_exists($keys[114], $arr)) $this->setGuardWorkEmail($arr[$keys[114]]);
		if (array_key_exists($keys[115], $arr)) $this->setGuardWorkFax($arr[$keys[115]]);
		if (array_key_exists($keys[116], $arr)) $this->setGuardReligion($arr[$keys[116]]);
		if (array_key_exists($keys[117], $arr)) $this->setGuardRelDesc($arr[$keys[117]]);
		if (array_key_exists($keys[118], $arr)) $this->setHowHear($arr[$keys[118]]);
		if (array_key_exists($keys[119], $arr)) $this->setRefSource($arr[$keys[119]]);
		if (array_key_exists($keys[120], $arr)) $this->setRefReason($arr[$keys[120]]);
		if (array_key_exists($keys[121], $arr)) $this->setPreAppFilePath($arr[$keys[121]]);
		if (array_key_exists($keys[122], $arr)) $this->setExternalID($arr[$keys[122]]);
		if (array_key_exists($keys[123], $arr)) $this->setChildName($arr[$keys[123]]);
		if (array_key_exists($keys[124], $arr)) $this->setMonthlyBudget($arr[$keys[124]]);
		if (array_key_exists($keys[125], $arr)) $this->setServicesPrefered($arr[$keys[125]]);
		if (array_key_exists($keys[126], $arr)) $this->setInsurancePhone($arr[$keys[126]]);
		if (array_key_exists($keys[127], $arr)) $this->setInsuranceMemberID($arr[$keys[127]]);
		if (array_key_exists($keys[128], $arr)) $this->setInsuranceGroupID($arr[$keys[128]]);
		if (array_key_exists($keys[129], $arr)) $this->setInsurancePolicyID($arr[$keys[129]]);
		if (array_key_exists($keys[130], $arr)) $this->setInquiryReason($arr[$keys[130]]);
		if (array_key_exists($keys[131], $arr)) $this->setIsEmergency($arr[$keys[131]]);
		if (array_key_exists($keys[132], $arr)) $this->setChildReadingLevel($arr[$keys[132]]);
		if (array_key_exists($keys[133], $arr)) $this->setSuicidal($arr[$keys[133]]);
		if (array_key_exists($keys[134], $arr)) $this->setPastSuicidalDesc($arr[$keys[134]]);
		if (array_key_exists($keys[135], $arr)) $this->setSuicideAttemptDesc($arr[$keys[135]]);
		if (array_key_exists($keys[136], $arr)) $this->setSelfHarmDesc($arr[$keys[136]]);
		if (array_key_exists($keys[137], $arr)) $this->setSuicideDocNotes($arr[$keys[137]]);
		if (array_key_exists($keys[138], $arr)) $this->setHistoryViolence($arr[$keys[138]]);
		if (array_key_exists($keys[139], $arr)) $this->setLegalDesc($arr[$keys[139]]);
		if (array_key_exists($keys[140], $arr)) $this->setArrestedDesc($arr[$keys[140]]);
		if (array_key_exists($keys[141], $arr)) $this->setProbationDesc($arr[$keys[141]]);
		if (array_key_exists($keys[142], $arr)) $this->setCourtOrderDesc($arr[$keys[142]]);
		if (array_key_exists($keys[143], $arr)) $this->setTherapyDesc($arr[$keys[143]]);
		if (array_key_exists($keys[144], $arr)) $this->setDiagnosisDesc($arr[$keys[144]]);
		if (array_key_exists($keys[145], $arr)) $this->setMedDesc($arr[$keys[145]]);
		if (array_key_exists($keys[146], $arr)) $this->setMentalIllnessDesc($arr[$keys[146]]);
		if (array_key_exists($keys[147], $arr)) $this->setRiskTimeline($arr[$keys[147]]);
		if (array_key_exists($keys[148], $arr)) $this->setSchoolHelp($arr[$keys[148]]);
		if (array_key_exists($keys[149], $arr)) $this->setIEPOr504($arr[$keys[149]]);
		if (array_key_exists($keys[150], $arr)) $this->setAreasRequiringHelp($arr[$keys[150]]);
		if (array_key_exists($keys[151], $arr)) $this->setIsRunaway($arr[$keys[151]]);
		if (array_key_exists($keys[152], $arr)) $this->setRunawayOutcome($arr[$keys[152]]);
		if (array_key_exists($keys[153], $arr)) $this->setAlcoholOrMarijuana($arr[$keys[153]]);
		if (array_key_exists($keys[154], $arr)) $this->setExperimentOrAbuse($arr[$keys[154]]);
		if (array_key_exists($keys[155], $arr)) $this->setDrugHistory($arr[$keys[155]]);
		if (array_key_exists($keys[156], $arr)) $this->setRelHistory($arr[$keys[156]]);
		if (array_key_exists($keys[157], $arr)) $this->setDevianceHistory($arr[$keys[157]]);
		if (array_key_exists($keys[158], $arr)) $this->setInternetHistory($arr[$keys[158]]);
		if (array_key_exists($keys[159], $arr)) $this->setHealthIssues($arr[$keys[159]]);
		if (array_key_exists($keys[160], $arr)) $this->setAllergyHistory($arr[$keys[160]]);
		if (array_key_exists($keys[161], $arr)) $this->setSchoolOnTrack($arr[$keys[161]]);
		if (array_key_exists($keys[162], $arr)) $this->setExpelHistory($arr[$keys[162]]);
		if (array_key_exists($keys[163], $arr)) $this->setArsonHistory($arr[$keys[163]]);
		if (array_key_exists($keys[164], $arr)) $this->setIQ($arr[$keys[164]]);
		if (array_key_exists($keys[165], $arr)) $this->setPhysicalLimits($arr[$keys[165]]);
		if (array_key_exists($keys[166], $arr)) $this->setAwareOfTreatmentCosts($arr[$keys[166]]);
		if (array_key_exists($keys[167], $arr)) $this->setResourcePlan($arr[$keys[167]]);
		if (array_key_exists($keys[168], $arr)) $this->setTermsApprovedDate($arr[$keys[168]]);
		if (array_key_exists($keys[169], $arr)) $this->setTermsApprovedMethod($arr[$keys[169]]);
		if (array_key_exists($keys[170], $arr)) $this->setTermsApprovedBy($arr[$keys[170]]);
		if (array_key_exists($keys[171], $arr)) $this->setIsMentalHealth($arr[$keys[171]]);
		if (array_key_exists($keys[172], $arr)) $this->setIsDD($arr[$keys[172]]);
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
		if ($this->isColumnModified(TblleadsPeer::SOURCEURL)) $criteria->add(TblleadsPeer::SOURCEURL, $this->sourceurl);
		if ($this->isColumnModified(TblleadsPeer::SOURCE800NUM)) $criteria->add(TblleadsPeer::SOURCE800NUM, $this->source800num);
		if ($this->isColumnModified(TblleadsPeer::SSN)) $criteria->add(TblleadsPeer::SSN, $this->ssn);
		if ($this->isColumnModified(TblleadsPeer::EXPECTTOENROLLDATE)) $criteria->add(TblleadsPeer::EXPECTTOENROLLDATE, $this->expecttoenrolldate);
		if ($this->isColumnModified(TblleadsPeer::ETHINICITY)) $criteria->add(TblleadsPeer::ETHINICITY, $this->ethinicity);
		if ($this->isColumnModified(TblleadsPeer::HEIGHT)) $criteria->add(TblleadsPeer::HEIGHT, $this->height);
		if ($this->isColumnModified(TblleadsPeer::WEIGHT)) $criteria->add(TblleadsPeer::WEIGHT, $this->weight);
		if ($this->isColumnModified(TblleadsPeer::EYECOLOR)) $criteria->add(TblleadsPeer::EYECOLOR, $this->eyecolor);
		if ($this->isColumnModified(TblleadsPeer::HAIRCOLOR)) $criteria->add(TblleadsPeer::HAIRCOLOR, $this->haircolor);
		if ($this->isColumnModified(TblleadsPeer::SHOESIZE)) $criteria->add(TblleadsPeer::SHOESIZE, $this->shoesize);
		if ($this->isColumnModified(TblleadsPeer::SHIRTSIZE)) $criteria->add(TblleadsPeer::SHIRTSIZE, $this->shirtsize);
		if ($this->isColumnModified(TblleadsPeer::WAISTSIZE)) $criteria->add(TblleadsPeer::WAISTSIZE, $this->waistsize);
		if ($this->isColumnModified(TblleadsPeer::SCHOOLGRADE)) $criteria->add(TblleadsPeer::SCHOOLGRADE, $this->schoolgrade);
		if ($this->isColumnModified(TblleadsPeer::RELIGION)) $criteria->add(TblleadsPeer::RELIGION, $this->religion);
		if ($this->isColumnModified(TblleadsPeer::ECNAME)) $criteria->add(TblleadsPeer::ECNAME, $this->ecname);
		if ($this->isColumnModified(TblleadsPeer::ECRELATIONSHIP)) $criteria->add(TblleadsPeer::ECRELATIONSHIP, $this->ecrelationship);
		if ($this->isColumnModified(TblleadsPeer::ECPHONE)) $criteria->add(TblleadsPeer::ECPHONE, $this->ecphone);
		if ($this->isColumnModified(TblleadsPeer::ECADDRESS)) $criteria->add(TblleadsPeer::ECADDRESS, $this->ecaddress);
		if ($this->isColumnModified(TblleadsPeer::ECCITY)) $criteria->add(TblleadsPeer::ECCITY, $this->eccity);
		if ($this->isColumnModified(TblleadsPeer::ECSTATE)) $criteria->add(TblleadsPeer::ECSTATE, $this->ecstate);
		if ($this->isColumnModified(TblleadsPeer::ECZIP)) $criteria->add(TblleadsPeer::ECZIP, $this->eczip);
		if ($this->isColumnModified(TblleadsPeer::GUARDRELATIONSHIP)) $criteria->add(TblleadsPeer::GUARDRELATIONSHIP, $this->guardrelationship);
		if ($this->isColumnModified(TblleadsPeer::GUARDNAME)) $criteria->add(TblleadsPeer::GUARDNAME, $this->guardname);
		if ($this->isColumnModified(TblleadsPeer::GUARDADDRESS)) $criteria->add(TblleadsPeer::GUARDADDRESS, $this->guardaddress);
		if ($this->isColumnModified(TblleadsPeer::GUARDCITY)) $criteria->add(TblleadsPeer::GUARDCITY, $this->guardcity);
		if ($this->isColumnModified(TblleadsPeer::GUARDSTATE)) $criteria->add(TblleadsPeer::GUARDSTATE, $this->guardstate);
		if ($this->isColumnModified(TblleadsPeer::GUARDZIP)) $criteria->add(TblleadsPeer::GUARDZIP, $this->guardzip);
		if ($this->isColumnModified(TblleadsPeer::GUARDHOMEPHONE)) $criteria->add(TblleadsPeer::GUARDHOMEPHONE, $this->guardhomephone);
		if ($this->isColumnModified(TblleadsPeer::GUARDMOBILEPHONE)) $criteria->add(TblleadsPeer::GUARDMOBILEPHONE, $this->guardmobilephone);
		if ($this->isColumnModified(TblleadsPeer::GUARDEMAIL)) $criteria->add(TblleadsPeer::GUARDEMAIL, $this->guardemail);
		if ($this->isColumnModified(TblleadsPeer::GUARDFAX)) $criteria->add(TblleadsPeer::GUARDFAX, $this->guardfax);
		if ($this->isColumnModified(TblleadsPeer::GUARDMETHOD)) $criteria->add(TblleadsPeer::GUARDMETHOD, $this->guardmethod);
		if ($this->isColumnModified(TblleadsPeer::GUARDSPONSOR)) $criteria->add(TblleadsPeer::GUARDSPONSOR, $this->guardsponsor);
		if ($this->isColumnModified(TblleadsPeer::GUARDLEGALCUST)) $criteria->add(TblleadsPeer::GUARDLEGALCUST, $this->guardlegalcust);
		if ($this->isColumnModified(TblleadsPeer::GUARDPHYSCUST)) $criteria->add(TblleadsPeer::GUARDPHYSCUST, $this->guardphyscust);
		if ($this->isColumnModified(TblleadsPeer::GUARDEC)) $criteria->add(TblleadsPeer::GUARDEC, $this->guardec);
		if ($this->isColumnModified(TblleadsPeer::GUARDPG)) $criteria->add(TblleadsPeer::GUARDPG, $this->guardpg);
		if ($this->isColumnModified(TblleadsPeer::GUARDDOB)) $criteria->add(TblleadsPeer::GUARDDOB, $this->guarddob);
		if ($this->isColumnModified(TblleadsPeer::GUARDSSN)) $criteria->add(TblleadsPeer::GUARDSSN, $this->guardssn);
		if ($this->isColumnModified(TblleadsPeer::GUARDJOBTITLE)) $criteria->add(TblleadsPeer::GUARDJOBTITLE, $this->guardjobtitle);
		if ($this->isColumnModified(TblleadsPeer::GUARDEMPLOYER)) $criteria->add(TblleadsPeer::GUARDEMPLOYER, $this->guardemployer);
		if ($this->isColumnModified(TblleadsPeer::GUARDWORKPHONE)) $criteria->add(TblleadsPeer::GUARDWORKPHONE, $this->guardworkphone);
		if ($this->isColumnModified(TblleadsPeer::GUARDWORKEMAIL)) $criteria->add(TblleadsPeer::GUARDWORKEMAIL, $this->guardworkemail);
		if ($this->isColumnModified(TblleadsPeer::GUARDWORKFAX)) $criteria->add(TblleadsPeer::GUARDWORKFAX, $this->guardworkfax);
		if ($this->isColumnModified(TblleadsPeer::GUARDRELIGION)) $criteria->add(TblleadsPeer::GUARDRELIGION, $this->guardreligion);
		if ($this->isColumnModified(TblleadsPeer::GUARDRELDESC)) $criteria->add(TblleadsPeer::GUARDRELDESC, $this->guardreldesc);
		if ($this->isColumnModified(TblleadsPeer::HOWHEAR)) $criteria->add(TblleadsPeer::HOWHEAR, $this->howhear);
		if ($this->isColumnModified(TblleadsPeer::REFSOURCE)) $criteria->add(TblleadsPeer::REFSOURCE, $this->refsource);
		if ($this->isColumnModified(TblleadsPeer::REFREASON)) $criteria->add(TblleadsPeer::REFREASON, $this->refreason);
		if ($this->isColumnModified(TblleadsPeer::PREAPPFILEPATH)) $criteria->add(TblleadsPeer::PREAPPFILEPATH, $this->preappfilepath);
		if ($this->isColumnModified(TblleadsPeer::EXTERNALID)) $criteria->add(TblleadsPeer::EXTERNALID, $this->externalid);
		if ($this->isColumnModified(TblleadsPeer::CHILDNAME)) $criteria->add(TblleadsPeer::CHILDNAME, $this->childname);
		if ($this->isColumnModified(TblleadsPeer::MONTHLYBUDGET)) $criteria->add(TblleadsPeer::MONTHLYBUDGET, $this->monthlybudget);
		if ($this->isColumnModified(TblleadsPeer::SERVICESPREFERED)) $criteria->add(TblleadsPeer::SERVICESPREFERED, $this->servicesprefered);
		if ($this->isColumnModified(TblleadsPeer::INSURANCEPHONE)) $criteria->add(TblleadsPeer::INSURANCEPHONE, $this->insurancephone);
		if ($this->isColumnModified(TblleadsPeer::INSURANCEMEMBERID)) $criteria->add(TblleadsPeer::INSURANCEMEMBERID, $this->insurancememberid);
		if ($this->isColumnModified(TblleadsPeer::INSURANCEGROUPID)) $criteria->add(TblleadsPeer::INSURANCEGROUPID, $this->insurancegroupid);
		if ($this->isColumnModified(TblleadsPeer::INSURANCEPOLICYID)) $criteria->add(TblleadsPeer::INSURANCEPOLICYID, $this->insurancepolicyid);
		if ($this->isColumnModified(TblleadsPeer::INQUIRYREASON)) $criteria->add(TblleadsPeer::INQUIRYREASON, $this->inquiryreason);
		if ($this->isColumnModified(TblleadsPeer::ISEMERGENCY)) $criteria->add(TblleadsPeer::ISEMERGENCY, $this->isemergency);
		if ($this->isColumnModified(TblleadsPeer::CHILDREADINGLEVEL)) $criteria->add(TblleadsPeer::CHILDREADINGLEVEL, $this->childreadinglevel);
		if ($this->isColumnModified(TblleadsPeer::SUICIDAL)) $criteria->add(TblleadsPeer::SUICIDAL, $this->suicidal);
		if ($this->isColumnModified(TblleadsPeer::PASTSUICIDALDESC)) $criteria->add(TblleadsPeer::PASTSUICIDALDESC, $this->pastsuicidaldesc);
		if ($this->isColumnModified(TblleadsPeer::SUICIDEATTEMPTDESC)) $criteria->add(TblleadsPeer::SUICIDEATTEMPTDESC, $this->suicideattemptdesc);
		if ($this->isColumnModified(TblleadsPeer::SELFHARMDESC)) $criteria->add(TblleadsPeer::SELFHARMDESC, $this->selfharmdesc);
		if ($this->isColumnModified(TblleadsPeer::SUICIDEDOCNOTES)) $criteria->add(TblleadsPeer::SUICIDEDOCNOTES, $this->suicidedocnotes);
		if ($this->isColumnModified(TblleadsPeer::HISTORYVIOLENCE)) $criteria->add(TblleadsPeer::HISTORYVIOLENCE, $this->historyviolence);
		if ($this->isColumnModified(TblleadsPeer::LEGALDESC)) $criteria->add(TblleadsPeer::LEGALDESC, $this->legaldesc);
		if ($this->isColumnModified(TblleadsPeer::ARRESTEDDESC)) $criteria->add(TblleadsPeer::ARRESTEDDESC, $this->arresteddesc);
		if ($this->isColumnModified(TblleadsPeer::PROBATIONDESC)) $criteria->add(TblleadsPeer::PROBATIONDESC, $this->probationdesc);
		if ($this->isColumnModified(TblleadsPeer::COURTORDERDESC)) $criteria->add(TblleadsPeer::COURTORDERDESC, $this->courtorderdesc);
		if ($this->isColumnModified(TblleadsPeer::THERAPYDESC)) $criteria->add(TblleadsPeer::THERAPYDESC, $this->therapydesc);
		if ($this->isColumnModified(TblleadsPeer::DIAGNOSISDESC)) $criteria->add(TblleadsPeer::DIAGNOSISDESC, $this->diagnosisdesc);
		if ($this->isColumnModified(TblleadsPeer::MEDDESC)) $criteria->add(TblleadsPeer::MEDDESC, $this->meddesc);
		if ($this->isColumnModified(TblleadsPeer::MENTALILLNESSDESC)) $criteria->add(TblleadsPeer::MENTALILLNESSDESC, $this->mentalillnessdesc);
		if ($this->isColumnModified(TblleadsPeer::RISKTIMELINE)) $criteria->add(TblleadsPeer::RISKTIMELINE, $this->risktimeline);
		if ($this->isColumnModified(TblleadsPeer::SCHOOLHELP)) $criteria->add(TblleadsPeer::SCHOOLHELP, $this->schoolhelp);
		if ($this->isColumnModified(TblleadsPeer::IEPOR504)) $criteria->add(TblleadsPeer::IEPOR504, $this->iepor504);
		if ($this->isColumnModified(TblleadsPeer::AREASREQUIRINGHELP)) $criteria->add(TblleadsPeer::AREASREQUIRINGHELP, $this->areasrequiringhelp);
		if ($this->isColumnModified(TblleadsPeer::ISRUNAWAY)) $criteria->add(TblleadsPeer::ISRUNAWAY, $this->isrunaway);
		if ($this->isColumnModified(TblleadsPeer::RUNAWAYOUTCOME)) $criteria->add(TblleadsPeer::RUNAWAYOUTCOME, $this->runawayoutcome);
		if ($this->isColumnModified(TblleadsPeer::ALCOHOLORMARIJUANA)) $criteria->add(TblleadsPeer::ALCOHOLORMARIJUANA, $this->alcoholormarijuana);
		if ($this->isColumnModified(TblleadsPeer::EXPERIMENTORABUSE)) $criteria->add(TblleadsPeer::EXPERIMENTORABUSE, $this->experimentorabuse);
		if ($this->isColumnModified(TblleadsPeer::DRUGHISTORY)) $criteria->add(TblleadsPeer::DRUGHISTORY, $this->drughistory);
		if ($this->isColumnModified(TblleadsPeer::RELHISTORY)) $criteria->add(TblleadsPeer::RELHISTORY, $this->relhistory);
		if ($this->isColumnModified(TblleadsPeer::DEVIANCEHISTORY)) $criteria->add(TblleadsPeer::DEVIANCEHISTORY, $this->deviancehistory);
		if ($this->isColumnModified(TblleadsPeer::INTERNETHISTORY)) $criteria->add(TblleadsPeer::INTERNETHISTORY, $this->internethistory);
		if ($this->isColumnModified(TblleadsPeer::HEALTHISSUES)) $criteria->add(TblleadsPeer::HEALTHISSUES, $this->healthissues);
		if ($this->isColumnModified(TblleadsPeer::ALLERGYHISTORY)) $criteria->add(TblleadsPeer::ALLERGYHISTORY, $this->allergyhistory);
		if ($this->isColumnModified(TblleadsPeer::SCHOOLONTRACK)) $criteria->add(TblleadsPeer::SCHOOLONTRACK, $this->schoolontrack);
		if ($this->isColumnModified(TblleadsPeer::EXPELHISTORY)) $criteria->add(TblleadsPeer::EXPELHISTORY, $this->expelhistory);
		if ($this->isColumnModified(TblleadsPeer::ARSONHISTORY)) $criteria->add(TblleadsPeer::ARSONHISTORY, $this->arsonhistory);
		if ($this->isColumnModified(TblleadsPeer::IQ)) $criteria->add(TblleadsPeer::IQ, $this->iq);
		if ($this->isColumnModified(TblleadsPeer::PHYSICALLIMITS)) $criteria->add(TblleadsPeer::PHYSICALLIMITS, $this->physicallimits);
		if ($this->isColumnModified(TblleadsPeer::AWAREOFTREATMENTCOSTS)) $criteria->add(TblleadsPeer::AWAREOFTREATMENTCOSTS, $this->awareoftreatmentcosts);
		if ($this->isColumnModified(TblleadsPeer::RESOURCEPLAN)) $criteria->add(TblleadsPeer::RESOURCEPLAN, $this->resourceplan);
		if ($this->isColumnModified(TblleadsPeer::TERMSAPPROVEDDATE)) $criteria->add(TblleadsPeer::TERMSAPPROVEDDATE, $this->termsapproveddate);
		if ($this->isColumnModified(TblleadsPeer::TERMSAPPROVEDMETHOD)) $criteria->add(TblleadsPeer::TERMSAPPROVEDMETHOD, $this->termsapprovedmethod);
		if ($this->isColumnModified(TblleadsPeer::TERMSAPPROVEDBY)) $criteria->add(TblleadsPeer::TERMSAPPROVEDBY, $this->termsapprovedby);
		if ($this->isColumnModified(TblleadsPeer::ISMENTALHEALTH)) $criteria->add(TblleadsPeer::ISMENTALHEALTH, $this->ismentalhealth);
		if ($this->isColumnModified(TblleadsPeer::ISDD)) $criteria->add(TblleadsPeer::ISDD, $this->isdd);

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
		$copyObj->setSourceURL($this->sourceurl);
		$copyObj->setSource800Num($this->source800num);
		$copyObj->setSSN($this->ssn);
		$copyObj->setExpectToEnrollDate($this->expecttoenrolldate);
		$copyObj->setEthinicity($this->ethinicity);
		$copyObj->setHeight($this->height);
		$copyObj->setWeight($this->weight);
		$copyObj->setEyeColor($this->eyecolor);
		$copyObj->setHairColor($this->haircolor);
		$copyObj->setShoeSize($this->shoesize);
		$copyObj->setShirtSize($this->shirtsize);
		$copyObj->setWaistSize($this->waistsize);
		$copyObj->setSchoolGrade($this->schoolgrade);
		$copyObj->setReligion($this->religion);
		$copyObj->setECName($this->ecname);
		$copyObj->setECRelationship($this->ecrelationship);
		$copyObj->setECPhone($this->ecphone);
		$copyObj->setECAddress($this->ecaddress);
		$copyObj->setECCity($this->eccity);
		$copyObj->setECState($this->ecstate);
		$copyObj->setECZip($this->eczip);
		$copyObj->setGuardRelationship($this->guardrelationship);
		$copyObj->setGuardName($this->guardname);
		$copyObj->setGuardAddress($this->guardaddress);
		$copyObj->setGuardCity($this->guardcity);
		$copyObj->setGuardState($this->guardstate);
		$copyObj->setGuardZip($this->guardzip);
		$copyObj->setGuardHomePhone($this->guardhomephone);
		$copyObj->setGuardMobilePhone($this->guardmobilephone);
		$copyObj->setGuardEmail($this->guardemail);
		$copyObj->setGuardFax($this->guardfax);
		$copyObj->setGuardMethod($this->guardmethod);
		$copyObj->setGuardSponsor($this->guardsponsor);
		$copyObj->setGuardLegalCust($this->guardlegalcust);
		$copyObj->setGuardPhysCust($this->guardphyscust);
		$copyObj->setGuardEC($this->guardec);
		$copyObj->setGuardPG($this->guardpg);
		$copyObj->setGuardDOB($this->guarddob);
		$copyObj->setGuardSSN($this->guardssn);
		$copyObj->setGuardJobTitle($this->guardjobtitle);
		$copyObj->setGuardEmployer($this->guardemployer);
		$copyObj->setGuardWorkPhone($this->guardworkphone);
		$copyObj->setGuardWorkEmail($this->guardworkemail);
		$copyObj->setGuardWorkFax($this->guardworkfax);
		$copyObj->setGuardReligion($this->guardreligion);
		$copyObj->setGuardRelDesc($this->guardreldesc);
		$copyObj->setHowHear($this->howhear);
		$copyObj->setRefSource($this->refsource);
		$copyObj->setRefReason($this->refreason);
		$copyObj->setPreAppFilePath($this->preappfilepath);
		$copyObj->setExternalID($this->externalid);
		$copyObj->setChildName($this->childname);
		$copyObj->setMonthlyBudget($this->monthlybudget);
		$copyObj->setServicesPrefered($this->servicesprefered);
		$copyObj->setInsurancePhone($this->insurancephone);
		$copyObj->setInsuranceMemberID($this->insurancememberid);
		$copyObj->setInsuranceGroupID($this->insurancegroupid);
		$copyObj->setInsurancePolicyID($this->insurancepolicyid);
		$copyObj->setInquiryReason($this->inquiryreason);
		$copyObj->setIsEmergency($this->isemergency);
		$copyObj->setChildReadingLevel($this->childreadinglevel);
		$copyObj->setSuicidal($this->suicidal);
		$copyObj->setPastSuicidalDesc($this->pastsuicidaldesc);
		$copyObj->setSuicideAttemptDesc($this->suicideattemptdesc);
		$copyObj->setSelfHarmDesc($this->selfharmdesc);
		$copyObj->setSuicideDocNotes($this->suicidedocnotes);
		$copyObj->setHistoryViolence($this->historyviolence);
		$copyObj->setLegalDesc($this->legaldesc);
		$copyObj->setArrestedDesc($this->arresteddesc);
		$copyObj->setProbationDesc($this->probationdesc);
		$copyObj->setCourtOrderDesc($this->courtorderdesc);
		$copyObj->setTherapyDesc($this->therapydesc);
		$copyObj->setDiagnosisDesc($this->diagnosisdesc);
		$copyObj->setMedDesc($this->meddesc);
		$copyObj->setMentalIllnessDesc($this->mentalillnessdesc);
		$copyObj->setRiskTimeline($this->risktimeline);
		$copyObj->setSchoolHelp($this->schoolhelp);
		$copyObj->setIEPOr504($this->iepor504);
		$copyObj->setAreasRequiringHelp($this->areasrequiringhelp);
		$copyObj->setIsRunaway($this->isrunaway);
		$copyObj->setRunawayOutcome($this->runawayoutcome);
		$copyObj->setAlcoholOrMarijuana($this->alcoholormarijuana);
		$copyObj->setExperimentOrAbuse($this->experimentorabuse);
		$copyObj->setDrugHistory($this->drughistory);
		$copyObj->setRelHistory($this->relhistory);
		$copyObj->setDevianceHistory($this->deviancehistory);
		$copyObj->setInternetHistory($this->internethistory);
		$copyObj->setHealthIssues($this->healthissues);
		$copyObj->setAllergyHistory($this->allergyhistory);
		$copyObj->setSchoolOnTrack($this->schoolontrack);
		$copyObj->setExpelHistory($this->expelhistory);
		$copyObj->setArsonHistory($this->arsonhistory);
		$copyObj->setIQ($this->iq);
		$copyObj->setPhysicalLimits($this->physicallimits);
		$copyObj->setAwareOfTreatmentCosts($this->awareoftreatmentcosts);
		$copyObj->setResourcePlan($this->resourceplan);
		$copyObj->setTermsApprovedDate($this->termsapproveddate);
		$copyObj->setTermsApprovedMethod($this->termsapprovedmethod);
		$copyObj->setTermsApprovedBy($this->termsapprovedby);
		$copyObj->setIsMentalHealth($this->ismentalhealth);
		$copyObj->setIsDD($this->isdd);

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
		$this->sourceurl = null;
		$this->source800num = null;
		$this->ssn = null;
		$this->expecttoenrolldate = null;
		$this->ethinicity = null;
		$this->height = null;
		$this->weight = null;
		$this->eyecolor = null;
		$this->haircolor = null;
		$this->shoesize = null;
		$this->shirtsize = null;
		$this->waistsize = null;
		$this->schoolgrade = null;
		$this->religion = null;
		$this->ecname = null;
		$this->ecrelationship = null;
		$this->ecphone = null;
		$this->ecaddress = null;
		$this->eccity = null;
		$this->ecstate = null;
		$this->eczip = null;
		$this->guardrelationship = null;
		$this->guardname = null;
		$this->guardaddress = null;
		$this->guardcity = null;
		$this->guardstate = null;
		$this->guardzip = null;
		$this->guardhomephone = null;
		$this->guardmobilephone = null;
		$this->guardemail = null;
		$this->guardfax = null;
		$this->guardmethod = null;
		$this->guardsponsor = null;
		$this->guardlegalcust = null;
		$this->guardphyscust = null;
		$this->guardec = null;
		$this->guardpg = null;
		$this->guarddob = null;
		$this->guardssn = null;
		$this->guardjobtitle = null;
		$this->guardemployer = null;
		$this->guardworkphone = null;
		$this->guardworkemail = null;
		$this->guardworkfax = null;
		$this->guardreligion = null;
		$this->guardreldesc = null;
		$this->howhear = null;
		$this->refsource = null;
		$this->refreason = null;
		$this->preappfilepath = null;
		$this->externalid = null;
		$this->childname = null;
		$this->monthlybudget = null;
		$this->servicesprefered = null;
		$this->insurancephone = null;
		$this->insurancememberid = null;
		$this->insurancegroupid = null;
		$this->insurancepolicyid = null;
		$this->inquiryreason = null;
		$this->isemergency = null;
		$this->childreadinglevel = null;
		$this->suicidal = null;
		$this->pastsuicidaldesc = null;
		$this->suicideattemptdesc = null;
		$this->selfharmdesc = null;
		$this->suicidedocnotes = null;
		$this->historyviolence = null;
		$this->legaldesc = null;
		$this->arresteddesc = null;
		$this->probationdesc = null;
		$this->courtorderdesc = null;
		$this->therapydesc = null;
		$this->diagnosisdesc = null;
		$this->meddesc = null;
		$this->mentalillnessdesc = null;
		$this->risktimeline = null;
		$this->schoolhelp = null;
		$this->iepor504 = null;
		$this->areasrequiringhelp = null;
		$this->isrunaway = null;
		$this->runawayoutcome = null;
		$this->alcoholormarijuana = null;
		$this->experimentorabuse = null;
		$this->drughistory = null;
		$this->relhistory = null;
		$this->deviancehistory = null;
		$this->internethistory = null;
		$this->healthissues = null;
		$this->allergyhistory = null;
		$this->schoolontrack = null;
		$this->expelhistory = null;
		$this->arsonhistory = null;
		$this->iq = null;
		$this->physicallimits = null;
		$this->awareoftreatmentcosts = null;
		$this->resourceplan = null;
		$this->termsapproveddate = null;
		$this->termsapprovedmethod = null;
		$this->termsapprovedby = null;
		$this->ismentalhealth = null;
		$this->isdd = null;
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
