<?php



/**
 * This class defines the structure of the 'tblClients' table.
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
class TblclientsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblclientsTableMap';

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
		$this->setName('tblClients');
		$this->setPhpName('Tblclients');
		$this->setClassname('Tblclients');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CLIENTID', 'ClientID', 'INTEGER', true, null, null);
		$this->addColumn('FIRSTNAME', 'FirstName', 'VARCHAR', false, 45, null);
		$this->addColumn('LASTNAME', 'LastName', 'VARCHAR', false, 45, null);
		$this->addColumn('EMAILADDRESS', 'EmailAddress', 'VARCHAR', false, 255, null);
		$this->addColumn('HOMEPHONE', 'HomePhone', 'VARCHAR', false, 45, null);
		$this->addColumn('WORKPHONE', 'WorkPhone', 'VARCHAR', false, 45, null);
		$this->addColumn('CELLPHONE', 'CellPhone', 'VARCHAR', false, 45, null);
		$this->addColumn('SHIPPINGADDRESS1', 'ShippingAddress1', 'VARCHAR', false, 255, null);
		$this->addColumn('SHIPPINGADDRESS2', 'ShippingAddress2', 'VARCHAR', false, 255, null);
		$this->addColumn('SHIPPINGCITY', 'ShippingCity', 'VARCHAR', false, 255, null);
		$this->addColumn('SHIPPINGSTATE', 'ShippingState', 'VARCHAR', false, 255, null);
		$this->addColumn('SHIPPINGZIP', 'ShippingZip', 'VARCHAR', false, 255, null);
		$this->addColumn('IPADDRESS', 'IPAddress', 'VARCHAR', false, 45, null);
		$this->addColumn('MASKEDCARD', 'MaskedCard', 'VARCHAR', false, 45, null);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('FIRST4', 'First4', 'VARCHAR', false, 4, null);
		$this->addColumn('LAST4', 'Last4', 'VARCHAR', false, 4, null);
		$this->addColumn('ISPARTIAL', 'IsPartial', 'TINYINT', false, null, 0);
		$this->addColumn('PARTIALDATE', 'PartialDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('PUBLISHERID', 'PublisherID', 'INTEGER', false, null, null);
		$this->addColumn('SUBID', 'SubID', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('CLICKID', 'ClickID', 'INTEGER', false, null, null);
		$this->addColumn('LANDINGPAGEID', 'LandingPageID', 'INTEGER', false, null, null);
		$this->addColumn('PRODUCTID', 'ProductID', 'INTEGER', false, null, null);
		$this->addColumn('CAMPAIGNID', 'CampaignID', 'INTEGER', false, null, null);
		$this->addColumn('LEADID', 'LeadID', 'INTEGER', false, null, null);
		$this->addColumn('REFERCOMPANYID', 'ReferCompanyID', 'INTEGER', false, null, null);
		$this->addColumn('SHIPPINGCOUNTRY', 'ShippingCountry', 'VARCHAR', false, 255, null);
		$this->addColumn('CSUSERID', 'CSUserID', 'INTEGER', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblclientsTableMap
