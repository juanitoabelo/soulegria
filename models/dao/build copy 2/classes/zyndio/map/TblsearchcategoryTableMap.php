<?php



/**
 * This class defines the structure of the 'tblSearchCategory' table.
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
class TblsearchcategoryTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchcategoryTableMap';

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
		$this->setName('tblSearchCategory');
		$this->setPhpName('Tblsearchcategory');
		$this->setClassname('Tblsearchcategory');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('SEARCHCATEGORYID', 'SearchCategoryID', 'INTEGER', true, null, null);
		$this->addColumn('CATEGORYNAME', 'CategoryName', 'VARCHAR', false, 255, null);
		$this->addColumn('CATEGORYDESC', 'CategoryDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('CATEGORYIMAGE', 'CategoryImage', 'VARCHAR', false, 255, null);
		$this->addColumn('CATEGORYLEVEL', 'CategoryLevel', 'INTEGER', false, null, null);
		$this->addColumn('DOMAINKEY', 'DomainKey', 'VARCHAR', false, 255, null);
		$this->addColumn('STATEDESC', 'StateDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('CITYDESC', 'CityDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('STATEINIT', 'StateInit', 'LONGVARCHAR', false, null, null);
		$this->addColumn('CITYINIT', 'CityInit', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SUBCATINIT', 'SubCatInit', 'LONGVARCHAR', false, null, null);
		$this->addColumn('FEEDIMAGEPARENT', 'FeedImageParent', 'VARCHAR', false, 255, null);
		$this->addColumn('FEEDIMAGESTATE', 'FeedImageState', 'VARCHAR', false, 255, null);
		$this->addColumn('FEEDIMAGECITY', 'FeedImageCity', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearchcategoryTableMap
