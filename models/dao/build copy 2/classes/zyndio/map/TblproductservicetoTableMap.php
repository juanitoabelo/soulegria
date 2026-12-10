<?php



/**
 * This class defines the structure of the 'tblProductServiceTo' table.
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
class TblproductservicetoTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblproductservicetoTableMap';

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
		$this->setName('tblProductServiceTo');
		$this->setPhpName('Tblproductserviceto');
		$this->setClassname('Tblproductserviceto');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('PRODUCTSERVICETOID', 'ProductServiceToID', 'INTEGER', true, null, null);
		$this->addColumn('PRODUCTSERVICEID', 'ProductServiceID', 'INTEGER', false, null, null);
		$this->addColumn('EMAILADDRESS', 'EmailAddress', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblproductservicetoTableMap
