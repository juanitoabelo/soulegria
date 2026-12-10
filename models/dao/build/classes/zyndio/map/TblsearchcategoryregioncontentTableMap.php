<?php



/**
 * This class defines the structure of the 'tblSearchCategoryRegionContent' table.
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
class TblsearchcategoryregioncontentTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchcategoryregioncontentTableMap';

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
		$this->setName('tblSearchCategoryRegionContent');
		$this->setPhpName('Tblsearchcategoryregioncontent');
		$this->setClassname('Tblsearchcategoryregioncontent');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CONTENTID', 'ContentID', 'INTEGER', true, null, null);
		$this->addColumn('SEARCHCATEGORYID', 'SearchCategoryID', 'INTEGER', false, null, null);
		$this->addColumn('REGIONSTATE', 'RegionState', 'VARCHAR', false, 100, null);
		$this->addColumn('REGIONSTATEPART', 'RegionStatePart', 'VARCHAR', false, 100, null);
		$this->addColumn('CUSTOMTEXT', 'CustomText', 'LONGVARCHAR', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearchcategoryregioncontentTableMap
