<?php



/**
 * This class defines the structure of the 'tblMenuBuilder' table.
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
class TblmenubuilderTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblmenubuilderTableMap';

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
		$this->setName('tblMenuBuilder');
		$this->setPhpName('Tblmenubuilder');
		$this->setClassname('Tblmenubuilder');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('MENUBUILDERID', 'MenuBuilderID', 'INTEGER', true, null, null);
		$this->addColumn('PARENTID', 'ParentID', 'INTEGER', false, null, 0);
		$this->addColumn('DISPLAYTEXT', 'DisplayText', 'VARCHAR', false, 255, null);
		$this->addColumn('LINK', 'Link', 'VARCHAR', false, 255, null);
		$this->addColumn('SORT', 'Sort', 'INTEGER', false, null, 0);
		$this->addColumn('MENUTYPE', 'MenuType', 'VARCHAR', false, 255, '\'LINK\'');
		$this->addColumn('FEEDID', 'FeedID', 'INTEGER', false, null, 0);
		$this->addColumn('FEEDCOUNT', 'FeedCount', 'INTEGER', false, null, 0);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblmenubuilderTableMap
