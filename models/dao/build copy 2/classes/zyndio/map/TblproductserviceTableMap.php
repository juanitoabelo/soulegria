<?php



/**
 * This class defines the structure of the 'tblProductService' table.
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
class TblproductserviceTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblproductserviceTableMap';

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
		$this->setName('tblProductService');
		$this->setPhpName('Tblproductservice');
		$this->setClassname('Tblproductservice');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('PRODUCTSERVICEID', 'ProductServiceID', 'INTEGER', true, null, null);
		$this->addColumn('PRODUCTID', 'ProductID', 'INTEGER', false, null, null);
		$this->addColumn('SERVICETYPE', 'ServiceType', 'VARCHAR', false, 155, null);
		$this->addColumn('SERVICEURL', 'ServiceURL', 'VARCHAR', false, 255, null);
		$this->addColumn('SERVICEWSDL', 'ServiceWSDL', 'VARCHAR', false, 255, null);
		$this->addColumn('METHODNAME', 'MethodName', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblproductserviceTableMap
