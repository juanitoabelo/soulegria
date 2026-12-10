<?php



/**
 * This class defines the structure of the 'tblProductServiceArgs' table.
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
class TblproductserviceargsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblproductserviceargsTableMap';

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
		$this->setName('tblProductServiceArgs');
		$this->setPhpName('Tblproductserviceargs');
		$this->setClassname('Tblproductserviceargs');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('PRODUCTSERVICEARGID', 'ProductServiceArgID', 'INTEGER', true, null, null);
		$this->addColumn('PRODUCTSERVICEID', 'ProductServiceID', 'INTEGER', false, null, null);
		$this->addColumn('ARGNAME', 'ArgName', 'VARCHAR', false, 255, null);
		$this->addColumn('VALFIELDNAME', 'ValFieldName', 'VARCHAR', false, 255, null);
		$this->addColumn('VALCUSTOM', 'ValCustom', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblproductserviceargsTableMap
