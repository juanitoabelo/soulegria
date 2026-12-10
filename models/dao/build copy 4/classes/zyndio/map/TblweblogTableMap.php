<?php



/**
 * This class defines the structure of the 'tblWebLog' table.
 *
 *
 *
 * This map class is used by Propel to do runtime db structure discovery.
 * For example, the createSelectSql() method checks the type of a given column used in an
 * ORDER BY clause to know whether it needs to apply SQL to make the ORDER BY case-insensitive
 * (i.e. if it's a text column type).
 *
 * @package    propel.generator.zyndio.map
 */
class TblweblogTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblweblogTableMap';

	/**
	 * Initialize the table attributes, columns and validators
	 * Relations are not initialized by this method since they are lazy loaded
	 *
	 * @return     void
	 * @throws     PropelException
	 */
	public function initialize()
	{
	  // attributes
		$this->setName('tblWebLog');
		$this->setPhpName('Tblweblog');
		$this->setClassname('Tblweblog');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('WEBLOGID', 'WebLogID', 'INTEGER', true, null, null);
		$this->addColumn('USERID', 'UserID', 'INTEGER', false, null, null);
		$this->addColumn('LOGTEXT', 'LogText', 'VARCHAR', false, 255, null);
		$this->addColumn('IPADDRESS', 'IPAddress', 'VARCHAR', false, 45, null);
		$this->addColumn('LOGDATE', 'LogDate', 'TIMESTAMP', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblweblogTableMap
