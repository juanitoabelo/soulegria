<?php



/**
 * This class defines the structure of the 'tblAds' table.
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
class TbladsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TbladsTableMap';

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
		$this->setName('tblAds');
		$this->setPhpName('Tblads');
		$this->setClassname('Tblads');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('ADID', 'AdID', 'INTEGER', true, null, null);
		$this->addColumn('ADSLOTID', 'AdSlotID', 'INTEGER', false, null, null);
		$this->addColumn('ADIMAGEURL', 'AdImageURL', 'VARCHAR', false, 255, null);
		$this->addColumn('ADLINKURL', 'AdLinkURL', 'VARCHAR', false, 255, null);
		$this->addColumn('ADCOMPANYID', 'AdCompanyID', 'INTEGER', false, null, null);
		$this->addColumn('ADSTATUS', 'AdStatus', 'VARCHAR', false, 255, '\'Active\'');
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TbladsTableMap
