<?php


/**
 * Base static class for performing query and update operations on the 'tblPages' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblpagesPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblPages';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblpages';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblpages';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblpagesTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 25;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the PAGEID field */
	const PAGEID = 'tblPages.PAGEID';

	/** the column name for the DOMAINKEY field */
	const DOMAINKEY = 'tblPages.DOMAINKEY';

	/** the column name for the PAGETITLE field */
	const PAGETITLE = 'tblPages.PAGETITLE';

	/** the column name for the METADESC field */
	const METADESC = 'tblPages.METADESC';

	/** the column name for the OTHERTAGS field */
	const OTHERTAGS = 'tblPages.OTHERTAGS';

	/** the column name for the PAGEHTML field */
	const PAGEHTML = 'tblPages.PAGEHTML';

	/** the column name for the PAGESTATUS field */
	const PAGESTATUS = 'tblPages.PAGESTATUS';

	/** the column name for the CREATEDDATE field */
	const CREATEDDATE = 'tblPages.CREATEDDATE';

	/** the column name for the MODIFIEDDATE field */
	const MODIFIEDDATE = 'tblPages.MODIFIEDDATE';

	/** the column name for the CREATEDBY field */
	const CREATEDBY = 'tblPages.CREATEDBY';

	/** the column name for the LAYOUT field */
	const LAYOUT = 'tblPages.LAYOUT';

	/** the column name for the HEADTEXT1 field */
	const HEADTEXT1 = 'tblPages.HEADTEXT1';

	/** the column name for the HEADTEXT2 field */
	const HEADTEXT2 = 'tblPages.HEADTEXT2';

	/** the column name for the HEADIMAGE field */
	const HEADIMAGE = 'tblPages.HEADIMAGE';

	/** the column name for the RIGHTCONTENT field */
	const RIGHTCONTENT = 'tblPages.RIGHTCONTENT';

	/** the column name for the BLOCK1 field */
	const BLOCK1 = 'tblPages.BLOCK1';

	/** the column name for the BLOCK2 field */
	const BLOCK2 = 'tblPages.BLOCK2';

	/** the column name for the BLOCK3 field */
	const BLOCK3 = 'tblPages.BLOCK3';

	/** the column name for the BLOCK4 field */
	const BLOCK4 = 'tblPages.BLOCK4';

	/** the column name for the BLOCK5 field */
	const BLOCK5 = 'tblPages.BLOCK5';

	/** the column name for the BLOCK6 field */
	const BLOCK6 = 'tblPages.BLOCK6';

	/** the column name for the BLOCK7 field */
	const BLOCK7 = 'tblPages.BLOCK7';

	/** the column name for the BLOCK8 field */
	const BLOCK8 = 'tblPages.BLOCK8';

	/** the column name for the BLOCK9 field */
	const BLOCK9 = 'tblPages.BLOCK9';

	/** the column name for the BLOCK10 field */
	const BLOCK10 = 'tblPages.BLOCK10';

	/**
	 * An identiy map to hold any loaded instances of Tblpages objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblpages[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('PageID', 'DomainKey', 'PageTitle', 'MetaDesc', 'OtherTags', 'PageHTML', 'PageStatus', 'CreatedDate', 'ModifiedDate', 'CreatedBy', 'Layout', 'HeadText1', 'HeadText2', 'HeadImage', 'RightContent', 'Block1', 'Block2', 'Block3', 'Block4', 'Block5', 'Block6', 'Block7', 'Block8', 'Block9', 'Block10', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('pageID', 'domainKey', 'pageTitle', 'metaDesc', 'otherTags', 'pageHTML', 'pageStatus', 'createdDate', 'modifiedDate', 'createdBy', 'layout', 'headText1', 'headText2', 'headImage', 'rightContent', 'block1', 'block2', 'block3', 'block4', 'block5', 'block6', 'block7', 'block8', 'block9', 'block10', ),
		BasePeer::TYPE_COLNAME => array (self::PAGEID, self::DOMAINKEY, self::PAGETITLE, self::METADESC, self::OTHERTAGS, self::PAGEHTML, self::PAGESTATUS, self::CREATEDDATE, self::MODIFIEDDATE, self::CREATEDBY, self::LAYOUT, self::HEADTEXT1, self::HEADTEXT2, self::HEADIMAGE, self::RIGHTCONTENT, self::BLOCK1, self::BLOCK2, self::BLOCK3, self::BLOCK4, self::BLOCK5, self::BLOCK6, self::BLOCK7, self::BLOCK8, self::BLOCK9, self::BLOCK10, ),
		BasePeer::TYPE_RAW_COLNAME => array ('PAGEID', 'DOMAINKEY', 'PAGETITLE', 'METADESC', 'OTHERTAGS', 'PAGEHTML', 'PAGESTATUS', 'CREATEDDATE', 'MODIFIEDDATE', 'CREATEDBY', 'LAYOUT', 'HEADTEXT1', 'HEADTEXT2', 'HEADIMAGE', 'RIGHTCONTENT', 'BLOCK1', 'BLOCK2', 'BLOCK3', 'BLOCK4', 'BLOCK5', 'BLOCK6', 'BLOCK7', 'BLOCK8', 'BLOCK9', 'BLOCK10', ),
		BasePeer::TYPE_FIELDNAME => array ('PageID', 'DomainKey', 'PageTitle', 'MetaDesc', 'OtherTags', 'PageHTML', 'PageStatus', 'CreatedDate', 'ModifiedDate', 'CreatedBy', 'Layout', 'HeadText1', 'HeadText2', 'HeadImage', 'RightContent', 'Block1', 'Block2', 'Block3', 'Block4', 'Block5', 'Block6', 'Block7', 'Block8', 'Block9', 'Block10', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('PageID' => 0, 'DomainKey' => 1, 'PageTitle' => 2, 'MetaDesc' => 3, 'OtherTags' => 4, 'PageHTML' => 5, 'PageStatus' => 6, 'CreatedDate' => 7, 'ModifiedDate' => 8, 'CreatedBy' => 9, 'Layout' => 10, 'HeadText1' => 11, 'HeadText2' => 12, 'HeadImage' => 13, 'RightContent' => 14, 'Block1' => 15, 'Block2' => 16, 'Block3' => 17, 'Block4' => 18, 'Block5' => 19, 'Block6' => 20, 'Block7' => 21, 'Block8' => 22, 'Block9' => 23, 'Block10' => 24, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('pageID' => 0, 'domainKey' => 1, 'pageTitle' => 2, 'metaDesc' => 3, 'otherTags' => 4, 'pageHTML' => 5, 'pageStatus' => 6, 'createdDate' => 7, 'modifiedDate' => 8, 'createdBy' => 9, 'layout' => 10, 'headText1' => 11, 'headText2' => 12, 'headImage' => 13, 'rightContent' => 14, 'block1' => 15, 'block2' => 16, 'block3' => 17, 'block4' => 18, 'block5' => 19, 'block6' => 20, 'block7' => 21, 'block8' => 22, 'block9' => 23, 'block10' => 24, ),
		BasePeer::TYPE_COLNAME => array (self::PAGEID => 0, self::DOMAINKEY => 1, self::PAGETITLE => 2, self::METADESC => 3, self::OTHERTAGS => 4, self::PAGEHTML => 5, self::PAGESTATUS => 6, self::CREATEDDATE => 7, self::MODIFIEDDATE => 8, self::CREATEDBY => 9, self::LAYOUT => 10, self::HEADTEXT1 => 11, self::HEADTEXT2 => 12, self::HEADIMAGE => 13, self::RIGHTCONTENT => 14, self::BLOCK1 => 15, self::BLOCK2 => 16, self::BLOCK3 => 17, self::BLOCK4 => 18, self::BLOCK5 => 19, self::BLOCK6 => 20, self::BLOCK7 => 21, self::BLOCK8 => 22, self::BLOCK9 => 23, self::BLOCK10 => 24, ),
		BasePeer::TYPE_RAW_COLNAME => array ('PAGEID' => 0, 'DOMAINKEY' => 1, 'PAGETITLE' => 2, 'METADESC' => 3, 'OTHERTAGS' => 4, 'PAGEHTML' => 5, 'PAGESTATUS' => 6, 'CREATEDDATE' => 7, 'MODIFIEDDATE' => 8, 'CREATEDBY' => 9, 'LAYOUT' => 10, 'HEADTEXT1' => 11, 'HEADTEXT2' => 12, 'HEADIMAGE' => 13, 'RIGHTCONTENT' => 14, 'BLOCK1' => 15, 'BLOCK2' => 16, 'BLOCK3' => 17, 'BLOCK4' => 18, 'BLOCK5' => 19, 'BLOCK6' => 20, 'BLOCK7' => 21, 'BLOCK8' => 22, 'BLOCK9' => 23, 'BLOCK10' => 24, ),
		BasePeer::TYPE_FIELDNAME => array ('PageID' => 0, 'DomainKey' => 1, 'PageTitle' => 2, 'MetaDesc' => 3, 'OtherTags' => 4, 'PageHTML' => 5, 'PageStatus' => 6, 'CreatedDate' => 7, 'ModifiedDate' => 8, 'CreatedBy' => 9, 'Layout' => 10, 'HeadText1' => 11, 'HeadText2' => 12, 'HeadImage' => 13, 'RightContent' => 14, 'Block1' => 15, 'Block2' => 16, 'Block3' => 17, 'Block4' => 18, 'Block5' => 19, 'Block6' => 20, 'Block7' => 21, 'Block8' => 22, 'Block9' => 23, 'Block10' => 24, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, )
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
	 * @param      string $column The column name for current table. (i.e. TblpagesPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblpagesPeer::TABLE_NAME.'.', $alias.'.', $column);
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
			$criteria->addSelectColumn(TblpagesPeer::PAGEID);
			$criteria->addSelectColumn(TblpagesPeer::DOMAINKEY);
			$criteria->addSelectColumn(TblpagesPeer::PAGETITLE);
			$criteria->addSelectColumn(TblpagesPeer::METADESC);
			$criteria->addSelectColumn(TblpagesPeer::OTHERTAGS);
			$criteria->addSelectColumn(TblpagesPeer::PAGEHTML);
			$criteria->addSelectColumn(TblpagesPeer::PAGESTATUS);
			$criteria->addSelectColumn(TblpagesPeer::CREATEDDATE);
			$criteria->addSelectColumn(TblpagesPeer::MODIFIEDDATE);
			$criteria->addSelectColumn(TblpagesPeer::CREATEDBY);
			$criteria->addSelectColumn(TblpagesPeer::LAYOUT);
			$criteria->addSelectColumn(TblpagesPeer::HEADTEXT1);
			$criteria->addSelectColumn(TblpagesPeer::HEADTEXT2);
			$criteria->addSelectColumn(TblpagesPeer::HEADIMAGE);
			$criteria->addSelectColumn(TblpagesPeer::RIGHTCONTENT);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK1);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK2);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK3);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK4);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK5);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK6);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK7);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK8);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK9);
			$criteria->addSelectColumn(TblpagesPeer::BLOCK10);
		} else {
			$criteria->addSelectColumn($alias . '.PAGEID');
			$criteria->addSelectColumn($alias . '.DOMAINKEY');
			$criteria->addSelectColumn($alias . '.PAGETITLE');
			$criteria->addSelectColumn($alias . '.METADESC');
			$criteria->addSelectColumn($alias . '.OTHERTAGS');
			$criteria->addSelectColumn($alias . '.PAGEHTML');
			$criteria->addSelectColumn($alias . '.PAGESTATUS');
			$criteria->addSelectColumn($alias . '.CREATEDDATE');
			$criteria->addSelectColumn($alias . '.MODIFIEDDATE');
			$criteria->addSelectColumn($alias . '.CREATEDBY');
			$criteria->addSelectColumn($alias . '.LAYOUT');
			$criteria->addSelectColumn($alias . '.HEADTEXT1');
			$criteria->addSelectColumn($alias . '.HEADTEXT2');
			$criteria->addSelectColumn($alias . '.HEADIMAGE');
			$criteria->addSelectColumn($alias . '.RIGHTCONTENT');
			$criteria->addSelectColumn($alias . '.BLOCK1');
			$criteria->addSelectColumn($alias . '.BLOCK2');
			$criteria->addSelectColumn($alias . '.BLOCK3');
			$criteria->addSelectColumn($alias . '.BLOCK4');
			$criteria->addSelectColumn($alias . '.BLOCK5');
			$criteria->addSelectColumn($alias . '.BLOCK6');
			$criteria->addSelectColumn($alias . '.BLOCK7');
			$criteria->addSelectColumn($alias . '.BLOCK8');
			$criteria->addSelectColumn($alias . '.BLOCK9');
			$criteria->addSelectColumn($alias . '.BLOCK10');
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
		$criteria->setPrimaryTableName(TblpagesPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblpagesPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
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
	 * @return     Tblpages
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblpagesPeer::doSelect($critcopy, $con);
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
		return TblpagesPeer::populateObjects(TblpagesPeer::doSelectStmt($criteria, $con));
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
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblpagesPeer::addSelectColumns($criteria);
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
	 * @param      Tblpages $value A Tblpages object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblpages $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getPageID();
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
	 * @param      mixed $value A Tblpages object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblpages) {
				$key = (string) $value->getPageID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblpages object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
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
	 * @return     Tblpages Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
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
	 * Method to invalidate the instance pool of all tables related to tblPages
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
		$cls = TblpagesPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblpagesPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblpagesPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblpagesPeer::addInstanceToPool($obj, $key);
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
	 * @return     array (Tblpages object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblpagesPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblpagesPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblpagesPeer::NUM_COLUMNS;
		} else {
			$cls = TblpagesPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblpagesPeer::addInstanceToPool($obj, $key);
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
	  $dbMap = Propel::getDatabaseMap(BaseTblpagesPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblpagesPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblpagesTableMap());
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
		return $withPrefix ? TblpagesPeer::CLASS_DEFAULT : TblpagesPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblpages or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblpages object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblpages object
		}

		if ($criteria->containsKey(TblpagesPeer::PAGEID) && $criteria->keyContainsValue(TblpagesPeer::PAGEID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblpagesPeer::PAGEID.')');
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
	 * Method perform an UPDATE on the database, given a Tblpages or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblpages object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblpagesPeer::PAGEID);
			$value = $criteria->remove(TblpagesPeer::PAGEID);
			if ($value) {
				$selectCriteria->add(TblpagesPeer::PAGEID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblpagesPeer::TABLE_NAME);
			}

		} else { // $values is Tblpages object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblPages table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblpagesPeer::TABLE_NAME, $con, TblpagesPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblpagesPeer::clearInstancePool();
			TblpagesPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblpages or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblpages object or primary key or array of primary keys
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
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblpagesPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblpages) { // it's a model object
			// invalidate the cache for this single object
			TblpagesPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblpagesPeer::PAGEID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblpagesPeer::removeInstanceFromPool($singleval);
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
			TblpagesPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblpages object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblpages $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblpages $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblpagesPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblpagesPeer::TABLE_NAME);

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

		return BasePeer::doValidate(TblpagesPeer::DATABASE_NAME, TblpagesPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblpages
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblpagesPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblpagesPeer::DATABASE_NAME);
		$criteria->add(TblpagesPeer::PAGEID, $pk);

		$v = TblpagesPeer::doSelect($criteria, $con);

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
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblpagesPeer::DATABASE_NAME);
			$criteria->add(TblpagesPeer::PAGEID, $pks, Criteria::IN);
			$objs = TblpagesPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblpagesPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblpagesPeer::buildTableMap();

