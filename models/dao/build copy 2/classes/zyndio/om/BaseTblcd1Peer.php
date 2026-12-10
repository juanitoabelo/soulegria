<?php


/**
 * Base static class for performing query and update operations on the 'tblCD1' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcd1Peer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblCD1';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblcd1';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblcd1';

	/** the related TableMap class for this table */
	const TM_CLASS = 'Tblcd1TableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 14;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the CD1ID field */
	const CD1ID = 'tblCD1.CD1ID';

	/** the column name for the CLIENTID field */
	const CLIENTID = 'tblCD1.CLIENTID';

	/** the column name for the BILLFULLNAME field */
	const BILLFULLNAME = 'tblCD1.BILLFULLNAME';

	/** the column name for the BILLFIRSTNAME field */
	const BILLFIRSTNAME = 'tblCD1.BILLFIRSTNAME';

	/** the column name for the BILLLASTNAME field */
	const BILLLASTNAME = 'tblCD1.BILLLASTNAME';

	/** the column name for the BILLADDRESS1 field */
	const BILLADDRESS1 = 'tblCD1.BILLADDRESS1';

	/** the column name for the BILLADDRESS2 field */
	const BILLADDRESS2 = 'tblCD1.BILLADDRESS2';

	/** the column name for the BILLCITY field */
	const BILLCITY = 'tblCD1.BILLCITY';

	/** the column name for the BILLSTATE field */
	const BILLSTATE = 'tblCD1.BILLSTATE';

	/** the column name for the BILLZIP field */
	const BILLZIP = 'tblCD1.BILLZIP';

	/** the column name for the BILLCARDTYPE field */
	const BILLCARDTYPE = 'tblCD1.BILLCARDTYPE';

	/** the column name for the BILLEXPMONTH field */
	const BILLEXPMONTH = 'tblCD1.BILLEXPMONTH';

	/** the column name for the BILLEXPYEAR field */
	const BILLEXPYEAR = 'tblCD1.BILLEXPYEAR';

	/** the column name for the BILLCOUNTRY field */
	const BILLCOUNTRY = 'tblCD1.BILLCOUNTRY';

	/**
	 * An identiy map to hold any loaded instances of Tblcd1 objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblcd1[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('CD1ID', 'ClientID', 'BillFullName', 'BillFirstName', 'BillLastName', 'BillAddress1', 'BillAddress2', 'BillCity', 'BillState', 'BillZip', 'BillCardType', 'BillExpMonth', 'BillExpYear', 'BillCountry', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('cD1ID', 'clientID', 'billFullName', 'billFirstName', 'billLastName', 'billAddress1', 'billAddress2', 'billCity', 'billState', 'billZip', 'billCardType', 'billExpMonth', 'billExpYear', 'billCountry', ),
		BasePeer::TYPE_COLNAME => array (self::CD1ID, self::CLIENTID, self::BILLFULLNAME, self::BILLFIRSTNAME, self::BILLLASTNAME, self::BILLADDRESS1, self::BILLADDRESS2, self::BILLCITY, self::BILLSTATE, self::BILLZIP, self::BILLCARDTYPE, self::BILLEXPMONTH, self::BILLEXPYEAR, self::BILLCOUNTRY, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CD1ID', 'CLIENTID', 'BILLFULLNAME', 'BILLFIRSTNAME', 'BILLLASTNAME', 'BILLADDRESS1', 'BILLADDRESS2', 'BILLCITY', 'BILLSTATE', 'BILLZIP', 'BILLCARDTYPE', 'BILLEXPMONTH', 'BILLEXPYEAR', 'BILLCOUNTRY', ),
		BasePeer::TYPE_FIELDNAME => array ('CD1ID', 'ClientID', 'BillFullName', 'BillFirstName', 'BillLastName', 'BillAddress1', 'BillAddress2', 'BillCity', 'BillState', 'BillZip', 'BillCardType', 'BillExpMonth', 'BillExpYear', 'BillCountry', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('CD1ID' => 0, 'ClientID' => 1, 'BillFullName' => 2, 'BillFirstName' => 3, 'BillLastName' => 4, 'BillAddress1' => 5, 'BillAddress2' => 6, 'BillCity' => 7, 'BillState' => 8, 'BillZip' => 9, 'BillCardType' => 10, 'BillExpMonth' => 11, 'BillExpYear' => 12, 'BillCountry' => 13, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('cD1ID' => 0, 'clientID' => 1, 'billFullName' => 2, 'billFirstName' => 3, 'billLastName' => 4, 'billAddress1' => 5, 'billAddress2' => 6, 'billCity' => 7, 'billState' => 8, 'billZip' => 9, 'billCardType' => 10, 'billExpMonth' => 11, 'billExpYear' => 12, 'billCountry' => 13, ),
		BasePeer::TYPE_COLNAME => array (self::CD1ID => 0, self::CLIENTID => 1, self::BILLFULLNAME => 2, self::BILLFIRSTNAME => 3, self::BILLLASTNAME => 4, self::BILLADDRESS1 => 5, self::BILLADDRESS2 => 6, self::BILLCITY => 7, self::BILLSTATE => 8, self::BILLZIP => 9, self::BILLCARDTYPE => 10, self::BILLEXPMONTH => 11, self::BILLEXPYEAR => 12, self::BILLCOUNTRY => 13, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CD1ID' => 0, 'CLIENTID' => 1, 'BILLFULLNAME' => 2, 'BILLFIRSTNAME' => 3, 'BILLLASTNAME' => 4, 'BILLADDRESS1' => 5, 'BILLADDRESS2' => 6, 'BILLCITY' => 7, 'BILLSTATE' => 8, 'BILLZIP' => 9, 'BILLCARDTYPE' => 10, 'BILLEXPMONTH' => 11, 'BILLEXPYEAR' => 12, 'BILLCOUNTRY' => 13, ),
		BasePeer::TYPE_FIELDNAME => array ('CD1ID' => 0, 'ClientID' => 1, 'BillFullName' => 2, 'BillFirstName' => 3, 'BillLastName' => 4, 'BillAddress1' => 5, 'BillAddress2' => 6, 'BillCity' => 7, 'BillState' => 8, 'BillZip' => 9, 'BillCardType' => 10, 'BillExpMonth' => 11, 'BillExpYear' => 12, 'BillCountry' => 13, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, )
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
	 * @param      string $column The column name for current table. (i.e. Tblcd1Peer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(Tblcd1Peer::TABLE_NAME.'.', $alias.'.', $column);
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
			$criteria->addSelectColumn(Tblcd1Peer::CD1ID);
			$criteria->addSelectColumn(Tblcd1Peer::CLIENTID);
			$criteria->addSelectColumn(Tblcd1Peer::BILLFULLNAME);
			$criteria->addSelectColumn(Tblcd1Peer::BILLFIRSTNAME);
			$criteria->addSelectColumn(Tblcd1Peer::BILLLASTNAME);
			$criteria->addSelectColumn(Tblcd1Peer::BILLADDRESS1);
			$criteria->addSelectColumn(Tblcd1Peer::BILLADDRESS2);
			$criteria->addSelectColumn(Tblcd1Peer::BILLCITY);
			$criteria->addSelectColumn(Tblcd1Peer::BILLSTATE);
			$criteria->addSelectColumn(Tblcd1Peer::BILLZIP);
			$criteria->addSelectColumn(Tblcd1Peer::BILLCARDTYPE);
			$criteria->addSelectColumn(Tblcd1Peer::BILLEXPMONTH);
			$criteria->addSelectColumn(Tblcd1Peer::BILLEXPYEAR);
			$criteria->addSelectColumn(Tblcd1Peer::BILLCOUNTRY);
		} else {
			$criteria->addSelectColumn($alias . '.CD1ID');
			$criteria->addSelectColumn($alias . '.CLIENTID');
			$criteria->addSelectColumn($alias . '.BILLFULLNAME');
			$criteria->addSelectColumn($alias . '.BILLFIRSTNAME');
			$criteria->addSelectColumn($alias . '.BILLLASTNAME');
			$criteria->addSelectColumn($alias . '.BILLADDRESS1');
			$criteria->addSelectColumn($alias . '.BILLADDRESS2');
			$criteria->addSelectColumn($alias . '.BILLCITY');
			$criteria->addSelectColumn($alias . '.BILLSTATE');
			$criteria->addSelectColumn($alias . '.BILLZIP');
			$criteria->addSelectColumn($alias . '.BILLCARDTYPE');
			$criteria->addSelectColumn($alias . '.BILLEXPMONTH');
			$criteria->addSelectColumn($alias . '.BILLEXPYEAR');
			$criteria->addSelectColumn($alias . '.BILLCOUNTRY');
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
		$criteria->setPrimaryTableName(Tblcd1Peer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			Tblcd1Peer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_READ);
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
	 * @return     Tblcd1
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = Tblcd1Peer::doSelect($critcopy, $con);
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
		return Tblcd1Peer::populateObjects(Tblcd1Peer::doSelectStmt($criteria, $con));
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
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			Tblcd1Peer::addSelectColumns($criteria);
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
	 * @param      Tblcd1 $value A Tblcd1 object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblcd1 $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getCD1ID();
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
	 * @param      mixed $value A Tblcd1 object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblcd1) {
				$key = (string) $value->getCD1ID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblcd1 object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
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
	 * @return     Tblcd1 Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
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
	 * Method to invalidate the instance pool of all tables related to tblCD1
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
		$cls = Tblcd1Peer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = Tblcd1Peer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = Tblcd1Peer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				Tblcd1Peer::addInstanceToPool($obj, $key);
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
	 * @return     array (Tblcd1 object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = Tblcd1Peer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = Tblcd1Peer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + Tblcd1Peer::NUM_COLUMNS;
		} else {
			$cls = Tblcd1Peer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			Tblcd1Peer::addInstanceToPool($obj, $key);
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
	  $dbMap = Propel::getDatabaseMap(BaseTblcd1Peer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblcd1Peer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new Tblcd1TableMap());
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
		return $withPrefix ? Tblcd1Peer::CLASS_DEFAULT : Tblcd1Peer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblcd1 or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblcd1 object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblcd1 object
		}

		if ($criteria->containsKey(Tblcd1Peer::CD1ID) && $criteria->keyContainsValue(Tblcd1Peer::CD1ID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.Tblcd1Peer::CD1ID.')');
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
	 * Method perform an UPDATE on the database, given a Tblcd1 or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblcd1 object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(Tblcd1Peer::CD1ID);
			$value = $criteria->remove(Tblcd1Peer::CD1ID);
			if ($value) {
				$selectCriteria->add(Tblcd1Peer::CD1ID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(Tblcd1Peer::TABLE_NAME);
			}

		} else { // $values is Tblcd1 object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblCD1 table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(Tblcd1Peer::TABLE_NAME, $con, Tblcd1Peer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			Tblcd1Peer::clearInstancePool();
			Tblcd1Peer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblcd1 or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblcd1 object or primary key or array of primary keys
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
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			Tblcd1Peer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblcd1) { // it's a model object
			// invalidate the cache for this single object
			Tblcd1Peer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(Tblcd1Peer::CD1ID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				Tblcd1Peer::removeInstanceFromPool($singleval);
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
			Tblcd1Peer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblcd1 object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblcd1 $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblcd1 $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(Tblcd1Peer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(Tblcd1Peer::TABLE_NAME);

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

		return BasePeer::doValidate(Tblcd1Peer::DATABASE_NAME, Tblcd1Peer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblcd1
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = Tblcd1Peer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(Tblcd1Peer::DATABASE_NAME);
		$criteria->add(Tblcd1Peer::CD1ID, $pk);

		$v = Tblcd1Peer::doSelect($criteria, $con);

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
			$con = Propel::getConnection(Tblcd1Peer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(Tblcd1Peer::DATABASE_NAME);
			$criteria->add(Tblcd1Peer::CD1ID, $pks, Criteria::IN);
			$objs = Tblcd1Peer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblcd1Peer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblcd1Peer::buildTableMap();

