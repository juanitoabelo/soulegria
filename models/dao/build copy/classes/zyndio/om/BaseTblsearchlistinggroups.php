<?php


/**
 * Base class that represents a row from the 'tblSearchListingGroups' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistinggroups extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblsearchlistinggroupsPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblsearchlistinggroupsPeer
	 */
	protected static $peer;

	/**
	 * The value for the groupid field.
	 * @var        int
	 */
	protected $groupid;

	/**
	 * The value for the searchlistingid field.
	 * @var        int
	 */
	protected $searchlistingid;

	/**
	 * The value for the groupname field.
	 * @var        string
	 */
	protected $groupname;

	/**
	 * The value for the address field.
	 * @var        string
	 */
	protected $address;

	/**
	 * The value for the city field.
	 * @var        string
	 */
	protected $city;

	/**
	 * The value for the state field.
	 * @var        string
	 */
	protected $state;

	/**
	 * The value for the zip field.
	 * @var        string
	 */
	protected $zip;

	/**
	 * The value for the groupdate field.
	 * @var        string
	 */
	protected $groupdate;

	/**
	 * The value for the grouptime field.
	 * @var        string
	 */
	protected $grouptime;

	/**
	 * The value for the attendees field.
	 * @var        string
	 */
	protected $attendees;

	/**
	 * The value for the summary field.
	 * @var        string
	 */
	protected $summary;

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
	 * Get the [groupid] column value.
	 * 
	 * @return     int
	 */
	public function getGroupID()
	{
		return $this->groupid;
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
	 * Get the [groupname] column value.
	 * 
	 * @return     string
	 */
	public function getGroupName()
	{
		return $this->groupname;
	}

	/**
	 * Get the [address] column value.
	 * 
	 * @return     string
	 */
	public function getAddress()
	{
		return $this->address;
	}

	/**
	 * Get the [city] column value.
	 * 
	 * @return     string
	 */
	public function getCity()
	{
		return $this->city;
	}

	/**
	 * Get the [state] column value.
	 * 
	 * @return     string
	 */
	public function getState()
	{
		return $this->state;
	}

	/**
	 * Get the [zip] column value.
	 * 
	 * @return     string
	 */
	public function getZip()
	{
		return $this->zip;
	}

	/**
	 * Get the [groupdate] column value.
	 * 
	 * @return     string
	 */
	public function getGroupDate()
	{
		return $this->groupdate;
	}

	/**
	 * Get the [grouptime] column value.
	 * 
	 * @return     string
	 */
	public function getGroupTime()
	{
		return $this->grouptime;
	}

	/**
	 * Get the [attendees] column value.
	 * 
	 * @return     string
	 */
	public function getAttendees()
	{
		return $this->attendees;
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
	 * Set the value of [groupid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setGroupID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->groupid !== $v) {
			$this->groupid = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::GROUPID;
		}

		return $this;
	} // setGroupID()

	/**
	 * Set the value of [searchlistingid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setSearchListingID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->searchlistingid !== $v) {
			$this->searchlistingid = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::SEARCHLISTINGID;
		}

		return $this;
	} // setSearchListingID()

	/**
	 * Set the value of [groupname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setGroupName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->groupname !== $v) {
			$this->groupname = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::GROUPNAME;
		}

		return $this;
	} // setGroupName()

	/**
	 * Set the value of [address] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->address !== $v) {
			$this->address = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::ADDRESS;
		}

		return $this;
	} // setAddress()

	/**
	 * Set the value of [city] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->city !== $v) {
			$this->city = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::CITY;
		}

		return $this;
	} // setCity()

	/**
	 * Set the value of [state] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->state !== $v) {
			$this->state = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::STATE;
		}

		return $this;
	} // setState()

	/**
	 * Set the value of [zip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->zip !== $v) {
			$this->zip = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::ZIP;
		}

		return $this;
	} // setZip()

	/**
	 * Set the value of [groupdate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setGroupDate($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->groupdate !== $v) {
			$this->groupdate = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::GROUPDATE;
		}

		return $this;
	} // setGroupDate()

	/**
	 * Set the value of [grouptime] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setGroupTime($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->grouptime !== $v) {
			$this->grouptime = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::GROUPTIME;
		}

		return $this;
	} // setGroupTime()

	/**
	 * Set the value of [attendees] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setAttendees($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->attendees !== $v) {
			$this->attendees = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::ATTENDEES;
		}

		return $this;
	} // setAttendees()

	/**
	 * Set the value of [summary] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlistinggroups The current object (for fluent API support)
	 */
	public function setSummary($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->summary !== $v) {
			$this->summary = $v;
			$this->modifiedColumns[] = TblsearchlistinggroupsPeer::SUMMARY;
		}

		return $this;
	} // setSummary()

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

			$this->groupid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->searchlistingid = ($row[$startcol + 1] !== null) ? (int) $row[$startcol + 1] : null;
			$this->groupname = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->address = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->city = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->state = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->zip = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->groupdate = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->grouptime = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->attendees = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->summary = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 11; // 11 = TblsearchlistinggroupsPeer::NUM_COLUMNS - TblsearchlistinggroupsPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblsearchlistinggroups object", $e);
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
			$con = Propel::getConnection(TblsearchlistinggroupsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblsearchlistinggroupsPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblsearchlistinggroupsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblsearchlistinggroupsQuery::create()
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
			$con = Propel::getConnection(TblsearchlistinggroupsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblsearchlistinggroupsPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblsearchlistinggroupsPeer::GROUPID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblsearchlistinggroupsPeer::GROUPID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblsearchlistinggroupsPeer::GROUPID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setGroupID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblsearchlistinggroupsPeer::doUpdate($this, $con);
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


			if (($retval = TblsearchlistinggroupsPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblsearchlistinggroupsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getGroupID();
				break;
			case 1:
				return $this->getSearchListingID();
				break;
			case 2:
				return $this->getGroupName();
				break;
			case 3:
				return $this->getAddress();
				break;
			case 4:
				return $this->getCity();
				break;
			case 5:
				return $this->getState();
				break;
			case 6:
				return $this->getZip();
				break;
			case 7:
				return $this->getGroupDate();
				break;
			case 8:
				return $this->getGroupTime();
				break;
			case 9:
				return $this->getAttendees();
				break;
			case 10:
				return $this->getSummary();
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
		$keys = TblsearchlistinggroupsPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getGroupID(),
			$keys[1] => $this->getSearchListingID(),
			$keys[2] => $this->getGroupName(),
			$keys[3] => $this->getAddress(),
			$keys[4] => $this->getCity(),
			$keys[5] => $this->getState(),
			$keys[6] => $this->getZip(),
			$keys[7] => $this->getGroupDate(),
			$keys[8] => $this->getGroupTime(),
			$keys[9] => $this->getAttendees(),
			$keys[10] => $this->getSummary(),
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
		$pos = TblsearchlistinggroupsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setGroupID($value);
				break;
			case 1:
				$this->setSearchListingID($value);
				break;
			case 2:
				$this->setGroupName($value);
				break;
			case 3:
				$this->setAddress($value);
				break;
			case 4:
				$this->setCity($value);
				break;
			case 5:
				$this->setState($value);
				break;
			case 6:
				$this->setZip($value);
				break;
			case 7:
				$this->setGroupDate($value);
				break;
			case 8:
				$this->setGroupTime($value);
				break;
			case 9:
				$this->setAttendees($value);
				break;
			case 10:
				$this->setSummary($value);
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
		$keys = TblsearchlistinggroupsPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setGroupID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setSearchListingID($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setGroupName($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setAddress($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setCity($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setState($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setZip($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setGroupDate($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setGroupTime($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setAttendees($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setSummary($arr[$keys[10]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblsearchlistinggroupsPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblsearchlistinggroupsPeer::GROUPID)) $criteria->add(TblsearchlistinggroupsPeer::GROUPID, $this->groupid);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::SEARCHLISTINGID)) $criteria->add(TblsearchlistinggroupsPeer::SEARCHLISTINGID, $this->searchlistingid);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::GROUPNAME)) $criteria->add(TblsearchlistinggroupsPeer::GROUPNAME, $this->groupname);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::ADDRESS)) $criteria->add(TblsearchlistinggroupsPeer::ADDRESS, $this->address);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::CITY)) $criteria->add(TblsearchlistinggroupsPeer::CITY, $this->city);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::STATE)) $criteria->add(TblsearchlistinggroupsPeer::STATE, $this->state);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::ZIP)) $criteria->add(TblsearchlistinggroupsPeer::ZIP, $this->zip);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::GROUPDATE)) $criteria->add(TblsearchlistinggroupsPeer::GROUPDATE, $this->groupdate);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::GROUPTIME)) $criteria->add(TblsearchlistinggroupsPeer::GROUPTIME, $this->grouptime);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::ATTENDEES)) $criteria->add(TblsearchlistinggroupsPeer::ATTENDEES, $this->attendees);
		if ($this->isColumnModified(TblsearchlistinggroupsPeer::SUMMARY)) $criteria->add(TblsearchlistinggroupsPeer::SUMMARY, $this->summary);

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
		$criteria = new Criteria(TblsearchlistinggroupsPeer::DATABASE_NAME);
		$criteria->add(TblsearchlistinggroupsPeer::GROUPID, $this->groupid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getGroupID();
	}

	/**
	 * Generic method to set the primary key (groupid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setGroupID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getGroupID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblsearchlistinggroups (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setSearchListingID($this->searchlistingid);
		$copyObj->setGroupName($this->groupname);
		$copyObj->setAddress($this->address);
		$copyObj->setCity($this->city);
		$copyObj->setState($this->state);
		$copyObj->setZip($this->zip);
		$copyObj->setGroupDate($this->groupdate);
		$copyObj->setGroupTime($this->grouptime);
		$copyObj->setAttendees($this->attendees);
		$copyObj->setSummary($this->summary);

		$copyObj->setNew(true);
		$copyObj->setGroupID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblsearchlistinggroups Clone of current object.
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
	 * @return     TblsearchlistinggroupsPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblsearchlistinggroupsPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->groupid = null;
		$this->searchlistingid = null;
		$this->groupname = null;
		$this->address = null;
		$this->city = null;
		$this->state = null;
		$this->zip = null;
		$this->groupdate = null;
		$this->grouptime = null;
		$this->attendees = null;
		$this->summary = null;
		$this->alreadyInSave = false;
		$this->alreadyInValidation = false;
		$this->clearAllReferences();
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

} // BaseTblsearchlistinggroups
