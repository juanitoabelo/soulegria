<?php



/**
 * This class defines the structure of the 'tblAdSlots' table.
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
class TbladslotsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TbladslotsTableMap';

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
		$this->setName('tblAdSlots');
		$this->setPhpName('Tbladslots');
		$this->setClassname('Tbladslots');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('ADSLOTID', 'AdSlotID', 'INTEGER', true, null, null);
		$this->addColumn('SLOTNAME', 'SlotName', 'VARCHAR', false, 255, null);
		$this->addColumn('SLOTWIDTH', 'SlotWidth', 'INTEGER', false, null, null);
		$this->addColumn('SLOTHEIGHT', 'SlotHeight', 'INTEGER', false, null, null);
		$this->addColumn('ISPREMIUMLISTING', 'IsPremiumListing', 'TINYINT', false, null, 0);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TbladslotsTableMap
