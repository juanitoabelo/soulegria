<?php


/**
 * Base class that represents a row from the 'tblAds' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblads extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TbladsPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TbladsPeer
	 */
	protected static $peer;

	/**
	 * The value for the adid field.
	 * @var        int
	 */
	protected $adid;

	/**
	 * The value for the adslotid field.
	 * @var        int
	 */
	protected $adslotid;

	/**
	 * The value for the adimageurl field.
	 * @var        string
	 */
	protected $adimageurl;

	/**
	 * The value for the adlinkurl field.
	 * @var        string
	 */
	protected $adlinkurl;

	/**
	 * The value for the adcompanyid field.
	 * @var        int
	 */
	protected $adcompanyid;

	/**
	 * The value for the adstatus field.
	 * Note: this column has a database default value of: '\'Active\''
	 * @var        string
	 */
	protected $adstatus;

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
		$this->adstatus = '\'Active\'';
	}

	/**
	 * Initializes internal state of BaseTblads object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [adid] column value.
	 * 
	 * @return     int
	 */
	public function getAdID()
	{
		return $this->adid;
	}

	/**
	 * Get the [adslotid] column value.
	 * 
	 * @return     int
	 */
	public function getAdSlotID()
	{
		return $this->adslotid;
	}

	/**
	 * Get the [adimageurl] column value.
	 * 
	 * @return     string
	 */
	public function getAdImageURL()
	{
		return $this->adimageurl;
	}

	/**
	 * Get the [adlinkurl] column value.
	 * 
	 * @return     string
	 */
	public function getAdLinkURL()
	{
		return $this->adlinkurl;
	}

	/**
	 * Get the [adcompanyid] column value.
	 * 
	 * @return     int
	 */
	public function getAdCompanyID()
	{
		return $this->adcompanyid;
	}

	/**
	 * Get the [adstatus] column value.
	 * 
	 * @return     string
	 */
	public function getAdStatus()
	{
		return $this->adstatus;
	}

	/**
	 * Set the value of [adid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblads The current object (for fluent API support)
	 */
	public function setAdID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->adid !== $v) {
			$this->adid = $v;
			$this->modifiedColumns[] = TbladsPeer::ADID;
		}

		return $this;
	} // setAdID()

	/**
	 * Set the value of [adslotid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblads The current object (for fluent API support)
	 */
	public function setAdSlotID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->adslotid !== $v) {
			$this->adslotid = $v;
			$this->modifiedColumns[] = TbladsPeer::ADSLOTID;
		}

		return $this;
	} // setAdSlotID()

	/**
	 * Set the value of [adimageurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblads The current object (for fluent API support)
	 */
	public function setAdImageURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->adimageurl !== $v) {
			$this->adimageurl = $v;
			$this->modifiedColumns[] = TbladsPeer::ADIMAGEURL;
		}

		return $this;
	} // setAdImageURL()

	/**
	 * Set the value of [adlinkurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblads The current object (for fluent API support)
	 */
	public function setAdLinkURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->adlinkurl !== $v) {
			$this->adlinkurl = $v;
			$this->modifiedColumns[] = TbladsPeer::ADLINKURL;
		}

		return $this;
	} // setAdLinkURL()

	/**
	 * Set the value of [adcompanyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblads The current object (for fluent API support)
	 */
	public function setAdCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->adcompanyid !== $v) {
			$this->adcompanyid = $v;
			$this->modifiedColumns[] = TbladsPeer::ADCOMPANYID;
		}

		return $this;
	} // setAdCompanyID()

	/**
	 * Set the value of [adstatus] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblads The current object (for fluent API support)
	 */
	public function setAdStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->adstatus !== $v || $this->isNew()) {
			$this->adstatus = $v;
			$this->modifiedColumns[] = TbladsPeer::ADSTATUS;
		}

		return $this;
	} // setAdStatus()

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
			if ($this->adstatus !== '\'Active\'') {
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

			$this->adid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->adslotid = ($row[$startcol + 1] !== null) ? (int) $row[$startcol + 1] : null;
			$this->adimageurl = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->adlinkurl = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->adcompanyid = ($row[$startcol + 4] !== null) ? (int) $row[$startcol + 4] : null;
			$this->adstatus = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 6; // 6 = TbladsPeer::NUM_COLUMNS - TbladsPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblads object", $e);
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
			$con = Propel::getConnection(TbladsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TbladsPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TbladsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TbladsQuery::create()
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
			$con = Propel::getConnection(TbladsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TbladsPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TbladsPeer::ADID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TbladsPeer::ADID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TbladsPeer::ADID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setAdID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TbladsPeer::doUpdate($this, $con);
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


			if (($retval = TbladsPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TbladsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getAdID();
				break;
			case 1:
				return $this->getAdSlotID();
				break;
			case 2:
				return $this->getAdImageURL();
				break;
			case 3:
				return $this->getAdLinkURL();
				break;
			case 4:
				return $this->getAdCompanyID();
				break;
			case 5:
				return $this->getAdStatus();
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
		$keys = TbladsPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getAdID(),
			$keys[1] => $this->getAdSlotID(),
			$keys[2] => $this->getAdImageURL(),
			$keys[3] => $this->getAdLinkURL(),
			$keys[4] => $this->getAdCompanyID(),
			$keys[5] => $this->getAdStatus(),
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
		$pos = TbladsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setAdID($value);
				break;
			case 1:
				$this->setAdSlotID($value);
				break;
			case 2:
				$this->setAdImageURL($value);
				break;
			case 3:
				$this->setAdLinkURL($value);
				break;
			case 4:
				$this->setAdCompanyID($value);
				break;
			case 5:
				$this->setAdStatus($value);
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
		$keys = TbladsPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setAdID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setAdSlotID($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setAdImageURL($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setAdLinkURL($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setAdCompanyID($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setAdStatus($arr[$keys[5]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TbladsPeer::DATABASE_NAME);

		if ($this->isColumnModified(TbladsPeer::ADID)) $criteria->add(TbladsPeer::ADID, $this->adid);
		if ($this->isColumnModified(TbladsPeer::ADSLOTID)) $criteria->add(TbladsPeer::ADSLOTID, $this->adslotid);
		if ($this->isColumnModified(TbladsPeer::ADIMAGEURL)) $criteria->add(TbladsPeer::ADIMAGEURL, $this->adimageurl);
		if ($this->isColumnModified(TbladsPeer::ADLINKURL)) $criteria->add(TbladsPeer::ADLINKURL, $this->adlinkurl);
		if ($this->isColumnModified(TbladsPeer::ADCOMPANYID)) $criteria->add(TbladsPeer::ADCOMPANYID, $this->adcompanyid);
		if ($this->isColumnModified(TbladsPeer::ADSTATUS)) $criteria->add(TbladsPeer::ADSTATUS, $this->adstatus);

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
		$criteria = new Criteria(TbladsPeer::DATABASE_NAME);
		$criteria->add(TbladsPeer::ADID, $this->adid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getAdID();
	}

	/**
	 * Generic method to set the primary key (adid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setAdID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getAdID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblads (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setAdSlotID($this->adslotid);
		$copyObj->setAdImageURL($this->adimageurl);
		$copyObj->setAdLinkURL($this->adlinkurl);
		$copyObj->setAdCompanyID($this->adcompanyid);
		$copyObj->setAdStatus($this->adstatus);

		$copyObj->setNew(true);
		$copyObj->setAdID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblads Clone of current object.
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
	 * @return     TbladsPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TbladsPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->adid = null;
		$this->adslotid = null;
		$this->adimageurl = null;
		$this->adlinkurl = null;
		$this->adcompanyid = null;
		$this->adstatus = null;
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

} // BaseTblads
