<?php



/**
 * This class defines the structure of the 'tblSearchCategorySub' table.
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
class TblsearchcategorysubTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchcategorysubTableMap';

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
		$this->setName('tblSearchCategorySub');
		$this->setPhpName('Tblsearchcategorysub');
		$this->setClassname('Tblsearchcategorysub');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('SEARCHCATEGORYSUBID', 'SearchCategorySubID', 'INTEGER', true, null, null);
		$this->addColumn('SEARCHCATEGORYID', 'SearchCategoryID', 'INTEGER', false, null, null);
		$this->addColumn('SUBID', 'SubID', 'INTEGER', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearchcategorysubTableMap
