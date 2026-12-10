<?php


/**
 * Base class that represents a row from the 'tblCD1' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcd1 extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'Tblcd1Peer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        Tblcd1Peer
	 */
	protected static $peer;

	/**
	 * The value for the cd1id field.
	 * @var        int
	 */
	protected $cd1id;

	/**
	 * The value for the clientid field.
	 * @var        int
	 */
	protected $clientid;

	/**
	 * The value for the billfullname field.
	 * @var        string
	 */
	protected $billfullname;

	/**
	 * The value for the billfirstname field.
	 * @var        string
	 */
	protected $billfirstname;

	/**
	 * The value for the billlastname field.
	 * @var        string
	 */
	protected $billlastname;

	/**
	 * The value for the billaddress1 field.
	 * @var        string
	 */
	protected $billaddress1;

	/**
	 * The value for the billaddress2 field.
	 * @var        string
	 */
	protected $billaddress2;

	/**
	 * The value for the billcity field.
	 * @var        string
	 */
	protected $billcity;

	/**
	 * The value for the billstate field.
	 * @var        string
	 */
	protected $billstate;

	/**
	 * The value for the billzip field.
	 * @var        string
	 */
	protected $billzip;

	/**
	 * The value for the billcardtype field.
	 * @var        string
	 */
	protected $billcardtype;

	/**
	 * The value for the billexpmonth field.
	 * @var        string
	 */
	protected $billexpmonth;

	/**
	 * The value for the billexpyear field.
	 * @var        string
	 */
	protected $billexpyear;

	/**
	 * The value for the billcountry field.
	 * @var        string
	 */
	protected $billcountry;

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
	 * Get the [cd1id] column value.
	 * 
	 * @return     int
	 */
	public function getCD1ID()
	{
		return $this->cd1id;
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
	 * Get the [billfullname] column value.
	 * 
	 * @return     string
	 */
	public function getBillFullName()
	{
		return $this->billfullname;
	}

	/**
	 * Get the [billfirstname] column value.
	 * 
	 * @return     string
	 */
	public function getBillFirstName()
	{
		return $this->billfirstname;
	}

	/**
	 * Get the [billlastname] column value.
	 * 
	 * @return     string
	 */
	public function getBillLastName()
	{
		return $this->billlastname;
	}

	/**
	 * Get the [billaddress1] column value.
	 * 
	 * @return     string
	 */
	public function getBillAddress1()
	{
		return $this->billaddress1;
	}

	/**
	 * Get the [billaddress2] column value.
	 * 
	 * @return     string
	 */
	public function getBillAddress2()
	{
		return $this->billaddress2;
	}

	/**
	 * Get the [billcity] column value.
	 * 
	 * @return     string
	 */
	public function getBillCity()
	{
		return $this->billcity;
	}

	/**
	 * Get the [billstate] column value.
	 * 
	 * @return     string
	 */
	public function getBillState()
	{
		return $this->billstate;
	}

	/**
	 * Get the [billzip] column value.
	 * 
	 * @return     string
	 */
	public function getBillZip()
	{
		return $this->billzip;
	}

	/**
	 * Get the [billcardtype] column value.
	 * 
	 * @return     string
	 */
	public function getBillCardType()
	{
		return $this->billcardtype;
	}

	/**
	 * Get the [billexpmonth] column value.
	 * 
	 * @return     string
	 */
	public function getBillExpMonth()
	{
		return $this->billexpmonth;
	}

	/**
	 * Get the [billexpyear] column value.
	 * 
	 * @return     string
	 */
	public function getBillExpYear()
	{
		return $this->billexpyear;
	}

	/**
	 * Get the [billcountry] column value.
	 * 
	 * @return     string
	 */
	public function getBillCountry()
	{
		return $this->billcountry;
	}

	/**
	 * Set the value of [cd1id] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setCD1ID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->cd1id !== $v) {
			$this->cd1id = $v;
			$this->modifiedColumns[] = Tblcd1Peer::CD1ID;
		}

		return $this;
	} // setCD1ID()

	/**
	 * Set the value of [clientid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setClientID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->clientid !== $v) {
			$this->clientid = $v;
			$this->modifiedColumns[] = Tblcd1Peer::CLIENTID;
		}

		return $this;
	} // setClientID()

	/**
	 * Set the value of [billfullname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillFullName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billfullname !== $v) {
			$this->billfullname = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLFULLNAME;
		}

		return $this;
	} // setBillFullName()

	/**
	 * Set the value of [billfirstname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillFirstName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billfirstname !== $v) {
			$this->billfirstname = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLFIRSTNAME;
		}

		return $this;
	} // setBillFirstName()

	/**
	 * Set the value of [billlastname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillLastName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billlastname !== $v) {
			$this->billlastname = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLLASTNAME;
		}

		return $this;
	} // setBillLastName()

	/**
	 * Set the value of [billaddress1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillAddress1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billaddress1 !== $v) {
			$this->billaddress1 = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLADDRESS1;
		}

		return $this;
	} // setBillAddress1()

	/**
	 * Set the value of [billaddress2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillAddress2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billaddress2 !== $v) {
			$this->billaddress2 = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLADDRESS2;
		}

		return $this;
	} // setBillAddress2()

	/**
	 * Set the value of [billcity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billcity !== $v) {
			$this->billcity = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLCITY;
		}

		return $this;
	} // setBillCity()

	/**
	 * Set the value of [billstate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billstate !== $v) {
			$this->billstate = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLSTATE;
		}

		return $this;
	} // setBillState()

	/**
	 * Set the value of [billzip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billzip !== $v) {
			$this->billzip = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLZIP;
		}

		return $this;
	} // setBillZip()

	/**
	 * Set the value of [billcardtype] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillCardType($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billcardtype !== $v) {
			$this->billcardtype = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLCARDTYPE;
		}

		return $this;
	} // setBillCardType()

	/**
	 * Set the value of [billexpmonth] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillExpMonth($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billexpmonth !== $v) {
			$this->billexpmonth = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLEXPMONTH;
		}

		return $this;
	} // setBillExpMonth()

	/**
	 * Set the value of [billexpyear] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillExpYear($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billexpyear !== $v) {
			$this->billexpyear = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLEXPYEAR;
		}

		return $this;
	} // setBillExpYear()

	/**
	 * Set the value of [billcountry] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcd1 The current object (for fluent API support)
	 */
	public function setBillCountry($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billcountry !== $v) {
			$this->billcountry = $v;
			$this->modifiedColumns[] = Tblcd1Peer::BILLCOUNTRY;
		}

		return $this;
	} // setBillCountry()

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

			$this->cd1id = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->clientid = ($row[$startcol + 1] !== null) ? (int) $row[$startcol + 1] : null;
			$this->billfullname = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->billfirstname = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->billlastname = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->billaddress1 = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->billaddress2 = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->billcity = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->billstate = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->billzip = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->billcardtype = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->billexpmonth = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->billexpyear = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->billcountry = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 14; // 14 = Tblcd1Peer::NUM_COLUMNS - Tblcd1Peer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblcd1 object", $e);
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
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = Tblcd1Peer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				Tblcd1Query::create()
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
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				Tblcd1Peer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = Tblcd1Peer::CD1ID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(Tblcd1Peer::CD1ID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.Tblcd1Peer::CD1ID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setCD1ID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = Tblcd1Peer::doUpdate($this, $con);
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


			if (($retval = Tblcd1Peer::doValidate($this, $columns)) !== true) {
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
		$pos = Tblcd1Peer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getCD1ID();
				break;
			case 1:
				return $this->getClientID();
				break;
			case 2:
				return $this->getBillFullName();
				break;
			case 3:
				return $this->getBillFirstName();
				break;
			case 4:
				return $this->getBillLastName();
				break;
			case 5:
				return $this->getBillAddress1();
				break;
			case 6:
				return $this->getBillAddress2();
				break;
			case 7:
				return $this->getBillCity();
				break;
			case 8:
				return $this->getBillState();
				break;
			case 9:
				return $this->getBillZip();
				break;
			case 10:
				return $this->getBillCardType();
				break;
			case 11:
				return $this->getBillExpMonth();
				break;
			case 12:
				return $this->getBillExpYear();
				break;
			case 13:
				return $this->getBillCountry();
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
		$keys = Tblcd1Peer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getCD1ID(),
			$keys[1] => $this->getClientID(),
			$keys[2] => $this->getBillFullName(),
			$keys[3] => $this->getBillFirstName(),
			$keys[4] => $this->getBillLastName(),
			$keys[5] => $this->getBillAddress1(),
			$keys[6] => $this->getBillAddress2(),
			$keys[7] => $this->getBillCity(),
			$keys[8] => $this->getBillState(),
			$keys[9] => $this->getBillZip(),
			$keys[10] => $this->getBillCardType(),
			$keys[11] => $this->getBillExpMonth(),
			$keys[12] => $this->getBillExpYear(),
			$keys[13] => $this->getBillCountry(),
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
		$pos = Tblcd1Peer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setCD1ID($value);
				break;
			case 1:
				$this->setClientID($value);
				break;
			case 2:
				$this->setBillFullName($value);
				break;
			case 3:
				$this->setBillFirstName($value);
				break;
			case 4:
				$this->setBillLastName($value);
				break;
			case 5:
				$this->setBillAddress1($value);
				break;
			case 6:
				$this->setBillAddress2($value);
				break;
			case 7:
				$this->setBillCity($value);
				break;
			case 8:
				$this->setBillState($value);
				break;
			case 9:
				$this->setBillZip($value);
				break;
			case 10:
				$this->setBillCardType($value);
				break;
			case 11:
				$this->setBillExpMonth($value);
				break;
			case 12:
				$this->setBillExpYear($value);
				break;
			case 13:
				$this->setBillCountry($value);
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
		$keys = Tblcd1Peer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setCD1ID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setClientID($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setBillFullName($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setBillFirstName($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setBillLastName($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setBillAddress1($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setBillAddress2($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setBillCity($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setBillState($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setBillZip($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setBillCardType($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setBillExpMonth($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setBillExpYear($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setBillCountry($arr[$keys[13]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(Tblcd1Peer::DATABASE_NAME);

		if ($this->isColumnModified(Tblcd1Peer::CD1ID)) $criteria->add(Tblcd1Peer::CD1ID, $this->cd1id);
		if ($this->isColumnModified(Tblcd1Peer::CLIENTID)) $criteria->add(Tblcd1Peer::CLIENTID, $this->clientid);
		if ($this->isColumnModified(Tblcd1Peer::BILLFULLNAME)) $criteria->add(Tblcd1Peer::BILLFULLNAME, $this->billfullname);
		if ($this->isColumnModified(Tblcd1Peer::BILLFIRSTNAME)) $criteria->add(Tblcd1Peer::BILLFIRSTNAME, $this->billfirstname);
		if ($this->isColumnModified(Tblcd1Peer::BILLLASTNAME)) $criteria->add(Tblcd1Peer::BILLLASTNAME, $this->billlastname);
		if ($this->isColumnModified(Tblcd1Peer::BILLADDRESS1)) $criteria->add(Tblcd1Peer::BILLADDRESS1, $this->billaddress1);
		if ($this->isColumnModified(Tblcd1Peer::BILLADDRESS2)) $criteria->add(Tblcd1Peer::BILLADDRESS2, $this->billaddress2);
		if ($this->isColumnModified(Tblcd1Peer::BILLCITY)) $criteria->add(Tblcd1Peer::BILLCITY, $this->billcity);
		if ($this->isColumnModified(Tblcd1Peer::BILLSTATE)) $criteria->add(Tblcd1Peer::BILLSTATE, $this->billstate);
		if ($this->isColumnModified(Tblcd1Peer::BILLZIP)) $criteria->add(Tblcd1Peer::BILLZIP, $this->billzip);
		if ($this->isColumnModified(Tblcd1Peer::BILLCARDTYPE)) $criteria->add(Tblcd1Peer::BILLCARDTYPE, $this->billcardtype);
		if ($this->isColumnModified(Tblcd1Peer::BILLEXPMONTH)) $criteria->add(Tblcd1Peer::BILLEXPMONTH, $this->billexpmonth);
		if ($this->isColumnModified(Tblcd1Peer::BILLEXPYEAR)) $criteria->add(Tblcd1Peer::BILLEXPYEAR, $this->billexpyear);
		if ($this->isColumnModified(Tblcd1Peer::BILLCOUNTRY)) $criteria->add(Tblcd1Peer::BILLCOUNTRY, $this->billcountry);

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
		$criteria = new Criteria(Tblcd1Peer::DATABASE_NAME);
		$criteria->add(Tblcd1Peer::CD1ID, $this->cd1id);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getCD1ID();
	}

	/**
	 * Generic method to set the primary key (cd1id column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setCD1ID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getCD1ID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblcd1 (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setClientID($this->clientid);
		$copyObj->setBillFullName($this->billfullname);
		$copyObj->setBillFirstName($this->billfirstname);
		$copyObj->setBillLastName($this->billlastname);
		$copyObj->setBillAddress1($this->billaddress1);
		$copyObj->setBillAddress2($this->billaddress2);
		$copyObj->setBillCity($this->billcity);
		$copyObj->setBillState($this->billstate);
		$copyObj->setBillZip($this->billzip);
		$copyObj->setBillCardType($this->billcardtype);
		$copyObj->setBillExpMonth($this->billexpmonth);
		$copyObj->setBillExpYear($this->billexpyear);
		$copyObj->setBillCountry($this->billcountry);

		$copyObj->setNew(true);
		$copyObj->setCD1ID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblcd1 Clone of current object.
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
	 * @return     Tblcd1Peer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new Tblcd1Peer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->cd1id = null;
		$this->clientid = null;
		$this->billfullname = null;
		$this->billfirstname = null;
		$this->billlastname = null;
		$this->billaddress1 = null;
		$this->billaddress2 = null;
		$this->billcity = null;
		$this->billstate = null;
		$this->billzip = null;
		$this->billcardtype = null;
		$this->billexpmonth = null;
		$this->billexpyear = null;
		$this->billcountry = null;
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

} // BaseTblcd1
