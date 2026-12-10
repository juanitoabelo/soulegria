<?php


/**
 * Base class that represents a row from the 'tblClientCampaigns' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientcampaigns extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblclientcampaignsPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblclientcampaignsPeer
	 */
	protected static $peer;

	/**
	 * The value for the clientcampaignid field.
	 * @var        int
	 */
	protected $clientcampaignid;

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
	 * The value for the fulfillmentid field.
	 * @var        int
	 */
	protected $fulfillmentid;

	/**
	 * The value for the trackingnumber field.
	 * @var        string
	 */
	protected $trackingnumber;

	/**
	 * The value for the createddate field.
	 * @var        string
	 */
	protected $createddate;

	/**
	 * The value for the status field.
	 * Note: this column has a database default value of: '\'Active\''
	 * @var        string
	 */
	protected $status;

	/**
	 * The value for the statusdate field.
	 * @var        string
	 */
	protected $statusdate;

	/**
	 * The value for the isupgrade field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isupgrade;

	/**
	 * The value for the publisherid field.
	 * @var        int
	 */
	protected $publisherid;

	/**
	 * The value for the subid field.
	 * @var        int
	 */
	protected $subid;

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
		$this->status = '\'Active\'';
		$this->isupgrade = 0;
	}

	/**
	 * Initializes internal state of BaseTblclientcampaigns object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [clientcampaignid] column value.
	 * 
	 * @return     int
	 */
	public function getClientCampaignID()
	{
		return $this->clientcampaignid;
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
	 * Get the [fulfillmentid] column value.
	 * 
	 * @return     int
	 */
	public function getFulfillmentID()
	{
		return $this->fulfillmentid;
	}

	/**
	 * Get the [trackingnumber] column value.
	 * 
	 * @return     string
	 */
	public function getTrackingNumber()
	{
		return $this->trackingnumber;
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
	 * Get the [isupgrade] column value.
	 * 
	 * @return     int
	 */
	public function getIsUpgrade()
	{
		return $this->isupgrade;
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
	 * @return     int
	 */
	public function getSubID()
	{
		return $this->subid;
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
	 * Set the value of [clientcampaignid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setClientCampaignID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clientcampaignid !== $v) {
			$this->clientcampaignid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::CLIENTCAMPAIGNID;
		}

		return $this;
	} // setClientCampaignID()

	/**
	 * Set the value of [clientid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setClientID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clientid !== $v) {
			$this->clientid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::CLIENTID;
		}

		return $this;
	} // setClientID()

	/**
	 * Set the value of [campaignid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setCampaignID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->campaignid !== $v) {
			$this->campaignid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::CAMPAIGNID;
		}

		return $this;
	} // setCampaignID()

	/**
	 * Set the value of [fulfillmentid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setFulfillmentID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->fulfillmentid !== $v) {
			$this->fulfillmentid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::FULFILLMENTID;
		}

		return $this;
	} // setFulfillmentID()

	/**
	 * Set the value of [trackingnumber] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setTrackingNumber($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->trackingnumber !== $v) {
			$this->trackingnumber = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::TRACKINGNUMBER;
		}

		return $this;
	} // setTrackingNumber()

	/**
	 * Sets the value of [createddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblclientcampaigns The current object (for fluent API support)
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
				$this->modifiedColumns[] = TblclientcampaignsPeer::CREATEDDATE;
			}
		} // if either are not null

		return $this;
	} // setCreatedDate()

	/**
	 * Set the value of [status] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->status !== $v || $this->isNew()) {
			$this->status = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::STATUS;
		}

		return $this;
	} // setStatus()

	/**
	 * Sets the value of [statusdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblclientcampaigns The current object (for fluent API support)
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
				$this->modifiedColumns[] = TblclientcampaignsPeer::STATUSDATE;
			}
		} // if either are not null

		return $this;
	} // setStatusDate()

	/**
	 * Set the value of [isupgrade] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setIsUpgrade($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isupgrade !== $v || $this->isNew()) {
			$this->isupgrade = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::ISUPGRADE;
		}

		return $this;
	} // setIsUpgrade()

	/**
	 * Set the value of [publisherid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setPublisherID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->publisherid !== $v) {
			$this->publisherid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::PUBLISHERID;
		}

		return $this;
	} // setPublisherID()

	/**
	 * Set the value of [subid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setSubID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->subid !== $v) {
			$this->subid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::SUBID;
		}

		return $this;
	} // setSubID()

	/**
	 * Set the value of [clickid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setClickID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clickid !== $v) {
			$this->clickid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::CLICKID;
		}

		return $this;
	} // setClickID()

	/**
	 * Set the value of [landingpageid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setLandingPageID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->landingpageid !== $v) {
			$this->landingpageid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::LANDINGPAGEID;
		}

		return $this;
	} // setLandingPageID()

	/**
	 * Set the value of [productid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblclientcampaigns The current object (for fluent API support)
	 */
	public function setProductID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->productid !== $v) {
			$this->productid = $v;
			$this->modifiedColumns[] = TblclientcampaignsPeer::PRODUCTID;
		}

		return $this;
	} // setProductID()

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
			if ($this->status !== '\'Active\'') {
				return false;
			}

			if ($this->isupgrade !== 0) {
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

			$this->clientcampaignid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->clientid = ($row[$startcol + 1] !== null) ? (int) $row[$startcol + 1] : null;
			$this->campaignid = ($row[$startcol + 2] !== null) ? (int) $row[$startcol + 2] : null;
			$this->fulfillmentid = ($row[$startcol + 3] !== null) ? (int) $row[$startcol + 3] : null;
			$this->trackingnumber = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->createddate = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->status = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->statusdate = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->isupgrade = ($row[$startcol + 8] !== null) ? (int) $row[$startcol + 8] : null;
			$this->publisherid = ($row[$startcol + 9] !== null) ? (int) $row[$startcol + 9] : null;
			$this->subid = ($row[$startcol + 10] !== null) ? (int) $row[$startcol + 10] : null;
			$this->clickid = ($row[$startcol + 11] !== null) ? (int) $row[$startcol + 11] : null;
			$this->landingpageid = ($row[$startcol + 12] !== null) ? (int) $row[$startcol + 12] : null;
			$this->productid = ($row[$startcol + 13] !== null) ? (int) $row[$startcol + 13] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 14; // 14 = TblclientcampaignsPeer::NUM_COLUMNS - TblclientcampaignsPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblclientcampaigns object", $e);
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
			$con = Propel::getConnection(TblclientcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblclientcampaignsPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblclientcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblclientcampaignsQuery::create()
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
			$con = Propel::getConnection(TblclientcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblclientcampaignsPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblclientcampaignsPeer::CLIENTCAMPAIGNID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblclientcampaignsPeer::CLIENTCAMPAIGNID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblclientcampaignsPeer::CLIENTCAMPAIGNID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setClientCampaignID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblclientcampaignsPeer::doUpdate($this, $con);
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


			if (($retval = TblclientcampaignsPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblclientcampaignsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getClientCampaignID();
				break;
			case 1:
				return $this->getClientID();
				break;
			case 2:
				return $this->getCampaignID();
				break;
			case 3:
				return $this->getFulfillmentID();
				break;
			case 4:
				return $this->getTrackingNumber();
				break;
			case 5:
				return $this->getCreatedDate();
				break;
			case 6:
				return $this->getStatus();
				break;
			case 7:
				return $this->getStatusDate();
				break;
			case 8:
				return $this->getIsUpgrade();
				break;
			case 9:
				return $this->getPublisherID();
				break;
			case 10:
				return $this->getSubID();
				break;
			case 11:
				return $this->getClickID();
				break;
			case 12:
				return $this->getLandingPageID();
				break;
			case 13:
				return $this->getProductID();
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
		$keys = TblclientcampaignsPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getClientCampaignID(),
			$keys[1] => $this->getClientID(),
			$keys[2] => $this->getCampaignID(),
			$keys[3] => $this->getFulfillmentID(),
			$keys[4] => $this->getTrackingNumber(),
			$keys[5] => $this->getCreatedDate(),
			$keys[6] => $this->getStatus(),
			$keys[7] => $this->getStatusDate(),
			$keys[8] => $this->getIsUpgrade(),
			$keys[9] => $this->getPublisherID(),
			$keys[10] => $this->getSubID(),
			$keys[11] => $this->getClickID(),
			$keys[12] => $this->getLandingPageID(),
			$keys[13] => $this->getProductID(),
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
		$pos = TblclientcampaignsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setClientCampaignID($value);
				break;
			case 1:
				$this->setClientID($value);
				break;
			case 2:
				$this->setCampaignID($value);
				break;
			case 3:
				$this->setFulfillmentID($value);
				break;
			case 4:
				$this->setTrackingNumber($value);
				break;
			case 5:
				$this->setCreatedDate($value);
				break;
			case 6:
				$this->setStatus($value);
				break;
			case 7:
				$this->setStatusDate($value);
				break;
			case 8:
				$this->setIsUpgrade($value);
				break;
			case 9:
				$this->setPublisherID($value);
				break;
			case 10:
				$this->setSubID($value);
				break;
			case 11:
				$this->setClickID($value);
				break;
			case 12:
				$this->setLandingPageID($value);
				break;
			case 13:
				$this->setProductID($value);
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
		$keys = TblclientcampaignsPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setClientCampaignID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setClientID($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setCampaignID($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setFulfillmentID($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setTrackingNumber($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setCreatedDate($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setStatus($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setStatusDate($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setIsUpgrade($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setPublisherID($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setSubID($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setClickID($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setLandingPageID($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setProductID($arr[$keys[13]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblclientcampaignsPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblclientcampaignsPeer::CLIENTCAMPAIGNID)) $criteria->add(TblclientcampaignsPeer::CLIENTCAMPAIGNID, $this->clientcampaignid);
		if ($this->isColumnModified(TblclientcampaignsPeer::CLIENTID)) $criteria->add(TblclientcampaignsPeer::CLIENTID, $this->clientid);
		if ($this->isColumnModified(TblclientcampaignsPeer::CAMPAIGNID)) $criteria->add(TblclientcampaignsPeer::CAMPAIGNID, $this->campaignid);
		if ($this->isColumnModified(TblclientcampaignsPeer::FULFILLMENTID)) $criteria->add(TblclientcampaignsPeer::FULFILLMENTID, $this->fulfillmentid);
		if ($this->isColumnModified(TblclientcampaignsPeer::TRACKINGNUMBER)) $criteria->add(TblclientcampaignsPeer::TRACKINGNUMBER, $this->trackingnumber);
		if ($this->isColumnModified(TblclientcampaignsPeer::CREATEDDATE)) $criteria->add(TblclientcampaignsPeer::CREATEDDATE, $this->createddate);
		if ($this->isColumnModified(TblclientcampaignsPeer::STATUS)) $criteria->add(TblclientcampaignsPeer::STATUS, $this->status);
		if ($this->isColumnModified(TblclientcampaignsPeer::STATUSDATE)) $criteria->add(TblclientcampaignsPeer::STATUSDATE, $this->statusdate);
		if ($this->isColumnModified(TblclientcampaignsPeer::ISUPGRADE)) $criteria->add(TblclientcampaignsPeer::ISUPGRADE, $this->isupgrade);
		if ($this->isColumnModified(TblclientcampaignsPeer::PUBLISHERID)) $criteria->add(TblclientcampaignsPeer::PUBLISHERID, $this->publisherid);
		if ($this->isColumnModified(TblclientcampaignsPeer::SUBID)) $criteria->add(TblclientcampaignsPeer::SUBID, $this->subid);
		if ($this->isColumnModified(TblclientcampaignsPeer::CLICKID)) $criteria->add(TblclientcampaignsPeer::CLICKID, $this->clickid);
		if ($this->isColumnModified(TblclientcampaignsPeer::LANDINGPAGEID)) $criteria->add(TblclientcampaignsPeer::LANDINGPAGEID, $this->landingpageid);
		if ($this->isColumnModified(TblclientcampaignsPeer::PRODUCTID)) $criteria->add(TblclientcampaignsPeer::PRODUCTID, $this->productid);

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
		$criteria = new Criteria(TblclientcampaignsPeer::DATABASE_NAME);
		$criteria->add(TblclientcampaignsPeer::CLIENTCAMPAIGNID, $this->clientcampaignid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getClientCampaignID();
	}

	/**
	 * Generic method to set the primary key (clientcampaignid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setClientCampaignID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getClientCampaignID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblclientcampaigns (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setClientID($this->clientid);
		$copyObj->setCampaignID($this->campaignid);
		$copyObj->setFulfillmentID($this->fulfillmentid);
		$copyObj->setTrackingNumber($this->trackingnumber);
		$copyObj->setCreatedDate($this->createddate);
		$copyObj->setStatus($this->status);
		$copyObj->setStatusDate($this->statusdate);
		$copyObj->setIsUpgrade($this->isupgrade);
		$copyObj->setPublisherID($this->publisherid);
		$copyObj->setSubID($this->subid);
		$copyObj->setClickID($this->clickid);
		$copyObj->setLandingPageID($this->landingpageid);
		$copyObj->setProductID($this->productid);

		$copyObj->setNew(true);
		$copyObj->setClientCampaignID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblclientcampaigns Clone of current object.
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
	 * @return     TblclientcampaignsPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblclientcampaignsPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->clientcampaignid = null;
		$this->clientid = null;
		$this->campaignid = null;
		$this->fulfillmentid = null;
		$this->trackingnumber = null;
		$this->createddate = null;
		$this->status = null;
		$this->statusdate = null;
		$this->isupgrade = null;
		$this->publisherid = null;
		$this->subid = null;
		$this->clickid = null;
		$this->landingpageid = null;
		$this->productid = null;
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

} // BaseTblclientcampaigns
