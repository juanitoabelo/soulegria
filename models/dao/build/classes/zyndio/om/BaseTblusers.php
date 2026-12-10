<?php


/**
 * Base class that represents a row from the 'tblUsers' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblusers extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblusersPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblusersPeer
	 */
	protected static $peer;

	/**
	 * The value for the userid field.
	 * @var        int
	 */
	protected $userid;

	/**
	 * The value for the emailaddress field.
	 * @var        string
	 */
	protected $emailaddress;

	/**
	 * The value for the mypassword field.
	 * @var        string
	 */
	protected $mypassword;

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
	 * The value for the department field.
	 * @var        int
	 */
	protected $department;

	/**
	 * The value for the userstatus field.
	 * Note: this column has a database default value of: '\'Active\''
	 * @var        string
	 */
	protected $userstatus;

	/**
	 * The value for the companyid field.
	 * @var        int
	 */
	protected $companyid;

	/**
	 * The value for the usertype field.
	 * @var        int
	 */
	protected $usertype;

	/**
	 * The value for the iscloser field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $iscloser;

	/**
	 * The value for the isrep field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isrep;

	/**
	 * The value for the authorurl field.
	 * @var        string
	 */
	protected $authorurl;

	/**
	 * The value for the facebookurl field.
	 * @var        string
	 */
	protected $facebookurl;

	/**
	 * The value for the gplusurl field.
	 * @var        string
	 */
	protected $gplusurl;

	/**
	 * The value for the twitterurl field.
	 * @var        string
	 */
	protected $twitterurl;

	/**
	 * The value for the imageurl field.
	 * @var        string
	 */
	protected $imageurl;

	/**
	 * The value for the authorbio field.
	 * @var        string
	 */
	protected $authorbio;

	/**
	 * The value for the crmid field.
	 * @var        int
	 */
	protected $crmid;

	/**
	 * The value for the linkedurl field.
	 * @var        string
	 */
	protected $linkedurl;

	/**
	 * The value for the instaurl field.
	 * @var        string
	 */
	protected $instaurl;

	/**
	 * The value for the clientid field.
	 * @var        int
	 */
	protected $clientid;

	/**
	 * The value for the staffpage field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $staffpage;

	/**
	 * The value for the jobtitle field.
	 * @var        string
	 */
	protected $jobtitle;

	/**
	 * The value for the phone field.
	 * @var        string
	 */
	protected $phone;

	/**
	 * The value for the videourl field.
	 * @var        string
	 */
	protected $videourl;

	/**
	 * The value for the alternatename field.
	 * @var        string
	 */
	protected $alternatename;

	/**
	 * The value for the usealternatename field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $usealternatename;

	/**
	 * The value for the emailaddress2 field.
	 * @var        string
	 */
	protected $emailaddress2;

	/**
	 * The value for the department2 field.
	 * @var        int
	 */
	protected $department2;

	/**
	 * The value for the profileimage1 field.
	 * @var        string
	 */
	protected $profileimage1;

	/**
	 * The value for the profileimage2 field.
	 * @var        string
	 */
	protected $profileimage2;

	/**
	 * The value for the profileimage3 field.
	 * @var        string
	 */
	protected $profileimage3;

	/**
	 * The value for the pinteresturl field.
	 * @var        string
	 */
	protected $pinteresturl;

	/**
	 * The value for the summary field.
	 * @var        string
	 */
	protected $summary;

	/**
	 * The value for the undergraddegree field.
	 * @var        string
	 */
	protected $undergraddegree;

	/**
	 * The value for the undergradinstitute field.
	 * @var        string
	 */
	protected $undergradinstitute;

	/**
	 * The value for the postgraddegree field.
	 * @var        string
	 */
	protected $postgraddegree;

	/**
	 * The value for the postgradinstitute field.
	 * @var        string
	 */
	protected $postgradinstitute;

	/**
	 * The value for the doctoratedegree field.
	 * @var        string
	 */
	protected $doctoratedegree;

	/**
	 * The value for the doctorateinstitute field.
	 * @var        string
	 */
	protected $doctorateinstitute;

	/**
	 * The value for the honorificprefix field.
	 * @var        string
	 */
	protected $honorificprefix;

	/**
	 * The value for the honorificsuffix field.
	 * @var        string
	 */
	protected $honorificsuffix;

	/**
	 * The value for the membership field.
	 * @var        string
	 */
	protected $membership;

	/**
	 * The value for the specialty field.
	 * @var        string
	 */
	protected $specialty;

	/**
	 * The value for the testimonial field.
	 * @var        string
	 */
	protected $testimonial;

	/**
	 * The value for the sort field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $sort;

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
		$this->userstatus = '\'Active\'';
		$this->iscloser = 0;
		$this->isrep = 0;
		$this->staffpage = 0;
		$this->usealternatename = 0;
		$this->sort = 0;
	}

	/**
	 * Initializes internal state of BaseTblusers object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [userid] column value.
	 * 
	 * @return     int
	 */
	public function getUserID()
	{
		return $this->userid;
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
	 * Get the [mypassword] column value.
	 * 
	 * @return     string
	 */
	public function getMyPassword()
	{
		return $this->mypassword;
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
	 * Get the [department] column value.
	 *   
	 * @return     int
	 */
	public function getDepartment()
	{
		return $this->department;
	}

	/**
	 * Get the [userstatus] column value.
	 * 
	 * @return     string
	 */
	public function getUserStatus()
	{
		return $this->userstatus;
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
	 * Get the [usertype] column value.
	 * 
	 * @return     int
	 */
	public function getUserType()
	{
		return $this->usertype;
	}

	/**
	 * Get the [iscloser] column value.
	 * 
	 * @return     int
	 */
	public function getIsCloser()
	{
		return $this->iscloser;
	}

	/**
	 * Get the [isrep] column value.
	 * 
	 * @return     int
	 */
	public function getIsRep()
	{
		return $this->isrep;
	}

	/**
	 * Get the [authorurl] column value.
	 * 
	 * @return     string
	 */
	public function getAuthorURL()
	{
		return $this->authorurl;
	}

	/**
	 * Get the [facebookurl] column value.
	 * 
	 * @return     string
	 */
	public function getFacebookURL()
	{
		return $this->facebookurl;
	}

	/**
	 * Get the [gplusurl] column value.
	 * 
	 * @return     string
	 */
	public function getGPlusURL()
	{
		return $this->gplusurl;
	}

	/**
	 * Get the [twitterurl] column value.
	 * 
	 * @return     string
	 */
	public function getTwitterURL()
	{
		return $this->twitterurl;
	}

	/**
	 * Get the [imageurl] column value.
	 * 
	 * @return     string
	 */
	public function getImageURL()
	{
		return $this->imageurl;
	}

	/**
	 * Get the [authorbio] column value.
	 * 
	 * @return     string
	 */
	public function getAuthorBio()
	{
		return $this->authorbio;
	}

	/**
	 * Get the [crmid] column value.
	 * 
	 * @return     int
	 */
	public function getCRMID()
	{
		return $this->crmid;
	}

	/**
	 * Get the [linkedurl] column value.
	 * 
	 * @return     string
	 */
	public function getLinkedURL()
	{
		return $this->linkedurl;
	}

	/**
	 * Get the [instaurl] column value.
	 * 
	 * @return     string
	 */
	public function getInstaURL()
	{
		return $this->instaurl;
	}

	/**
	 * Get the [clientid] column value.
	 * 
	 * @return     int
	 */
	public function getClientID()
	{
		return $this->clientid;
	}

	/**
	 * Get the [staffpage] column value.
	 * 
	 * @return     int
	 */
	public function getStaffPage()
	{
		return $this->staffpage;
	}

	/**
	 * Get the [jobtitle] column value.
	 * 
	 * @return     string
	 */
	public function getJobTitle()
	{
		return $this->jobtitle;
	}

	/**
	 * Get the [phone] column value.
	 * 
	 * @return     string
	 */
	public function getPhone()
	{
		return $this->phone;
	}

	/**
	 * Get the [videourl] column value.
	 * 
	 * @return     string
	 */
	public function getVideoURL()
	{
		return $this->videourl;
	}

	/**
	 * Get the [alternatename] column value.
	 * 
	 * @return     string
	 */
	public function getAlternateName()
	{
		return $this->alternatename;
	}

	/**
	 * Get the [usealternatename] column value.
	 * 
	 * @return     int
	 */
	public function getUseAlternateName()
	{
		return $this->usealternatename;
	}

	/**
	 * Get the [emailaddress2] column value.
	 * 
	 * @return     string
	 */
	public function getEmailAddress2()
	{
		return $this->emailaddress2;
	}

	/**
	 * Get the [department2] column value.
	 * 
	 * @return     int
	 */
	public function getDepartment2()
	{
		return $this->department2;
	}

	/**
	 * Get the [profileimage1] column value.
	 * 
	 * @return     string
	 */
	public function getProfileImage1()
	{
		return $this->profileimage1;
	}

	/**
	 * Get the [profileimage2] column value.
	 * 
	 * @return     string
	 */
	public function getProfileImage2()
	{
		return $this->profileimage2;
	}

	/**
	 * Get the [profileimage3] column value.
	 * 
	 * @return     string
	 */
	public function getProfileImage3()
	{
		return $this->profileimage3;
	}

	/**
	 * Get the [pinteresturl] column value.
	 * 
	 * @return     string
	 */
	public function getPinterestURL()
	{
		return $this->pinteresturl;
	}

	/**
	 * Get the [summary] column value.
	 * 
	 * @return     string
	 */
	public function getSummary()
	{
		return $this->summary;
	}

	/**
	 * Get the [undergraddegree] column value.
	 * 
	 * @return     string
	 */
	public function getUnderGradDegree()
	{
		return $this->undergraddegree;
	}

	/**
	 * Get the [undergradinstitute] column value.
	 * 
	 * @return     string
	 */
	public function getUnderGradInstitute()
	{
		return $this->undergradinstitute;
	}

	/**
	 * Get the [postgraddegree] column value.
	 * 
	 * @return     string
	 */
	public function getPostGradDegree()
	{
		return $this->postgraddegree;
	}

	/**
	 * Get the [postgradinstitute] column value.
	 * 
	 * @return     string
	 */
	public function getPostGradInstitute()
	{
		return $this->postgradinstitute;
	}

	/**
	 * Get the [doctoratedegree] column value.
	 * 
	 * @return     string
	 */
	public function getDoctorateDegree()
	{
		return $this->doctoratedegree;
	}

	/**
	 * Get the [doctorateinstitute] column value.
	 * 
	 * @return     string
	 */
	public function getDoctorateInstitute()
	{
		return $this->doctorateinstitute;
	}

	/**
	 * Get the [honorificprefix] column value.
	 * 
	 * @return     string
	 */
	public function getHonorificPrefix()
	{
		return $this->honorificprefix;
	}

	/**
	 * Get the [honorificsuffix] column value.
	 * 
	 * @return     string
	 */
	public function getHonorificSuffix()
	{
		return $this->honorificsuffix;
	}

	/**
	 * Get the [membership] column value.
	 * 
	 * @return     string
	 */
	public function getMembership()
	{
		return $this->membership;
	}

	/**
	 * Get the [specialty] column value.
	 * 
	 * @return     string
	 */
	public function getSpecialty()
	{
		return $this->specialty;
	}

	/**
	 * Get the [testimonial] column value.
	 * 
	 * @return     string
	 */
	public function getTestimonial()
	{
		return $this->testimonial;
	}

	/**
	 * Get the [sort] column value.
	 * 
	 * @return     int
	 */
	public function getSort()
	{
		return $this->sort;
	}

	/**
	 * Set the value of [userid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setUserID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->userid !== $v) {
			$this->userid = $v;
			$this->modifiedColumns[] = TblusersPeer::USERID;
		}

		return $this;
	} // setUserID()

	/**
	 * Set the value of [emailaddress] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setEmailAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->emailaddress !== $v) {
			$this->emailaddress = $v;
			$this->modifiedColumns[] = TblusersPeer::EMAILADDRESS;
		}

		return $this;
	} // setEmailAddress()

	/**
	 * Set the value of [mypassword] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setMyPassword($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->mypassword !== $v) {
			$this->mypassword = $v;
			$this->modifiedColumns[] = TblusersPeer::MYPASSWORD;
		}

		return $this;
	} // setMyPassword()

	/**
	 * Set the value of [firstname] column.
	 *   
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setFirstName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->firstname !== $v) {
			$this->firstname = $v;
			$this->modifiedColumns[] = TblusersPeer::FIRSTNAME;
		}

		return $this;
	} // setFirstName()

	/**
	 * Set the value of [lastname] column.
	 *  
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setLastName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->lastname !== $v) {
			$this->lastname = $v;
			$this->modifiedColumns[] = TblusersPeer::LASTNAME;
		}

		return $this;
	} // setLastName()

	/**
	 * Set the value of [department] column.
	 *   
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setDepartment($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->department !== $v) {
			$this->department = $v;
			$this->modifiedColumns[] = TblusersPeer::DEPARTMENT;
		}

		return $this;
	} // setDepartment()

	/**
	 * Set the value of [userstatus] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setUserStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->userstatus !== $v || $this->isNew()) {
			$this->userstatus = $v;
			$this->modifiedColumns[] = TblusersPeer::USERSTATUS;
		}

		return $this;
	} // setUserStatus()

	/**
	 * Set the value of [companyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companyid !== $v) {
			$this->companyid = $v;
			$this->modifiedColumns[] = TblusersPeer::COMPANYID;
		}

		return $this;
	} // setCompanyID()

	/**
	 * Set the value of [usertype] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setUserType($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->usertype !== $v) {
			$this->usertype = $v;
			$this->modifiedColumns[] = TblusersPeer::USERTYPE;
		}

		return $this;
	} // setUserType()

	/**
	 * Set the value of [iscloser] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setIsCloser($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->iscloser !== $v || $this->isNew()) {
			$this->iscloser = $v;
			$this->modifiedColumns[] = TblusersPeer::ISCLOSER;
		}

		return $this;
	} // setIsCloser()

	/**
	 * Set the value of [isrep] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setIsRep($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isrep !== $v || $this->isNew()) {
			$this->isrep = $v;
			$this->modifiedColumns[] = TblusersPeer::ISREP;
		}

		return $this;
	} // setIsRep()

	/**
	 * Set the value of [authorurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setAuthorURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->authorurl !== $v) {
			$this->authorurl = $v;
			$this->modifiedColumns[] = TblusersPeer::AUTHORURL;
		}

		return $this;
	} // setAuthorURL()

	/**
	 * Set the value of [facebookurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setFacebookURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->facebookurl !== $v) {
			$this->facebookurl = $v;
			$this->modifiedColumns[] = TblusersPeer::FACEBOOKURL;
		}

		return $this;
	} // setFacebookURL()

	/**
	 * Set the value of [gplusurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setGPlusURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->gplusurl !== $v) {
			$this->gplusurl = $v;
			$this->modifiedColumns[] = TblusersPeer::GPLUSURL;
		}

		return $this;
	} // setGPlusURL()

	/**
	 * Set the value of [twitterurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setTwitterURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->twitterurl !== $v) {
			$this->twitterurl = $v;
			$this->modifiedColumns[] = TblusersPeer::TWITTERURL;
		}

		return $this;
	} // setTwitterURL()

	/**
	 * Set the value of [imageurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setImageURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->imageurl !== $v) {
			$this->imageurl = $v;
			$this->modifiedColumns[] = TblusersPeer::IMAGEURL;
		}

		return $this;
	} // setImageURL()

	/**
	 * Set the value of [authorbio] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setAuthorBio($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->authorbio !== $v) {
			$this->authorbio = $v;
			$this->modifiedColumns[] = TblusersPeer::AUTHORBIO;
		}

		return $this;
	} // setAuthorBio()

	/**
	 * Set the value of [crmid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setCRMID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->crmid !== $v) {
			$this->crmid = $v;
			$this->modifiedColumns[] = TblusersPeer::CRMID;
		}

		return $this;
	} // setCRMID()

	/**
	 * Set the value of [linkedurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setLinkedURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->linkedurl !== $v) {
			$this->linkedurl = $v;
			$this->modifiedColumns[] = TblusersPeer::LINKEDURL;
		}

		return $this;
	} // setLinkedURL()

	/**
	 * Set the value of [instaurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setInstaURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->instaurl !== $v) {
			$this->instaurl = $v;
			$this->modifiedColumns[] = TblusersPeer::INSTAURL;
		}

		return $this;
	} // setInstaURL()

	/**
	 * Set the value of [clientid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setClientID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clientid !== $v) {
			$this->clientid = $v;
			$this->modifiedColumns[] = TblusersPeer::CLIENTID;
		}

		return $this;
	} // setClientID()

	/**
	 * Set the value of [staffpage] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setStaffPage($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->staffpage !== $v || $this->isNew()) {
			$this->staffpage = $v;
			$this->modifiedColumns[] = TblusersPeer::STAFFPAGE;
		}

		return $this;
	} // setStaffPage()

	/**
	 * Set the value of [jobtitle] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setJobTitle($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->jobtitle !== $v) {
			$this->jobtitle = $v;
			$this->modifiedColumns[] = TblusersPeer::JOBTITLE;
		}

		return $this;
	} // setJobTitle()

	/**
	 * Set the value of [phone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->phone !== $v) {
			$this->phone = $v;
			$this->modifiedColumns[] = TblusersPeer::PHONE;
		}

		return $this;
	} // setPhone()

	/**
	 * Set the value of [videourl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setVideoURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->videourl !== $v) {
			$this->videourl = $v;
			$this->modifiedColumns[] = TblusersPeer::VIDEOURL;
		}

		return $this;
	} // setVideoURL()

	/**
	 * Set the value of [alternatename] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setAlternateName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->alternatename !== $v) {
			$this->alternatename = $v;
			$this->modifiedColumns[] = TblusersPeer::ALTERNATENAME;
		}

		return $this;
	} // setAlternateName()

	/**
	 * Set the value of [usealternatename] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setUseAlternateName($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->usealternatename !== $v || $this->isNew()) {
			$this->usealternatename = $v;
			$this->modifiedColumns[] = TblusersPeer::USEALTERNATENAME;
		}

		return $this;
	} // setUseAlternateName()

	/**
	 * Set the value of [emailaddress2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setEmailAddress2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->emailaddress2 !== $v) {
			$this->emailaddress2 = $v;
			$this->modifiedColumns[] = TblusersPeer::EMAILADDRESS2;
		}

		return $this;
	} // setEmailAddress2()

	/**
	 * Set the value of [department2] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setDepartment2($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->department2 !== $v) {
			$this->department2 = $v;
			$this->modifiedColumns[] = TblusersPeer::DEPARTMENT2;
		}

		return $this;
	} // setDepartment2()

	/**
	 * Set the value of [profileimage1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setProfileImage1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->profileimage1 !== $v) {
			$this->profileimage1 = $v;
			$this->modifiedColumns[] = TblusersPeer::PROFILEIMAGE1;
		}

		return $this;
	} // setProfileImage1()

	/**
	 * Set the value of [profileimage2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setProfileImage2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->profileimage2 !== $v) {
			$this->profileimage2 = $v;
			$this->modifiedColumns[] = TblusersPeer::PROFILEIMAGE2;
		}

		return $this;
	} // setProfileImage2()

	/**
	 * Set the value of [profileimage3] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setProfileImage3($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->profileimage3 !== $v) {
			$this->profileimage3 = $v;
			$this->modifiedColumns[] = TblusersPeer::PROFILEIMAGE3;
		}

		return $this;
	} // setProfileImage3()

	/**
	 * Set the value of [pinteresturl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setPinterestURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pinteresturl !== $v) {
			$this->pinteresturl = $v;
			$this->modifiedColumns[] = TblusersPeer::PINTERESTURL;
		}

		return $this;
	} // setPinterestURL()

	/**
	 * Set the value of [summary] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setSummary($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->summary !== $v) {
			$this->summary = $v;
			$this->modifiedColumns[] = TblusersPeer::SUMMARY;
		}

		return $this;
	} // setSummary()

	/**
	 * Set the value of [undergraddegree] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setUnderGradDegree($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->undergraddegree !== $v) {
			$this->undergraddegree = $v;
			$this->modifiedColumns[] = TblusersPeer::UNDERGRADDEGREE;
		}

		return $this;
	} // setUnderGradDegree()

	/**
	 * Set the value of [undergradinstitute] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setUnderGradInstitute($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->undergradinstitute !== $v) {
			$this->undergradinstitute = $v;
			$this->modifiedColumns[] = TblusersPeer::UNDERGRADINSTITUTE;
		}

		return $this;
	} // setUnderGradInstitute()

	/**
	 * Set the value of [postgraddegree] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setPostGradDegree($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->postgraddegree !== $v) {
			$this->postgraddegree = $v;
			$this->modifiedColumns[] = TblusersPeer::POSTGRADDEGREE;
		}

		return $this;
	} // setPostGradDegree()

	/**
	 * Set the value of [postgradinstitute] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setPostGradInstitute($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->postgradinstitute !== $v) {
			$this->postgradinstitute = $v;
			$this->modifiedColumns[] = TblusersPeer::POSTGRADINSTITUTE;
		}

		return $this;
	} // setPostGradInstitute()

	/**
	 * Set the value of [doctoratedegree] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setDoctorateDegree($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->doctoratedegree !== $v) {
			$this->doctoratedegree = $v;
			$this->modifiedColumns[] = TblusersPeer::DOCTORATEDEGREE;
		}

		return $this;
	} // setDoctorateDegree()

	/**
	 * Set the value of [doctorateinstitute] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setDoctorateInstitute($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->doctorateinstitute !== $v) {
			$this->doctorateinstitute = $v;
			$this->modifiedColumns[] = TblusersPeer::DOCTORATEINSTITUTE;
		}

		return $this;
	} // setDoctorateInstitute()

	/**
	 * Set the value of [honorificprefix] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setHonorificPrefix($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->honorificprefix !== $v) {
			$this->honorificprefix = $v;
			$this->modifiedColumns[] = TblusersPeer::HONORIFICPREFIX;
		}

		return $this;
	} // setHonorificPrefix()

	/**
	 * Set the value of [honorificsuffix] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setHonorificSuffix($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->honorificsuffix !== $v) {
			$this->honorificsuffix = $v;
			$this->modifiedColumns[] = TblusersPeer::HONORIFICSUFFIX;
		}

		return $this;
	} // setHonorificSuffix()

	/**
	 * Set the value of [membership] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setMembership($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->membership !== $v) {
			$this->membership = $v;
			$this->modifiedColumns[] = TblusersPeer::MEMBERSHIP;
		}

		return $this;
	} // setMembership()

	/**
	 * Set the value of [specialty] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setSpecialty($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->specialty !== $v) {
			$this->specialty = $v;
			$this->modifiedColumns[] = TblusersPeer::SPECIALTY;
		}

		return $this;
	} // setSpecialty()

	/**
	 * Set the value of [testimonial] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setTestimonial($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->testimonial !== $v) {
			$this->testimonial = $v;
			$this->modifiedColumns[] = TblusersPeer::TESTIMONIAL;
		}

		return $this;
	} // setTestimonial()

	/**
	 * Set the value of [sort] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblusers The current object (for fluent API support)
	 */
	public function setSort($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->sort !== $v || $this->isNew()) {
			$this->sort = $v;
			$this->modifiedColumns[] = TblusersPeer::SORT;
		}

		return $this;
	} // setSort()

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
			if ($this->userstatus !== '\'Active\'') {
				return false;
			}

			if ($this->iscloser !== 0) {
				return false;
			}

			if ($this->isrep !== 0) {
				return false;
			}

			if ($this->staffpage !== 0) {
				return false;
			}

			if ($this->usealternatename !== 0) {
				return false;
			}

			if ($this->sort !== 0) {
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

			$this->userid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->emailaddress = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->mypassword = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->firstname = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->lastname = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->department = ($row[$startcol + 5] !== null) ? (int) $row[$startcol + 5] : null;
			$this->userstatus = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->companyid = ($row[$startcol + 7] !== null) ? (int) $row[$startcol + 7] : null;
			$this->usertype = ($row[$startcol + 8] !== null) ? (int) $row[$startcol + 8] : null;
			$this->iscloser = ($row[$startcol + 9] !== null) ? (int) $row[$startcol + 9] : null;
			$this->isrep = ($row[$startcol + 10] !== null) ? (int) $row[$startcol + 10] : null;
			$this->authorurl = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->facebookurl = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->gplusurl = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->twitterurl = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->imageurl = ($row[$startcol + 15] !== null) ? (string) $row[$startcol + 15] : null;
			$this->authorbio = ($row[$startcol + 16] !== null) ? (string) $row[$startcol + 16] : null;
			$this->crmid = ($row[$startcol + 17] !== null) ? (int) $row[$startcol + 17] : null;
			$this->linkedurl = ($row[$startcol + 18] !== null) ? (string) $row[$startcol + 18] : null;
			$this->instaurl = ($row[$startcol + 19] !== null) ? (string) $row[$startcol + 19] : null;
			$this->clientid = ($row[$startcol + 20] !== null) ? (int) $row[$startcol + 20] : null;
			$this->staffpage = ($row[$startcol + 21] !== null) ? (int) $row[$startcol + 21] : null;
			$this->jobtitle = ($row[$startcol + 22] !== null) ? (string) $row[$startcol + 22] : null;
			$this->phone = ($row[$startcol + 23] !== null) ? (string) $row[$startcol + 23] : null;
			$this->videourl = ($row[$startcol + 24] !== null) ? (string) $row[$startcol + 24] : null;
			$this->alternatename = ($row[$startcol + 25] !== null) ? (string) $row[$startcol + 25] : null;
			$this->usealternatename = ($row[$startcol + 26] !== null) ? (int) $row[$startcol + 26] : null;
			$this->emailaddress2 = ($row[$startcol + 27] !== null) ? (string) $row[$startcol + 27] : null;
			$this->department2 = ($row[$startcol + 28] !== null) ? (int) $row[$startcol + 28] : null;
			$this->profileimage1 = ($row[$startcol + 29] !== null) ? (string) $row[$startcol + 29] : null;
			$this->profileimage2 = ($row[$startcol + 30] !== null) ? (string) $row[$startcol + 30] : null;
			$this->profileimage3 = ($row[$startcol + 31] !== null) ? (string) $row[$startcol + 31] : null;
			$this->pinteresturl = ($row[$startcol + 32] !== null) ? (string) $row[$startcol + 32] : null;
			$this->summary = ($row[$startcol + 33] !== null) ? (string) $row[$startcol + 33] : null;
			$this->undergraddegree = ($row[$startcol + 34] !== null) ? (string) $row[$startcol + 34] : null;
			$this->undergradinstitute = ($row[$startcol + 35] !== null) ? (string) $row[$startcol + 35] : null;
			$this->postgraddegree = ($row[$startcol + 36] !== null) ? (string) $row[$startcol + 36] : null;
			$this->postgradinstitute = ($row[$startcol + 37] !== null) ? (string) $row[$startcol + 37] : null;
			$this->doctoratedegree = ($row[$startcol + 38] !== null) ? (string) $row[$startcol + 38] : null;
			$this->doctorateinstitute = ($row[$startcol + 39] !== null) ? (string) $row[$startcol + 39] : null;
			$this->honorificprefix = ($row[$startcol + 40] !== null) ? (string) $row[$startcol + 40] : null;
			$this->honorificsuffix = ($row[$startcol + 41] !== null) ? (string) $row[$startcol + 41] : null;
			$this->membership = ($row[$startcol + 42] !== null) ? (string) $row[$startcol + 42] : null;
			$this->specialty = ($row[$startcol + 43] !== null) ? (string) $row[$startcol + 43] : null;
			$this->testimonial = ($row[$startcol + 44] !== null) ? (string) $row[$startcol + 44] : null;
			$this->sort = ($row[$startcol + 45] !== null) ? (int) $row[$startcol + 45] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 46; // 46 = TblusersPeer::NUM_COLUMNS - TblusersPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblusers object", $e);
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
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblusersPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblusersQuery::create()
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
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblusersPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblusersPeer::USERID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblusersPeer::USERID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblusersPeer::USERID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setUserID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblusersPeer::doUpdate($this, $con);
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


			if (($retval = TblusersPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblusersPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getUserID();
				break;
			case 1:
				return $this->getEmailAddress();
				break;
			case 2:
				return $this->getMyPassword();
				break;
			case 3:
				return $this->getFirstName();
				break;
			case 4:
				return $this->getLastName();
				break;
			case 5:
				return $this->getDepartment();
				break;
			case 6:
				return $this->getUserStatus();
				break;
			case 7:
				return $this->getCompanyID();
				break;
			case 8:
				return $this->getUserType();
				break;
			case 9:
				return $this->getIsCloser();
				break;
			case 10:
				return $this->getIsRep();
				break;
			case 11:
				return $this->getAuthorURL();
				break;
			case 12:
				return $this->getFacebookURL();
				break;
			case 13:
				return $this->getGPlusURL();
				break;
			case 14:
				return $this->getTwitterURL();
				break;
			case 15:
				return $this->getImageURL();
				break;
			case 16:
				return $this->getAuthorBio();
				break;
			case 17:
				return $this->getCRMID();
				break;
			case 18:
				return $this->getLinkedURL();
				break;
			case 19:
				return $this->getInstaURL();
				break;
			case 20:
				return $this->getClientID();
				break;
			case 21:
				return $this->getStaffPage();
				break;
			case 22:
				return $this->getJobTitle();
				break;
			case 23:
				return $this->getPhone();
				break;
			case 24:
				return $this->getVideoURL();
				break;
			case 25:
				return $this->getAlternateName();
				break;
			case 26:
				return $this->getUseAlternateName();
				break;
			case 27:
				return $this->getEmailAddress2();
				break;
			case 28:
				return $this->getDepartment2();
				break;
			case 29:
				return $this->getProfileImage1();
				break;
			case 30:
				return $this->getProfileImage2();
				break;
			case 31:
				return $this->getProfileImage3();
				break;
			case 32:
				return $this->getPinterestURL();
				break;
			case 33:
				return $this->getSummary();
				break;
			case 34:
				return $this->getUnderGradDegree();
				break;
			case 35:
				return $this->getUnderGradInstitute();
				break;
			case 36:
				return $this->getPostGradDegree();
				break;
			case 37:
				return $this->getPostGradInstitute();
				break;
			case 38:
				return $this->getDoctorateDegree();
				break;
			case 39:
				return $this->getDoctorateInstitute();
				break;
			case 40:
				return $this->getHonorificPrefix();
				break;
			case 41:
				return $this->getHonorificSuffix();
				break;
			case 42:
				return $this->getMembership();
				break;
			case 43:
				return $this->getSpecialty();
				break;
			case 44:
				return $this->getTestimonial();
				break;
			case 45:
				return $this->getSort();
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
		$keys = TblusersPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getUserID(),
			$keys[1] => $this->getEmailAddress(),
			$keys[2] => $this->getMyPassword(),
			$keys[3] => $this->getFirstName(),
			$keys[4] => $this->getLastName(),
			$keys[5] => $this->getDepartment(),
			$keys[6] => $this->getUserStatus(),
			$keys[7] => $this->getCompanyID(),
			$keys[8] => $this->getUserType(),
			$keys[9] => $this->getIsCloser(),
			$keys[10] => $this->getIsRep(),
			$keys[11] => $this->getAuthorURL(),
			$keys[12] => $this->getFacebookURL(),
			$keys[13] => $this->getGPlusURL(),
			$keys[14] => $this->getTwitterURL(),
			$keys[15] => $this->getImageURL(),
			$keys[16] => $this->getAuthorBio(),
			$keys[17] => $this->getCRMID(),
			$keys[18] => $this->getLinkedURL(),
			$keys[19] => $this->getInstaURL(),
			$keys[20] => $this->getClientID(),
			$keys[21] => $this->getStaffPage(),
			$keys[22] => $this->getJobTitle(),
			$keys[23] => $this->getPhone(),
			$keys[24] => $this->getVideoURL(),
			$keys[25] => $this->getAlternateName(),
			$keys[26] => $this->getUseAlternateName(),
			$keys[27] => $this->getEmailAddress2(),
			$keys[28] => $this->getDepartment2(),
			$keys[29] => $this->getProfileImage1(),
			$keys[30] => $this->getProfileImage2(),
			$keys[31] => $this->getProfileImage3(),
			$keys[32] => $this->getPinterestURL(),
			$keys[33] => $this->getSummary(),
			$keys[34] => $this->getUnderGradDegree(),
			$keys[35] => $this->getUnderGradInstitute(),
			$keys[36] => $this->getPostGradDegree(),
			$keys[37] => $this->getPostGradInstitute(),
			$keys[38] => $this->getDoctorateDegree(),
			$keys[39] => $this->getDoctorateInstitute(),
			$keys[40] => $this->getHonorificPrefix(),
			$keys[41] => $this->getHonorificSuffix(),
			$keys[42] => $this->getMembership(),
			$keys[43] => $this->getSpecialty(),
			$keys[44] => $this->getTestimonial(),
			$keys[45] => $this->getSort(),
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
		$pos = TblusersPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setUserID($value);
				break;
			case 1:
				$this->setEmailAddress($value);
				break;
			case 2:
				$this->setMyPassword($value);
				break;
			case 3:
				$this->setFirstName($value);
				break;
			case 4:
				$this->setLastName($value);
				break;
			case 5:
				$this->setDepartment($value);
				break;
			case 6:
				$this->setUserStatus($value);
				break;
			case 7:
				$this->setCompanyID($value);
				break;
			case 8:
				$this->setUserType($value);
				break;
			case 9:
				$this->setIsCloser($value);
				break;
			case 10:
				$this->setIsRep($value);
				break;
			case 11:
				$this->setAuthorURL($value);
				break;
			case 12:
				$this->setFacebookURL($value);
				break;
			case 13:
				$this->setGPlusURL($value);
				break;
			case 14:
				$this->setTwitterURL($value);
				break;
			case 15:
				$this->setImageURL($value);
				break;
			case 16:
				$this->setAuthorBio($value);
				break;
			case 17:
				$this->setCRMID($value);
				break;
			case 18:
				$this->setLinkedURL($value);
				break;
			case 19:
				$this->setInstaURL($value);
				break;
			case 20:
				$this->setClientID($value);
				break;
			case 21:
				$this->setStaffPage($value);
				break;
			case 22:
				$this->setJobTitle($value);
				break;
			case 23:
				$this->setPhone($value);
				break;
			case 24:
				$this->setVideoURL($value);
				break;
			case 25:
				$this->setAlternateName($value);
				break;
			case 26:
				$this->setUseAlternateName($value);
				break;
			case 27:
				$this->setEmailAddress2($value);
				break;
			case 28:
				$this->setDepartment2($value);
				break;
			case 29:
				$this->setProfileImage1($value);
				break;
			case 30:
				$this->setProfileImage2($value);
				break;
			case 31:
				$this->setProfileImage3($value);
				break;
			case 32:
				$this->setPinterestURL($value);
				break;
			case 33:
				$this->setSummary($value);
				break;
			case 34:
				$this->setUnderGradDegree($value);
				break;
			case 35:
				$this->setUnderGradInstitute($value);
				break;
			case 36:
				$this->setPostGradDegree($value);
				break;
			case 37:
				$this->setPostGradInstitute($value);
				break;
			case 38:
				$this->setDoctorateDegree($value);
				break;
			case 39:
				$this->setDoctorateInstitute($value);
				break;
			case 40:
				$this->setHonorificPrefix($value);
				break;
			case 41:
				$this->setHonorificSuffix($value);
				break;
			case 42:
				$this->setMembership($value);
				break;
			case 43:
				$this->setSpecialty($value);
				break;
			case 44:
				$this->setTestimonial($value);
				break;
			case 45:
				$this->setSort($value);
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
		$keys = TblusersPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setUserID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setEmailAddress($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setMyPassword($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setFirstName($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setLastName($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setDepartment($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setUserStatus($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setCompanyID($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setUserType($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setIsCloser($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setIsRep($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setAuthorURL($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setFacebookURL($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setGPlusURL($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setTwitterURL($arr[$keys[14]]);
		if (array_key_exists($keys[15], $arr)) $this->setImageURL($arr[$keys[15]]);
		if (array_key_exists($keys[16], $arr)) $this->setAuthorBio($arr[$keys[16]]);
		if (array_key_exists($keys[17], $arr)) $this->setCRMID($arr[$keys[17]]);
		if (array_key_exists($keys[18], $arr)) $this->setLinkedURL($arr[$keys[18]]);
		if (array_key_exists($keys[19], $arr)) $this->setInstaURL($arr[$keys[19]]);
		if (array_key_exists($keys[20], $arr)) $this->setClientID($arr[$keys[20]]);
		if (array_key_exists($keys[21], $arr)) $this->setStaffPage($arr[$keys[21]]);
		if (array_key_exists($keys[22], $arr)) $this->setJobTitle($arr[$keys[22]]);
		if (array_key_exists($keys[23], $arr)) $this->setPhone($arr[$keys[23]]);
		if (array_key_exists($keys[24], $arr)) $this->setVideoURL($arr[$keys[24]]);
		if (array_key_exists($keys[25], $arr)) $this->setAlternateName($arr[$keys[25]]);
		if (array_key_exists($keys[26], $arr)) $this->setUseAlternateName($arr[$keys[26]]);
		if (array_key_exists($keys[27], $arr)) $this->setEmailAddress2($arr[$keys[27]]);
		if (array_key_exists($keys[28], $arr)) $this->setDepartment2($arr[$keys[28]]);
		if (array_key_exists($keys[29], $arr)) $this->setProfileImage1($arr[$keys[29]]);
		if (array_key_exists($keys[30], $arr)) $this->setProfileImage2($arr[$keys[30]]);
		if (array_key_exists($keys[31], $arr)) $this->setProfileImage3($arr[$keys[31]]);
		if (array_key_exists($keys[32], $arr)) $this->setPinterestURL($arr[$keys[32]]);
		if (array_key_exists($keys[33], $arr)) $this->setSummary($arr[$keys[33]]);
		if (array_key_exists($keys[34], $arr)) $this->setUnderGradDegree($arr[$keys[34]]);
		if (array_key_exists($keys[35], $arr)) $this->setUnderGradInstitute($arr[$keys[35]]);
		if (array_key_exists($keys[36], $arr)) $this->setPostGradDegree($arr[$keys[36]]);
		if (array_key_exists($keys[37], $arr)) $this->setPostGradInstitute($arr[$keys[37]]);
		if (array_key_exists($keys[38], $arr)) $this->setDoctorateDegree($arr[$keys[38]]);
		if (array_key_exists($keys[39], $arr)) $this->setDoctorateInstitute($arr[$keys[39]]);
		if (array_key_exists($keys[40], $arr)) $this->setHonorificPrefix($arr[$keys[40]]);
		if (array_key_exists($keys[41], $arr)) $this->setHonorificSuffix($arr[$keys[41]]);
		if (array_key_exists($keys[42], $arr)) $this->setMembership($arr[$keys[42]]);
		if (array_key_exists($keys[43], $arr)) $this->setSpecialty($arr[$keys[43]]);
		if (array_key_exists($keys[44], $arr)) $this->setTestimonial($arr[$keys[44]]);
		if (array_key_exists($keys[45], $arr)) $this->setSort($arr[$keys[45]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblusersPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblusersPeer::USERID)) $criteria->add(TblusersPeer::USERID, $this->userid);
		if ($this->isColumnModified(TblusersPeer::EMAILADDRESS)) $criteria->add(TblusersPeer::EMAILADDRESS, $this->emailaddress);
		if ($this->isColumnModified(TblusersPeer::MYPASSWORD)) $criteria->add(TblusersPeer::MYPASSWORD, $this->mypassword);
		if ($this->isColumnModified(TblusersPeer::FIRSTNAME)) $criteria->add(TblusersPeer::FIRSTNAME, $this->firstname);
		if ($this->isColumnModified(TblusersPeer::LASTNAME)) $criteria->add(TblusersPeer::LASTNAME, $this->lastname);
		if ($this->isColumnModified(TblusersPeer::DEPARTMENT)) $criteria->add(TblusersPeer::DEPARTMENT, $this->department);
		if ($this->isColumnModified(TblusersPeer::USERSTATUS)) $criteria->add(TblusersPeer::USERSTATUS, $this->userstatus);
		if ($this->isColumnModified(TblusersPeer::COMPANYID)) $criteria->add(TblusersPeer::COMPANYID, $this->companyid);
		if ($this->isColumnModified(TblusersPeer::USERTYPE)) $criteria->add(TblusersPeer::USERTYPE, $this->usertype);
		if ($this->isColumnModified(TblusersPeer::ISCLOSER)) $criteria->add(TblusersPeer::ISCLOSER, $this->iscloser);
		if ($this->isColumnModified(TblusersPeer::ISREP)) $criteria->add(TblusersPeer::ISREP, $this->isrep);
		if ($this->isColumnModified(TblusersPeer::AUTHORURL)) $criteria->add(TblusersPeer::AUTHORURL, $this->authorurl);
		if ($this->isColumnModified(TblusersPeer::FACEBOOKURL)) $criteria->add(TblusersPeer::FACEBOOKURL, $this->facebookurl);
		if ($this->isColumnModified(TblusersPeer::GPLUSURL)) $criteria->add(TblusersPeer::GPLUSURL, $this->gplusurl);
		if ($this->isColumnModified(TblusersPeer::TWITTERURL)) $criteria->add(TblusersPeer::TWITTERURL, $this->twitterurl);
		if ($this->isColumnModified(TblusersPeer::IMAGEURL)) $criteria->add(TblusersPeer::IMAGEURL, $this->imageurl);
		if ($this->isColumnModified(TblusersPeer::AUTHORBIO)) $criteria->add(TblusersPeer::AUTHORBIO, $this->authorbio);
		if ($this->isColumnModified(TblusersPeer::CRMID)) $criteria->add(TblusersPeer::CRMID, $this->crmid);
		if ($this->isColumnModified(TblusersPeer::LINKEDURL)) $criteria->add(TblusersPeer::LINKEDURL, $this->linkedurl);
		if ($this->isColumnModified(TblusersPeer::INSTAURL)) $criteria->add(TblusersPeer::INSTAURL, $this->instaurl);
		if ($this->isColumnModified(TblusersPeer::CLIENTID)) $criteria->add(TblusersPeer::CLIENTID, $this->clientid);
		if ($this->isColumnModified(TblusersPeer::STAFFPAGE)) $criteria->add(TblusersPeer::STAFFPAGE, $this->staffpage);
		if ($this->isColumnModified(TblusersPeer::JOBTITLE)) $criteria->add(TblusersPeer::JOBTITLE, $this->jobtitle);
		if ($this->isColumnModified(TblusersPeer::PHONE)) $criteria->add(TblusersPeer::PHONE, $this->phone);
		if ($this->isColumnModified(TblusersPeer::VIDEOURL)) $criteria->add(TblusersPeer::VIDEOURL, $this->videourl);
		if ($this->isColumnModified(TblusersPeer::ALTERNATENAME)) $criteria->add(TblusersPeer::ALTERNATENAME, $this->alternatename);
		if ($this->isColumnModified(TblusersPeer::USEALTERNATENAME)) $criteria->add(TblusersPeer::USEALTERNATENAME, $this->usealternatename);
		if ($this->isColumnModified(TblusersPeer::EMAILADDRESS2)) $criteria->add(TblusersPeer::EMAILADDRESS2, $this->emailaddress2);
		if ($this->isColumnModified(TblusersPeer::DEPARTMENT2)) $criteria->add(TblusersPeer::DEPARTMENT2, $this->department2);
		if ($this->isColumnModified(TblusersPeer::PROFILEIMAGE1)) $criteria->add(TblusersPeer::PROFILEIMAGE1, $this->profileimage1);
		if ($this->isColumnModified(TblusersPeer::PROFILEIMAGE2)) $criteria->add(TblusersPeer::PROFILEIMAGE2, $this->profileimage2);
		if ($this->isColumnModified(TblusersPeer::PROFILEIMAGE3)) $criteria->add(TblusersPeer::PROFILEIMAGE3, $this->profileimage3);
		if ($this->isColumnModified(TblusersPeer::PINTERESTURL)) $criteria->add(TblusersPeer::PINTERESTURL, $this->pinteresturl);
		if ($this->isColumnModified(TblusersPeer::SUMMARY)) $criteria->add(TblusersPeer::SUMMARY, $this->summary);
		if ($this->isColumnModified(TblusersPeer::UNDERGRADDEGREE)) $criteria->add(TblusersPeer::UNDERGRADDEGREE, $this->undergraddegree);
		if ($this->isColumnModified(TblusersPeer::UNDERGRADINSTITUTE)) $criteria->add(TblusersPeer::UNDERGRADINSTITUTE, $this->undergradinstitute);
		if ($this->isColumnModified(TblusersPeer::POSTGRADDEGREE)) $criteria->add(TblusersPeer::POSTGRADDEGREE, $this->postgraddegree);
		if ($this->isColumnModified(TblusersPeer::POSTGRADINSTITUTE)) $criteria->add(TblusersPeer::POSTGRADINSTITUTE, $this->postgradinstitute);
		if ($this->isColumnModified(TblusersPeer::DOCTORATEDEGREE)) $criteria->add(TblusersPeer::DOCTORATEDEGREE, $this->doctoratedegree);
		if ($this->isColumnModified(TblusersPeer::DOCTORATEINSTITUTE)) $criteria->add(TblusersPeer::DOCTORATEINSTITUTE, $this->doctorateinstitute);
		if ($this->isColumnModified(TblusersPeer::HONORIFICPREFIX)) $criteria->add(TblusersPeer::HONORIFICPREFIX, $this->honorificprefix);
		if ($this->isColumnModified(TblusersPeer::HONORIFICSUFFIX)) $criteria->add(TblusersPeer::HONORIFICSUFFIX, $this->honorificsuffix);
		if ($this->isColumnModified(TblusersPeer::MEMBERSHIP)) $criteria->add(TblusersPeer::MEMBERSHIP, $this->membership);
		if ($this->isColumnModified(TblusersPeer::SPECIALTY)) $criteria->add(TblusersPeer::SPECIALTY, $this->specialty);
		if ($this->isColumnModified(TblusersPeer::TESTIMONIAL)) $criteria->add(TblusersPeer::TESTIMONIAL, $this->testimonial);
		if ($this->isColumnModified(TblusersPeer::SORT)) $criteria->add(TblusersPeer::SORT, $this->sort);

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
		$criteria = new Criteria(TblusersPeer::DATABASE_NAME);
		$criteria->add(TblusersPeer::USERID, $this->userid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getUserID();
	}

	/**
	 * Generic method to set the primary key (userid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setUserID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getUserID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblusers (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setEmailAddress($this->emailaddress);
		$copyObj->setMyPassword($this->mypassword);
		$copyObj->setFirstName($this->firstname);
		$copyObj->setLastName($this->lastname);
		$copyObj->setDepartment($this->department);
		$copyObj->setUserStatus($this->userstatus);
		$copyObj->setCompanyID($this->companyid);
		$copyObj->setUserType($this->usertype);
		$copyObj->setIsCloser($this->iscloser);
		$copyObj->setIsRep($this->isrep);
		$copyObj->setAuthorURL($this->authorurl);
		$copyObj->setFacebookURL($this->facebookurl);
		$copyObj->setGPlusURL($this->gplusurl);
		$copyObj->setTwitterURL($this->twitterurl);
		$copyObj->setImageURL($this->imageurl);
		$copyObj->setAuthorBio($this->authorbio);
		$copyObj->setCRMID($this->crmid);
		$copyObj->setLinkedURL($this->linkedurl);
		$copyObj->setInstaURL($this->instaurl);
		$copyObj->setClientID($this->clientid);
		$copyObj->setStaffPage($this->staffpage);
		$copyObj->setJobTitle($this->jobtitle);
		$copyObj->setPhone($this->phone);
		$copyObj->setVideoURL($this->videourl);
		$copyObj->setAlternateName($this->alternatename);
		$copyObj->setUseAlternateName($this->usealternatename);
		$copyObj->setEmailAddress2($this->emailaddress2);
		$copyObj->setDepartment2($this->department2);
		$copyObj->setProfileImage1($this->profileimage1);
		$copyObj->setProfileImage2($this->profileimage2);
		$copyObj->setProfileImage3($this->profileimage3);
		$copyObj->setPinterestURL($this->pinteresturl);
		$copyObj->setSummary($this->summary);
		$copyObj->setUnderGradDegree($this->undergraddegree);
		$copyObj->setUnderGradInstitute($this->undergradinstitute);
		$copyObj->setPostGradDegree($this->postgraddegree);
		$copyObj->setPostGradInstitute($this->postgradinstitute);
		$copyObj->setDoctorateDegree($this->doctoratedegree);
		$copyObj->setDoctorateInstitute($this->doctorateinstitute);
		$copyObj->setHonorificPrefix($this->honorificprefix);
		$copyObj->setHonorificSuffix($this->honorificsuffix);
		$copyObj->setMembership($this->membership);
		$copyObj->setSpecialty($this->specialty);
		$copyObj->setTestimonial($this->testimonial);
		$copyObj->setSort($this->sort);

		$copyObj->setNew(true);
		$copyObj->setUserID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblusers Clone of current object.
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
	 * @return     TblusersPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblusersPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->userid = null;
		$this->emailaddress = null;
		$this->mypassword = null;
		$this->firstname = null;
		$this->lastname = null;
		$this->department = null;
		$this->userstatus = null;
		$this->companyid = null;
		$this->usertype = null;
		$this->iscloser = null;
		$this->isrep = null;
		$this->authorurl = null;
		$this->facebookurl = null;
		$this->gplusurl = null;
		$this->twitterurl = null;
		$this->imageurl = null;
		$this->authorbio = null;
		$this->crmid = null;
		$this->linkedurl = null;
		$this->instaurl = null;
		$this->clientid = null;
		$this->staffpage = null;
		$this->jobtitle = null;
		$this->phone = null;
		$this->videourl = null;
		$this->alternatename = null;
		$this->usealternatename = null;
		$this->emailaddress2 = null;
		$this->department2 = null;
		$this->profileimage1 = null;
		$this->profileimage2 = null;
		$this->profileimage3 = null;
		$this->pinteresturl = null;
		$this->summary = null;
		$this->undergraddegree = null;
		$this->undergradinstitute = null;
		$this->postgraddegree = null;
		$this->postgradinstitute = null;
		$this->doctoratedegree = null;
		$this->doctorateinstitute = null;
		$this->honorificprefix = null;
		$this->honorificsuffix = null;
		$this->membership = null;
		$this->specialty = null;
		$this->testimonial = null;
		$this->sort = null;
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

} // BaseTblusers
