<?php



/**
 * This class defines the structure of the 'tblMerchantOwners' table.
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
class TblmerchantownersTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblmerchantownersTableMap';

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
		$this->setName('tblMerchantOwners');
		$this->setPhpName('Tblmerchantowners');
		$this->setClassname('Tblmerchantowners');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('MERCHANTOWNERID', 'MerchantOwnerID', 'INTEGER', true, null, null);
		$this->addColumn('FIRSTNAME', 'FirstName', 'VARCHAR', false, 45, null);
		$this->addColumn('LASTNAME', 'LastName', 'VARCHAR', false, 45, null);
		$this->addColumn('EMAILADDRESS', 'EmailAddress', 'VARCHAR', false, 155, null);
		$this->addColumn('PASSWORD', 'Password', 'VARCHAR', false, 255, null);
		$this->addColumn('RATINGID', 'RatingID', 'INTEGER', false, null, null);
		$this->addColumn('STATUS', 'Status', 'VARCHAR', false, 45, '\'Active\'');
		$this->addColumn('ADDRESS', 'Address', 'VARCHAR', false, 255, null);
		$this->addColumn('CITY', 'City', 'VARCHAR', false, 45, null);
		$this->addColumn('STATE', 'State', 'VARCHAR', false, 45, null);
		$this->addColumn('ZIP', 'Zip', 'VARCHAR', false, 45, null);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblmerchantownersTableMap
