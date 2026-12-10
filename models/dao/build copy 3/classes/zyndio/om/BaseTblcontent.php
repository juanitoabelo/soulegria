<?php


/**
 * Base class that represents a row from the 'tblContent' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcontent extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblcontentPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblcontentPeer
	 */
	protected static $peer;

	/**
	 * The value for the contentid field.
	 * @var        int
	 */
	protected $contentid;

	/**
	 * The value for the enteredby field.
	 * @var        int
	 */
	protected $enteredby;

	/**
	 * The value for the companyid field.
	 * @var        int
	 */
	protected $companyid;

	/**
	 * The value for the assignedto field.
	 * @var        int
	 */
	protected $assignedto;

	/**
	 * The value for the completeddate field.
	 * @var        string
	 */
	protected $completeddate;

	/**
	 * The value for the matchuserid field.
	 * @var        int
	 */
	protected $matchuserid;

	/**
	 * The value for the issubmitted field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $issubmitted;

	/**
	 * The value for the contenttype field.
	 * @var        string
	 */
	protected $contenttype;

	/**
	 * The value for the contenttitle field.
	 * @var        string
	 */
	protected $contenttitle;

	/**
	 * The value for the frontendurl field.
	 * @var        string
	 */
	protected $frontendurl;

	/**
	 * The value for the backendurl field.
	 * @var        string
	 */
	protected $backendurl;

	/**
	 * The value for the status field.
	 * @var        string
	 */
	protected $status;

	/**
	 * The value for the entereddate field.
	 * @var        string
	 */
	protected $entereddate;

	/**
	 * The value for the contentmanagernotes field.
	 * @var        string
	 */
	protected $contentmanagernotes;

	/**
	 * The value for the contentwriternotes field.
	 * @var        string
	 */
	protected $contentwriternotes;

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
		$this->issubmitted = 0;
	}

	/**
	 * Initializes internal state of BaseTblcontent object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [contentid] column value.
	 * 
	 * @return     int
	 */
	public function getContentID()
	{
		return $this->contentid;
	}

	/**
	 * Get the [enteredby] column value.
	 * 
	 * @return     int
	 */
	public function getEnteredBy()
	{
		return $this->enteredby;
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
	 * Get the [assignedto] column value.
	 * 
	 * @return     int
	 */
	public function getAssignedTo()
	{
		return $this->assignedto;
	}

	/**
	 * Get the [optionally formatted] temporal [completeddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getCompletedDate($format = 'Y-m-d H:i:s')
	{
		if ($this->completeddate === null) {
			return null;
		}


		if ($this->completeddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->completeddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->completeddate, true), $x);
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
	 * Get the [matchuserid] column value.
	 * 
	 * @return     int
	 */
	public function getMatchUserID()
	{
		return $this->matchuserid;
	}

	/**
	 * Get the [issubmitted] column value.
	 * 
	 * @return     int
	 */
	public function getIsSubmitted()
	{
		return $this->issubmitted;
	}

	/**
	 * Get the [contenttype] column value.
	 * 
	 * @return     string
	 */
	public function getContentType()
	{
		return $this->contenttype;
	}

	/**
	 * Get the [contenttitle] column value.
	 * 
	 * @return     string
	 */
	public function getContentTitle()
	{
		return $this->contenttitle;
	}

	/**
	 * Get the [frontendurl] column value.
	 * 
	 * @return     string
	 */
	public function getFrontEndURL()
	{
		return $this->frontendurl;
	}

	/**
	 * Get the [backendurl] column value.
	 * 
	 * @return     string
	 */
	public function getBackEndURL()
	{
		return $this->backendurl;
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
	 * Get the [optionally formatted] temporal [entereddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getEnteredDate($format = 'Y-m-d H:i:s')
	{
		if ($this->entereddate === null) {
			return null;
		}


		if ($this->entereddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->entereddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->entereddate, true), $x);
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
	 * Get the [contentmanagernotes] column value.
	 * 
	 * @return     string
	 */
	public function getContentManagerNotes()
	{
		return $this->contentmanagernotes;
	}

	/**
	 * Get the [contentwriternotes] column value.
	 * 
	 * @return     string
	 */
	public function getContentWriterNotes()
	{
		return $this->contentwriternotes;
	}

	/**
	 * Set the value of [contentid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setContentID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->contentid !== $v) {
			$this->contentid = $v;
			$this->modifiedColumns[] = TblcontentPeer::CONTENTID;
		}

		return $this;
	} // setContentID()

	/**
	 * Set the value of [enteredby] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setEnteredBy($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->enteredby !== $v) {
			$this->enteredby = $v;
			$this->modifiedColumns[] = TblcontentPeer::ENTEREDBY;
		}

		return $this;
	} // setEnteredBy()

	/**
	 * Set the value of [companyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companyid !== $v) {
			$this->companyid = $v;
			$this->modifiedColumns[] = TblcontentPeer::COMPANYID;
		}

		return $this;
	} // setCompanyID()

	/**
	 * Set the value of [assignedto] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setAssignedTo($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->assignedto !== $v) {
			$this->assignedto = $v;
			$this->modifiedColumns[] = TblcontentPeer::ASSIGNEDTO;
		}

		return $this;
	} // setAssignedTo()

	/**
	 * Sets the value of [completeddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setCompletedDate($v)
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

		if ( $this->completeddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->completeddate !== null && $tmpDt = new DateTime($this->completeddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->completeddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblcontentPeer::COMPLETEDDATE;
			}
		} // if either are not null

		return $this;
	} // setCompletedDate()

	/**
	 * Set the value of [matchuserid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setMatchUserID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->matchuserid !== $v) {
			$this->matchuserid = $v;
			$this->modifiedColumns[] = TblcontentPeer::MATCHUSERID;
		}

		return $this;
	} // setMatchUserID()

	/**
	 * Set the value of [issubmitted] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setIsSubmitted($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->issubmitted !== $v || $this->isNew()) {
			$this->issubmitted = $v;
			$this->modifiedColumns[] = TblcontentPeer::ISSUBMITTED;
		}

		return $this;
	} // setIsSubmitted()

	/**
	 * Set the value of [contenttype] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setContentType($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->contenttype !== $v) {
			$this->contenttype = $v;
			$this->modifiedColumns[] = TblcontentPeer::CONTENTTYPE;
		}

		return $this;
	} // setContentType()

	/**
	 * Set the value of [contenttitle] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setContentTitle($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->contenttitle !== $v) {
			$this->contenttitle = $v;
			$this->modifiedColumns[] = TblcontentPeer::CONTENTTITLE;
		}

		return $this;
	} // setContentTitle()

	/**
	 * Set the value of [frontendurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setFrontEndURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->frontendurl !== $v) {
			$this->frontendurl = $v;
			$this->modifiedColumns[] = TblcontentPeer::FRONTENDURL;
		}

		return $this;
	} // setFrontEndURL()

	/**
	 * Set the value of [backendurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setBackEndURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->backendurl !== $v) {
			$this->backendurl = $v;
			$this->modifiedColumns[] = TblcontentPeer::BACKENDURL;
		}

		return $this;
	} // setBackEndURL()

	/**
	 * Set the value of [status] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->status !== $v) {
			$this->status = $v;
			$this->modifiedColumns[] = TblcontentPeer::STATUS;
		}

		return $this;
	} // setStatus()

	/**
	 * Sets the value of [entereddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setEnteredDate($v)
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

		if ( $this->entereddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->entereddate !== null && $tmpDt = new DateTime($this->entereddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->entereddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblcontentPeer::ENTEREDDATE;
			}
		} // if either are not null

		return $this;
	} // setEnteredDate()

	/**
	 * Set the value of [contentmanagernotes] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setContentManagerNotes($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->contentmanagernotes !== $v) {
			$this->contentmanagernotes = $v;
			$this->modifiedColumns[] = TblcontentPeer::CONTENTMANAGERNOTES;
		}

		return $this;
	} // setContentManagerNotes()

	/**
	 * Set the value of [contentwriternotes] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcontent The current object (for fluent API support)
	 */
	public function setContentWriterNotes($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->contentwriternotes !== $v) {
			$this->contentwriternotes = $v;
			$this->modifiedColumns[] = TblcontentPeer::CONTENTWRITERNOTES;
		}

		return $this;
	} // setContentWriterNotes()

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
			if ($this->issubmitted !== 0) {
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

			$this->contentid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->enteredby = ($row[$startcol + 1] !== null) ? (int) $row[$startcol + 1] : null;
			$this->companyid = ($row[$startcol + 2] !== null) ? (int) $row[$startcol + 2] : null;
			$this->assignedto = ($row[$startcol + 3] !== null) ? (int) $row[$startcol + 3] : null;
			$this->completeddate = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->matchuserid = ($row[$startcol + 5] !== null) ? (int) $row[$startcol + 5] : null;
			$this->issubmitted = ($row[$startcol + 6] !== null) ? (int) $row[$startcol + 6] : null;
			$this->contenttype = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->contenttitle = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->frontendurl = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->backendurl = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->status = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->entereddate = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->contentmanagernotes = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->contentwriternotes = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 15; // 15 = TblcontentPeer::NUM_COLUMNS - TblcontentPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblcontent object", $e);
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
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblcontentPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblcontentQuery::create()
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
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblcontentPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblcontentPeer::CONTENTID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblcontentPeer::CONTENTID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblcontentPeer::CONTENTID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setContentID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblcontentPeer::doUpdate($this, $con);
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


			if (($retval = TblcontentPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblcontentPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getContentID();
				break;
			case 1:
				return $this->getEnteredBy();
				break;
			case 2:
				return $this->getCompanyID();
				break;
			case 3:
				return $this->getAssignedTo();
				break;
			case 4:
				return $this->getCompletedDate();
				break;
			case 5:
				return $this->getMatchUserID();
				break;
			case 6:
				return $this->getIsSubmitted();
				break;
			case 7:
				return $this->getContentType();
				break;
			case 8:
				return $this->getContentTitle();
				break;
			case 9:
				return $this->getFrontEndURL();
				break;
			case 10:
				return $this->getBackEndURL();
				break;
			case 11:
				return $this->getStatus();
				break;
			case 12:
				return $this->getEnteredDate();
				break;
			case 13:
				return $this->getContentManagerNotes();
				break;
			case 14:
				return $this->getContentWriterNotes();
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
		$keys = TblcontentPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getContentID(),
			$keys[1] => $this->getEnteredBy(),
			$keys[2] => $this->getCompanyID(),
			$keys[3] => $this->getAssignedTo(),
			$keys[4] => $this->getCompletedDate(),
			$keys[5] => $this->getMatchUserID(),
			$keys[6] => $this->getIsSubmitted(),
			$keys[7] => $this->getContentType(),
			$keys[8] => $this->getContentTitle(),
			$keys[9] => $this->getFrontEndURL(),
			$keys[10] => $this->getBackEndURL(),
			$keys[11] => $this->getStatus(),
			$keys[12] => $this->getEnteredDate(),
			$keys[13] => $this->getContentManagerNotes(),
			$keys[14] => $this->getContentWriterNotes(),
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
		$pos = TblcontentPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setContentID($value);
				break;
			case 1:
				$this->setEnteredBy($value);
				break;
			case 2:
				$this->setCompanyID($value);
				break;
			case 3:
				$this->setAssignedTo($value);
				break;
			case 4:
				$this->setCompletedDate($value);
				break;
			case 5:
				$this->setMatchUserID($value);
				break;
			case 6:
				$this->setIsSubmitted($value);
				break;
			case 7:
				$this->setContentType($value);
				break;
			case 8:
				$this->setContentTitle($value);
				break;
			case 9:
				$this->setFrontEndURL($value);
				break;
			case 10:
				$this->setBackEndURL($value);
				break;
			case 11:
				$this->setStatus($value);
				break;
			case 12:
				$this->setEnteredDate($value);
				break;
			case 13:
				$this->setContentManagerNotes($value);
				break;
			case 14:
				$this->setContentWriterNotes($value);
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
		$keys = TblcontentPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setContentID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setEnteredBy($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setCompanyID($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setAssignedTo($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setCompletedDate($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setMatchUserID($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setIsSubmitted($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setContentType($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setContentTitle($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setFrontEndURL($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setBackEndURL($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setStatus($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setEnteredDate($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setContentManagerNotes($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setContentWriterNotes($arr[$keys[14]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblcontentPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblcontentPeer::CONTENTID)) $criteria->add(TblcontentPeer::CONTENTID, $this->contentid);
		if ($this->isColumnModified(TblcontentPeer::ENTEREDBY)) $criteria->add(TblcontentPeer::ENTEREDBY, $this->enteredby);
		if ($this->isColumnModified(TblcontentPeer::COMPANYID)) $criteria->add(TblcontentPeer::COMPANYID, $this->companyid);
		if ($this->isColumnModified(TblcontentPeer::ASSIGNEDTO)) $criteria->add(TblcontentPeer::ASSIGNEDTO, $this->assignedto);
		if ($this->isColumnModified(TblcontentPeer::COMPLETEDDATE)) $criteria->add(TblcontentPeer::COMPLETEDDATE, $this->completeddate);
		if ($this->isColumnModified(TblcontentPeer::MATCHUSERID)) $criteria->add(TblcontentPeer::MATCHUSERID, $this->matchuserid);
		if ($this->isColumnModified(TblcontentPeer::ISSUBMITTED)) $criteria->add(TblcontentPeer::ISSUBMITTED, $this->issubmitted);
		if ($this->isColumnModified(TblcontentPeer::CONTENTTYPE)) $criteria->add(TblcontentPeer::CONTENTTYPE, $this->contenttype);
		if ($this->isColumnModified(TblcontentPeer::CONTENTTITLE)) $criteria->add(TblcontentPeer::CONTENTTITLE, $this->contenttitle);
		if ($this->isColumnModified(TblcontentPeer::FRONTENDURL)) $criteria->add(TblcontentPeer::FRONTENDURL, $this->frontendurl);
		if ($this->isColumnModified(TblcontentPeer::BACKENDURL)) $criteria->add(TblcontentPeer::BACKENDURL, $this->backendurl);
		if ($this->isColumnModified(TblcontentPeer::STATUS)) $criteria->add(TblcontentPeer::STATUS, $this->status);
		if ($this->isColumnModified(TblcontentPeer::ENTEREDDATE)) $criteria->add(TblcontentPeer::ENTEREDDATE, $this->entereddate);
		if ($this->isColumnModified(TblcontentPeer::CONTENTMANAGERNOTES)) $criteria->add(TblcontentPeer::CONTENTMANAGERNOTES, $this->contentmanagernotes);
		if ($this->isColumnModified(TblcontentPeer::CONTENTWRITERNOTES)) $criteria->add(TblcontentPeer::CONTENTWRITERNOTES, $this->contentwriternotes);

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
		$criteria = new Criteria(TblcontentPeer::DATABASE_NAME);
		$criteria->add(TblcontentPeer::CONTENTID, $this->contentid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getContentID();
	}

	/**
	 * Generic method to set the primary key (contentid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setContentID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getContentID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblcontent (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setEnteredBy($this->enteredby);
		$copyObj->setCompanyID($this->companyid);
		$copyObj->setAssignedTo($this->assignedto);
		$copyObj->setCompletedDate($this->completeddate);
		$copyObj->setMatchUserID($this->matchuserid);
		$copyObj->setIsSubmitted($this->issubmitted);
		$copyObj->setContentType($this->contenttype);
		$copyObj->setContentTitle($this->contenttitle);
		$copyObj->setFrontEndURL($this->frontendurl);
		$copyObj->setBackEndURL($this->backendurl);
		$copyObj->setStatus($this->status);
		$copyObj->setEnteredDate($this->entereddate);
		$copyObj->setContentManagerNotes($this->contentmanagernotes);
		$copyObj->setContentWriterNotes($this->contentwriternotes);

		$copyObj->setNew(true);
		$copyObj->setContentID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblcontent Clone of current object.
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
	 * @return     TblcontentPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblcontentPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->contentid = null;
		$this->enteredby = null;
		$this->companyid = null;
		$this->assignedto = null;
		$this->completeddate = null;
		$this->matchuserid = null;
		$this->issubmitted = null;
		$this->contenttype = null;
		$this->contenttitle = null;
		$this->frontendurl = null;
		$this->backendurl = null;
		$this->status = null;
		$this->entereddate = null;
		$this->contentmanagernotes = null;
		$this->contentwriternotes = null;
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

} // BaseTblcontent
