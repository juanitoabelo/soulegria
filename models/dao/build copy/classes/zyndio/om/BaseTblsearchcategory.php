<?php


/**
 * Base class that represents a row from the 'tblSearchCategory' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchcategory extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblsearchcategoryPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblsearchcategoryPeer
	 */
	protected static $peer;

	/**
	 * The value for the searchcategoryid field.
	 * @var        int
	 */
	protected $searchcategoryid;

	/**
	 * The value for the categoryname field.
	 * @var        string
	 */
	protected $categoryname;

	/**
	 * The value for the categorydesc field.
	 * @var        string
	 */
	protected $categorydesc;

	/**
	 * The value for the categoryimage field.
	 * @var        string
	 */
	protected $categoryimage;

	/**
	 * The value for the categorylevel field.
	 * @var        int
	 */
	protected $categorylevel;

	/**
	 * The value for the domainkey field.
	 * @var        string
	 */
	protected $domainkey;

	/**
	 * The value for the statedesc field.
	 * @var        string
	 */
	protected $statedesc;

	/**
	 * The value for the citydesc field.
	 * @var        string
	 */
	protected $citydesc;

	/**
	 * The value for the stateinit field.
	 * @var        string
	 */
	protected $stateinit;

	/**
	 * The value for the cityinit field.
	 * @var        string
	 */
	protected $cityinit;

	/**
	 * The value for the subcatinit field.
	 * @var        string
	 */
	protected $subcatinit;

	/**
	 * The value for the feedimageparent field.
	 * @var        string
	 */
	protected $feedimageparent;

	/**
	 * The value for the feedimagestate field.
	 * @var        string
	 */
	protected $feedimagestate;

	/**
	 * The value for the feedimagecity field.
	 * @var        string
	 */
	protected $feedimagecity;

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
	 * Get the [searchcategoryid] column value.
	 * 
	 * @return     int
	 */
	public function getSearchCategoryID()
	{
		return $this->searchcategoryid;
	}

	/**
	 * Get the [categoryname] column value.
	 * 
	 * @return     string
	 */
	public function getCategoryName()
	{
		return $this->categoryname;
	}

	/**
	 * Get the [categorydesc] column value.
	 * 
	 * @return     string
	 */
	public function getCategoryDesc()
	{
		return $this->categorydesc;
	}

	/**
	 * Get the [categoryimage] column value.
	 * 
	 * @return     string
	 */
	public function getCategoryImage()
	{
		return $this->categoryimage;
	}

	/**
	 * Get the [categorylevel] column value.
	 * 
	 * @return     int
	 */
	public function getCategoryLevel()
	{
		return $this->categorylevel;
	}

	/**
	 * Get the [domainkey] column value.
	 * 
	 * @return     string
	 */
	public function getDomainKey()
	{
		return $this->domainkey;
	}

	/**
	 * Get the [statedesc] column value.
	 * 
	 * @return     string
	 */
	public function getStateDesc()
	{
		return $this->statedesc;
	}

	/**
	 * Get the [citydesc] column value.
	 * 
	 * @return     string
	 */
	public function getCityDesc()
	{
		return $this->citydesc;
	}

	/**
	 * Get the [stateinit] column value.
	 * 
	 * @return     string
	 */
	public function getStateInit()
	{
		return $this->stateinit;
	}

	/**
	 * Get the [cityinit] column value.
	 * 
	 * @return     string
	 */
	public function getCityInit()
	{
		return $this->cityinit;
	}

	/**
	 * Get the [subcatinit] column value.
	 * 
	 * @return     string
	 */
	public function getSubCatInit()
	{
		return $this->subcatinit;
	}

	/**
	 * Get the [feedimageparent] column value.
	 * 
	 * @return     string
	 */
	public function getFeedImageParent()
	{
		return $this->feedimageparent;
	}

	/**
	 * Get the [feedimagestate] column value.
	 * 
	 * @return     string
	 */
	public function getFeedImageState()
	{
		return $this->feedimagestate;
	}

	/**
	 * Get the [feedimagecity] column value.
	 * 
	 * @return     string
	 */
	public function getFeedImageCity()
	{
		return $this->feedimagecity;
	}

	/**
	 * Set the value of [searchcategoryid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setSearchCategoryID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->searchcategoryid !== $v) {
			$this->searchcategoryid = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::SEARCHCATEGORYID;
		}

		return $this;
	} // setSearchCategoryID()

	/**
	 * Set the value of [categoryname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setCategoryName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->categoryname !== $v) {
			$this->categoryname = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::CATEGORYNAME;
		}

		return $this;
	} // setCategoryName()

	/**
	 * Set the value of [categorydesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setCategoryDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->categorydesc !== $v) {
			$this->categorydesc = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::CATEGORYDESC;
		}

		return $this;
	} // setCategoryDesc()

	/**
	 * Set the value of [categoryimage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setCategoryImage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->categoryimage !== $v) {
			$this->categoryimage = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::CATEGORYIMAGE;
		}

		return $this;
	} // setCategoryImage()

	/**
	 * Set the value of [categorylevel] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setCategoryLevel($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->categorylevel !== $v) {
			$this->categorylevel = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::CATEGORYLEVEL;
		}

		return $this;
	} // setCategoryLevel()

	/**
	 * Set the value of [domainkey] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setDomainKey($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->domainkey !== $v) {
			$this->domainkey = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::DOMAINKEY;
		}

		return $this;
	} // setDomainKey()

	/**
	 * Set the value of [statedesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setStateDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->statedesc !== $v) {
			$this->statedesc = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::STATEDESC;
		}

		return $this;
	} // setStateDesc()

	/**
	 * Set the value of [citydesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setCityDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->citydesc !== $v) {
			$this->citydesc = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::CITYDESC;
		}

		return $this;
	} // setCityDesc()

	/**
	 * Set the value of [stateinit] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setStateInit($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->stateinit !== $v) {
			$this->stateinit = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::STATEINIT;
		}

		return $this;
	} // setStateInit()

	/**
	 * Set the value of [cityinit] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setCityInit($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->cityinit !== $v) {
			$this->cityinit = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::CITYINIT;
		}

		return $this;
	} // setCityInit()

	/**
	 * Set the value of [subcatinit] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setSubCatInit($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->subcatinit !== $v) {
			$this->subcatinit = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::SUBCATINIT;
		}

		return $this;
	} // setSubCatInit()

	/**
	 * Set the value of [feedimageparent] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setFeedImageParent($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->feedimageparent !== $v) {
			$this->feedimageparent = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::FEEDIMAGEPARENT;
		}

		return $this;
	} // setFeedImageParent()

	/**
	 * Set the value of [feedimagestate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setFeedImageState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->feedimagestate !== $v) {
			$this->feedimagestate = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::FEEDIMAGESTATE;
		}

		return $this;
	} // setFeedImageState()

	/**
	 * Set the value of [feedimagecity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchcategory The current object (for fluent API support)
	 */
	public function setFeedImageCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->feedimagecity !== $v) {
			$this->feedimagecity = $v;
			$this->modifiedColumns[] = TblsearchcategoryPeer::FEEDIMAGECITY;
		}

		return $this;
	} // setFeedImageCity()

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

			$this->searchcategoryid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->categoryname = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->categorydesc = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->categoryimage = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->categorylevel = ($row[$startcol + 4] !== null) ? (int) $row[$startcol + 4] : null;
			$this->domainkey = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->statedesc = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->citydesc = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->stateinit = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->cityinit = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->subcatinit = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->feedimageparent = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->feedimagestate = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->feedimagecity = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 14; // 14 = TblsearchcategoryPeer::NUM_COLUMNS - TblsearchcategoryPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblsearchcategory object", $e);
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
			$con = Propel::getConnection(TblsearchcategoryPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblsearchcategoryPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblsearchcategoryPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblsearchcategoryQuery::create()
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
			$con = Propel::getConnection(TblsearchcategoryPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblsearchcategoryPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblsearchcategoryPeer::SEARCHCATEGORYID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblsearchcategoryPeer::SEARCHCATEGORYID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblsearchcategoryPeer::SEARCHCATEGORYID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setSearchCategoryID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblsearchcategoryPeer::doUpdate($this, $con);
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


			if (($retval = TblsearchcategoryPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblsearchcategoryPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getSearchCategoryID();
				break;
			case 1:
				return $this->getCategoryName();
				break;
			case 2:
				return $this->getCategoryDesc();
				break;
			case 3:
				return $this->getCategoryImage();
				break;
			case 4:
				return $this->getCategoryLevel();
				break;
			case 5:
				return $this->getDomainKey();
				break;
			case 6:
				return $this->getStateDesc();
				break;
			case 7:
				return $this->getCityDesc();
				break;
			case 8:
				return $this->getStateInit();
				break;
			case 9:
				return $this->getCityInit();
				break;
			case 10:
				return $this->getSubCatInit();
				break;
			case 11:
				return $this->getFeedImageParent();
				break;
			case 12:
				return $this->getFeedImageState();
				break;
			case 13:
				return $this->getFeedImageCity();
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
		$keys = TblsearchcategoryPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getSearchCategoryID(),
			$keys[1] => $this->getCategoryName(),
			$keys[2] => $this->getCategoryDesc(),
			$keys[3] => $this->getCategoryImage(),
			$keys[4] => $this->getCategoryLevel(),
			$keys[5] => $this->getDomainKey(),
			$keys[6] => $this->getStateDesc(),
			$keys[7] => $this->getCityDesc(),
			$keys[8] => $this->getStateInit(),
			$keys[9] => $this->getCityInit(),
			$keys[10] => $this->getSubCatInit(),
			$keys[11] => $this->getFeedImageParent(),
			$keys[12] => $this->getFeedImageState(),
			$keys[13] => $this->getFeedImageCity(),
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
		$pos = TblsearchcategoryPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setSearchCategoryID($value);
				break;
			case 1:
				$this->setCategoryName($value);
				break;
			case 2:
				$this->setCategoryDesc($value);
				break;
			case 3:
				$this->setCategoryImage($value);
				break;
			case 4:
				$this->setCategoryLevel($value);
				break;
			case 5:
				$this->setDomainKey($value);
				break;
			case 6:
				$this->setStateDesc($value);
				break;
			case 7:
				$this->setCityDesc($value);
				break;
			case 8:
				$this->setStateInit($value);
				break;
			case 9:
				$this->setCityInit($value);
				break;
			case 10:
				$this->setSubCatInit($value);
				break;
			case 11:
				$this->setFeedImageParent($value);
				break;
			case 12:
				$this->setFeedImageState($value);
				break;
			case 13:
				$this->setFeedImageCity($value);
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
		$keys = TblsearchcategoryPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setSearchCategoryID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setCategoryName($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setCategoryDesc($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setCategoryImage($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setCategoryLevel($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setDomainKey($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setStateDesc($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setCityDesc($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setStateInit($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setCityInit($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setSubCatInit($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setFeedImageParent($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setFeedImageState($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setFeedImageCity($arr[$keys[13]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblsearchcategoryPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblsearchcategoryPeer::SEARCHCATEGORYID)) $criteria->add(TblsearchcategoryPeer::SEARCHCATEGORYID, $this->searchcategoryid);
		if ($this->isColumnModified(TblsearchcategoryPeer::CATEGORYNAME)) $criteria->add(TblsearchcategoryPeer::CATEGORYNAME, $this->categoryname);
		if ($this->isColumnModified(TblsearchcategoryPeer::CATEGORYDESC)) $criteria->add(TblsearchcategoryPeer::CATEGORYDESC, $this->categorydesc);
		if ($this->isColumnModified(TblsearchcategoryPeer::CATEGORYIMAGE)) $criteria->add(TblsearchcategoryPeer::CATEGORYIMAGE, $this->categoryimage);
		if ($this->isColumnModified(TblsearchcategoryPeer::CATEGORYLEVEL)) $criteria->add(TblsearchcategoryPeer::CATEGORYLEVEL, $this->categorylevel);
		if ($this->isColumnModified(TblsearchcategoryPeer::DOMAINKEY)) $criteria->add(TblsearchcategoryPeer::DOMAINKEY, $this->domainkey);
		if ($this->isColumnModified(TblsearchcategoryPeer::STATEDESC)) $criteria->add(TblsearchcategoryPeer::STATEDESC, $this->statedesc);
		if ($this->isColumnModified(TblsearchcategoryPeer::CITYDESC)) $criteria->add(TblsearchcategoryPeer::CITYDESC, $this->citydesc);
		if ($this->isColumnModified(TblsearchcategoryPeer::STATEINIT)) $criteria->add(TblsearchcategoryPeer::STATEINIT, $this->stateinit);
		if ($this->isColumnModified(TblsearchcategoryPeer::CITYINIT)) $criteria->add(TblsearchcategoryPeer::CITYINIT, $this->cityinit);
		if ($this->isColumnModified(TblsearchcategoryPeer::SUBCATINIT)) $criteria->add(TblsearchcategoryPeer::SUBCATINIT, $this->subcatinit);
		if ($this->isColumnModified(TblsearchcategoryPeer::FEEDIMAGEPARENT)) $criteria->add(TblsearchcategoryPeer::FEEDIMAGEPARENT, $this->feedimageparent);
		if ($this->isColumnModified(TblsearchcategoryPeer::FEEDIMAGESTATE)) $criteria->add(TblsearchcategoryPeer::FEEDIMAGESTATE, $this->feedimagestate);
		if ($this->isColumnModified(TblsearchcategoryPeer::FEEDIMAGECITY)) $criteria->add(TblsearchcategoryPeer::FEEDIMAGECITY, $this->feedimagecity);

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
		$criteria = new Criteria(TblsearchcategoryPeer::DATABASE_NAME);
		$criteria->add(TblsearchcategoryPeer::SEARCHCATEGORYID, $this->searchcategoryid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getSearchCategoryID();
	}

	/**
	 * Generic method to set the primary key (searchcategoryid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setSearchCategoryID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getSearchCategoryID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblsearchcategory (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setCategoryName($this->categoryname);
		$copyObj->setCategoryDesc($this->categorydesc);
		$copyObj->setCategoryImage($this->categoryimage);
		$copyObj->setCategoryLevel($this->categorylevel);
		$copyObj->setDomainKey($this->domainkey);
		$copyObj->setStateDesc($this->statedesc);
		$copyObj->setCityDesc($this->citydesc);
		$copyObj->setStateInit($this->stateinit);
		$copyObj->setCityInit($this->cityinit);
		$copyObj->setSubCatInit($this->subcatinit);
		$copyObj->setFeedImageParent($this->feedimageparent);
		$copyObj->setFeedImageState($this->feedimagestate);
		$copyObj->setFeedImageCity($this->feedimagecity);

		$copyObj->setNew(true);
		$copyObj->setSearchCategoryID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblsearchcategory Clone of current object.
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
	 * @return     TblsearchcategoryPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblsearchcategoryPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->searchcategoryid = null;
		$this->categoryname = null;
		$this->categorydesc = null;
		$this->categoryimage = null;
		$this->categorylevel = null;
		$this->domainkey = null;
		$this->statedesc = null;
		$this->citydesc = null;
		$this->stateinit = null;
		$this->cityinit = null;
		$this->subcatinit = null;
		$this->feedimageparent = null;
		$this->feedimagestate = null;
		$this->feedimagecity = null;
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

} // BaseTblsearchcategory
