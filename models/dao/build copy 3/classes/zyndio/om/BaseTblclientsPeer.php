<?php


/**
 * Base static class for performing query and update operations on the 'tblClients' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientsPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblClients';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblclients';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblclients';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblclientsTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 30;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the CLIENTID field */
	const CLIENTID = 'tblClients.CLIENTID';

	/** the column name for the FIRSTNAME field */
	const FIRSTNAME = 'tblClients.FIRSTNAME';

	/** the column name for the LASTNAME field */
	const LASTNAME = 'tblClients.LASTNAME';

	/** the column name for the EMAILADDRESS field */
	const EMAILADDRESS = 'tblClients.EMAILADDRESS';

	/** the column name for the HOMEPHONE field */
	const HOMEPHONE = 'tblClients.HOMEPHONE';

	/** the column name for the WORKPHONE field */
	const WORKPHONE = 'tblClients.WORKPHONE';

	/** the column name for the CELLPHONE field */
	const CELLPHONE = 'tblClients.CELLPHONE';

	/** the column name for the SHIPPINGADDRESS1 field */
	const SHIPPINGADDRESS1 = 'tblClients.SHIPPINGADDRESS1';

	/** the column name for the SHIPPINGADDRESS2 field */
	const SHIPPINGADDRESS2 = 'tblClients.SHIPPINGADDRESS2';

	/** the column name for the SHIPPINGCITY field */
	const SHIPPINGCITY = 'tblClients.SHIPPINGCITY';

	/** the column name for the SHIPPINGSTATE field */
	const SHIPPINGSTATE = 'tblClients.SHIPPINGSTATE';

	/** the column name for the SHIPPINGZIP field */
	const SHIPPINGZIP = 'tblClients.SHIPPINGZIP';

	/** the column name for the IPADDRESS field */
	const IPADDRESS = 'tblClients.IPADDRESS';

	/** the column name for the MASKEDCARD field */
	const MASKEDCARD = 'tblClients.MASKEDCARD';

	/** the column name for the CREATEDDATE field */
	const CREATEDDATE = 'tblClients.CREATEDDATE';

	/** the column name for the FIRST4 field */
	const FIRST4 = 'tblClients.FIRST4';

	/** the column name for the LAST4 field */
	const LAST4 = 'tblClients.LAST4';

	/** the column name for the ISPARTIAL field */
	const ISPARTIAL = 'tblClients.ISPARTIAL';

	/** the column name for the PARTIALDATE field */
	const PARTIALDATE = 'tblClients.PARTIALDATE';

	/** the column name for the PUBLISHERID field */
	const PUBLISHERID = 'tblClients.PUBLISHERID';

	/** the column name for the SUBID field */
	const SUBID = 'tblClients.SUBID';

	/** the column name for the COMPANYID field */
	const COMPANYID = 'tblClients.COMPANYID';

	/** the column name for the CLICKID field */
	const CLICKID = 'tblClients.CLICKID';

	/** the column name for the LANDINGPAGEID field */
	const LANDINGPAGEID = 'tblClients.LANDINGPAGEID';

	/** the column name for the PRODUCTID field */
	const PRODUCTID = 'tblClients.PRODUCTID';

	/** the column name for the CAMPAIGNID field */
	const CAMPAIGNID = 'tblClients.CAMPAIGNID';

	/** the column name for the LEADID field */
	const LEADID = 'tblClients.LEADID';

	/** the column name for the REFERCOMPANYID field */
	const REFERCOMPANYID = 'tblClients.REFERCOMPANYID';

	/** the column name for the SHIPPINGCOUNTRY field */
	const SHIPPINGCOUNTRY = 'tblClients.SHIPPINGCOUNTRY';

	/** the column name for the CSUSERID field */
	const CSUSERID = 'tblClients.CSUSERID';

	/**
	 * An identiy map to hold any loaded instances of Tblclients objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblclients[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('ClientID', 'FirstName', 'LastName', 'EmailAddress', 'HomePhone', 'WorkPhone', 'CellPhone', 'ShippingAddress1', 'ShippingAddress2', 'ShippingCity', 'ShippingState', 'ShippingZip', 'IPAddress', 'MaskedCard', 'CreatedDate', 'First4', 'Last4', 'IsPartial', 'PartialDate', 'PublisherID', 'SubID', 'CompanyID', 'ClickID', 'LandingPageID', 'ProductID', 'CampaignID', 'LeadID', 'ReferCompanyID', 'ShippingCountry', 'CSUserID', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('clientID', 'firstName', 'lastName', 'emailAddress', 'homePhone', 'workPhone', 'cellPhone', 'shippingAddress1', 'shippingAddress2', 'shippingCity', 'shippingState', 'shippingZip', 'iPAddress', 'maskedCard', 'createdDate', 'first4', 'last4', 'isPartial', 'partialDate', 'publisherID', 'subID', 'companyID', 'clickID', 'landingPageID', 'productID', 'campaignID', 'leadID', 'referCompanyID', 'shippingCountry', 'cSUserID', ),
		BasePeer::TYPE_COLNAME => array (self::CLIENTID, self::FIRSTNAME, self::LASTNAME, self::EMAILADDRESS, self::HOMEPHONE, self::WORKPHONE, self::CELLPHONE, self::SHIPPINGADDRESS1, self::SHIPPINGADDRESS2, self::SHIPPINGCITY, self::SHIPPINGSTATE, self::SHIPPINGZIP, self::IPADDRESS, self::MASKEDCARD, self::CREATEDDATE, self::FIRST4, self::LAST4, self::ISPARTIAL, self::PARTIALDATE, self::PUBLISHERID, self::SUBID, self::COMPANYID, self::CLICKID, self::LANDINGPAGEID, self::PRODUCTID, self::CAMPAIGNID, self::LEADID, self::REFERCOMPANYID, self::SHIPPINGCOUNTRY, self::CSUSERID, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CLIENTID', 'FIRSTNAME', 'LASTNAME', 'EMAILADDRESS', 'HOMEPHONE', 'WORKPHONE', 'CELLPHONE', 'SHIPPINGADDRESS1', 'SHIPPINGADDRESS2', 'SHIPPINGCITY', 'SHIPPINGSTATE', 'SHIPPINGZIP', 'IPADDRESS', 'MASKEDCARD', 'CREATEDDATE', 'FIRST4', 'LAST4', 'ISPARTIAL', 'PARTIALDATE', 'PUBLISHERID', 'SUBID', 'COMPANYID', 'CLICKID', 'LANDINGPAGEID', 'PRODUCTID', 'CAMPAIGNID', 'LEADID', 'REFERCOMPANYID', 'SHIPPINGCOUNTRY', 'CSUSERID', ),
		BasePeer::TYPE_FIELDNAME => array ('ClientID', 'FirstName', 'LastName', 'EmailAddress', 'HomePhone', 'WorkPhone', 'CellPhone', 'ShippingAddress1', 'ShippingAddress2', 'ShippingCity', 'ShippingState', 'ShippingZip', 'IPAddress', 'MaskedCard', 'CreatedDate', 'First4', 'Last4', 'IsPartial', 'PartialDate', 'PublisherID', 'SubID', 'CompanyID', 'ClickID', 'LandingPageID', 'ProductID', 'CampaignID', 'LeadID', 'ReferCompanyID', 'ShippingCountry', 'CSUserID', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('ClientID' => 0, 'FirstName' => 1, 'LastName' => 2, 'EmailAddress' => 3, 'HomePhone' => 4, 'WorkPhone' => 5, 'CellPhone' => 6, 'ShippingAddress1' => 7, 'ShippingAddress2' => 8, 'ShippingCity' => 9, 'ShippingState' => 10, 'ShippingZip' => 11, 'IPAddress' => 12, 'MaskedCard' => 13, 'CreatedDate' => 14, 'First4' => 15, 'Last4' => 16, 'IsPartial' => 17, 'PartialDate' => 18, 'PublisherID' => 19, 'SubID' => 20, 'CompanyID' => 21, 'ClickID' => 22, 'LandingPageID' => 23, 'ProductID' => 24, 'CampaignID' => 25, 'LeadID' => 26, 'ReferCompanyID' => 27, 'ShippingCountry' => 28, 'CSUserID' => 29, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('clientID' => 0, 'firstName' => 1, 'lastName' => 2, 'emailAddress' => 3, 'homePhone' => 4, 'workPhone' => 5, 'cellPhone' => 6, 'shippingAddress1' => 7, 'shippingAddress2' => 8, 'shippingCity' => 9, 'shippingState' => 10, 'shippingZip' => 11, 'iPAddress' => 12, 'maskedCard' => 13, 'createdDate' => 14, 'first4' => 15, 'last4' => 16, 'isPartial' => 17, 'partialDate' => 18, 'publisherID' => 19, 'subID' => 20, 'companyID' => 21, 'clickID' => 22, 'landingPageID' => 23, 'productID' => 24, 'campaignID' => 25, 'leadID' => 26, 'referCompanyID' => 27, 'shippingCountry' => 28, 'cSUserID' => 29, ),
		BasePeer::TYPE_COLNAME => array (self::CLIENTID => 0, self::FIRSTNAME => 1, self::LASTNAME => 2, self::EMAILADDRESS => 3, self::HOMEPHONE => 4, self::WORKPHONE => 5, self::CELLPHONE => 6, self::SHIPPINGADDRESS1 => 7, self::SHIPPINGADDRESS2 => 8, self::SHIPPINGCITY => 9, self::SHIPPINGSTATE => 10, self::SHIPPINGZIP => 11, self::IPADDRESS => 12, self::MASKEDCARD => 13, self::CREATEDDATE => 14, self::FIRST4 => 15, self::LAST4 => 16, self::ISPARTIAL => 17, self::PARTIALDATE => 18, self::PUBLISHERID => 19, self::SUBID => 20, self::COMPANYID => 21, self::CLICKID => 22, self::LANDINGPAGEID => 23, self::PRODUCTID => 24, self::CAMPAIGNID => 25, self::LEADID => 26, self::REFERCOMPANYID => 27, self::SHIPPINGCOUNTRY => 28, self::CSUSERID => 29, ),
		BasePeer::TYPE_RAW_COLNAME => array ('CLIENTID' => 0, 'FIRSTNAME' => 1, 'LASTNAME' => 2, 'EMAILADDRESS' => 3, 'HOMEPHONE' => 4, 'WORKPHONE' => 5, 'CELLPHONE' => 6, 'SHIPPINGADDRESS1' => 7, 'SHIPPINGADDRESS2' => 8, 'SHIPPINGCITY' => 9, 'SHIPPINGSTATE' => 10, 'SHIPPINGZIP' => 11, 'IPADDRESS' => 12, 'MASKEDCARD' => 13, 'CREATEDDATE' => 14, 'FIRST4' => 15, 'LAST4' => 16, 'ISPARTIAL' => 17, 'PARTIALDATE' => 18, 'PUBLISHERID' => 19, 'SUBID' => 20, 'COMPANYID' => 21, 'CLICKID' => 22, 'LANDINGPAGEID' => 23, 'PRODUCTID' => 24, 'CAMPAIGNID' => 25, 'LEADID' => 26, 'REFERCOMPANYID' => 27, 'SHIPPINGCOUNTRY' => 28, 'CSUSERID' => 29, ),
		BasePeer::TYPE_FIELDNAME => array ('ClientID' => 0, 'FirstName' => 1, 'LastName' => 2, 'EmailAddress' => 3, 'HomePhone' => 4, 'WorkPhone' => 5, 'CellPhone' => 6, 'ShippingAddress1' => 7, 'ShippingAddress2' => 8, 'ShippingCity' => 9, 'ShippingState' => 10, 'ShippingZip' => 11, 'IPAddress' => 12, 'MaskedCard' => 13, 'CreatedDate' => 14, 'First4' => 15, 'Last4' => 16, 'IsPartial' => 17, 'PartialDate' => 18, 'PublisherID' => 19, 'SubID' => 20, 'CompanyID' => 21, 'ClickID' => 22, 'LandingPageID' => 23, 'ProductID' => 24, 'CampaignID' => 25, 'LeadID' => 26, 'ReferCompanyID' => 27, 'ShippingCountry' => 28, 'CSUserID' => 29, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, )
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
	 * @param      string $column The column name for current table. (i.e. TblclientsPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblclientsPeer::TABLE_NAME.'.', $alias.'.', $column);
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
			$criteria->addSelectColumn(TblclientsPeer::CLIENTID);
			$criteria->addSelectColumn(TblclientsPeer::FIRSTNAME);
			$criteria->addSelectColumn(TblclientsPeer::LASTNAME);
			$criteria->addSelectColumn(TblclientsPeer::EMAILADDRESS);
			$criteria->addSelectColumn(TblclientsPeer::HOMEPHONE);
			$criteria->addSelectColumn(TblclientsPeer::WORKPHONE);
			$criteria->addSelectColumn(TblclientsPeer::CELLPHONE);
			$criteria->addSelectColumn(TblclientsPeer::SHIPPINGADDRESS1);
			$criteria->addSelectColumn(TblclientsPeer::SHIPPINGADDRESS2);
			$criteria->addSelectColumn(TblclientsPeer::SHIPPINGCITY);
			$criteria->addSelectColumn(TblclientsPeer::SHIPPINGSTATE);
			$criteria->addSelectColumn(TblclientsPeer::SHIPPINGZIP);
			$criteria->addSelectColumn(TblclientsPeer::IPADDRESS);
			$criteria->addSelectColumn(TblclientsPeer::MASKEDCARD);
			$criteria->addSelectColumn(TblclientsPeer::CREATEDDATE);
			$criteria->addSelectColumn(TblclientsPeer::FIRST4);
			$criteria->addSelectColumn(TblclientsPeer::LAST4);
			$criteria->addSelectColumn(TblclientsPeer::ISPARTIAL);
			$criteria->addSelectColumn(TblclientsPeer::PARTIALDATE);
			$criteria->addSelectColumn(TblclientsPeer::PUBLISHERID);
			$criteria->addSelectColumn(TblclientsPeer::SUBID);
			$criteria->addSelectColumn(TblclientsPeer::COMPANYID);
			$criteria->addSelectColumn(TblclientsPeer::CLICKID);
			$criteria->addSelectColumn(TblclientsPeer::LANDINGPAGEID);
			$criteria->addSelectColumn(TblclientsPeer::PRODUCTID);
			$criteria->addSelectColumn(TblclientsPeer::CAMPAIGNID);
			$criteria->addSelectColumn(TblclientsPeer::LEADID);
			$criteria->addSelectColumn(TblclientsPeer::REFERCOMPANYID);
			$criteria->addSelectColumn(TblclientsPeer::SHIPPINGCOUNTRY);
			$criteria->addSelectColumn(TblclientsPeer::CSUSERID);
		} else {
			$criteria->addSelectColumn($alias . '.CLIENTID');
			$criteria->addSelectColumn($alias . '.FIRSTNAME');
			$criteria->addSelectColumn($alias . '.LASTNAME');
			$criteria->addSelectColumn($alias . '.EMAILADDRESS');
			$criteria->addSelectColumn($alias . '.HOMEPHONE');
			$criteria->addSelectColumn($alias . '.WORKPHONE');
			$criteria->addSelectColumn($alias . '.CELLPHONE');
			$criteria->addSelectColumn($alias . '.SHIPPINGADDRESS1');
			$criteria->addSelectColumn($alias . '.SHIPPINGADDRESS2');
			$criteria->addSelectColumn($alias . '.SHIPPINGCITY');
			$criteria->addSelectColumn($alias . '.SHIPPINGSTATE');
			$criteria->addSelectColumn($alias . '.SHIPPINGZIP');
			$criteria->addSelectColumn($alias . '.IPADDRESS');
			$criteria->addSelectColumn($alias . '.MASKEDCARD');
			$criteria->addSelectColumn($alias . '.CREATEDDATE');
			$criteria->addSelectColumn($alias . '.FIRST4');
			$criteria->addSelectColumn($alias . '.LAST4');
			$criteria->addSelectColumn($alias . '.ISPARTIAL');
			$criteria->addSelectColumn($alias . '.PARTIALDATE');
			$criteria->addSelectColumn($alias . '.PUBLISHERID');
			$criteria->addSelectColumn($alias . '.SUBID');
			$criteria->addSelectColumn($alias . '.COMPANYID');
			$criteria->addSelectColumn($alias . '.CLICKID');
			$criteria->addSelectColumn($alias . '.LANDINGPAGEID');
			$criteria->addSelectColumn($alias . '.PRODUCTID');
			$criteria->addSelectColumn($alias . '.CAMPAIGNID');
			$criteria->addSelectColumn($alias . '.LEADID');
			$criteria->addSelectColumn($alias . '.REFERCOMPANYID');
			$criteria->addSelectColumn($alias . '.SHIPPINGCOUNTRY');
			$criteria->addSelectColumn($alias . '.CSUSERID');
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
		$criteria->setPrimaryTableName(TblclientsPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblclientsPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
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
	 * @return     Tblclients
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblclientsPeer::doSelect($critcopy, $con);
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
		return TblclientsPeer::populateObjects(TblclientsPeer::doSelectStmt($criteria, $con));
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
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblclientsPeer::addSelectColumns($criteria);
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
	 * @param      Tblclients $value A Tblclients object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblclients $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getClientID();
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
	 * @param      mixed $value A Tblclients object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblclients) {
				$key = (string) $value->getClientID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblclients object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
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
	 * @return     Tblclients Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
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
	 * Method to invalidate the instance pool of all tables related to tblClients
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
		$cls = TblclientsPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblclientsPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblclientsPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblclientsPeer::addInstanceToPool($obj, $key);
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
	 * @return     array (Tblclients object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblclientsPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblclientsPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblclientsPeer::NUM_COLUMNS;
		} else {
			$cls = TblclientsPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblclientsPeer::addInstanceToPool($obj, $key);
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
	  $dbMap = Propel::getDatabaseMap(BaseTblclientsPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblclientsPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblclientsTableMap());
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
		return $withPrefix ? TblclientsPeer::CLASS_DEFAULT : TblclientsPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblclients or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblclients object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblclients object
		}

		if ($criteria->containsKey(TblclientsPeer::CLIENTID) && $criteria->keyContainsValue(TblclientsPeer::CLIENTID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblclientsPeer::CLIENTID.')');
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
	 * Method perform an UPDATE on the database, given a Tblclients or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblclients object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblclientsPeer::CLIENTID);
			$value = $criteria->remove(TblclientsPeer::CLIENTID);
			if ($value) {
				$selectCriteria->add(TblclientsPeer::CLIENTID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblclientsPeer::TABLE_NAME);
			}

		} else { // $values is Tblclients object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblClients table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblclientsPeer::TABLE_NAME, $con, TblclientsPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblclientsPeer::clearInstancePool();
			TblclientsPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblclients or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblclients object or primary key or array of primary keys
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
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblclientsPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblclients) { // it's a model object
			// invalidate the cache for this single object
			TblclientsPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblclientsPeer::CLIENTID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblclientsPeer::removeInstanceFromPool($singleval);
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
			TblclientsPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblclients object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblclients $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblclients $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblclientsPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblclientsPeer::TABLE_NAME);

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

		return BasePeer::doValidate(TblclientsPeer::DATABASE_NAME, TblclientsPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblclients
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblclientsPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblclientsPeer::DATABASE_NAME);
		$criteria->add(TblclientsPeer::CLIENTID, $pk);

		$v = TblclientsPeer::doSelect($criteria, $con);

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
			$con = Propel::getConnection(TblclientsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblclientsPeer::DATABASE_NAME);
			$criteria->add(TblclientsPeer::CLIENTID, $pks, Criteria::IN);
			$objs = TblclientsPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblclientsPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblclientsPeer::buildTableMap();

