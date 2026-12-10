<?php


/**
 * Base class that represents a row from the 'tblClients' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclients extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblclientsPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblclientsPeer
	 */
	protected static $peer;

	/**
	 * The value for the clientid field.
	 * @var        int
	 */
	protected $clientid;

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
	 * The value for the ipaddress field.
	 * @var        string
	 */
	protected $ipaddress;

	/**
	 * The value for the maskedcard field.
	 * @var        string
	 */
	protected $maskedcard;

	/**
	 * The value for the createddate field.
	 * @var        string
	 */
	protected $createddate;

	/**
	 * The value for the first4 field.
	 * @var        string
	 */
	protected $first4;

	/**
	 * The value for the last4 field.
	 * @var        string
	 */
	protected $last4;

	/**
	 * The value for the ispartial field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $ispartial;

	/**
	 * The value for the partialdate field.
	 * @var        string
	 */
	protected $partialdate;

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
	 * The value for the leadid field.
	 * @var        int
	 */
	protected $leadid;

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
	 * The value for the csuserid field.
	 * @var        int
	 */
	protected $csuserid;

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
		$this->ispartial = 0;
	}

	/**
	 * Initializes internal state of BaseTblclients object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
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
	 * Get the [ipaddress] column value.
	 * 
	 * @return     string
	 */
	public function getIPAddress()
	{
		return $this->ipaddress;
	}

	/**
	 * Get the [maskedcard] column value.
	 * 
	 * @return     string
	 */
	public function getMaskedCard()
	{
		return $this->maskedcard;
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
	 * Get the [first4] column value.
	 * 
	 * @return     string
	 */
	public function getFirst4()
	{
		return $this->first4;
	}

	/**
	 * Get the [last4] column value.
	 * 
	 * @return     string
	 */
	public function getLast4()
	{
		return $this->last4;
	}

	/**
	 * Get the [ispartial] column value.
	 * 
	 * @return     int
	 */
	public function getIsPartial()
	{
		return $this->ispartial;
	}

	/**
	 * Get the [optionally formatted] temporal [partialdate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getPartialDate($format = 'Y-m-d H:i:s')
	{
		if ($this->partialdate === null) {
			return null;
		}


		if ($this->partialdate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->partialdate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->partialdate, true), $x);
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
	 * Get the [leadid] column value.
	 * 
	 * @return     int
	 */
	public function getLeadID()
	{
		return $this->leadid;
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
	 * Get the [csuserid] column value.
	 * 
	 * @return     int
	 */
	public function getCSUserID()
	{
		return $this->csuserid;
	}

	/**
	 * Set the value of [clientid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setClientID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clientid !== $v) {
			$this->clientid = $v;
			$this->modifiedColumns[] = TblclientsPeer::CLIENTID;
		}

		return $this;
	} // setClientID()

	/**
	 * Set the value of [firstname] column.
	 *  
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setFirstName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->firstname !== $v) {
			$this->firstname = $v;
			$this->modifiedColumns[] = TblclientsPeer::FIRSTNAME;
		}

		return $this;
	} // setFirstName()

	/**
	 * Set the value of [lastname] column.
	 *  
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setLastName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->lastname !== $v) {
			$this->lastname = $v;
			$this->modifiedColumns[] = TblclientsPeer::LASTNAME;
		}

		return $this;
	} // setLastName()

	/**
	 * Set the value of [emailaddress] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setEmailAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->emailaddress !== $v) {
			$this->emailaddress = $v;
			$this->modifiedColumns[] = TblclientsPeer::EMAILADDRESS;
		}

		return $this;
	} // setEmailAddress()

	/**
	 * Set the value of [homephone] column.
	 *  
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setHomePhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->homephone !== $v) {
			$this->homephone = $v;
			$this->modifiedColumns[] = TblclientsPeer::HOMEPHONE;
		}

		return $this;
	} // setHomePhone()

	/**
	 * Set the value of [workphone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setWorkPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->workphone !== $v) {
			$this->workphone = $v;
			$this->modifiedColumns[] = TblclientsPeer::WORKPHONE;
		}

		return $this;
	} // setWorkPhone()

	/**
	 * Set the value of [cellphone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setCellPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->cellphone !== $v) {
			$this->cellphone = $v;
			$this->modifiedColumns[] = TblclientsPeer::CELLPHONE;
		}

		return $this;
	} // setCellPhone()

	/**
	 * Set the value of [shippingaddress1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setShippingAddress1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingaddress1 !== $v) {
			$this->shippingaddress1 = $v;
			$this->modifiedColumns[] = TblclientsPeer::SHIPPINGADDRESS1;
		}

		return $this;
	} // setShippingAddress1()

	/**
	 * Set the value of [shippingaddress2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setShippingAddress2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingaddress2 !== $v) {
			$this->shippingaddress2 = $v;
			$this->modifiedColumns[] = TblclientsPeer::SHIPPINGADDRESS2;
		}

		return $this;
	} // setShippingAddress2()

	/**
	 * Set the value of [shippingcity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setShippingCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingcity !== $v) {
			$this->shippingcity = $v;
			$this->modifiedColumns[] = TblclientsPeer::SHIPPINGCITY;
		}

		return $this;
	} // setShippingCity()

	/**
	 * Set the value of [shippingstate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setShippingState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingstate !== $v) {
			$this->shippingstate = $v;
			$this->modifiedColumns[] = TblclientsPeer::SHIPPINGSTATE;
		}

		return $this;
	} // setShippingState()

	/**
	 * Set the value of [shippingzip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setShippingZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingzip !== $v) {
			$this->shippingzip = $v;
			$this->modifiedColumns[] = TblclientsPeer::SHIPPINGZIP;
		}

		return $this;
	} // setShippingZip()

	/**
	 * Set the value of [ipaddress] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setIPAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->ipaddress !== $v) {
			$this->ipaddress = $v;
			$this->modifiedColumns[] = TblclientsPeer::IPADDRESS;
		}

		return $this;
	} // setIPAddress()

	/**
	 * Set the value of [maskedcard] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setMaskedCard($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->maskedcard !== $v) {
			$this->maskedcard = $v;
			$this->modifiedColumns[] = TblclientsPeer::MASKEDCARD;
		}

		return $this;
	} // setMaskedCard()

	/**
	 * Sets the value of [createddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblclients The current object (for fluent API support)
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
				$this->modifiedColumns[] = TblclientsPeer::CREATEDDATE;
			}
		} // if either are not null

		return $this;
	} // setCreatedDate()

	/**
	 * Set the value of [first4] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setFirst4($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->first4 !== $v) {
			$this->first4 = $v;
			$this->modifiedColumns[] = TblclientsPeer::FIRST4;
		}

		return $this;
	} // setFirst4()

	/**
	 * Set the value of [last4] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setLast4($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->last4 !== $v) {
			$this->last4 = $v;
			$this->modifiedColumns[] = TblclientsPeer::LAST4;
		}

		return $this;
	} // setLast4()

	/**
	 * Set the value of [ispartial] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setIsPartial($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ispartial !== $v || $this->isNew()) {
			$this->ispartial = $v;
			$this->modifiedColumns[] = TblclientsPeer::ISPARTIAL;
		}

		return $this;
	} // setIsPartial()

	/**
	 * Sets the value of [partialdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setPartialDate($v)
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

		if ( $this->partialdate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->partialdate !== null && $tmpDt = new DateTime($this->partialdate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->partialdate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblclientsPeer::PARTIALDATE;
			}
		} // if either are not null

		return $this;
	} // setPartialDate()

	/**
	 * Set the value of [publisherid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setPublisherID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->publisherid !== $v) {
			$this->publisherid = $v;
			$this->modifiedColumns[] = TblclientsPeer::PUBLISHERID;
		}

		return $this;
	} // setPublisherID()

	/**
	 * Set the value of [subid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setSubID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->subid !== $v) {
			$this->subid = $v;
			$this->modifiedColumns[] = TblclientsPeer::SUBID;
		}

		return $this;
	} // setSubID()

	/**
	 * Set the value of [companyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companyid !== $v) {
			$this->companyid = $v;
			$this->modifiedColumns[] = TblclientsPeer::COMPANYID;
		}

		return $this;
	} // setCompanyID()

	/**
	 * Set the value of [clickid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setClickID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clickid !== $v) {
			$this->clickid = $v;
			$this->modifiedColumns[] = TblclientsPeer::CLICKID;
		}

		return $this;
	} // setClickID()

	/**
	 * Set the value of [landingpageid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setLandingPageID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->landingpageid !== $v) {
			$this->landingpageid = $v;
			$this->modifiedColumns[] = TblclientsPeer::LANDINGPAGEID;
		}

		return $this;
	} // setLandingPageID()

	/**
	 * Set the value of [productid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setProductID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->productid !== $v) {
			$this->productid = $v;
			$this->modifiedColumns[] = TblclientsPeer::PRODUCTID;
		}

		return $this;
	} // setProductID()

	/**
	 * Set the value of [campaignid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setCampaignID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->campaignid !== $v) {
			$this->campaignid = $v;
			$this->modifiedColumns[] = TblclientsPeer::CAMPAIGNID;
		}

		return $this;
	} // setCampaignID()

	/**
	 * Set the value of [leadid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setLeadID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->leadid !== $v) {
			$this->leadid = $v;
			$this->modifiedColumns[] = TblclientsPeer::LEADID;
		}

		return $this;
	} // setLeadID()

	/**
	 * Set the value of [refercompanyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setReferCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->refercompanyid !== $v) {
			$this->refercompanyid = $v;
			$this->modifiedColumns[] = TblclientsPeer::REFERCOMPANYID;
		}

		return $this;
	} // setReferCompanyID()

	/**
	 * Set the value of [shippingcountry] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setShippingCountry($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->shippingcountry !== $v) {
			$this->shippingcountry = $v;
			$this->modifiedColumns[] = TblclientsPeer::SHIPPINGCOUNTRY;
		}

		return $this;
	} // setShippingCountry()

	/**
	 * Set the value of [csuserid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclients The current object (for fluent API support)
	 */
	public function setCSUserID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->csuserid !== $v) {
			$this->csuserid = $v;
			$this->modifiedColumns[] = TblclientsPeer::CSUSERID;
		}

		return $this;
	} // setCSUserID()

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
			if ($this->ispartial !== 0) {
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

			$this->clientid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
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
			$this->ipaddress = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->maskedcard = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->createddate = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->first4 = ($row[$startcol + 15] !== null) ? (string) $row[$startcol + 15] : null;
			$this->last4 = ($row[$startcol + 16] !== null) ? (string) $row[$startcol + 16] : null;
			$this->ispartial = ($row[$startcol + 17] !== null) ? (int) $row[$startcol + 17] : null;
			$this->partialdate = ($row[$startcol + 18] !== null) ? (string) $row[$startcol + 18] : null;
			$this->publisherid = ($row[$startcol + 19] !== null) ? (int) $row[$startcol + 19] : null;
			$this->subid = ($row[$startcol + 20] !== null) ? (string) $row[$startcol + 20] : null;
			$this->companyid = ($row[$startcol + 21] !== null) ? (int) $row[$startcol + 21] : null;
			$this->clickid = ($row[$startcol + 22] !== null) ? (int) $row[$startcol + 22] : null;
			$this->landingpageid = ($row[$startcol + 23] !== null) ? (int) $row[$startcol + 23] : null;
			$this->productid = ($row[$startcol + 24] !== null) ? (int) $row[$startcol + 24] : null;
			$this->campaignid = ($row[$startcol + 25] !== null) ? (int) $row[$startcol + 25] : null;
			$this->leadid = ($row[$startcol + 26] !== null) ? (int) $row[$startcol + 26] : null;
			$this->refercompanyid = ($row[$startcol + 27] !== null) ? (int) $row[$startcol + 27] : null;
			$this->shippingcountry = ($row[$startcol + 28] !== null) ? (string) $row[$startcol + 28] : null;
			$this->csuserid = ($row[$startcol + 29] !== null) ? (int) $row[$startcol + 29] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 30; // 30 = TblclientsPeer::NUM_COLUMNS - TblclientsPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblclients object", $e);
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
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblclientsPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblclientsQuery::create()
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
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblclientsPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblclientsPeer::CLIENTID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblclientsPeer::CLIENTID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblclientsPeer::CLIENTID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setClientID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblclientsPeer::doUpdate($this, $con);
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


			if (($retval = TblclientsPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblclientsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getClientID();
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
				return $this->getIPAddress();
				break;
			case 13:
				return $this->getMaskedCard();
				break;
			case 14:
				return $this->getCreatedDate();
				break;
			case 15:
				return $this->getFirst4();
				break;
			case 16:
				return $this->getLast4();
				break;
			case 17:
				return $this->getIsPartial();
				break;
			case 18:
				return $this->getPartialDate();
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
				return $this->getLeadID();
				break;
			case 27:
				return $this->getReferCompanyID();
				break;
			case 28:
				return $this->getShippingCountry();
				break;
			case 29:
				return $this->getCSUserID();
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
		$keys = TblclientsPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getClientID(),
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
			$keys[12] => $this->getIPAddress(),
			$keys[13] => $this->getMaskedCard(),
			$keys[14] => $this->getCreatedDate(),
			$keys[15] => $this->getFirst4(),
			$keys[16] => $this->getLast4(),
			$keys[17] => $this->getIsPartial(),
			$keys[18] => $this->getPartialDate(),
			$keys[19] => $this->getPublisherID(),
			$keys[20] => $this->getSubID(),
			$keys[21] => $this->getCompanyID(),
			$keys[22] => $this->getClickID(),
			$keys[23] => $this->getLandingPageID(),
			$keys[24] => $this->getProductID(),
			$keys[25] => $this->getCampaignID(),
			$keys[26] => $this->getLeadID(),
			$keys[27] => $this->getReferCompanyID(),
			$keys[28] => $this->getShippingCountry(),
			$keys[29] => $this->getCSUserID(),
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
		$pos = TblclientsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setClientID($value);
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
				$this->setIPAddress($value);
				break;
			case 13:
				$this->setMaskedCard($value);
				break;
			case 14:
				$this->setCreatedDate($value);
				break;
			case 15:
				$this->setFirst4($value);
				break;
			case 16:
				$this->setLast4($value);
				break;
			case 17:
				$this->setIsPartial($value);
				break;
			case 18:
				$this->setPartialDate($value);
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
				$this->setLeadID($value);
				break;
			case 27:
				$this->setReferCompanyID($value);
				break;
			case 28:
				$this->setShippingCountry($value);
				break;
			case 29:
				$this->setCSUserID($value);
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
		$keys = TblclientsPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setClientID($arr[$keys[0]]);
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
		if (array_key_exists($keys[12], $arr)) $this->setIPAddress($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setMaskedCard($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setCreatedDate($arr[$keys[14]]);
		if (array_key_exists($keys[15], $arr)) $this->setFirst4($arr[$keys[15]]);
		if (array_key_exists($keys[16], $arr)) $this->setLast4($arr[$keys[16]]);
		if (array_key_exists($keys[17], $arr)) $this->setIsPartial($arr[$keys[17]]);
		if (array_key_exists($keys[18], $arr)) $this->setPartialDate($arr[$keys[18]]);
		if (array_key_exists($keys[19], $arr)) $this->setPublisherID($arr[$keys[19]]);
		if (array_key_exists($keys[20], $arr)) $this->setSubID($arr[$keys[20]]);
		if (array_key_exists($keys[21], $arr)) $this->setCompanyID($arr[$keys[21]]);
		if (array_key_exists($keys[22], $arr)) $this->setClickID($arr[$keys[22]]);
		if (array_key_exists($keys[23], $arr)) $this->setLandingPageID($arr[$keys[23]]);
		if (array_key_exists($keys[24], $arr)) $this->setProductID($arr[$keys[24]]);
		if (array_key_exists($keys[25], $arr)) $this->setCampaignID($arr[$keys[25]]);
		if (array_key_exists($keys[26], $arr)) $this->setLeadID($arr[$keys[26]]);
		if (array_key_exists($keys[27], $arr)) $this->setReferCompanyID($arr[$keys[27]]);
		if (array_key_exists($keys[28], $arr)) $this->setShippingCountry($arr[$keys[28]]);
		if (array_key_exists($keys[29], $arr)) $this->setCSUserID($arr[$keys[29]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblclientsPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblclientsPeer::CLIENTID)) $criteria->add(TblclientsPeer::CLIENTID, $this->clientid);
		if ($this->isColumnModified(TblclientsPeer::FIRSTNAME)) $criteria->add(TblclientsPeer::FIRSTNAME, $this->firstname);
		if ($this->isColumnModified(TblclientsPeer::LASTNAME)) $criteria->add(TblclientsPeer::LASTNAME, $this->lastname);
		if ($this->isColumnModified(TblclientsPeer::EMAILADDRESS)) $criteria->add(TblclientsPeer::EMAILADDRESS, $this->emailaddress);
		if ($this->isColumnModified(TblclientsPeer::HOMEPHONE)) $criteria->add(TblclientsPeer::HOMEPHONE, $this->homephone);
		if ($this->isColumnModified(TblclientsPeer::WORKPHONE)) $criteria->add(TblclientsPeer::WORKPHONE, $this->workphone);
		if ($this->isColumnModified(TblclientsPeer::CELLPHONE)) $criteria->add(TblclientsPeer::CELLPHONE, $this->cellphone);
		if ($this->isColumnModified(TblclientsPeer::SHIPPINGADDRESS1)) $criteria->add(TblclientsPeer::SHIPPINGADDRESS1, $this->shippingaddress1);
		if ($this->isColumnModified(TblclientsPeer::SHIPPINGADDRESS2)) $criteria->add(TblclientsPeer::SHIPPINGADDRESS2, $this->shippingaddress2);
		if ($this->isColumnModified(TblclientsPeer::SHIPPINGCITY)) $criteria->add(TblclientsPeer::SHIPPINGCITY, $this->shippingcity);
		if ($this->isColumnModified(TblclientsPeer::SHIPPINGSTATE)) $criteria->add(TblclientsPeer::SHIPPINGSTATE, $this->shippingstate);
		if ($this->isColumnModified(TblclientsPeer::SHIPPINGZIP)) $criteria->add(TblclientsPeer::SHIPPINGZIP, $this->shippingzip);
		if ($this->isColumnModified(TblclientsPeer::IPADDRESS)) $criteria->add(TblclientsPeer::IPADDRESS, $this->ipaddress);
		if ($this->isColumnModified(TblclientsPeer::MASKEDCARD)) $criteria->add(TblclientsPeer::MASKEDCARD, $this->maskedcard);
		if ($this->isColumnModified(TblclientsPeer::CREATEDDATE)) $criteria->add(TblclientsPeer::CREATEDDATE, $this->createddate);
		if ($this->isColumnModified(TblclientsPeer::FIRST4)) $criteria->add(TblclientsPeer::FIRST4, $this->first4);
		if ($this->isColumnModified(TblclientsPeer::LAST4)) $criteria->add(TblclientsPeer::LAST4, $this->last4);
		if ($this->isColumnModified(TblclientsPeer::ISPARTIAL)) $criteria->add(TblclientsPeer::ISPARTIAL, $this->ispartial);
		if ($this->isColumnModified(TblclientsPeer::PARTIALDATE)) $criteria->add(TblclientsPeer::PARTIALDATE, $this->partialdate);
		if ($this->isColumnModified(TblclientsPeer::PUBLISHERID)) $criteria->add(TblclientsPeer::PUBLISHERID, $this->publisherid);
		if ($this->isColumnModified(TblclientsPeer::SUBID)) $criteria->add(TblclientsPeer::SUBID, $this->subid);
		if ($this->isColumnModified(TblclientsPeer::COMPANYID)) $criteria->add(TblclientsPeer::COMPANYID, $this->companyid);
		if ($this->isColumnModified(TblclientsPeer::CLICKID)) $criteria->add(TblclientsPeer::CLICKID, $this->clickid);
		if ($this->isColumnModified(TblclientsPeer::LANDINGPAGEID)) $criteria->add(TblclientsPeer::LANDINGPAGEID, $this->landingpageid);
		if ($this->isColumnModified(TblclientsPeer::PRODUCTID)) $criteria->add(TblclientsPeer::PRODUCTID, $this->productid);
		if ($this->isColumnModified(TblclientsPeer::CAMPAIGNID)) $criteria->add(TblclientsPeer::CAMPAIGNID, $this->campaignid);
		if ($this->isColumnModified(TblclientsPeer::LEADID)) $criteria->add(TblclientsPeer::LEADID, $this->leadid);
		if ($this->isColumnModified(TblclientsPeer::REFERCOMPANYID)) $criteria->add(TblclientsPeer::REFERCOMPANYID, $this->refercompanyid);
		if ($this->isColumnModified(TblclientsPeer::SHIPPINGCOUNTRY)) $criteria->add(TblclientsPeer::SHIPPINGCOUNTRY, $this->shippingcountry);
		if ($this->isColumnModified(TblclientsPeer::CSUSERID)) $criteria->add(TblclientsPeer::CSUSERID, $this->csuserid);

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
		$criteria = new Criteria(TblclientsPeer::DATABASE_NAME);
		$criteria->add(TblclientsPeer::CLIENTID, $this->clientid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getClientID();
	}

	/**
	 * Generic method to set the primary key (clientid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setClientID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getClientID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblclients (or compatible) type.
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
		$copyObj->setIPAddress($this->ipaddress);
		$copyObj->setMaskedCard($this->maskedcard);
		$copyObj->setCreatedDate($this->createddate);
		$copyObj->setFirst4($this->first4);
		$copyObj->setLast4($this->last4);
		$copyObj->setIsPartial($this->ispartial);
		$copyObj->setPartialDate($this->partialdate);
		$copyObj->setPublisherID($this->publisherid);
		$copyObj->setSubID($this->subid);
		$copyObj->setCompanyID($this->companyid);
		$copyObj->setClickID($this->clickid);
		$copyObj->setLandingPageID($this->landingpageid);
		$copyObj->setProductID($this->productid);
		$copyObj->setCampaignID($this->campaignid);
		$copyObj->setLeadID($this->leadid);
		$copyObj->setReferCompanyID($this->refercompanyid);
		$copyObj->setShippingCountry($this->shippingcountry);
		$copyObj->setCSUserID($this->csuserid);

		$copyObj->setNew(true);
		$copyObj->setClientID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblclients Clone of current object.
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
	 * @return     TblclientsPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblclientsPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->clientid = null;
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
		$this->ipaddress = null;
		$this->maskedcard = null;
		$this->createddate = null;
		$this->first4 = null;
		$this->last4 = null;
		$this->ispartial = null;
		$this->partialdate = null;
		$this->publisherid = null;
		$this->subid = null;
		$this->companyid = null;
		$this->clickid = null;
		$this->landingpageid = null;
		$this->productid = null;
		$this->campaignid = null;
		$this->leadid = null;
		$this->refercompanyid = null;
		$this->shippingcountry = null;
		$this->csuserid = null;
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

} // BaseTblclients
