<?php



/**
 * This class defines the structure of the 'tblCD1' table.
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
class Tblcd1TableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.Tblcd1TableMap';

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
		$this->setName('tblCD1');
		$this->setPhpName('Tblcd1');
		$this->setClassname('Tblcd1');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CD1ID', 'CD1ID', 'INTEGER', true, null, null);
		$this->addColumn('CLIENTID', 'ClientID', 'INTEGER', false, null, null);
		$this->addColumn('BILLFULLNAME', 'BillFullName', 'VARCHAR', false, 255, null);
		$this->addColumn('BILLFIRSTNAME', 'BillFirstName', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLLASTNAME', 'BillLastName', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLADDRESS1', 'BillAddress1', 'VARCHAR', false, 255, null);
		$this->addColumn('BILLADDRESS2', 'BillAddress2', 'VARCHAR', false, 255, null);
		$this->addColumn('BILLCITY', 'BillCity', 'VARCHAR', false, 255, null);
		$this->addColumn('BILLSTATE', 'BillState', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLZIP', 'BillZip', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLCARDTYPE', 'BillCardType', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLEXPMONTH', 'BillExpMonth', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLEXPYEAR', 'BillExpYear', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLCOUNTRY', 'BillCountry', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // Tblcd1TableMap
