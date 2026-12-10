<?php


/**
 * Base static class for performing query and update operations on the 'tblContent' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcontentPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblContent';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblcontent';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblcontent';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblcontentTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 15;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the CONTENTID field */
	const CONTENTID = 'tblContent.CONTENTID';

	/** the column name for the ENTEREDBY field */
	const ENTEREDBY = 'tblContent.ENTEREDBY';

	/** the column name for the COMPANYID field */
	const COMPANYID = 'tblContent.COMPANYID';

	/** the column name for the ASSIGNEDTO field */
	const ASSIGNEDTO = 'tblContent.ASSIGNEDTO';

	/** the column name for the COMPLETEDDATE field */
	const COMPLETEDDATE = 'tblContent.COMPLETEDDATE';

	/** the column name for the MATCHUSERID field */
	const MATCHUSERID = 'tblContent.MATCHUSERID';

	/** the column name for the ISSUBMITTED field */
	const ISSUBMITTED = 'tblContent.ISSUBMITTED';

	/** the column name for the CONTENTTYPE field */
	const CONTENTTYPE = 'tblContent.CONTENTTYPE';

	/** the column name for the CONTENTTITLE field */
	const CONTENTTITLE = 'tblContent.CONTENTTITLE';

	/** the column name for the FRONTENDURL field */
	const FRONTENDURL = 'tblContent.FRONTENDURL';

	/** the column name for the BACKENDURL field */
	const BACKENDURL = 'tblContent.BACKENDURL';

	/** the column name for the STATUS field */
	const STATUS = 'tblContent.STATUS';

	/** the column name for the ENTEREDDATE field */
	const ENTEREDDATE = 'tblContent.ENTEREDDATE';

	/** the column name for the CONTENTMANAGERNOTES field */
	const CONTENTMANAGERNOTES = 'tblContent.CONTENTMANAGERNOTES';

	/** the column name for the CONTENTWRITERNOTES field */
	const CONTENTWRITERNOTES = 'tblContent.CONTENTWRITERNOTES';

	/**
	 * An identiy map to hold any loaded instances of Tblcontent objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblcontent[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('ContentID', 'EnteredBy', 'CompanyID', 'AssignedTo', 'CompletedDate', 'MatchUserID', 'IsSubmitted', 'ContentType', 'ContentTitle', 'FrontEndURL', 'BackEndURL', 'Status', 'EnteredDate', 'ContentManagerNotes', 'ContentWriterNotes', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('contentID', 'enteredBy', 'companyID', 'assignedTo', 'completedDate', 'matchUserID', 'isSubmitted', 'contentType', 'contentTitle', 'frontEndURL', 'backEndURL', 'status', 'enteredDate', 'contentManagerNotes', 'contentWriterNotes', ),
		BasePeer::TYPE_COLNAME => array (self::CONTENTID, self::ENTEREDBY, self::COMPANYID, self::ASSIGNEDTO, self::COMPLETEDDATE, self::MATCHUSERID, self::ISSUBMITTED, self::CONTENTTYPE, self::CONTENTTITLE, self::FRONTENDURL, self::BACKENDURL, self::STATUS, self::ENTEREDDATE, self::CONTENTMANAGERNOTES, self::CONTENTWRITERNOTES, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CONTENTID', 'ENTEREDBY', 'COMPANYID', 'ASSIGNEDTO', 'COMPLETEDDATE', 'MATCHUSERID', 'ISSUBMITTED', 'CONTENTTYPE', 'CONTENTTITLE', 'FRONTENDURL', 'BACKENDURL', 'STATUS', 'ENTEREDDATE', 'CONTENTMANAGERNOTES', 'CONTENTWRITERNOTES', ),
		BasePeer::TYPE_FIELDNAME => array ('ContentID', 'EnteredBy', 'CompanyID', 'AssignedTo', 'CompletedDate', 'MatchUserID', 'IsSubmitted', 'ContentType', 'ContentTitle', 'FrontEndURL', 'BackEndURL', 'Status', 'EnteredDate', 'ContentManagerNotes', 'ContentWriterNotes', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('ContentID' => 0, 'EnteredBy' => 1, 'CompanyID' => 2, 'AssignedTo' => 3, 'CompletedDate' => 4, 'MatchUserID' => 5, 'IsSubmitted' => 6, 'ContentType' => 7, 'ContentTitle' => 8, 'FrontEndURL' => 9, 'BackEndURL' => 10, 'Status' => 11, 'EnteredDate' => 12, 'ContentManagerNotes' => 13, 'ContentWriterNotes' => 14, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('contentID' => 0, 'enteredBy' => 1, 'companyID' => 2, 'assignedTo' => 3, 'completedDate' => 4, 'matchUserID' => 5, 'isSubmitted' => 6, 'contentType' => 7, 'contentTitle' => 8, 'frontEndURL' => 9, 'backEndURL' => 10, 'status' => 11, 'enteredDate' => 12, 'contentManagerNotes' => 13, 'contentWriterNotes' => 14, ),
		BasePeer::TYPE_COLNAME => array (self::CONTENTID => 0, self::ENTEREDBY => 1, self::COMPANYID => 2, self::ASSIGNEDTO => 3, self::COMPLETEDDATE => 4, self::MATCHUSERID => 5, self::ISSUBMITTED => 6, self::CONTENTTYPE => 7, self::CONTENTTITLE => 8, self::FRONTENDURL => 9, self::BACKENDURL => 10, self::STATUS => 11, self::ENTEREDDATE => 12, self::CONTENTMANAGERNOTES => 13, self::CONTENTWRITERNOTES => 14, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CONTENTID' => 0, 'ENTEREDBY' => 1, 'COMPANYID' => 2, 'ASSIGNEDTO' => 3, 'COMPLETEDDATE' => 4, 'MATCHUSERID' => 5, 'ISSUBMITTED' => 6, 'CONTENTTYPE' => 7, 'CONTENTTITLE' => 8, 'FRONTENDURL' => 9, 'BACKENDURL' => 10, 'STATUS' => 11, 'ENTEREDDATE' => 12, 'CONTENTMANAGERNOTES' => 13, 'CONTENTWRITERNOTES' => 14, ),
		BasePeer::TYPE_FIELDNAME => array ('ContentID' => 0, 'EnteredBy' => 1, 'CompanyID' => 2, 'AssignedTo' => 3, 'CompletedDate' => 4, 'MatchUserID' => 5, 'IsSubmitted' => 6, 'ContentType' => 7, 'ContentTitle' => 8, 'FrontEndURL' => 9, 'BackEndURL' => 10, 'Status' => 11, 'EnteredDate' => 12, 'ContentManagerNotes' => 13, 'ContentWriterNotes' => 14, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, )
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
	 * @param      string $column The column name for current table. (i.e. TblcontentPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblcontentPeer::TABLE_NAME.'.', $alias.'.', $column);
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
			$criteria->addSelectColumn(TblcontentPeer::CONTENTID);
			$criteria->addSelectColumn(TblcontentPeer::ENTEREDBY);
			$criteria->addSelectColumn(TblcontentPeer::COMPANYID);
			$criteria->addSelectColumn(TblcontentPeer::ASSIGNEDTO);
			$criteria->addSelectColumn(TblcontentPeer::COMPLETEDDATE);
			$criteria->addSelectColumn(TblcontentPeer::MATCHUSERID);
			$criteria->addSelectColumn(TblcontentPeer::ISSUBMITTED);
			$criteria->addSelectColumn(TblcontentPeer::CONTENTTYPE);
			$criteria->addSelectColumn(TblcontentPeer::CONTENTTITLE);
			$criteria->addSelectColumn(TblcontentPeer::FRONTENDURL);
			$criteria->addSelectColumn(TblcontentPeer::BACKENDURL);
			$criteria->addSelectColumn(TblcontentPeer::STATUS);
			$criteria->addSelectColumn(TblcontentPeer::ENTEREDDATE);
			$criteria->addSelectColumn(TblcontentPeer::CONTENTMANAGERNOTES);
			$criteria->addSelectColumn(TblcontentPeer::CONTENTWRITERNOTES);
		} else {
			$criteria->addSelectColumn($alias . '.CONTENTID');
			$criteria->addSelectColumn($alias . '.ENTEREDBY');
			$criteria->addSelectColumn($alias . '.COMPANYID');
			$criteria->addSelectColumn($alias . '.ASSIGNEDTO');
			$criteria->addSelectColumn($alias . '.COMPLETEDDATE');
			$criteria->addSelectColumn($alias . '.MATCHUSERID');
			$criteria->addSelectColumn($alias . '.ISSUBMITTED');
			$criteria->addSelectColumn($alias . '.CONTENTTYPE');
			$criteria->addSelectColumn($alias . '.CONTENTTITLE');
			$criteria->addSelectColumn($alias . '.FRONTENDURL');
			$criteria->addSelectColumn($alias . '.BACKENDURL');
			$criteria->addSelectColumn($alias . '.STATUS');
			$criteria->addSelectColumn($alias . '.ENTEREDDATE');
			$criteria->addSelectColumn($alias . '.CONTENTMANAGERNOTES');
			$criteria->addSelectColumn($alias . '.CONTENTWRITERNOTES');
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
		$criteria->setPrimaryTableName(TblcontentPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblcontentPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_READ);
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
	 * @return     Tblcontent
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblcontentPeer::doSelect($critcopy, $con);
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
		return TblcontentPeer::populateObjects(TblcontentPeer::doSelectStmt($criteria, $con));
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
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblcontentPeer::addSelectColumns($criteria);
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
	 * @param      Tblcontent $value A Tblcontent object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblcontent $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getContentID();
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
	 * @param      mixed $value A Tblcontent object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblcontent) {
				$key = (string) $value->getContentID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblcontent object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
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
	 * @return     Tblcontent Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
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
	 * Method to invalidate the instance pool of all tables related to tblContent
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
		$cls = TblcontentPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblcontentPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblcontentPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblcontentPeer::addInstanceToPool($obj, $key);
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
	 * @return     array (Tblcontent object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblcontentPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblcontentPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblcontentPeer::NUM_COLUMNS;
		} else {
			$cls = TblcontentPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblcontentPeer::addInstanceToPool($obj, $key);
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
	  $dbMap = Propel::getDatabaseMap(BaseTblcontentPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblcontentPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblcontentTableMap());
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
		return $withPrefix ? TblcontentPeer::CLASS_DEFAULT : TblcontentPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblcontent or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblcontent object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblcontent object
		}

		if ($criteria->containsKey(TblcontentPeer::CONTENTID) && $criteria->keyContainsValue(TblcontentPeer::CONTENTID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblcontentPeer::CONTENTID.')');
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
	 * Method perform an UPDATE on the database, given a Tblcontent or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblcontent object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblcontentPeer::CONTENTID);
			$value = $criteria->remove(TblcontentPeer::CONTENTID);
			if ($value) {
				$selectCriteria->add(TblcontentPeer::CONTENTID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblcontentPeer::TABLE_NAME);
			}

		} else { // $values is Tblcontent object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblContent table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblcontentPeer::TABLE_NAME, $con, TblcontentPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblcontentPeer::clearInstancePool();
			TblcontentPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblcontent or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblcontent object or primary key or array of primary keys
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
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblcontentPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblcontent) { // it's a model object
			// invalidate the cache for this single object
			TblcontentPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblcontentPeer::CONTENTID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblcontentPeer::removeInstanceFromPool($singleval);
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
			TblcontentPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblcontent object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblcontent $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblcontent $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblcontentPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblcontentPeer::TABLE_NAME);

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

		return BasePeer::doValidate(TblcontentPeer::DATABASE_NAME, TblcontentPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblcontent
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblcontentPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblcontentPeer::DATABASE_NAME);
		$criteria->add(TblcontentPeer::CONTENTID, $pk);

		$v = TblcontentPeer::doSelect($criteria, $con);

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
			$con = Propel::getConnection(TblcontentPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblcontentPeer::DATABASE_NAME);
			$criteria->add(TblcontentPeer::CONTENTID, $pks, Criteria::IN);
			$objs = TblcontentPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblcontentPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblcontentPeer::buildTableMap();

