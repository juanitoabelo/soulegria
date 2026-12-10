<?php


/**
 * Base class that represents a row from the 'tblClientInvoices' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientinvoices extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblclientinvoicesPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblclientinvoicesPeer
	 */
	protected static $peer;

	/**
	 * The value for the clientinvoiceid field.
	 * @var        int
	 */
	protected $clientinvoiceid;

	/**
	 * The value for the clientid field.
	 * @var        int
	 */
	protected $clientid;

	/**
	 * The value for the campaignid field.
	 * @var        int
	 */
	protected $campaignid;

	/**
	 * The value for the invoiceamount field.
	 * @var        string
	 */
	protected $invoiceamount;

	/**
	 * The value for the createddate field.
	 * @var        string
	 */
	protected $createddate;

	/**
	 * The value for the chargedate field.
	 * @var        string
	 */
	protected $chargedate;

	/**
	 * The value for the isattempt field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isattempt;

	/**
	 * The value for the isapproved field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isapproved;

	/**
	 * The value for the isdeclined field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isdeclined;

	/**
	 * The value for the iserror field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $iserror;

	/**
	 * The value for the responsemessage field.
	 * @var        string
	 */
	protected $responsemessage;

	/**
	 * The value for the transactionid field.
	 * @var        string
	 */
	protected $transactionid;

	/**
	 * The value for the entireresponse field.
	 * @var        string
	 */
	protected $entireresponse;

	/**
	 * The value for the isrefund field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isrefund;

	/**
	 * The value for the refundamount field.
	 * Note: this column has a database default value of: '0'
	 * @var        string
	 */
	protected $refundamount;

	/**
	 * The value for the refunddate field.
	 * @var        string
	 */
	protected $refunddate;

	/**
	 * The value for the refundby field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $refundby;

	/**
	 * The value for the refundtransactionid field.
	 * @var        string
	 */
	protected $refundtransactionid;

	/**
	 * The value for the refundresponse field.
	 * @var        string
	 */
	protected $refundresponse;

	/**
	 * The value for the ischargeback field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $ischargeback;

	/**
	 * The value for the chargebackdate field.
	 * @var        string
	 */
	protected $chargebackdate;

	/**
	 * The value for the chargebackby field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $chargebackby;

	/**
	 * The value for the chargebackcasenum field.
	 * @var        string
	 */
	protected $chargebackcasenum;

	/**
	 * The value for the isretry field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isretry;

	/**
	 * The value for the retrynum field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $retrynum;

	/**
	 * The value for the merchantid field.
	 * @var        int
	 */
	protected $merchantid;

	/**
	 * The value for the publisherid field.
	 * Note: this column has a database default value of: 0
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
	 * The value for the productid field.
	 * @var        int
	 */
	protected $productid;

	/**
	 * The value for the ratingid field.
	 * @var        int
	 */
	protected $ratingid;

	/**
	 * The value for the chargenum field.
	 * Note: this column has a database default value of: 1
	 * @var        int
	 */
	protected $chargenum;

	/**
	 * The value for the merchantpayqueue field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $merchantpayqueue;

	/**
	 * The value for the merchantpaymentid field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $merchantpaymentid;

	/**
	 * The value for the isshipped field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isshipped;

	/**
	 * The value for the trackingnum field.
	 * @var        string
	 */
	protected $trackingnum;

	/**
	 * The value for the trackingcarrier field.
	 * @var        string
	 */
	protected $trackingcarrier;

	/**
	 * The value for the crminvoiceid field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $crminvoiceid;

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
		$this->isattempt = 0;
		$this->isapproved = 0;
		$this->isdeclined = 0;
		$this->iserror = 0;
		$this->isrefund = 0;
		$this->refundamount = '0';
		$this->refundby = 0;
		$this->ischargeback = 0;
		$this->chargebackby = 0;
		$this->isretry = 0;
		$this->retrynum = 0;
		$this->publisherid = 0;
		$this->chargenum = 1;
		$this->merchantpayqueue = 0;
		$this->merchantpaymentid = 0;
		$this->isshipped = 0;
		$this->crminvoiceid = 0;
	}

	/**
	 * Initializes internal state of BaseTblclientinvoices object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [clientinvoiceid] column value.
	 * 
	 * @return     int
	 */
	public function getClientInvoiceID()
	{
		return $this->clientinvoiceid;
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
	 * Get the [campaignid] column value.
	 * 
	 * @return     int
	 */
	public function getCampaignID()
	{
		return $this->campaignid;
	}

	/**
	 * Get the [invoiceamount] column value.
	 * 
	 * @return     string
	 */
	public function getInvoiceAmount()
	{
		return $this->invoiceamount;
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
	 * Get the [optionally formatted] temporal [chargedate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getChargeDate($format = 'Y-m-d H:i:s')
	{
		if ($this->chargedate === null) {
			return null;
		}


		if ($this->chargedate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->chargedate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->chargedate, true), $x);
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
	 * Get the [isattempt] column value.
	 * 
	 * @return     int
	 */
	public function getIsAttempt()
	{
		return $this->isattempt;
	}

	/**
	 * Get the [isapproved] column value.
	 * 
	 * @return     int
	 */
	public function getIsApproved()
	{
		return $this->isapproved;
	}

	/**
	 * Get the [isdeclined] column value.
	 * 
	 * @return     int
	 */
	public function getIsDeclined()
	{
		return $this->isdeclined;
	}

	/**
	 * Get the [iserror] column value.
	 * 
	 * @return     int
	 */
	public function getIsError()
	{
		return $this->iserror;
	}

	/**
	 * Get the [responsemessage] column value.
	 * 
	 * @return     string
	 */
	public function getResponseMessage()
	{
		return $this->responsemessage;
	}

	/**
	 * Get the [transactionid] column value.
	 * 
	 * @return     string
	 */
	public function getTransactionID()
	{
		return $this->transactionid;
	}

	/**
	 * Get the [entireresponse] column value.
	 * 
	 * @return     string
	 */
	public function getEntireResponse()
	{
		return $this->entireresponse;
	}

	/**
	 * Get the [isrefund] column value.
	 * 
	 * @return     int
	 */
	public function getIsRefund()
	{
		return $this->isrefund;
	}

	/**
	 * Get the [refundamount] column value.
	 * 
	 * @return     string
	 */
	public function getRefundAmount()
	{
		return $this->refundamount;
	}

	/**
	 * Get the [optionally formatted] temporal [refunddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getRefundDate($format = 'Y-m-d H:i:s')
	{
		if ($this->refunddate === null) {
			return null;
		}


		if ($this->refunddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->refunddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->refunddate, true), $x);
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
	 * Get the [refundby] column value.
	 * 
	 * @return     int
	 */
	public function getRefundBy()
	{
		return $this->refundby;
	}

	/**
	 * Get the [refundtransactionid] column value.
	 * 
	 * @return     string
	 */
	public function getRefundTransactionID()
	{
		return $this->refundtransactionid;
	}

	/**
	 * Get the [refundresponse] column value.
	 * 
	 * @return     string
	 */
	public function getRefundResponse()
	{
		return $this->refundresponse;
	}

	/**
	 * Get the [ischargeback] column value.
	 * 
	 * @return     int
	 */
	public function getIsChargeback()
	{
		return $this->ischargeback;
	}

	/**
	 * Get the [optionally formatted] temporal [chargebackdate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getChargebackDate($format = 'Y-m-d H:i:s')
	{
		if ($this->chargebackdate === null) {
			return null;
		}


		if ($this->chargebackdate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->chargebackdate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->chargebackdate, true), $x);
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
	 * Get the [chargebackby] column value.
	 * 
	 * @return     int
	 */
	public function getChargebackBy()
	{
		return $this->chargebackby;
	}

	/**
	 * Get the [chargebackcasenum] column value.
	 * 
	 * @return     string
	 */
	public function getChargebackCaseNum()
	{
		return $this->chargebackcasenum;
	}

	/**
	 * Get the [isretry] column value.
	 * 
	 * @return     int
	 */
	public function getIsRetry()
	{
		return $this->isretry;
	}

	/**
	 * Get the [retrynum] column value.
	 * 
	 * @return     int
	 */
	public function getRetryNum()
	{
		return $this->retrynum;
	}

	/**
	 * Get the [merchantid] column value.
	 * 
	 * @return     int
	 */
	public function getMerchantID()
	{
		return $this->merchantid;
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
	 * Get the [productid] column value.
	 * 
	 * @return     int
	 */
	public function getProductID()
	{
		return $this->productid;
	}

	/**
	 * Get the [ratingid] column value.
	 * 
	 * @return     int
	 */
	public function getRatingID()
	{
		return $this->ratingid;
	}

	/**
	 * Get the [chargenum] column value.
	 * 
	 * @return     int
	 */
	public function getChargeNum()
	{
		return $this->chargenum;
	}

	/**
	 * Get the [merchantpayqueue] column value.
	 * 
	 * @return     int
	 */
	public function getMerchantPayQueue()
	{
		return $this->merchantpayqueue;
	}

	/**
	 * Get the [merchantpaymentid] column value.
	 * 
	 * @return     int
	 */
	public function getMerchantPaymentID()
	{
		return $this->merchantpaymentid;
	}

	/**
	 * Get the [isshipped] column value.
	 * 
	 * @return     int
	 */
	public function getIsShipped()
	{
		return $this->isshipped;
	}

	/**
	 * Get the [trackingnum] column value.
	 * 
	 * @return     string
	 */
	public function getTrackingNum()
	{
		return $this->trackingnum;
	}

	/**
	 * Get the [trackingcarrier] column value.
	 * 
	 * @return     string
	 */
	public function getTrackingCarrier()
	{
		return $this->trackingcarrier;
	}

	/**
	 * Get the [crminvoiceid] column value.
	 * 
	 * @return     int
	 */
	public function getCRMInvoiceID()
	{
		return $this->crminvoiceid;
	}

	/**
	 * Set the value of [clientinvoiceid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setClientInvoiceID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clientinvoiceid !== $v) {
			$this->clientinvoiceid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::CLIENTINVOICEID;
		}

		return $this;
	} // setClientInvoiceID()

	/**
	 * Set the value of [clientid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setClientID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clientid !== $v) {
			$this->clientid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::CLIENTID;
		}

		return $this;
	} // setClientID()

	/**
	 * Set the value of [campaignid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setCampaignID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->campaignid !== $v) {
			$this->campaignid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::CAMPAIGNID;
		}

		return $this;
	} // setCampaignID()

	/**
	 * Set the value of [invoiceamount] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setInvoiceAmount($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->invoiceamount !== $v) {
			$this->invoiceamount = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::INVOICEAMOUNT;
		}

		return $this;
	} // setInvoiceAmount()

	/**
	 * Sets the value of [createddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblclientinvoices The current object (for fluent API support)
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
				$this->modifiedColumns[] = TblclientinvoicesPeer::CREATEDDATE;
			}
		} // if either are not null

		return $this;
	} // setCreatedDate()

	/**
	 * Sets the value of [chargedate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setChargeDate($v)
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

		if ( $this->chargedate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->chargedate !== null && $tmpDt = new DateTime($this->chargedate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->chargedate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblclientinvoicesPeer::CHARGEDATE;
			}
		} // if either are not null

		return $this;
	} // setChargeDate()

	/**
	 * Set the value of [isattempt] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setIsAttempt($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isattempt !== $v || $this->isNew()) {
			$this->isattempt = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ISATTEMPT;
		}

		return $this;
	} // setIsAttempt()

	/**
	 * Set the value of [isapproved] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setIsApproved($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isapproved !== $v || $this->isNew()) {
			$this->isapproved = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ISAPPROVED;
		}

		return $this;
	} // setIsApproved()

	/**
	 * Set the value of [isdeclined] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setIsDeclined($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isdeclined !== $v || $this->isNew()) {
			$this->isdeclined = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ISDECLINED;
		}

		return $this;
	} // setIsDeclined()

	/**
	 * Set the value of [iserror] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setIsError($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->iserror !== $v || $this->isNew()) {
			$this->iserror = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ISERROR;
		}

		return $this;
	} // setIsError()

	/**
	 * Set the value of [responsemessage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setResponseMessage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->responsemessage !== $v) {
			$this->responsemessage = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::RESPONSEMESSAGE;
		}

		return $this;
	} // setResponseMessage()

	/**
	 * Set the value of [transactionid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setTransactionID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->transactionid !== $v) {
			$this->transactionid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::TRANSACTIONID;
		}

		return $this;
	} // setTransactionID()

	/**
	 * Set the value of [entireresponse] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setEntireResponse($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->entireresponse !== $v) {
			$this->entireresponse = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ENTIRERESPONSE;
		}

		return $this;
	} // setEntireResponse()

	/**
	 * Set the value of [isrefund] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setIsRefund($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isrefund !== $v || $this->isNew()) {
			$this->isrefund = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ISREFUND;
		}

		return $this;
	} // setIsRefund()

	/**
	 * Set the value of [refundamount] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setRefundAmount($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->refundamount !== $v || $this->isNew()) {
			$this->refundamount = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::REFUNDAMOUNT;
		}

		return $this;
	} // setRefundAmount()

	/**
	 * Sets the value of [refunddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setRefundDate($v)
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

		if ( $this->refunddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->refunddate !== null && $tmpDt = new DateTime($this->refunddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->refunddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblclientinvoicesPeer::REFUNDDATE;
			}
		} // if either are not null

		return $this;
	} // setRefundDate()

	/**
	 * Set the value of [refundby] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setRefundBy($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->refundby !== $v || $this->isNew()) {
			$this->refundby = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::REFUNDBY;
		}

		return $this;
	} // setRefundBy()

	/**
	 * Set the value of [refundtransactionid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setRefundTransactionID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->refundtransactionid !== $v) {
			$this->refundtransactionid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::REFUNDTRANSACTIONID;
		}

		return $this;
	} // setRefundTransactionID()

	/**
	 * Set the value of [refundresponse] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setRefundResponse($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->refundresponse !== $v) {
			$this->refundresponse = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::REFUNDRESPONSE;
		}

		return $this;
	} // setRefundResponse()

	/**
	 * Set the value of [ischargeback] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setIsChargeback($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ischargeback !== $v || $this->isNew()) {
			$this->ischargeback = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ISCHARGEBACK;
		}

		return $this;
	} // setIsChargeback()

	/**
	 * Sets the value of [chargebackdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setChargebackDate($v)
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

		if ( $this->chargebackdate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->chargebackdate !== null && $tmpDt = new DateTime($this->chargebackdate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->chargebackdate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblclientinvoicesPeer::CHARGEBACKDATE;
			}
		} // if either are not null

		return $this;
	} // setChargebackDate()

	/**
	 * Set the value of [chargebackby] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setChargebackBy($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->chargebackby !== $v || $this->isNew()) {
			$this->chargebackby = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::CHARGEBACKBY;
		}

		return $this;
	} // setChargebackBy()

	/**
	 * Set the value of [chargebackcasenum] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setChargebackCaseNum($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->chargebackcasenum !== $v) {
			$this->chargebackcasenum = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::CHARGEBACKCASENUM;
		}

		return $this;
	} // setChargebackCaseNum()

	/**
	 * Set the value of [isretry] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setIsRetry($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isretry !== $v || $this->isNew()) {
			$this->isretry = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ISRETRY;
		}

		return $this;
	} // setIsRetry()

	/**
	 * Set the value of [retrynum] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setRetryNum($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->retrynum !== $v || $this->isNew()) {
			$this->retrynum = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::RETRYNUM;
		}

		return $this;
	} // setRetryNum()

	/**
	 * Set the value of [merchantid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setMerchantID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->merchantid !== $v) {
			$this->merchantid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::MERCHANTID;
		}

		return $this;
	} // setMerchantID()

	/**
	 * Set the value of [publisherid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setPublisherID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->publisherid !== $v || $this->isNew()) {
			$this->publisherid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::PUBLISHERID;
		}

		return $this;
	} // setPublisherID()

	/**
	 * Set the value of [subid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setSubID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->subid !== $v) {
			$this->subid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::SUBID;
		}

		return $this;
	} // setSubID()

	/**
	 * Set the value of [companyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companyid !== $v) {
			$this->companyid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::COMPANYID;
		}

		return $this;
	} // setCompanyID()

	/**
	 * Set the value of [productid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setProductID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->productid !== $v) {
			$this->productid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::PRODUCTID;
		}

		return $this;
	} // setProductID()

	/**
	 * Set the value of [ratingid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setRatingID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ratingid !== $v) {
			$this->ratingid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::RATINGID;
		}

		return $this;
	} // setRatingID()

	/**
	 * Set the value of [chargenum] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setChargeNum($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->chargenum !== $v || $this->isNew()) {
			$this->chargenum = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::CHARGENUM;
		}

		return $this;
	} // setChargeNum()

	/**
	 * Set the value of [merchantpayqueue] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setMerchantPayQueue($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->merchantpayqueue !== $v || $this->isNew()) {
			$this->merchantpayqueue = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::MERCHANTPAYQUEUE;
		}

		return $this;
	} // setMerchantPayQueue()

	/**
	 * Set the value of [merchantpaymentid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setMerchantPaymentID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->merchantpaymentid !== $v || $this->isNew()) {
			$this->merchantpaymentid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::MERCHANTPAYMENTID;
		}

		return $this;
	} // setMerchantPaymentID()

	/**
	 * Set the value of [isshipped] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setIsShipped($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isshipped !== $v || $this->isNew()) {
			$this->isshipped = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::ISSHIPPED;
		}

		return $this;
	} // setIsShipped()

	/**
	 * Set the value of [trackingnum] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setTrackingNum($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->trackingnum !== $v) {
			$this->trackingnum = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::TRACKINGNUM;
		}

		return $this;
	} // setTrackingNum()

	/**
	 * Set the value of [trackingcarrier] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setTrackingCarrier($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->trackingcarrier !== $v) {
			$this->trackingcarrier = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::TRACKINGCARRIER;
		}

		return $this;
	} // setTrackingCarrier()

	/**
	 * Set the value of [crminvoiceid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientinvoices The current object (for fluent API support)
	 */
	public function setCRMInvoiceID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->crminvoiceid !== $v || $this->isNew()) {
			$this->crminvoiceid = $v;
			$this->modifiedColumns[] = TblclientinvoicesPeer::CRMINVOICEID;
		}

		return $this;
	} // setCRMInvoiceID()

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
			if ($this->isattempt !== 0) {
				return false;
			}

			if ($this->isapproved !== 0) {
				return false;
			}

			if ($this->isdeclined !== 0) {
				return false;
			}

			if ($this->iserror !== 0) {
				return false;
			}

			if ($this->isrefund !== 0) {
				return false;
			}

			if ($this->refundamount !== '0') {
				return false;
			}

			if ($this->refundby !== 0) {
				return false;
			}

			if ($this->ischargeback !== 0) {
				return false;
			}

			if ($this->chargebackby !== 0) {
				return false;
			}

			if ($this->isretry !== 0) {
				return false;
			}

			if ($this->retrynum !== 0) {
				return false;
			}

			if ($this->publisherid !== 0) {
				return false;
			}

			if ($this->chargenum !== 1) {
				return false;
			}

			if ($this->merchantpayqueue !== 0) {
				return false;
			}

			if ($this->merchantpaymentid !== 0) {
				return false;
			}

			if ($this->isshipped !== 0) {
				return false;
			}

			if ($this->crminvoiceid !== 0) {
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

			$this->clientinvoiceid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->clientid = ($row[$startcol + 1] !== null) ? (int) $row[$startcol + 1] : null;
			$this->campaignid = ($row[$startcol + 2] !== null) ? (int) $row[$startcol + 2] : null;
			$this->invoiceamount = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->createddate = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->chargedate = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->isattempt = ($row[$startcol + 6] !== null) ? (int) $row[$startcol + 6] : null;
			$this->isapproved = ($row[$startcol + 7] !== null) ? (int) $row[$startcol + 7] : null;
			$this->isdeclined = ($row[$startcol + 8] !== null) ? (int) $row[$startcol + 8] : null;
			$this->iserror = ($row[$startcol + 9] !== null) ? (int) $row[$startcol + 9] : null;
			$this->responsemessage = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->transactionid = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->entireresponse = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->isrefund = ($row[$startcol + 13] !== null) ? (int) $row[$startcol + 13] : null;
			$this->refundamount = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->refunddate = ($row[$startcol + 15] !== null) ? (string) $row[$startcol + 15] : null;
			$this->refundby = ($row[$startcol + 16] !== null) ? (int) $row[$startcol + 16] : null;
			$this->refundtransactionid = ($row[$startcol + 17] !== null) ? (string) $row[$startcol + 17] : null;
			$this->refundresponse = ($row[$startcol + 18] !== null) ? (string) $row[$startcol + 18] : null;
			$this->ischargeback = ($row[$startcol + 19] !== null) ? (int) $row[$startcol + 19] : null;
			$this->chargebackdate = ($row[$startcol + 20] !== null) ? (string) $row[$startcol + 20] : null;
			$this->chargebackby = ($row[$startcol + 21] !== null) ? (int) $row[$startcol + 21] : null;
			$this->chargebackcasenum = ($row[$startcol + 22] !== null) ? (string) $row[$startcol + 22] : null;
			$this->isretry = ($row[$startcol + 23] !== null) ? (int) $row[$startcol + 23] : null;
			$this->retrynum = ($row[$startcol + 24] !== null) ? (int) $row[$startcol + 24] : null;
			$this->merchantid = ($row[$startcol + 25] !== null) ? (int) $row[$startcol + 25] : null;
			$this->publisherid = ($row[$startcol + 26] !== null) ? (int) $row[$startcol + 26] : null;
			$this->subid = ($row[$startcol + 27] !== null) ? (string) $row[$startcol + 27] : null;
			$this->companyid = ($row[$startcol + 28] !== null) ? (int) $row[$startcol + 28] : null;
			$this->productid = ($row[$startcol + 29] !== null) ? (int) $row[$startcol + 29] : null;
			$this->ratingid = ($row[$startcol + 30] !== null) ? (int) $row[$startcol + 30] : null;
			$this->chargenum = ($row[$startcol + 31] !== null) ? (int) $row[$startcol + 31] : null;
			$this->merchantpayqueue = ($row[$startcol + 32] !== null) ? (int) $row[$startcol + 32] : null;
			$this->merchantpaymentid = ($row[$startcol + 33] !== null) ? (int) $row[$startcol + 33] : null;
			$this->isshipped = ($row[$startcol + 34] !== null) ? (int) $row[$startcol + 34] : null;
			$this->trackingnum = ($row[$startcol + 35] !== null) ? (string) $row[$startcol + 35] : null;
			$this->trackingcarrier = ($row[$startcol + 36] !== null) ? (string) $row[$startcol + 36] : null;
			$this->crminvoiceid = ($row[$startcol + 37] !== null) ? (int) $row[$startcol + 37] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 38; // 38 = TblclientinvoicesPeer::NUM_COLUMNS - TblclientinvoicesPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblclientinvoices object", $e);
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
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblclientinvoicesPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblclientinvoicesQuery::create()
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
			$con = Propel::getConnection(TblclientinvoicesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblclientinvoicesPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblclientinvoicesPeer::CLIENTINVOICEID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblclientinvoicesPeer::CLIENTINVOICEID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblclientinvoicesPeer::CLIENTINVOICEID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setClientInvoiceID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblclientinvoicesPeer::doUpdate($this, $con);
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


			if (($retval = TblclientinvoicesPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblclientinvoicesPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getClientInvoiceID();
				break;
			case 1:
				return $this->getClientID();
				break;
			case 2:
				return $this->getCampaignID();
				break;
			case 3:
				return $this->getInvoiceAmount();
				break;
			case 4:
				return $this->getCreatedDate();
				break;
			case 5:
				return $this->getChargeDate();
				break;
			case 6:
				return $this->getIsAttempt();
				break;
			case 7:
				return $this->getIsApproved();
				break;
			case 8:
				return $this->getIsDeclined();
				break;
			case 9:
				return $this->getIsError();
				break;
			case 10:
				return $this->getResponseMessage();
				break;
			case 11:
				return $this->getTransactionID();
				break;
			case 12:
				return $this->getEntireResponse();
				break;
			case 13:
				return $this->getIsRefund();
				break;
			case 14:
				return $this->getRefundAmount();
				break;
			case 15:
				return $this->getRefundDate();
				break;
			case 16:
				return $this->getRefundBy();
				break;
			case 17:
				return $this->getRefundTransactionID();
				break;
			case 18:
				return $this->getRefundResponse();
				break;
			case 19:
				return $this->getIsChargeback();
				break;
			case 20:
				return $this->getChargebackDate();
				break;
			case 21:
				return $this->getChargebackBy();
				break;
			case 22:
				return $this->getChargebackCaseNum();
				break;
			case 23:
				return $this->getIsRetry();
				break;
			case 24:
				return $this->getRetryNum();
				break;
			case 25:
				return $this->getMerchantID();
				break;
			case 26:
				return $this->getPublisherID();
				break;
			case 27:
				return $this->getSubID();
				break;
			case 28:
				return $this->getCompanyID();
				break;
			case 29:
				return $this->getProductID();
				break;
			case 30:
				return $this->getRatingID();
				break;
			case 31:
				return $this->getChargeNum();
				break;
			case 32:
				return $this->getMerchantPayQueue();
				break;
			case 33:
				return $this->getMerchantPaymentID();
				break;
			case 34:
				return $this->getIsShipped();
				break;
			case 35:
				return $this->getTrackingNum();
				break;
			case 36:
				return $this->getTrackingCarrier();
				break;
			case 37:
				return $this->getCRMInvoiceID();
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
		$keys = TblclientinvoicesPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getClientInvoiceID(),
			$keys[1] => $this->getClientID(),
			$keys[2] => $this->getCampaignID(),
			$keys[3] => $this->getInvoiceAmount(),
			$keys[4] => $this->getCreatedDate(),
			$keys[5] => $this->getChargeDate(),
			$keys[6] => $this->getIsAttempt(),
			$keys[7] => $this->getIsApproved(),
			$keys[8] => $this->getIsDeclined(),
			$keys[9] => $this->getIsError(),
			$keys[10] => $this->getResponseMessage(),
			$keys[11] => $this->getTransactionID(),
			$keys[12] => $this->getEntireResponse(),
			$keys[13] => $this->getIsRefund(),
			$keys[14] => $this->getRefundAmount(),
			$keys[15] => $this->getRefundDate(),
			$keys[16] => $this->getRefundBy(),
			$keys[17] => $this->getRefundTransactionID(),
			$keys[18] => $this->getRefundResponse(),
			$keys[19] => $this->getIsChargeback(),
			$keys[20] => $this->getChargebackDate(),
			$keys[21] => $this->getChargebackBy(),
			$keys[22] => $this->getChargebackCaseNum(),
			$keys[23] => $this->getIsRetry(),
			$keys[24] => $this->getRetryNum(),
			$keys[25] => $this->getMerchantID(),
			$keys[26] => $this->getPublisherID(),
			$keys[27] => $this->getSubID(),
			$keys[28] => $this->getCompanyID(),
			$keys[29] => $this->getProductID(),
			$keys[30] => $this->getRatingID(),
			$keys[31] => $this->getChargeNum(),
			$keys[32] => $this->getMerchantPayQueue(),
			$keys[33] => $this->getMerchantPaymentID(),
			$keys[34] => $this->getIsShipped(),
			$keys[35] => $this->getTrackingNum(),
			$keys[36] => $this->getTrackingCarrier(),
			$keys[37] => $this->getCRMInvoiceID(),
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
		$pos = TblclientinvoicesPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setClientInvoiceID($value);
				break;
			case 1:
				$this->setClientID($value);
				break;
			case 2:
				$this->setCampaignID($value);
				break;
			case 3:
				$this->setInvoiceAmount($value);
				break;
			case 4:
				$this->setCreatedDate($value);
				break;
			case 5:
				$this->setChargeDate($value);
				break;
			case 6:
				$this->setIsAttempt($value);
				break;
			case 7:
				$this->setIsApproved($value);
				break;
			case 8:
				$this->setIsDeclined($value);
				break;
			case 9:
				$this->setIsError($value);
				break;
			case 10:
				$this->setResponseMessage($value);
				break;
			case 11:
				$this->setTransactionID($value);
				break;
			case 12:
				$this->setEntireResponse($value);
				break;
			case 13:
				$this->setIsRefund($value);
				break;
			case 14:
				$this->setRefundAmount($value);
				break;
			case 15:
				$this->setRefundDate($value);
				break;
			case 16:
				$this->setRefundBy($value);
				break;
			case 17:
				$this->setRefundTransactionID($value);
				break;
			case 18:
				$this->setRefundResponse($value);
				break;
			case 19:
				$this->setIsChargeback($value);
				break;
			case 20:
				$this->setChargebackDate($value);
				break;
			case 21:
				$this->setChargebackBy($value);
				break;
			case 22:
				$this->setChargebackCaseNum($value);
				break;
			case 23:
				$this->setIsRetry($value);
				break;
			case 24:
				$this->setRetryNum($value);
				break;
			case 25:
				$this->setMerchantID($value);
				break;
			case 26:
				$this->setPublisherID($value);
				break;
			case 27:
				$this->setSubID($value);
				break;
			case 28:
				$this->setCompanyID($value);
				break;
			case 29:
				$this->setProductID($value);
				break;
			case 30:
				$this->setRatingID($value);
				break;
			case 31:
				$this->setChargeNum($value);
				break;
			case 32:
				$this->setMerchantPayQueue($value);
				break;
			case 33:
				$this->setMerchantPaymentID($value);
				break;
			case 34:
				$this->setIsShipped($value);
				break;
			case 35:
				$this->setTrackingNum($value);
				break;
			case 36:
				$this->setTrackingCarrier($value);
				break;
			case 37:
				$this->setCRMInvoiceID($value);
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
		$keys = TblclientinvoicesPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setClientInvoiceID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setClientID($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setCampaignID($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setInvoiceAmount($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setCreatedDate($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setChargeDate($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setIsAttempt($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setIsApproved($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setIsDeclined($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setIsError($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setResponseMessage($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setTransactionID($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setEntireResponse($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setIsRefund($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setRefundAmount($arr[$keys[14]]);
		if (array_key_exists($keys[15], $arr)) $this->setRefundDate($arr[$keys[15]]);
		if (array_key_exists($keys[16], $arr)) $this->setRefundBy($arr[$keys[16]]);
		if (array_key_exists($keys[17], $arr)) $this->setRefundTransactionID($arr[$keys[17]]);
		if (array_key_exists($keys[18], $arr)) $this->setRefundResponse($arr[$keys[18]]);
		if (array_key_exists($keys[19], $arr)) $this->setIsChargeback($arr[$keys[19]]);
		if (array_key_exists($keys[20], $arr)) $this->setChargebackDate($arr[$keys[20]]);
		if (array_key_exists($keys[21], $arr)) $this->setChargebackBy($arr[$keys[21]]);
		if (array_key_exists($keys[22], $arr)) $this->setChargebackCaseNum($arr[$keys[22]]);
		if (array_key_exists($keys[23], $arr)) $this->setIsRetry($arr[$keys[23]]);
		if (array_key_exists($keys[24], $arr)) $this->setRetryNum($arr[$keys[24]]);
		if (array_key_exists($keys[25], $arr)) $this->setMerchantID($arr[$keys[25]]);
		if (array_key_exists($keys[26], $arr)) $this->setPublisherID($arr[$keys[26]]);
		if (array_key_exists($keys[27], $arr)) $this->setSubID($arr[$keys[27]]);
		if (array_key_exists($keys[28], $arr)) $this->setCompanyID($arr[$keys[28]]);
		if (array_key_exists($keys[29], $arr)) $this->setProductID($arr[$keys[29]]);
		if (array_key_exists($keys[30], $arr)) $this->setRatingID($arr[$keys[30]]);
		if (array_key_exists($keys[31], $arr)) $this->setChargeNum($arr[$keys[31]]);
		if (array_key_exists($keys[32], $arr)) $this->setMerchantPayQueue($arr[$keys[32]]);
		if (array_key_exists($keys[33], $arr)) $this->setMerchantPaymentID($arr[$keys[33]]);
		if (array_key_exists($keys[34], $arr)) $this->setIsShipped($arr[$keys[34]]);
		if (array_key_exists($keys[35], $arr)) $this->setTrackingNum($arr[$keys[35]]);
		if (array_key_exists($keys[36], $arr)) $this->setTrackingCarrier($arr[$keys[36]]);
		if (array_key_exists($keys[37], $arr)) $this->setCRMInvoiceID($arr[$keys[37]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblclientinvoicesPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblclientinvoicesPeer::CLIENTINVOICEID)) $criteria->add(TblclientinvoicesPeer::CLIENTINVOICEID, $this->clientinvoiceid);
		if ($this->isColumnModified(TblclientinvoicesPeer::CLIENTID)) $criteria->add(TblclientinvoicesPeer::CLIENTID, $this->clientid);
		if ($this->isColumnModified(TblclientinvoicesPeer::CAMPAIGNID)) $criteria->add(TblclientinvoicesPeer::CAMPAIGNID, $this->campaignid);
		if ($this->isColumnModified(TblclientinvoicesPeer::INVOICEAMOUNT)) $criteria->add(TblclientinvoicesPeer::INVOICEAMOUNT, $this->invoiceamount);
		if ($this->isColumnModified(TblclientinvoicesPeer::CREATEDDATE)) $criteria->add(TblclientinvoicesPeer::CREATEDDATE, $this->createddate);
		if ($this->isColumnModified(TblclientinvoicesPeer::CHARGEDATE)) $criteria->add(TblclientinvoicesPeer::CHARGEDATE, $this->chargedate);
		if ($this->isColumnModified(TblclientinvoicesPeer::ISATTEMPT)) $criteria->add(TblclientinvoicesPeer::ISATTEMPT, $this->isattempt);
		if ($this->isColumnModified(TblclientinvoicesPeer::ISAPPROVED)) $criteria->add(TblclientinvoicesPeer::ISAPPROVED, $this->isapproved);
		if ($this->isColumnModified(TblclientinvoicesPeer::ISDECLINED)) $criteria->add(TblclientinvoicesPeer::ISDECLINED, $this->isdeclined);
		if ($this->isColumnModified(TblclientinvoicesPeer::ISERROR)) $criteria->add(TblclientinvoicesPeer::ISERROR, $this->iserror);
		if ($this->isColumnModified(TblclientinvoicesPeer::RESPONSEMESSAGE)) $criteria->add(TblclientinvoicesPeer::RESPONSEMESSAGE, $this->responsemessage);
		if ($this->isColumnModified(TblclientinvoicesPeer::TRANSACTIONID)) $criteria->add(TblclientinvoicesPeer::TRANSACTIONID, $this->transactionid);
		if ($this->isColumnModified(TblclientinvoicesPeer::ENTIRERESPONSE)) $criteria->add(TblclientinvoicesPeer::ENTIRERESPONSE, $this->entireresponse);
		if ($this->isColumnModified(TblclientinvoicesPeer::ISREFUND)) $criteria->add(TblclientinvoicesPeer::ISREFUND, $this->isrefund);
		if ($this->isColumnModified(TblclientinvoicesPeer::REFUNDAMOUNT)) $criteria->add(TblclientinvoicesPeer::REFUNDAMOUNT, $this->refundamount);
		if ($this->isColumnModified(TblclientinvoicesPeer::REFUNDDATE)) $criteria->add(TblclientinvoicesPeer::REFUNDDATE, $this->refunddate);
		if ($this->isColumnModified(TblclientinvoicesPeer::REFUNDBY)) $criteria->add(TblclientinvoicesPeer::REFUNDBY, $this->refundby);
		if ($this->isColumnModified(TblclientinvoicesPeer::REFUNDTRANSACTIONID)) $criteria->add(TblclientinvoicesPeer::REFUNDTRANSACTIONID, $this->refundtransactionid);
		if ($this->isColumnModified(TblclientinvoicesPeer::REFUNDRESPONSE)) $criteria->add(TblclientinvoicesPeer::REFUNDRESPONSE, $this->refundresponse);
		if ($this->isColumnModified(TblclientinvoicesPeer::ISCHARGEBACK)) $criteria->add(TblclientinvoicesPeer::ISCHARGEBACK, $this->ischargeback);
		if ($this->isColumnModified(TblclientinvoicesPeer::CHARGEBACKDATE)) $criteria->add(TblclientinvoicesPeer::CHARGEBACKDATE, $this->chargebackdate);
		if ($this->isColumnModified(TblclientinvoicesPeer::CHARGEBACKBY)) $criteria->add(TblclientinvoicesPeer::CHARGEBACKBY, $this->chargebackby);
		if ($this->isColumnModified(TblclientinvoicesPeer::CHARGEBACKCASENUM)) $criteria->add(TblclientinvoicesPeer::CHARGEBACKCASENUM, $this->chargebackcasenum);
		if ($this->isColumnModified(TblclientinvoicesPeer::ISRETRY)) $criteria->add(TblclientinvoicesPeer::ISRETRY, $this->isretry);
		if ($this->isColumnModified(TblclientinvoicesPeer::RETRYNUM)) $criteria->add(TblclientinvoicesPeer::RETRYNUM, $this->retrynum);
		if ($this->isColumnModified(TblclientinvoicesPeer::MERCHANTID)) $criteria->add(TblclientinvoicesPeer::MERCHANTID, $this->merchantid);
		if ($this->isColumnModified(TblclientinvoicesPeer::PUBLISHERID)) $criteria->add(TblclientinvoicesPeer::PUBLISHERID, $this->publisherid);
		if ($this->isColumnModified(TblclientinvoicesPeer::SUBID)) $criteria->add(TblclientinvoicesPeer::SUBID, $this->subid);
		if ($this->isColumnModified(TblclientinvoicesPeer::COMPANYID)) $criteria->add(TblclientinvoicesPeer::COMPANYID, $this->companyid);
		if ($this->isColumnModified(TblclientinvoicesPeer::PRODUCTID)) $criteria->add(TblclientinvoicesPeer::PRODUCTID, $this->productid);
		if ($this->isColumnModified(TblclientinvoicesPeer::RATINGID)) $criteria->add(TblclientinvoicesPeer::RATINGID, $this->ratingid);
		if ($this->isColumnModified(TblclientinvoicesPeer::CHARGENUM)) $criteria->add(TblclientinvoicesPeer::CHARGENUM, $this->chargenum);
		if ($this->isColumnModified(TblclientinvoicesPeer::MERCHANTPAYQUEUE)) $criteria->add(TblclientinvoicesPeer::MERCHANTPAYQUEUE, $this->merchantpayqueue);
		if ($this->isColumnModified(TblclientinvoicesPeer::MERCHANTPAYMENTID)) $criteria->add(TblclientinvoicesPeer::MERCHANTPAYMENTID, $this->merchantpaymentid);
		if ($this->isColumnModified(TblclientinvoicesPeer::ISSHIPPED)) $criteria->add(TblclientinvoicesPeer::ISSHIPPED, $this->isshipped);
		if ($this->isColumnModified(TblclientinvoicesPeer::TRACKINGNUM)) $criteria->add(TblclientinvoicesPeer::TRACKINGNUM, $this->trackingnum);
		if ($this->isColumnModified(TblclientinvoicesPeer::TRACKINGCARRIER)) $criteria->add(TblclientinvoicesPeer::TRACKINGCARRIER, $this->trackingcarrier);
		if ($this->isColumnModified(TblclientinvoicesPeer::CRMINVOICEID)) $criteria->add(TblclientinvoicesPeer::CRMINVOICEID, $this->crminvoiceid);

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
		$criteria = new Criteria(TblclientinvoicesPeer::DATABASE_NAME);
		$criteria->add(TblclientinvoicesPeer::CLIENTINVOICEID, $this->clientinvoiceid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getClientInvoiceID();
	}

	/**
	 * Generic method to set the primary key (clientinvoiceid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setClientInvoiceID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getClientInvoiceID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblclientinvoices (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setClientID($this->clientid);
		$copyObj->setCampaignID($this->campaignid);
		$copyObj->setInvoiceAmount($this->invoiceamount);
		$copyObj->setCreatedDate($this->createddate);
		$copyObj->setChargeDate($this->chargedate);
		$copyObj->setIsAttempt($this->isattempt);
		$copyObj->setIsApproved($this->isapproved);
		$copyObj->setIsDeclined($this->isdeclined);
		$copyObj->setIsError($this->iserror);
		$copyObj->setResponseMessage($this->responsemessage);
		$copyObj->setTransactionID($this->transactionid);
		$copyObj->setEntireResponse($this->entireresponse);
		$copyObj->setIsRefund($this->isrefund);
		$copyObj->setRefundAmount($this->refundamount);
		$copyObj->setRefundDate($this->refunddate);
		$copyObj->setRefundBy($this->refundby);
		$copyObj->setRefundTransactionID($this->refundtransactionid);
		$copyObj->setRefundResponse($this->refundresponse);
		$copyObj->setIsChargeback($this->ischargeback);
		$copyObj->setChargebackDate($this->chargebackdate);
		$copyObj->setChargebackBy($this->chargebackby);
		$copyObj->setChargebackCaseNum($this->chargebackcasenum);
		$copyObj->setIsRetry($this->isretry);
		$copyObj->setRetryNum($this->retrynum);
		$copyObj->setMerchantID($this->merchantid);
		$copyObj->setPublisherID($this->publisherid);
		$copyObj->setSubID($this->subid);
		$copyObj->setCompanyID($this->companyid);
		$copyObj->setProductID($this->productid);
		$copyObj->setRatingID($this->ratingid);
		$copyObj->setChargeNum($this->chargenum);
		$copyObj->setMerchantPayQueue($this->merchantpayqueue);
		$copyObj->setMerchantPaymentID($this->merchantpaymentid);
		$copyObj->setIsShipped($this->isshipped);
		$copyObj->setTrackingNum($this->trackingnum);
		$copyObj->setTrackingCarrier($this->trackingcarrier);
		$copyObj->setCRMInvoiceID($this->crminvoiceid);

		$copyObj->setNew(true);
		$copyObj->setClientInvoiceID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblclientinvoices Clone of current object.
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
	 * @return     TblclientinvoicesPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblclientinvoicesPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->clientinvoiceid = null;
		$this->clientid = null;
		$this->campaignid = null;
		$this->invoiceamount = null;
		$this->createddate = null;
		$this->chargedate = null;
		$this->isattempt = null;
		$this->isapproved = null;
		$this->isdeclined = null;
		$this->iserror = null;
		$this->responsemessage = null;
		$this->transactionid = null;
		$this->entireresponse = null;
		$this->isrefund = null;
		$this->refundamount = null;
		$this->refunddate = null;
		$this->refundby = null;
		$this->refundtransactionid = null;
		$this->refundresponse = null;
		$this->ischargeback = null;
		$this->chargebackdate = null;
		$this->chargebackby = null;
		$this->chargebackcasenum = null;
		$this->isretry = null;
		$this->retrynum = null;
		$this->merchantid = null;
		$this->publisherid = null;
		$this->subid = null;
		$this->companyid = null;
		$this->productid = null;
		$this->ratingid = null;
		$this->chargenum = null;
		$this->merchantpayqueue = null;
		$this->merchantpaymentid = null;
		$this->isshipped = null;
		$this->trackingnum = null;
		$this->trackingcarrier = null;
		$this->crminvoiceid = null;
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

} // BaseTblclientinvoices
