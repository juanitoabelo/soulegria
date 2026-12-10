<?php


/**
 * Base static class for performing query and update operations on the 'tblCampaigns' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcampaignsPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblCampaigns';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblcampaigns';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblcampaigns';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblcampaignsTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 13;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the CAMPAIGNID field */
	const CAMPAIGNID = 'tblCampaigns.CAMPAIGNID';

	/** the column name for the CAMPAIGNNAME field */
	const CAMPAIGNNAME = 'tblCampaigns.CAMPAIGNNAME';

	/** the column name for the CAMPAIGNTYPE field */
	const CAMPAIGNTYPE = 'tblCampaigns.CAMPAIGNTYPE';

	/** the column name for the CAMPAIGNSTATUS field */
	const CAMPAIGNSTATUS = 'tblCampaigns.CAMPAIGNSTATUS';

	/** the column name for the PRODUCTID field */
	const PRODUCTID = 'tblCampaigns.PRODUCTID';

	/** the column name for the COMPANYID field */
	const COMPANYID = 'tblCampaigns.COMPANYID';

	/** the column name for the BILLAMOUNT field */
	const BILLAMOUNT = 'tblCampaigns.BILLAMOUNT';

	/** the column name for the BILLTRIALDAYS field */
	const BILLTRIALDAYS = 'tblCampaigns.BILLTRIALDAYS';

	/** the column name for the BILLAMOUNTFIRSTRECUR field */
	const BILLAMOUNTFIRSTRECUR = 'tblCampaigns.BILLAMOUNTFIRSTRECUR';

	/** the column name for the BILLAMOUNTRECUR field */
	const BILLAMOUNTRECUR = 'tblCampaigns.BILLAMOUNTRECUR';

	/** the column name for the BILLINTERVAL field */
	const BILLINTERVAL = 'tblCampaigns.BILLINTERVAL';

	/** the column name for the RETRYNUM field */
	const RETRYNUM = 'tblCampaigns.RETRYNUM';

	/** the column name for the RETRYINTERVALDAYS field */
	const RETRYINTERVALDAYS = 'tblCampaigns.RETRYINTERVALDAYS';

	/**
	 * An identiy map to hold any loaded instances of Tblcampaigns objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblcampaigns[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('CampaignID', 'CampaignName', 'CampaignType', 'CampaignStatus', 'ProductID', 'CompanyID', 'BillAmount', 'BillTrialDays', 'BillAmountFirstRecur', 'BillAmountRecur', 'BillInterval', 'RetryNum', 'RetryIntervalDays', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('campaignID', 'campaignName', 'campaignType', 'campaignStatus', 'productID', 'companyID', 'billAmount', 'billTrialDays', 'billAmountFirstRecur', 'billAmountRecur', 'billInterval', 'retryNum', 'retryIntervalDays', ),
		BasePeer::TYPE_COLNAME => array (self::CAMPAIGNID, self::CAMPAIGNNAME, self::CAMPAIGNTYPE, self::CAMPAIGNSTATUS, self::PRODUCTID, self::COMPANYID, self::BILLAMOUNT, self::BILLTRIALDAYS, self::BILLAMOUNTFIRSTRECUR, self::BILLAMOUNTRECUR, self::BILLINTERVAL, self::RETRYNUM, self::RETRYINTERVALDAYS, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CAMPAIGNID', 'CAMPAIGNNAME', 'CAMPAIGNTYPE', 'CAMPAIGNSTATUS', 'PRODUCTID', 'COMPANYID', 'BILLAMOUNT', 'BILLTRIALDAYS', 'BILLAMOUNTFIRSTRECUR', 'BILLAMOUNTRECUR', 'BILLINTERVAL', 'RETRYNUM', 'RETRYINTERVALDAYS', ),
		BasePeer::TYPE_FIELDNAME => array ('CampaignID', 'CampaignName', 'CampaignType', 'CampaignStatus', 'ProductID', 'CompanyID', 'BillAmount', 'BillTrialDays', 'BillAmountFirstRecur', 'BillAmountRecur', 'BillInterval', 'RetryNum', 'RetryIntervalDays', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('CampaignID' => 0, 'CampaignName' => 1, 'CampaignType' => 2, 'CampaignStatus' => 3, 'ProductID' => 4, 'CompanyID' => 5, 'BillAmount' => 6, 'BillTrialDays' => 7, 'BillAmountFirstRecur' => 8, 'BillAmountRecur' => 9, 'BillInterval' => 10, 'RetryNum' => 11, 'RetryIntervalDays' => 12, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('campaignID' => 0, 'campaignName' => 1, 'campaignType' => 2, 'campaignStatus' => 3, 'productID' => 4, 'companyID' => 5, 'billAmount' => 6, 'billTrialDays' => 7, 'billAmountFirstRecur' => 8, 'billAmountRecur' => 9, 'billInterval' => 10, 'retryNum' => 11, 'retryIntervalDays' => 12, ),
		BasePeer::TYPE_COLNAME => array (self::CAMPAIGNID => 0, self::CAMPAIGNNAME => 1, self::CAMPAIGNTYPE => 2, self::CAMPAIGNSTATUS => 3, self::PRODUCTID => 4, self::COMPANYID => 5, self::BILLAMOUNT => 6, self::BILLTRIALDAYS => 7, self::BILLAMOUNTFIRSTRECUR => 8, self::BILLAMOUNTRECUR => 9, self::BILLINTERVAL => 10, self::RETRYNUM => 11, self::RETRYINTERVALDAYS => 12, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CAMPAIGNID' => 0, 'CAMPAIGNNAME' => 1, 'CAMPAIGNTYPE' => 2, 'CAMPAIGNSTATUS' => 3, 'PRODUCTID' => 4, 'COMPANYID' => 5, 'BILLAMOUNT' => 6, 'BILLTRIALDAYS' => 7, 'BILLAMOUNTFIRSTRECUR' => 8, 'BILLAMOUNTRECUR' => 9, 'BILLINTERVAL' => 10, 'RETRYNUM' => 11, 'RETRYINTERVALDAYS' => 12, ),
		BasePeer::TYPE_FIELDNAME => array ('CampaignID' => 0, 'CampaignName' => 1, 'CampaignType' => 2, 'CampaignStatus' => 3, 'ProductID' => 4, 'CompanyID' => 5, 'BillAmount' => 6, 'BillTrialDays' => 7, 'BillAmountFirstRecur' => 8, 'BillAmountRecur' => 9, 'BillInterval' => 10, 'RetryNum' => 11, 'RetryIntervalDays' => 12, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, )
	);

	/**
	 * Translates a fieldname to another type
	 *
	 * @param      string $name field name
	 * @param      string $fromType One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                         BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @param      string $toType   One of the class type constants
	 * @return     string translated name of the field.
	 * @throws     PropelException - if the specified name could not be found in the fieldname mappings.
	 */
	static public function translateFieldName($name, $fromType, $toType)
	{
		$toNames = self::getFieldNames($toType);
		$key = isset(self::$fieldKeys[$fromType][$name]) ? self::$fieldKeys[$fromType][$name] : null;
		if ($key === null) {
			throw new PropelException("'$name' could not be found in the field names of type '$fromType'. These are: " . print_r(self::$fieldKeys[$fromType], true));
		}
		return $toNames[$key];
	}

	/**
	 * Returns an array of field names.
	 *
	 * @param      string $type The type of fieldnames to return:
	 *                      One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                      BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @return     array A list of field names
	 */

	static public function getFieldNames($type = BasePeer::TYPE_PHPNAME)
	{
		if (!array_key_exists($type, self::$fieldNames)) {
			throw new PropelException('Method getFieldNames() expects the parameter $type to be one of the class constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME, BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM. ' . $type . ' was given.');
		}
		return self::$fieldNames[$type];
	}

	/**
	 * Convenience method which changes table.column to alias.column.
	 *
	 * Using this method you can maintain SQL abstraction while using column aliases.
	 * <code>
	 *		$c->addAlias("alias1", TablePeer::TABLE_NAME);
	 *		$c->addJoin(TablePeer::alias("alias1", TablePeer::PRIMARY_KEY_COLUMN), TablePeer::PRIMARY_KEY_COLUMN);
	 * </code>
	 * @param      string $alias The alias for the current table.
	 * @param      string $column The column name for current table. (i.e. TblcampaignsPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblcampaignsPeer::TABLE_NAME.'.', $alias.'.', $column);
	}

	/**
	 * Add all the columns needed to create a new object.
	 *
	 * Note: any columns that were marked with lazyLoad="true" in the
	 * XML schema will not be added to the select list and only loaded
	 * on demand.
	 *
	 * @param      Criteria $criteria object containing the columns to add.
	 * @param      string   $alias    optional table alias
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function addSelectColumns(Criteria $criteria, $alias = null)
	{
		if (null === $alias) {
			$criteria->addSelectColumn(TblcampaignsPeer::CAMPAIGNID);
			$criteria->addSelectColumn(TblcampaignsPeer::CAMPAIGNNAME);
			$criteria->addSelectColumn(TblcampaignsPeer::CAMPAIGNTYPE);
			$criteria->addSelectColumn(TblcampaignsPeer::CAMPAIGNSTATUS);
			$criteria->addSelectColumn(TblcampaignsPeer::PRODUCTID);
			$criteria->addSelectColumn(TblcampaignsPeer::COMPANYID);
			$criteria->addSelectColumn(TblcampaignsPeer::BILLAMOUNT);
			$criteria->addSelectColumn(TblcampaignsPeer::BILLTRIALDAYS);
			$criteria->addSelectColumn(TblcampaignsPeer::BILLAMOUNTFIRSTRECUR);
			$criteria->addSelectColumn(TblcampaignsPeer::BILLAMOUNTRECUR);
			$criteria->addSelectColumn(TblcampaignsPeer::BILLINTERVAL);
			$criteria->addSelectColumn(TblcampaignsPeer::RETRYNUM);
			$criteria->addSelectColumn(TblcampaignsPeer::RETRYINTERVALDAYS);
		} else {
			$criteria->addSelectColumn($alias . '.CAMPAIGNID');
			$criteria->addSelectColumn($alias . '.CAMPAIGNNAME');
			$criteria->addSelectColumn($alias . '.CAMPAIGNTYPE');
			$criteria->addSelectColumn($alias . '.CAMPAIGNSTATUS');
			$criteria->addSelectColumn($alias . '.PRODUCTID');
			$criteria->addSelectColumn($alias . '.COMPANYID');
			$criteria->addSelectColumn($alias . '.BILLAMOUNT');
			$criteria->addSelectColumn($alias . '.BILLTRIALDAYS');
			$criteria->addSelectColumn($alias . '.BILLAMOUNTFIRSTRECUR');
			$criteria->addSelectColumn($alias . '.BILLAMOUNTRECUR');
			$criteria->addSelectColumn($alias . '.BILLINTERVAL');
			$criteria->addSelectColumn($alias . '.RETRYNUM');
			$criteria->addSelectColumn($alias . '.RETRYINTERVALDAYS');
		}
	}

	/**
	 * Returns the number of rows matching criteria.
	 *
	 * @param      Criteria $criteria
	 * @param      boolean $distinct Whether to select only distinct columns; deprecated: use Criteria->setDistinct() instead.
	 * @param      PropelPDO $con
	 * @return     int Number of matching rows.
	 */
	public static function doCount(Criteria $criteria, $distinct = false, PropelPDO $con = null)
	{
		// we may modify criteria, so copy it first
		$criteria = clone $criteria;

		// We need to set the primary table name, since in the case that there are no WHERE columns
		// it will be impossible for the BasePeer::createSelectSql() method to determine which
		// tables go into the FROM clause.
		$criteria->setPrimaryTableName(TblcampaignsPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblcampaignsPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}
		// BasePeer returns a PDOStatement
		$stmt = BasePeer::doCount($criteria, $con);

		if ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$count = (int) $row[0];
		} else {
			$count = 0; // no rows returned; we infer that means 0 matches.
		}
		$stmt->closeCursor();
		return $count;
	}
	/**
	 * Method to select one object from the DB.
	 *
	 * @param      Criteria $criteria object used to create the SELECT statement.
	 * @param      PropelPDO $con
	 * @return     Tblcampaigns
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblcampaignsPeer::doSelect($critcopy, $con);
		if ($objects) {
			return $objects[0];
		}
		return null;
	}
	/**
	 * Method to do selects.
	 *
	 * @param      Criteria $criteria The Criteria object used to build the SELECT statement.
	 * @param      PropelPDO $con
	 * @return     array Array of selected Objects
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelect(Criteria $criteria, PropelPDO $con = null)
	{
		return TblcampaignsPeer::populateObjects(TblcampaignsPeer::doSelectStmt($criteria, $con));
	}
	/**
	 * Prepares the Criteria object and uses the parent doSelect() method to execute a PDOStatement.
	 *
	 * Use this method directly if you want to work with an executed statement durirectly (for example
	 * to perform your own object hydration).
	 *
	 * @param      Criteria $criteria The Criteria object used to build the SELECT statement.
	 * @param      PropelPDO $con The connection to use
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 * @return     PDOStatement The executed PDOStatement object.
	 * @see        BasePeer::doSelect()
	 */
	public static function doSelectStmt(Criteria $criteria, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblcampaignsPeer::addSelectColumns($criteria);
		}

		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		// BasePeer returns a PDOStatement
		return BasePeer::doSelect($criteria, $con);
	}
	/**
	 * Adds an object to the instance pool.
	 *
	 * Propel keeps cached copies of objects in an instance pool when they are retrieved
	 * from the database.  In some cases -- especially when you override doSelect*()
	 * methods in your stub classes -- you may need to explicitly add objects
	 * to the cache in order to ensure that the same objects are always returned by doSelect*()
	 * and retrieveByPK*() calls.
	 *
	 * @param      Tblcampaigns $value A Tblcampaigns object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblcampaigns $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getCampaignID();
			} // if key === null
			self::$instances[$key] = $obj;
		}
	}

	/**
	 * Removes an object from the instance pool.
	 *
	 * Propel keeps cached copies of objects in an instance pool when they are retrieved
	 * from the database.  In some cases -- especially when you override doDelete
	 * methods in your stub classes -- you may need to explicitly remove objects
	 * from the cache in order to prevent returning objects that no longer exist.
	 *
	 * @param      mixed $value A Tblcampaigns object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblcampaigns) {
				$key = (string) $value->getCampaignID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblcampaigns object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
				throw $e;
			}

			unset(self::$instances[$key]);
		}
	} // removeInstanceFromPool()

	/**
	 * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
	 *
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, a serialize()d version of the primary key will be returned.
	 *
	 * @param      string $key The key (@see getPrimaryKeyHash()) for this instance.
	 * @return     Tblcampaigns Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
	 * @see        getPrimaryKeyHash()
	 */
	public static function getInstanceFromPool($key)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if (isset(self::$instances[$key])) {
				return self::$instances[$key];
			}
		}
		return null; // just to be explicit
	}
	
	/**
	 * Clear the instance pool.
	 *
	 * @return     void
	 */
	public static function clearInstancePool()
	{
		self::$instances = array();
	}
	
	/**
	 * Method to invalidate the instance pool of all tables related to tblCampaigns
	 * by a foreign key with ON DELETE CASCADE
	 */
	public static function clearRelatedInstancePool()
	{
	}

	/**
	 * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
	 *
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, a serialize()d version of the primary key will be returned.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @return     string A string version of PK or NULL if the components of primary key in result array are all null.
	 */
	public static function getPrimaryKeyHashFromRow($row, $startcol = 0)
	{
		// If the PK cannot be derived from the row, return NULL.
		if ($row[$startcol] === null) {
			return null;
		}
		return (string) $row[$startcol];
	}

	/**
	 * Retrieves the primary key from the DB resultset row 
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, an array of the primary key columns will be returned.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @return     mixed The primary key of the row
	 */
	public static function getPrimaryKeyFromRow($row, $startcol = 0)
	{
		return (int) $row[$startcol];
	}
	
	/**
	 * The returned array will contain objects of the default type or
	 * objects that inherit from the default.
	 *
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function populateObjects(PDOStatement $stmt)
	{
		$results = array();
	
		// set the class once to avoid overhead in the loop
		$cls = TblcampaignsPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblcampaignsPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblcampaignsPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblcampaignsPeer::addInstanceToPool($obj, $key);
			} // if key exists
		}
		$stmt->closeCursor();
		return $results;
	}
	/**
	 * Populates an object of the default type or an object that inherit from the default.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 * @return     array (Tblcampaigns object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblcampaignsPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblcampaignsPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblcampaignsPeer::NUM_COLUMNS;
		} else {
			$cls = TblcampaignsPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblcampaignsPeer::addInstanceToPool($obj, $key);
		}
		return array($obj, $col);
	}
	/**
	 * Returns the TableMap related to this peer.
	 * This method is not needed for general use but a specific application could have a need.
	 * @return     TableMap
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function getTableMap()
	{
		return Propel::getDatabaseMap(self::DATABASE_NAME)->getTable(self::TABLE_NAME);
	}

	/**
	 * Add a TableMap instance to the database for this peer class.
	 */
	public static function buildTableMap()
	{
	  $dbMap = Propel::getDatabaseMap(BaseTblcampaignsPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblcampaignsPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblcampaignsTableMap());
	  }
	}

	/**
	 * The class that the Peer will make instances of.
	 *
	 * If $withPrefix is true, the returned path
	 * uses a dot-path notation which is tranalted into a path
	 * relative to a location on the PHP include_path.
	 * (e.g. path.to.MyClass -> 'path/to/MyClass.php')
	 *
	 * @param      boolean $withPrefix Whether or not to return the path with the class name
	 * @return     string path.to.ClassName
	 */
	public static function getOMClass($withPrefix = true)
	{
		return $withPrefix ? TblcampaignsPeer::CLASS_DEFAULT : TblcampaignsPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblcampaigns or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblcampaigns object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblcampaigns object
		}

		if ($criteria->containsKey(TblcampaignsPeer::CAMPAIGNID) && $criteria->keyContainsValue(TblcampaignsPeer::CAMPAIGNID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblcampaignsPeer::CAMPAIGNID.')');
		}


		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		try {
			// use transaction because $criteria could contain info
			// for more than one table (I guess, conceivably)
			$con->beginTransaction();
			$pk = BasePeer::doInsert($criteria, $con);
			$con->commit();
		} catch(PropelException $e) {
			$con->rollBack();
			throw $e;
		}

		return $pk;
	}

	/**
	 * Method perform an UPDATE on the database, given a Tblcampaigns or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblcampaigns object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblcampaignsPeer::CAMPAIGNID);
			$value = $criteria->remove(TblcampaignsPeer::CAMPAIGNID);
			if ($value) {
				$selectCriteria->add(TblcampaignsPeer::CAMPAIGNID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblcampaignsPeer::TABLE_NAME);
			}

		} else { // $values is Tblcampaigns object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblCampaigns table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblcampaignsPeer::TABLE_NAME, $con, TblcampaignsPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblcampaignsPeer::clearInstancePool();
			TblcampaignsPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblcampaigns or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblcampaigns object or primary key or array of primary keys
	 *              which is used to create the DELETE statement
	 * @param      PropelPDO $con the connection to use
	 * @return     int 	The number of affected rows (if supported by underlying database driver).  This includes CASCADE-related rows
	 *				if supported by native driver or if emulated using Propel.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	 public static function doDelete($values, PropelPDO $con = null)
	 {
		if ($con === null) {
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblcampaignsPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblcampaigns) { // it's a model object
			// invalidate the cache for this single object
			TblcampaignsPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblcampaignsPeer::CAMPAIGNID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblcampaignsPeer::removeInstanceFromPool($singleval);
			}
		}

		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		$affectedRows = 0; // initialize var to track total num of affected rows

		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			
			$affectedRows += BasePeer::doDelete($criteria, $con);
			TblcampaignsPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblcampaigns object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblcampaigns $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblcampaigns $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblcampaignsPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblcampaignsPeer::TABLE_NAME);

			if (! is_array($cols)) {
				$cols = array($cols);
			}

			foreach ($cols as $colName) {
				if ($tableMap->containsColumn($colName)) {
					$get = 'get' . $tableMap->getColumn($colName)->getPhpName();
					$columns[$colName] = $obj->$get();
				}
			}
		} else {

		}

		return BasePeer::doValidate(TblcampaignsPeer::DATABASE_NAME, TblcampaignsPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblcampaigns
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblcampaignsPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblcampaignsPeer::DATABASE_NAME);
		$criteria->add(TblcampaignsPeer::CAMPAIGNID, $pk);

		$v = TblcampaignsPeer::doSelect($criteria, $con);

		return !empty($v) > 0 ? $v[0] : null;
	}

	/**
	 * Retrieve multiple objects by pkey.
	 *
	 * @param      array $pks List of primary keys
	 * @param      PropelPDO $con the connection to use
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function retrieveByPKs($pks, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcampaignsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblcampaignsPeer::DATABASE_NAME);
			$criteria->add(TblcampaignsPeer::CAMPAIGNID, $pks, Criteria::IN);
			$objs = TblcampaignsPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblcampaignsPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblcampaignsPeer::buildTableMap();

