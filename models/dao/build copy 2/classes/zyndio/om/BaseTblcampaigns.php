<?php


/**
 * Base class that represents a row from the 'tblCampaigns' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcampaigns extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblcampaignsPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblcampaignsPeer
	 */
	protected static $peer;

	/**
	 * The value for the campaignid field.
	 * @var        int
	 */
	protected $campaignid;

	/**
	 * The value for the campaignname field.
	 * @var        string
	 */
	protected $campaignname;

	/**
	 * The value for the campaigntype field.
	 * @var        int
	 */
	protected $campaigntype;

	/**
	 * The value for the campaignstatus field.
	 * Note: this column has a database default value of: '\'Active\''
	 * @var        string
	 */
	protected $campaignstatus;

	/**
	 * The value for the productid field.
	 * @var        int
	 */
	protected $productid;

	/**
	 * The value for the companyid field.
	 * @var        int
	 */
	protected $companyid;

	/**
	 * The value for the billamount field.
	 * @var        string
	 */
	protected $billamount;

	/**
	 * The value for the billtrialdays field.
	 * @var        int
	 */
	protected $billtrialdays;

	/**
	 * The value for the billamountfirstrecur field.
	 * @var        string
	 */
	protected $billamountfirstrecur;

	/**
	 * The value for the billamountrecur field.
	 * @var        string
	 */
	protected $billamountrecur;

	/**
	 * The value for the billinterval field.
	 * @var        string
	 */
	protected $billinterval;

	/**
	 * The value for the retrynum field.
	 * @var        int
	 */
	protected $retrynum;

	/**
	 * The value for the retryintervaldays field.
	 * @var        int
	 */
	protected $retryintervaldays;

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
		$this->campaignstatus = '\'Active\'';
	}

	/**
	 * Initializes internal state of BaseTblcampaigns object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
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
	 * Get the [campaignname] column value.
	 *  
	 * @return     string
	 */
	public function getCampaignName()
	{
		return $this->campaignname;
	}

	/**
	 * Get the [campaigntype] column value.
	 *   
	 * @return     int
	 */
	public function getCampaignType()
	{
		return $this->campaigntype;
	}

	/**
	 * Get the [campaignstatus] column value.
	 * 
	 * @return     string
	 */
	public function getCampaignStatus()
	{
		return $this->campaignstatus;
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
	 * Get the [companyid] column value.
	 * 
	 * @return     int
	 */
	public function getCompanyID()
	{
		return $this->companyid;
	}

	/**
	 * Get the [billamount] column value.
	 * 
	 * @return     string
	 */
	public function getBillAmount()
	{
		return $this->billamount;
	}

	/**
	 * Get the [billtrialdays] column value.
	 * 
	 * @return     int
	 */
	public function getBillTrialDays()
	{
		return $this->billtrialdays;
	}

	/**
	 * Get the [billamountfirstrecur] column value.
	 * 
	 * @return     string
	 */
	public function getBillAmountFirstRecur()
	{
		return $this->billamountfirstrecur;
	}

	/**
	 * Get the [billamountrecur] column value.
	 * 
	 * @return     string
	 */
	public function getBillAmountRecur()
	{
		return $this->billamountrecur;
	}

	/**
	 * Get the [billinterval] column value.
	 * 
	 * @return     string
	 */
	public function getBillInterval()
	{
		return $this->billinterval;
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
	 * Get the [retryintervaldays] column value.
	 * 
	 * @return     int
	 */
	public function getRetryIntervalDays()
	{
		return $this->retryintervaldays;
	}

	/**
	 * Set the value of [campaignid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setCampaignID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->campaignid !== $v) {
			$this->campaignid = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::CAMPAIGNID;
		}

		return $this;
	} // setCampaignID()

	/**
	 * Set the value of [campaignname] column.
	 *  
	 * @param      string $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setCampaignName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->campaignname !== $v) {
			$this->campaignname = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::CAMPAIGNNAME;
		}

		return $this;
	} // setCampaignName()

	/**
	 * Set the value of [campaigntype] column.
	 *   
	 * @param      int $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setCampaignType($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->campaigntype !== $v) {
			$this->campaigntype = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::CAMPAIGNTYPE;
		}

		return $this;
	} // setCampaignType()

	/**
	 * Set the value of [campaignstatus] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setCampaignStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->campaignstatus !== $v || $this->isNew()) {
			$this->campaignstatus = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::CAMPAIGNSTATUS;
		}

		return $this;
	} // setCampaignStatus()

	/**
	 * Set the value of [productid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setProductID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->productid !== $v) {
			$this->productid = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::PRODUCTID;
		}

		return $this;
	} // setProductID()

	/**
	 * Set the value of [companyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companyid !== $v) {
			$this->companyid = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::COMPANYID;
		}

		return $this;
	} // setCompanyID()

	/**
	 * Set the value of [billamount] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setBillAmount($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billamount !== $v) {
			$this->billamount = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::BILLAMOUNT;
		}

		return $this;
	} // setBillAmount()

	/**
	 * Set the value of [billtrialdays] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setBillTrialDays($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->billtrialdays !== $v) {
			$this->billtrialdays = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::BILLTRIALDAYS;
		}

		return $this;
	} // setBillTrialDays()

	/**
	 * Set the value of [billamountfirstrecur] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setBillAmountFirstRecur($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billamountfirstrecur !== $v) {
			$this->billamountfirstrecur = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::BILLAMOUNTFIRSTRECUR;
		}

		return $this;
	} // setBillAmountFirstRecur()

	/**
	 * Set the value of [billamountrecur] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setBillAmountRecur($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billamountrecur !== $v) {
			$this->billamountrecur = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::BILLAMOUNTRECUR;
		}

		return $this;
	} // setBillAmountRecur()

	/**
	 * Set the value of [billinterval] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setBillInterval($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->billinterval !== $v) {
			$this->billinterval = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::BILLINTERVAL;
		}

		return $this;
	} // setBillInterval()

	/**
	 * Set the value of [retrynum] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setRetryNum($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->retrynum !== $v) {
			$this->retrynum = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::RETRYNUM;
		}

		return $this;
	} // setRetryNum()

	/**
	 * Set the value of [retryintervaldays] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcampaigns The current object (for fluent API support)
	 */
	public function setRetryIntervalDays($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->retryintervaldays !== $v) {
			$this->retryintervaldays = $v;
			$this->modifiedColumns[] = TblcampaignsPeer::RETRYINTERVALDAYS;
		}

		return $this;
	} // setRetryIntervalDays()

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
			if ($this->campaignstatus !== '\'Active\'') {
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

			$this->campaignid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->campaignname = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->campaigntype = ($row[$startcol + 2] !== null) ? (int) $row[$startcol + 2] : null;
			$this->campaignstatus = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->productid = ($row[$startcol + 4] !== null) ? (int) $row[$startcol + 4] : null;
			$this->companyid = ($row[$startcol + 5] !== null) ? (int) $row[$startcol + 5] : null;
			$this->billamount = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->billtrialdays = ($row[$startcol + 7] !== null) ? (int) $row[$startcol + 7] : null;
			$this->billamountfirstrecur = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->billamountrecur = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->billinterval = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->retrynum = ($row[$startcol + 11] !== null) ? (int) $row[$startcol + 11] : null;
			$this->retryintervaldays = ($row[$startcol + 12] !== null) ? (int) $row[$startcol + 12] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 13; // 13 = TblcampaignsPeer::NUM_COLUMNS - TblcampaignsPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblcampaigns object", $e);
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
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblcampaignsPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblcampaignsQuery::create()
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
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblcampaignsPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblcampaignsPeer::CAMPAIGNID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblcampaignsPeer::CAMPAIGNID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblcampaignsPeer::CAMPAIGNID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setCampaignID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblcampaignsPeer::doUpdate($this, $con);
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


			if (($retval = TblcampaignsPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblcampaignsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getCampaignID();
				break;
			case 1:
				return $this->getCampaignName();
				break;
			case 2:
				return $this->getCampaignType();
				break;
			case 3:
				return $this->getCampaignStatus();
				break;
			case 4:
				return $this->getProductID();
				break;
			case 5:
				return $this->getCompanyID();
				break;
			case 6:
				return $this->getBillAmount();
				break;
			case 7:
				return $this->getBillTrialDays();
				break;
			case 8:
				return $this->getBillAmountFirstRecur();
				break;
			case 9:
				return $this->getBillAmountRecur();
				break;
			case 10:
				return $this->getBillInterval();
				break;
			case 11:
				return $this->getRetryNum();
				break;
			case 12:
				return $this->getRetryIntervalDays();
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
		$keys = TblcampaignsPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getCampaignID(),
			$keys[1] => $this->getCampaignName(),
			$keys[2] => $this->getCampaignType(),
			$keys[3] => $this->getCampaignStatus(),
			$keys[4] => $this->getProductID(),
			$keys[5] => $this->getCompanyID(),
			$keys[6] => $this->getBillAmount(),
			$keys[7] => $this->getBillTrialDays(),
			$keys[8] => $this->getBillAmountFirstRecur(),
			$keys[9] => $this->getBillAmountRecur(),
			$keys[10] => $this->getBillInterval(),
			$keys[11] => $this->getRetryNum(),
			$keys[12] => $this->getRetryIntervalDays(),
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
		$pos = TblcampaignsPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setCampaignID($value);
				break;
			case 1:
				$this->setCampaignName($value);
				break;
			case 2:
				$this->setCampaignType($value);
				break;
			case 3:
				$this->setCampaignStatus($value);
				break;
			case 4:
				$this->setProductID($value);
				break;
			case 5:
				$this->setCompanyID($value);
				break;
			case 6:
				$this->setBillAmount($value);
				break;
			case 7:
				$this->setBillTrialDays($value);
				break;
			case 8:
				$this->setBillAmountFirstRecur($value);
				break;
			case 9:
				$this->setBillAmountRecur($value);
				break;
			case 10:
				$this->setBillInterval($value);
				break;
			case 11:
				$this->setRetryNum($value);
				break;
			case 12:
				$this->setRetryIntervalDays($value);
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
		$keys = TblcampaignsPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setCampaignID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setCampaignName($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setCampaignType($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setCampaignStatus($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setProductID($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setCompanyID($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setBillAmount($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setBillTrialDays($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setBillAmountFirstRecur($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setBillAmountRecur($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setBillInterval($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setRetryNum($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setRetryIntervalDays($arr[$keys[12]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblcampaignsPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblcampaignsPeer::CAMPAIGNID)) $criteria->add(TblcampaignsPeer::CAMPAIGNID, $this->campaignid);
		if ($this->isColumnModified(TblcampaignsPeer::CAMPAIGNNAME)) $criteria->add(TblcampaignsPeer::CAMPAIGNNAME, $this->campaignname);
		if ($this->isColumnModified(TblcampaignsPeer::CAMPAIGNTYPE)) $criteria->add(TblcampaignsPeer::CAMPAIGNTYPE, $this->campaigntype);
		if ($this->isColumnModified(TblcampaignsPeer::CAMPAIGNSTATUS)) $criteria->add(TblcampaignsPeer::CAMPAIGNSTATUS, $this->campaignstatus);
		if ($this->isColumnModified(TblcampaignsPeer::PRODUCTID)) $criteria->add(TblcampaignsPeer::PRODUCTID, $this->productid);
		if ($this->isColumnModified(TblcampaignsPeer::COMPANYID)) $criteria->add(TblcampaignsPeer::COMPANYID, $this->companyid);
		if ($this->isColumnModified(TblcampaignsPeer::BILLAMOUNT)) $criteria->add(TblcampaignsPeer::BILLAMOUNT, $this->billamount);
		if ($this->isColumnModified(TblcampaignsPeer::BILLTRIALDAYS)) $criteria->add(TblcampaignsPeer::BILLTRIALDAYS, $this->billtrialdays);
		if ($this->isColumnModified(TblcampaignsPeer::BILLAMOUNTFIRSTRECUR)) $criteria->add(TblcampaignsPeer::BILLAMOUNTFIRSTRECUR, $this->billamountfirstrecur);
		if ($this->isColumnModified(TblcampaignsPeer::BILLAMOUNTRECUR)) $criteria->add(TblcampaignsPeer::BILLAMOUNTRECUR, $this->billamountrecur);
		if ($this->isColumnModified(TblcampaignsPeer::BILLINTERVAL)) $criteria->add(TblcampaignsPeer::BILLINTERVAL, $this->billinterval);
		if ($this->isColumnModified(TblcampaignsPeer::RETRYNUM)) $criteria->add(TblcampaignsPeer::RETRYNUM, $this->retrynum);
		if ($this->isColumnModified(TblcampaignsPeer::RETRYINTERVALDAYS)) $criteria->add(TblcampaignsPeer::RETRYINTERVALDAYS, $this->retryintervaldays);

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
		$criteria = new Criteria(TblcampaignsPeer::DATABASE_NAME);
		$criteria->add(TblcampaignsPeer::CAMPAIGNID, $this->campaignid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getCampaignID();
	}

	/**
	 * Generic method to set the primary key (campaignid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setCampaignID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getCampaignID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblcampaigns (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setCampaignName($this->campaignname);
		$copyObj->setCampaignType($this->campaigntype);
		$copyObj->setCampaignStatus($this->campaignstatus);
		$copyObj->setProductID($this->productid);
		$copyObj->setCompanyID($this->companyid);
		$copyObj->setBillAmount($this->billamount);
		$copyObj->setBillTrialDays($this->billtrialdays);
		$copyObj->setBillAmountFirstRecur($this->billamountfirstrecur);
		$copyObj->setBillAmountRecur($this->billamountrecur);
		$copyObj->setBillInterval($this->billinterval);
		$copyObj->setRetryNum($this->retrynum);
		$copyObj->setRetryIntervalDays($this->retryintervaldays);

		$copyObj->setNew(true);
		$copyObj->setCampaignID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblcampaigns Clone of current object.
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
	 * @return     TblcampaignsPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblcampaignsPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->campaignid = null;
		$this->campaignname = null;
		$this->campaigntype = null;
		$this->campaignstatus = null;
		$this->productid = null;
		$this->companyid = null;
		$this->billamount = null;
		$this->billtrialdays = null;
		$this->billamountfirstrecur = null;
		$this->billamountrecur = null;
		$this->billinterval = null;
		$this->retrynum = null;
		$this->retryintervaldays = null;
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

} // BaseTblcampaigns
