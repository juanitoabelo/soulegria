<?php


/**
 * Base class that represents a row from the 'tblMerchants' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblmerchants extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblmerchantsPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblmerchantsPeer
	 */
	protected static $peer;

	/**
	 * The value for the merchantid field.
	 * @var        int
	 */
	protected $merchantid;

	/**
	 * The value for the merchantname field.
	 * @var        string
	 */
	protected $merchantname;

	/**
	 * The value for the gatewayid field.
	 * @var        int
	 */
	protected $gatewayid;

	/**
	 * The value for the ownerid field.
	 * @var        int
	 */
	protected $ownerid;

	/**
	 * The value for the limitamount field.
	 * @var        string
	 */
	protected $limitamount;

	/**
	 * The value for the buffer field.
	 * @var        int
	 */
	protected $buffer;

	/**
	 * The value for the sitelogin field.
	 * @var        string
	 */
	protected $sitelogin;

	/**
	 * The value for the sitepass field.
	 * @var        string
	 */
	protected $sitepass;

	/**
	 * The value for the loginid field.
	 * @var        string
	 */
	protected $loginid;

	/**
	 * The value for the transkey field.
	 * @var        string
	 */
	protected $transkey;

	/**
	 * The value for the merchantstatus field.
	 * Note: this column has a database default value of: '\'Active\''
	 * @var        string
	 */
	protected $merchantstatus;

	/**
	 * The value for the ratingid field.
	 * @var        int
	 */
	protected $ratingid;

	/**
	 * The value for the merchanthealth field.
	 * @var        string
	 */
	protected $merchanthealth;

	/**
	 * The value for the descriptor field.
	 * @var        string
	 */
	protected $descriptor;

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
		$this->merchantstatus = '\'Active\'';
	}

	/**
	 * Initializes internal state of BaseTblmerchants object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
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
	 * Get the [merchantname] column value.
	 * 
	 * @return     string
	 */
	public function getMerchantName()
	{
		return $this->merchantname;
	}

	/**
	 * Get the [gatewayid] column value.
	 *  
	 * @return     int
	 */
	public function getGatewayID()
	{
		return $this->gatewayid;
	}

	/**
	 * Get the [ownerid] column value.
	 * 
	 * @return     int
	 */
	public function getOwnerID()
	{
		return $this->ownerid;
	}

	/**
	 * Get the [limitamount] column value.
	 * 
	 * @return     string
	 */
	public function getLimitAmount()
	{
		return $this->limitamount;
	}

	/**
	 * Get the [buffer] column value.
	 * 
	 * @return     int
	 */
	public function getBuffer()
	{
		return $this->buffer;
	}

	/**
	 * Get the [sitelogin] column value.
	 *  
	 * @return     string
	 */
	public function getSiteLogin()
	{
		return $this->sitelogin;
	}

	/**
	 * Get the [sitepass] column value.
	 * 
	 * @return     string
	 */
	public function getSitePass()
	{
		return $this->sitepass;
	}

	/**
	 * Get the [loginid] column value.
	 * 
	 * @return     string
	 */
	public function getLoginID()
	{
		return $this->loginid;
	}

	/**
	 * Get the [transkey] column value.
	 * 
	 * @return     string
	 */
	public function getTransKey()
	{
		return $this->transkey;
	}

	/**
	 * Get the [merchantstatus] column value.
	 * 
	 * @return     string
	 */
	public function getMerchantStatus()
	{
		return $this->merchantstatus;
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
	 * Get the [merchanthealth] column value.
	 * 
	 * @return     string
	 */
	public function getMerchantHealth()
	{
		return $this->merchanthealth;
	}

	/**
	 * Get the [descriptor] column value.
	 * 
	 * @return     string
	 */
	public function getDescriptor()
	{
		return $this->descriptor;
	}

	/**
	 * Set the value of [merchantid] column.
	 *  
	 * @param      int $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setMerchantID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->merchantid !== $v) {
			$this->merchantid = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::MERCHANTID;
		}

		return $this;
	} // setMerchantID()

	/**
	 * Set the value of [merchantname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setMerchantName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->merchantname !== $v) {
			$this->merchantname = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::MERCHANTNAME;
		}

		return $this;
	} // setMerchantName()

	/**
	 * Set the value of [gatewayid] column.
	 *  
	 * @param      int $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setGatewayID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->gatewayid !== $v) {
			$this->gatewayid = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::GATEWAYID;
		}

		return $this;
	} // setGatewayID()

	/**
	 * Set the value of [ownerid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setOwnerID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ownerid !== $v) {
			$this->ownerid = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::OWNERID;
		}

		return $this;
	} // setOwnerID()

	/**
	 * Set the value of [limitamount] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setLimitAmount($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->limitamount !== $v) {
			$this->limitamount = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::LIMITAMOUNT;
		}

		return $this;
	} // setLimitAmount()

	/**
	 * Set the value of [buffer] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setBuffer($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->buffer !== $v) {
			$this->buffer = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::BUFFER;
		}

		return $this;
	} // setBuffer()

	/**
	 * Set the value of [sitelogin] column.
	 *  
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setSiteLogin($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->sitelogin !== $v) {
			$this->sitelogin = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::SITELOGIN;
		}

		return $this;
	} // setSiteLogin()

	/**
	 * Set the value of [sitepass] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setSitePass($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->sitepass !== $v) {
			$this->sitepass = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::SITEPASS;
		}

		return $this;
	} // setSitePass()

	/**
	 * Set the value of [loginid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setLoginID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->loginid !== $v) {
			$this->loginid = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::LOGINID;
		}

		return $this;
	} // setLoginID()

	/**
	 * Set the value of [transkey] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setTransKey($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->transkey !== $v) {
			$this->transkey = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::TRANSKEY;
		}

		return $this;
	} // setTransKey()

	/**
	 * Set the value of [merchantstatus] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setMerchantStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->merchantstatus !== $v || $this->isNew()) {
			$this->merchantstatus = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::MERCHANTSTATUS;
		}

		return $this;
	} // setMerchantStatus()

	/**
	 * Set the value of [ratingid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setRatingID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ratingid !== $v) {
			$this->ratingid = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::RATINGID;
		}

		return $this;
	} // setRatingID()

	/**
	 * Set the value of [merchanthealth] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setMerchantHealth($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->merchanthealth !== $v) {
			$this->merchanthealth = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::MERCHANTHEALTH;
		}

		return $this;
	} // setMerchantHealth()

	/**
	 * Set the value of [descriptor] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblmerchants The current object (for fluent API support)
	 */
	public function setDescriptor($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->descriptor !== $v) {
			$this->descriptor = $v;
			$this->modifiedColumns[] = TblmerchantsPeer::DESCRIPTOR;
		}

		return $this;
	} // setDescriptor()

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
			if ($this->merchantstatus !== '\'Active\'') {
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

			$this->merchantid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->merchantname = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->gatewayid = ($row[$startcol + 2] !== null) ? (int) $row[$startcol + 2] : null;
			$this->ownerid = ($row[$startcol + 3] !== null) ? (int) $row[$startcol + 3] : null;
			$this->limitamount = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->buffer = ($row[$startcol + 5] !== null) ? (int) $row[$startcol + 5] : null;
			$this->sitelogin = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->sitepass = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->loginid = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->transkey = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->merchantstatus = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->ratingid = ($row[$startcol + 11] !== null) ? (int) $row[$startcol + 11] : null;
			$this->merchanthealth = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->descriptor = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 14; // 14 = TblmerchantsPeer::NUM_COLUMNS - TblmerchantsPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblmerchants object", $e);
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
			$con = Propel::getConnection(TblmerchantsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblmerchantsPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblmerchantsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblmerchantsQuery::create()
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
			$con = Propel::getConnection(TblmerchantsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblmerchantsPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblmerchantsPeer::MERCHANTID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblmerchantsPeer::MERCHANTID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblmerchantsPeer::MERCHANTID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setMerchantID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblmerchantsPeer::doUpdate($this, $con);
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


			if (($retval = TblmerchantsPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblmerchantsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getMerchantID();
				break;
			case 1:
				return $this->getMerchantName();
				break;
			case 2:
				return $this->getGatewayID();
				break;
			case 3:
				return $this->getOwnerID();
				break;
			case 4:
				return $this->getLimitAmount();
				break;
			case 5:
				return $this->getBuffer();
				break;
			case 6:
				return $this->getSiteLogin();
				break;
			case 7:
				return $this->getSitePass();
				break;
			case 8:
				return $this->getLoginID();
				break;
			case 9:
				return $this->getTransKey();
				break;
			case 10:
				return $this->getMerchantStatus();
				break;
			case 11:
				return $this->getRatingID();
				break;
			case 12:
				return $this->getMerchantHealth();
				break;
			case 13:
				return $this->getDescriptor();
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
		$keys = TblmerchantsPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getMerchantID(),
			$keys[1] => $this->getMerchantName(),
			$keys[2] => $this->getGatewayID(),
			$keys[3] => $this->getOwnerID(),
			$keys[4] => $this->getLimitAmount(),
			$keys[5] => $this->getBuffer(),
			$keys[6] => $this->getSiteLogin(),
			$keys[7] => $this->getSitePass(),
			$keys[8] => $this->getLoginID(),
			$keys[9] => $this->getTransKey(),
			$keys[10] => $this->getMerchantStatus(),
			$keys[11] => $this->getRatingID(),
			$keys[12] => $this->getMerchantHealth(),
			$keys[13] => $this->getDescriptor(),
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
		$pos = TblmerchantsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setMerchantID($value);
				break;
			case 1:
				$this->setMerchantName($value);
				break;
			case 2:
				$this->setGatewayID($value);
				break;
			case 3:
				$this->setOwnerID($value);
				break;
			case 4:
				$this->setLimitAmount($value);
				break;
			case 5:
				$this->setBuffer($value);
				break;
			case 6:
				$this->setSiteLogin($value);
				break;
			case 7:
				$this->setSitePass($value);
				break;
			case 8:
				$this->setLoginID($value);
				break;
			case 9:
				$this->setTransKey($value);
				break;
			case 10:
				$this->setMerchantStatus($value);
				break;
			case 11:
				$this->setRatingID($value);
				break;
			case 12:
				$this->setMerchantHealth($value);
				break;
			case 13:
				$this->setDescriptor($value);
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
		$keys = TblmerchantsPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setMerchantID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setMerchantName($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setGatewayID($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setOwnerID($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setLimitAmount($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setBuffer($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setSiteLogin($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setSitePass($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setLoginID($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setTransKey($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setMerchantStatus($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setRatingID($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setMerchantHealth($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setDescriptor($arr[$keys[13]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblmerchantsPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblmerchantsPeer::MERCHANTID)) $criteria->add(TblmerchantsPeer::MERCHANTID, $this->merchantid);
		if ($this->isColumnModified(TblmerchantsPeer::MERCHANTNAME)) $criteria->add(TblmerchantsPeer::MERCHANTNAME, $this->merchantname);
		if ($this->isColumnModified(TblmerchantsPeer::GATEWAYID)) $criteria->add(TblmerchantsPeer::GATEWAYID, $this->gatewayid);
		if ($this->isColumnModified(TblmerchantsPeer::OWNERID)) $criteria->add(TblmerchantsPeer::OWNERID, $this->ownerid);
		if ($this->isColumnModified(TblmerchantsPeer::LIMITAMOUNT)) $criteria->add(TblmerchantsPeer::LIMITAMOUNT, $this->limitamount);
		if ($this->isColumnModified(TblmerchantsPeer::BUFFER)) $criteria->add(TblmerchantsPeer::BUFFER, $this->buffer);
		if ($this->isColumnModified(TblmerchantsPeer::SITELOGIN)) $criteria->add(TblmerchantsPeer::SITELOGIN, $this->sitelogin);
		if ($this->isColumnModified(TblmerchantsPeer::SITEPASS)) $criteria->add(TblmerchantsPeer::SITEPASS, $this->sitepass);
		if ($this->isColumnModified(TblmerchantsPeer::LOGINID)) $criteria->add(TblmerchantsPeer::LOGINID, $this->loginid);
		if ($this->isColumnModified(TblmerchantsPeer::TRANSKEY)) $criteria->add(TblmerchantsPeer::TRANSKEY, $this->transkey);
		if ($this->isColumnModified(TblmerchantsPeer::MERCHANTSTATUS)) $criteria->add(TblmerchantsPeer::MERCHANTSTATUS, $this->merchantstatus);
		if ($this->isColumnModified(TblmerchantsPeer::RATINGID)) $criteria->add(TblmerchantsPeer::RATINGID, $this->ratingid);
		if ($this->isColumnModified(TblmerchantsPeer::MERCHANTHEALTH)) $criteria->add(TblmerchantsPeer::MERCHANTHEALTH, $this->merchanthealth);
		if ($this->isColumnModified(TblmerchantsPeer::DESCRIPTOR)) $criteria->add(TblmerchantsPeer::DESCRIPTOR, $this->descriptor);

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
		$criteria = new Criteria(TblmerchantsPeer::DATABASE_NAME);
		$criteria->add(TblmerchantsPeer::MERCHANTID, $this->merchantid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getMerchantID();
	}

	/**
	 * Generic method to set the primary key (merchantid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setMerchantID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getMerchantID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblmerchants (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setMerchantName($this->merchantname);
		$copyObj->setGatewayID($this->gatewayid);
		$copyObj->setOwnerID($this->ownerid);
		$copyObj->setLimitAmount($this->limitamount);
		$copyObj->setBuffer($this->buffer);
		$copyObj->setSiteLogin($this->sitelogin);
		$copyObj->setSitePass($this->sitepass);
		$copyObj->setLoginID($this->loginid);
		$copyObj->setTransKey($this->transkey);
		$copyObj->setMerchantStatus($this->merchantstatus);
		$copyObj->setRatingID($this->ratingid);
		$copyObj->setMerchantHealth($this->merchanthealth);
		$copyObj->setDescriptor($this->descriptor);

		$copyObj->setNew(true);
		$copyObj->setMerchantID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblmerchants Clone of current object.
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
	 * @return     TblmerchantsPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblmerchantsPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->merchantid = null;
		$this->merchantname = null;
		$this->gatewayid = null;
		$this->ownerid = null;
		$this->limitamount = null;
		$this->buffer = null;
		$this->sitelogin = null;
		$this->sitepass = null;
		$this->loginid = null;
		$this->transkey = null;
		$this->merchantstatus = null;
		$this->ratingid = null;
		$this->merchanthealth = null;
		$this->descriptor = null;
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

} // BaseTblmerchants
