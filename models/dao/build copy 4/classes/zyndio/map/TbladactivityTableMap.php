<?php



/**
 * This class defines the structure of the 'tblAdActivity' table.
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
class TbladactivityTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TbladactivityTableMap';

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
		$this->setName('tblAdActivity');
		$this->setPhpName('Tbladactivity');
		$this->setClassname('Tbladactivity');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('ADACTIVITYID', 'AdActivityID', 'INTEGER', true, null, null);
		$this->addColumn('ISVIEW', 'IsView', 'TINYINT', false, null, 0);
		$this->addColumn('ISCLICK', 'IsClick', 'TINYINT', false, null, 0);
		$this->addColumn('IPADDRESS', 'IPAddress', 'VARCHAR', false, 50, null);
		$this->addColumn('ADID', 'AdID', 'INTEGER', false, null, null);
		$this->addColumn('ACTIVITYDATE', 'ActivityDate', 'TIMESTAMP', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TbladactivityTableMap
