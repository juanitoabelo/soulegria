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
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 25; // 25 = TblusersPeer::NUM_COLUMNS - TblusersPeer::NUM_LAZY_LOAD_COLUMNS).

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
