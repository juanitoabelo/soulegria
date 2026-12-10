<?php


/**
 * Base class that represents a row from the 'tblSearchListingTestimonial' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingtestimonial extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblsearchlistingtestimonialPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblsearchlistingtestimonialPeer
	 */
	protected static $peer;

	/**
	 * The value for the testimonialid field.
	 * @var        int
	 */
	protected $testimonialid;

	/**
	 * The value for the searchlistingid field.
	 * @var        int
	 */
	protected $searchlistingid;

	/**
	 * The value for the testimonialsubject field.
	 * @var        string
	 */
	protected $testimonialsubject;

	/**
	 * The value for the testimonialtext field.
	 * @var        string
	 */
	protected $testimonialtext;

	/**
	 * The value for the isapproved field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isapproved;

	/**
	 * The value for the isrejected field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isrejected;

	/**
	 * The value for the testimonialdate field.
	 * @var        string
	 */
	protected $testimonialdate;

	/**
	 * The value for the stars field.
	 * @var        string
	 */
	protected $stars;

	/**
	 * The value for the feedimage field.
	 * @var        string
	 */
	protected $feedimage;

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
		$this->isapproved = 0;
		$this->isrejected = 0;
	}

	/**
	 * Initializes internal state of BaseTblsearchlistingtestimonial object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [testimonialid] column value.
	 * 
	 * @return     int
	 */
	public function getTestimonialID()
	{
		return $this->testimonialid;
	}

	/**
	 * Get the [searchlistingid] column value.
	 * 
	 * @return     int
	 */
	public function getSearchListingID()
	{
		return $this->searchlistingid;
	}

	/**
	 * Get the [testimonialsubject] column value.
	 * 
	 * @return     string
	 */
	public function getTestimonialSubject()
	{
		return $this->testimonialsubject;
	}

	/**
	 * Get the [testimonialtext] column value.
	 * 
	 * @return     string
	 */
	public function getTestimonialText()
	{
		return $this->testimonialtext;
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
	 * Get the [isrejected] column value.
	 * 
	 * @return     int
	 */
	public function getIsRejected()
	{
		return $this->isrejected;
	}

	/**
	 * Get the [optionally formatted] temporal [testimonialdate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getTestimonialDate($format = 'Y-m-d H:i:s')
	{
		if ($this->testimonialdate === null) {
			return null;
		}


		if ($this->testimonialdate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->testimonialdate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->testimonialdate, true), $x);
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
	 * Get the [stars] column value.
	 * 
	 * @return     string
	 */
	public function getStars()
	{
		return $this->stars;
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
	 * Set the value of [testimonialid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setTestimonialID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->testimonialid !== $v) {
			$this->testimonialid = $v;
			$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::TESTIMONIALID;
		}

		return $this;
	} // setTestimonialID()

	/**
	 * Set the value of [searchlistingid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setSearchListingID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->searchlistingid !== $v) {
			$this->searchlistingid = $v;
			$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::SEARCHLISTINGID;
		}

		return $this;
	} // setSearchListingID()

	/**
	 * Set the value of [testimonialsubject] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setTestimonialSubject($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->testimonialsubject !== $v) {
			$this->testimonialsubject = $v;
			$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::TESTIMONIALSUBJECT;
		}

		return $this;
	} // setTestimonialSubject()

	/**
	 * Set the value of [testimonialtext] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setTestimonialText($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->testimonialtext !== $v) {
			$this->testimonialtext = $v;
			$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::TESTIMONIALTEXT;
		}

		return $this;
	} // setTestimonialText()

	/**
	 * Set the value of [isapproved] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setIsApproved($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isapproved !== $v || $this->isNew()) {
			$this->isapproved = $v;
			$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::ISAPPROVED;
		}

		return $this;
	} // setIsApproved()

	/**
	 * Set the value of [isrejected] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setIsRejected($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isrejected !== $v || $this->isNew()) {
			$this->isrejected = $v;
			$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::ISREJECTED;
		}

		return $this;
	} // setIsRejected()

	/**
	 * Sets the value of [testimonialdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setTestimonialDate($v)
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

		if ( $this->testimonialdate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->testimonialdate !== null && $tmpDt = new DateTime($this->testimonialdate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->testimonialdate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::TESTIMONIALDATE;
			}
		} // if either are not null

		return $this;
	} // setTestimonialDate()

	/**
	 * Set the value of [stars] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setStars($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->stars !== $v) {
			$this->stars = $v;
			$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::STARS;
		}

		return $this;
	} // setStars()

	/**
	 * Set the value of [feedimage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistingtestimonial The current object (for fluent API support)
	 */
	public function setFeedImage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->feedimage !== $v) {
			$this->feedimage = $v;
			$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::FEEDIMAGE;
		}

		return $this;
	} // setFeedImage()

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
			if ($this->isapproved !== 0) {
				return false;
			}

			if ($this->isrejected !== 0) {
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

			$this->testimonialid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->searchlistingid = ($row[$startcol + 1] !== null) ? (int) $row[$startcol + 1] : null;
			$this->testimonialsubject = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->testimonialtext = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->isapproved = ($row[$startcol + 4] !== null) ? (int) $row[$startcol + 4] : null;
			$this->isrejected = ($row[$startcol + 5] !== null) ? (int) $row[$startcol + 5] : null;
			$this->testimonialdate = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->stars = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->feedimage = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 9; // 9 = TblsearchlistingtestimonialPeer::NUM_COLUMNS - TblsearchlistingtestimonialPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblsearchlistingtestimonial object", $e);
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
			$con = Propel::getConnection(TblsearchlistingtestimonialPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblsearchlistingtestimonialPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblsearchlistingtestimonialPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblsearchlistingtestimonialQuery::create()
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
			$con = Propel::getConnection(TblsearchlistingtestimonialPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblsearchlistingtestimonialPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblsearchlistingtestimonialPeer::TESTIMONIALID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblsearchlistingtestimonialPeer::TESTIMONIALID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblsearchlistingtestimonialPeer::TESTIMONIALID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setTestimonialID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblsearchlistingtestimonialPeer::doUpdate($this, $con);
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


			if (($retval = TblsearchlistingtestimonialPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblsearchlistingtestimonialPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getTestimonialID();
				break;
			case 1:
				return $this->getSearchListingID();
				break;
			case 2:
				return $this->getTestimonialSubject();
				break;
			case 3:
				return $this->getTestimonialText();
				break;
			case 4:
				return $this->getIsApproved();
				break;
			case 5:
				return $this->getIsRejected();
				break;
			case 6:
				return $this->getTestimonialDate();
				break;
			case 7:
				return $this->getStars();
				break;
			case 8:
				return $this->getFeedImage();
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
		$keys = TblsearchlistingtestimonialPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getTestimonialID(),
			$keys[1] => $this->getSearchListingID(),
			$keys[2] => $this->getTestimonialSubject(),
			$keys[3] => $this->getTestimonialText(),
			$keys[4] => $this->getIsApproved(),
			$keys[5] => $this->getIsRejected(),
			$keys[6] => $this->getTestimonialDate(),
			$keys[7] => $this->getStars(),
			$keys[8] => $this->getFeedImage(),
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
		$pos = TblsearchlistingtestimonialPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setTestimonialID($value);
				break;
			case 1:
				$this->setSearchListingID($value);
				break;
			case 2:
				$this->setTestimonialSubject($value);
				break;
			case 3:
				$this->setTestimonialText($value);
				break;
			case 4:
				$this->setIsApproved($value);
				break;
			case 5:
				$this->setIsRejected($value);
				break;
			case 6:
				$this->setTestimonialDate($value);
				break;
			case 7:
				$this->setStars($value);
				break;
			case 8:
				$this->setFeedImage($value);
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
		$keys = TblsearchlistingtestimonialPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setTestimonialID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setSearchListingID($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setTestimonialSubject($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setTestimonialText($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setIsApproved($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setIsRejected($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setTestimonialDate($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setStars($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setFeedImage($arr[$keys[8]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblsearchlistingtestimonialPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::TESTIMONIALID)) $criteria->add(TblsearchlistingtestimonialPeer::TESTIMONIALID, $this->testimonialid);
		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::SEARCHLISTINGID)) $criteria->add(TblsearchlistingtestimonialPeer::SEARCHLISTINGID, $this->searchlistingid);
		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::TESTIMONIALSUBJECT)) $criteria->add(TblsearchlistingtestimonialPeer::TESTIMONIALSUBJECT, $this->testimonialsubject);
		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::TESTIMONIALTEXT)) $criteria->add(TblsearchlistingtestimonialPeer::TESTIMONIALTEXT, $this->testimonialtext);
		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::ISAPPROVED)) $criteria->add(TblsearchlistingtestimonialPeer::ISAPPROVED, $this->isapproved);
		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::ISREJECTED)) $criteria->add(TblsearchlistingtestimonialPeer::ISREJECTED, $this->isrejected);
		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::TESTIMONIALDATE)) $criteria->add(TblsearchlistingtestimonialPeer::TESTIMONIALDATE, $this->testimonialdate);
		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::STARS)) $criteria->add(TblsearchlistingtestimonialPeer::STARS, $this->stars);
		if ($this->isColumnModified(TblsearchlistingtestimonialPeer::FEEDIMAGE)) $criteria->add(TblsearchlistingtestimonialPeer::FEEDIMAGE, $this->feedimage);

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
		$criteria = new Criteria(TblsearchlistingtestimonialPeer::DATABASE_NAME);
		$criteria->add(TblsearchlistingtestimonialPeer::TESTIMONIALID, $this->testimonialid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getTestimonialID();
	}

	/**
	 * Generic method to set the primary key (testimonialid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setTestimonialID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getTestimonialID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblsearchlistingtestimonial (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setSearchListingID($this->searchlistingid);
		$copyObj->setTestimonialSubject($this->testimonialsubject);
		$copyObj->setTestimonialText($this->testimonialtext);
		$copyObj->setIsApproved($this->isapproved);
		$copyObj->setIsRejected($this->isrejected);
		$copyObj->setTestimonialDate($this->testimonialdate);
		$copyObj->setStars($this->stars);
		$copyObj->setFeedImage($this->feedimage);

		$copyObj->setNew(true);
		$copyObj->setTestimonialID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblsearchlistingtestimonial Clone of current object.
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
	 * @return     TblsearchlistingtestimonialPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblsearchlistingtestimonialPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->testimonialid = null;
		$this->searchlistingid = null;
		$this->testimonialsubject = null;
		$this->testimonialtext = null;
		$this->isapproved = null;
		$this->isrejected = null;
		$this->testimonialdate = null;
		$this->stars = null;
		$this->feedimage = null;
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

} // BaseTblsearchlistingtestimonial
