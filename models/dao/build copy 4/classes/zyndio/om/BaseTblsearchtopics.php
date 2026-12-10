<?php


/**
 * Base class that represents a row from the 'tblSearchTopics' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchtopics extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblsearchtopicsPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblsearchtopicsPeer
	 */
	protected static $peer;

	/**
	 * The value for the searchtopicid field.
	 * @var        int
	 */
	protected $searchtopicid;

	/**
	 * The value for the topicname field.
	 * @var        string
	 */
	protected $topicname;

	/**
	 * The value for the topicdesc field.
	 * @var        string
	 */
	protected $topicdesc;

	/**
	 * The value for the topicgroup field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $topicgroup;

	/**
	 * The value for the userid field.
	 * @var        int
	 */
	protected $userid;

	/**
	 * The value for the feedimage field.
	 * @var        string
	 */
	protected $feedimage;

	/**
	 * The value for the issection1 field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $issection1;

	/**
	 * The value for the issection2 field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $issection2;

	/**
	 * The value for the issection3 field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $issection3;

	/**
	 * The value for the issection4 field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $issection4;

	/**
	 * The value for the issection5 field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $issection5;

	/**
	 * The value for the postdate field.
	 * @var        string
	 */
	protected $postdate;

	/**
	 * The value for the moddate field.
	 * @var        string
	 */
	protected $moddate;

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
		$this->topicgroup = 0;
		$this->issection1 = 0;
		$this->issection2 = 0;
		$this->issection3 = 0;
		$this->issection4 = 0;
		$this->issection5 = 0;
	}

	/**
	 * Initializes internal state of BaseTblsearchtopics object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [searchtopicid] column value.
	 * 
	 * @return     int
	 */
	public function getSearchTopicID()
	{
		return $this->searchtopicid;
	}

	/**
	 * Get the [topicname] column value.
	 * 
	 * @return     string
	 */
	public function getTopicName()
	{
		return $this->topicname;
	}

	/**
	 * Get the [topicdesc] column value.
	 * 
	 * @return     string
	 */
	public function getTopicDesc()
	{
		return $this->topicdesc;
	}

	/**
	 * Get the [topicgroup] column value.
	 * 
	 * @return     int
	 */
	public function getTopicGroup()
	{
		return $this->topicgroup;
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
	 * Get the [feedimage] column value.
	 * 
	 * @return     string
	 */
	public function getFeedImage()
	{
		return $this->feedimage;
	}

	/**
	 * Get the [issection1] column value.
	 * 
	 * @return     int
	 */
	public function getIsSection1()
	{
		return $this->issection1;
	}

	/**
	 * Get the [issection2] column value.
	 * 
	 * @return     int
	 */
	public function getIsSection2()
	{
		return $this->issection2;
	}

	/**
	 * Get the [issection3] column value.
	 * 
	 * @return     int
	 */
	public function getIsSection3()
	{
		return $this->issection3;
	}

	/**
	 * Get the [issection4] column value.
	 * 
	 * @return     int
	 */
	public function getIsSection4()
	{
		return $this->issection4;
	}

	/**
	 * Get the [issection5] column value.
	 * 
	 * @return     int
	 */
	public function getIsSection5()
	{
		return $this->issection5;
	}

	/**
	 * Get the [optionally formatted] temporal [postdate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getPostDate($format = 'Y-m-d H:i:s')
	{
		if ($this->postdate === null) {
			return null;
		}


		if ($this->postdate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->postdate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->postdate, true), $x);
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
	 * Get the [optionally formatted] temporal [moddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getModDate($format = 'Y-m-d H:i:s')
	{
		if ($this->moddate === null) {
			return null;
		}


		if ($this->moddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->moddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->moddate, true), $x);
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
	 * Set the value of [searchtopicid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setSearchTopicID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->searchtopicid !== $v) {
			$this->searchtopicid = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::SEARCHTOPICID;
		}

		return $this;
	} // setSearchTopicID()

	/**
	 * Set the value of [topicname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setTopicName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->topicname !== $v) {
			$this->topicname = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::TOPICNAME;
		}

		return $this;
	} // setTopicName()

	/**
	 * Set the value of [topicdesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setTopicDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->topicdesc !== $v) {
			$this->topicdesc = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::TOPICDESC;
		}

		return $this;
	} // setTopicDesc()

	/**
	 * Set the value of [topicgroup] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setTopicGroup($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->topicgroup !== $v || $this->isNew()) {
			$this->topicgroup = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::TOPICGROUP;
		}

		return $this;
	} // setTopicGroup()

	/**
	 * Set the value of [userid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setUserID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->userid !== $v) {
			$this->userid = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::USERID;
		}

		return $this;
	} // setUserID()

	/**
	 * Set the value of [feedimage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setFeedImage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->feedimage !== $v) {
			$this->feedimage = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::FEEDIMAGE;
		}

		return $this;
	} // setFeedImage()

	/**
	 * Set the value of [issection1] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setIsSection1($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->issection1 !== $v || $this->isNew()) {
			$this->issection1 = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::ISSECTION1;
		}

		return $this;
	} // setIsSection1()

	/**
	 * Set the value of [issection2] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setIsSection2($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->issection2 !== $v || $this->isNew()) {
			$this->issection2 = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::ISSECTION2;
		}

		return $this;
	} // setIsSection2()

	/**
	 * Set the value of [issection3] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setIsSection3($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->issection3 !== $v || $this->isNew()) {
			$this->issection3 = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::ISSECTION3;
		}

		return $this;
	} // setIsSection3()

	/**
	 * Set the value of [issection4] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setIsSection4($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->issection4 !== $v || $this->isNew()) {
			$this->issection4 = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::ISSECTION4;
		}

		return $this;
	} // setIsSection4()

	/**
	 * Set the value of [issection5] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setIsSection5($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->issection5 !== $v || $this->isNew()) {
			$this->issection5 = $v;
			$this->modifiedColumns[] = TblsearchtopicsPeer::ISSECTION5;
		}

		return $this;
	} // setIsSection5()

	/**
	 * Sets the value of [postdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setPostDate($v)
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

		if ( $this->postdate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->postdate !== null && $tmpDt = new DateTime($this->postdate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->postdate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblsearchtopicsPeer::POSTDATE;
			}
		} // if either are not null

		return $this;
	} // setPostDate()

	/**
	 * Sets the value of [moddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblsearchtopics The current object (for fluent API support)
	 */
	public function setModDate($v)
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

		if ( $this->moddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->moddate !== null && $tmpDt = new DateTime($this->moddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->moddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblsearchtopicsPeer::MODDATE;
			}
		} // if either are not null

		return $this;
	} // setModDate()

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
			if ($this->topicgroup !== 0) {
				return false;
			}

			if ($this->issection1 !== 0) {
				return false;
			}

			if ($this->issection2 !== 0) {
				return false;
			}

			if ($this->issection3 !== 0) {
				return false;
			}

			if ($this->issection4 !== 0) {
				return false;
			}

			if ($this->issection5 !== 0) {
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

			$this->searchtopicid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->topicname = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->topicdesc = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->topicgroup = ($row[$startcol + 3] !== null) ? (int) $row[$startcol + 3] : null;
			$this->userid = ($row[$startcol + 4] !== null) ? (int) $row[$startcol + 4] : null;
			$this->feedimage = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->issection1 = ($row[$startcol + 6] !== null) ? (int) $row[$startcol + 6] : null;
			$this->issection2 = ($row[$startcol + 7] !== null) ? (int) $row[$startcol + 7] : null;
			$this->issection3 = ($row[$startcol + 8] !== null) ? (int) $row[$startcol + 8] : null;
			$this->issection4 = ($row[$startcol + 9] !== null) ? (int) $row[$startcol + 9] : null;
			$this->issection5 = ($row[$startcol + 10] !== null) ? (int) $row[$startcol + 10] : null;
			$this->postdate = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->moddate = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 13; // 13 = TblsearchtopicsPeer::NUM_COLUMNS - TblsearchtopicsPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblsearchtopics object", $e);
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
			$con = Propel::getConnection(TblsearchtopicsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblsearchtopicsPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblsearchtopicsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblsearchtopicsQuery::create()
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
			$con = Propel::getConnection(TblsearchtopicsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblsearchtopicsPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblsearchtopicsPeer::SEARCHTOPICID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblsearchtopicsPeer::SEARCHTOPICID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblsearchtopicsPeer::SEARCHTOPICID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setSearchTopicID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblsearchtopicsPeer::doUpdate($this, $con);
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


			if (($retval = TblsearchtopicsPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblsearchtopicsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getSearchTopicID();
				break;
			case 1:
				return $this->getTopicName();
				break;
			case 2:
				return $this->getTopicDesc();
				break;
			case 3:
				return $this->getTopicGroup();
				break;
			case 4:
				return $this->getUserID();
				break;
			case 5:
				return $this->getFeedImage();
				break;
			case 6:
				return $this->getIsSection1();
				break;
			case 7:
				return $this->getIsSection2();
				break;
			case 8:
				return $this->getIsSection3();
				break;
			case 9:
				return $this->getIsSection4();
				break;
			case 10:
				return $this->getIsSection5();
				break;
			case 11:
				return $this->getPostDate();
				break;
			case 12:
				return $this->getModDate();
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
		$keys = TblsearchtopicsPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getSearchTopicID(),
			$keys[1] => $this->getTopicName(),
			$keys[2] => $this->getTopicDesc(),
			$keys[3] => $this->getTopicGroup(),
			$keys[4] => $this->getUserID(),
			$keys[5] => $this->getFeedImage(),
			$keys[6] => $this->getIsSection1(),
			$keys[7] => $this->getIsSection2(),
			$keys[8] => $this->getIsSection3(),
			$keys[9] => $this->getIsSection4(),
			$keys[10] => $this->getIsSection5(),
			$keys[11] => $this->getPostDate(),
			$keys[12] => $this->getModDate(),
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
		$pos = TblsearchtopicsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setSearchTopicID($value);
				break;
			case 1:
				$this->setTopicName($value);
				break;
			case 2:
				$this->setTopicDesc($value);
				break;
			case 3:
				$this->setTopicGroup($value);
				break;
			case 4:
				$this->setUserID($value);
				break;
			case 5:
				$this->setFeedImage($value);
				break;
			case 6:
				$this->setIsSection1($value);
				break;
			case 7:
				$this->setIsSection2($value);
				break;
			case 8:
				$this->setIsSection3($value);
				break;
			case 9:
				$this->setIsSection4($value);
				break;
			case 10:
				$this->setIsSection5($value);
				break;
			case 11:
				$this->setPostDate($value);
				break;
			case 12:
				$this->setModDate($value);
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
		$keys = TblsearchtopicsPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setSearchTopicID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setTopicName($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setTopicDesc($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setTopicGroup($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setUserID($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setFeedImage($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setIsSection1($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setIsSection2($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setIsSection3($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setIsSection4($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setIsSection5($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setPostDate($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setModDate($arr[$keys[12]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblsearchtopicsPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblsearchtopicsPeer::SEARCHTOPICID)) $criteria->add(TblsearchtopicsPeer::SEARCHTOPICID, $this->searchtopicid);
		if ($this->isColumnModified(TblsearchtopicsPeer::TOPICNAME)) $criteria->add(TblsearchtopicsPeer::TOPICNAME, $this->topicname);
		if ($this->isColumnModified(TblsearchtopicsPeer::TOPICDESC)) $criteria->add(TblsearchtopicsPeer::TOPICDESC, $this->topicdesc);
		if ($this->isColumnModified(TblsearchtopicsPeer::TOPICGROUP)) $criteria->add(TblsearchtopicsPeer::TOPICGROUP, $this->topicgroup);
		if ($this->isColumnModified(TblsearchtopicsPeer::USERID)) $criteria->add(TblsearchtopicsPeer::USERID, $this->userid);
		if ($this->isColumnModified(TblsearchtopicsPeer::FEEDIMAGE)) $criteria->add(TblsearchtopicsPeer::FEEDIMAGE, $this->feedimage);
		if ($this->isColumnModified(TblsearchtopicsPeer::ISSECTION1)) $criteria->add(TblsearchtopicsPeer::ISSECTION1, $this->issection1);
		if ($this->isColumnModified(TblsearchtopicsPeer::ISSECTION2)) $criteria->add(TblsearchtopicsPeer::ISSECTION2, $this->issection2);
		if ($this->isColumnModified(TblsearchtopicsPeer::ISSECTION3)) $criteria->add(TblsearchtopicsPeer::ISSECTION3, $this->issection3);
		if ($this->isColumnModified(TblsearchtopicsPeer::ISSECTION4)) $criteria->add(TblsearchtopicsPeer::ISSECTION4, $this->issection4);
		if ($this->isColumnModified(TblsearchtopicsPeer::ISSECTION5)) $criteria->add(TblsearchtopicsPeer::ISSECTION5, $this->issection5);
		if ($this->isColumnModified(TblsearchtopicsPeer::POSTDATE)) $criteria->add(TblsearchtopicsPeer::POSTDATE, $this->postdate);
		if ($this->isColumnModified(TblsearchtopicsPeer::MODDATE)) $criteria->add(TblsearchtopicsPeer::MODDATE, $this->moddate);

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
		$criteria = new Criteria(TblsearchtopicsPeer::DATABASE_NAME);
		$criteria->add(TblsearchtopicsPeer::SEARCHTOPICID, $this->searchtopicid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getSearchTopicID();
	}

	/**
	 * Generic method to set the primary key (searchtopicid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setSearchTopicID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getSearchTopicID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblsearchtopics (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setTopicName($this->topicname);
		$copyObj->setTopicDesc($this->topicdesc);
		$copyObj->setTopicGroup($this->topicgroup);
		$copyObj->setUserID($this->userid);
		$copyObj->setFeedImage($this->feedimage);
		$copyObj->setIsSection1($this->issection1);
		$copyObj->setIsSection2($this->issection2);
		$copyObj->setIsSection3($this->issection3);
		$copyObj->setIsSection4($this->issection4);
		$copyObj->setIsSection5($this->issection5);
		$copyObj->setPostDate($this->postdate);
		$copyObj->setModDate($this->moddate);

		$copyObj->setNew(true);
		$copyObj->setSearchTopicID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblsearchtopics Clone of current object.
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
	 * @return     TblsearchtopicsPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblsearchtopicsPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->searchtopicid = null;
		$this->topicname = null;
		$this->topicdesc = null;
		$this->topicgroup = null;
		$this->userid = null;
		$this->feedimage = null;
		$this->issection1 = null;
		$this->issection2 = null;
		$this->issection3 = null;
		$this->issection4 = null;
		$this->issection5 = null;
		$this->postdate = null;
		$this->moddate = null;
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

} // BaseTblsearchtopics
