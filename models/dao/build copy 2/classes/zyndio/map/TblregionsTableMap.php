<?php



/**
 * This class defines the structure of the 'tblRegions' table.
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
class TblregionsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblregionsTableMap';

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
		$this->setName('tblRegions');
		$this->setPhpName('Tblregions');
		$this->setClassname('Tblregions');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('REGIONID', 'RegionID', 'INTEGER', true, null, null);
		$this->addColumn('REGIONSTATE', 'RegionState', 'VARCHAR', false, 50, null);
		$this->addColumn('REGIONCITY', 'RegionCity', 'VARCHAR', false, 100, null);
		$this->addColumn('REGIONCODE', 'RegionCode', 'VARCHAR', false, 200, null);
		$this->addColumn('DOMAINKEY', 'DomainKey', 'VARCHAR', false, 255, null);
		$this->addColumn('CUSTOM1', 'Custom1', 'LONGVARCHAR', false, null, null);
		$this->addColumn('CUSTOM2', 'Custom2', 'LONGVARCHAR', false, null, null);
		$this->addColumn('PRIORITY', 'Priority', 'INTEGER', false, null, 999);
		$this->addColumn('REGIONSTATEPART', 'RegionStatePart', 'VARCHAR', false, 100, null);
		$this->addColumn('ZIPCODE', 'ZipCode', 'LONGVARCHAR', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblregionsTableMap
