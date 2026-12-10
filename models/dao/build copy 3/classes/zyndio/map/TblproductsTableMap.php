<?php



/**
 * This class defines the structure of the 'tblProducts' table.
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
class TblproductsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblproductsTableMap';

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
		$this->setName('tblProducts');
		$this->setPhpName('Tblproducts');
		$this->setClassname('Tblproducts');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('PRODUCTID', 'ProductID', 'INTEGER', true, null, null);
		$this->addColumn('PRODUCTNAME', 'ProductName', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('ISSHIPPING', 'IsShipping', 'TINYINT', false, null, 0);
		$this->addColumn('THUMBNAIL', 'Thumbnail', 'VARCHAR', false, 255, null);
		$this->addColumn('PRODUCTDESCRIPTION', 'ProductDescription', 'LONGVARCHAR', false, null, null);
		$this->addColumn('PRODUCTHEALTH', 'ProductHealth', 'VARCHAR', false, 45, null);
		$this->addColumn('PRODUCTSTATUS', 'ProductStatus', 'VARCHAR', false, 45, '\'Active\'');
		$this->addColumn('LIMITAMOUNT', 'LimitAmount', 'DECIMAL', false, 10, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblproductsTableMap
