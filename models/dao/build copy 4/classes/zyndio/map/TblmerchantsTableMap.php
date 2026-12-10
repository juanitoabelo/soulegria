<?php



/**
 * This class defines the structure of the 'tblMerchants' table.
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
class TblmerchantsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblmerchantsTableMap';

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
		$this->setName('tblMerchants');
		$this->setPhpName('Tblmerchants');
		$this->setClassname('Tblmerchants');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('MERCHANTID', 'MerchantID', 'INTEGER', true, null, null);
		$this->addColumn('MERCHANTNAME', 'MerchantName', 'VARCHAR', false, 45, null);
		$this->addColumn('GATEWAYID', 'GatewayID', 'INTEGER', false, null, null);
		$this->addColumn('OWNERID', 'OwnerID', 'INTEGER', false, null, null);
		$this->addColumn('LIMITAMOUNT', 'LimitAmount', 'DECIMAL', false, 10, null);
		$this->addColumn('BUFFER', 'Buffer', 'INTEGER', false, null, null);
		$this->addColumn('SITELOGIN', 'SiteLogin', 'VARCHAR', false, 255, null);
		$this->addColumn('SITEPASS', 'SitePass', 'VARCHAR', false, 255, null);
		$this->addColumn('LOGINID', 'LoginID', 'VARCHAR', false, 255, null);
		$this->addColumn('TRANSKEY', 'TransKey', 'VARCHAR', false, 255, null);
		$this->addColumn('MERCHANTSTATUS', 'MerchantStatus', 'VARCHAR', false, 45, '\'Active\'');
		$this->addColumn('RATINGID', 'RatingID', 'INTEGER', false, null, null);
		$this->addColumn('MERCHANTHEALTH', 'MerchantHealth', 'VARCHAR', false, 45, null);
		$this->addColumn('DESCRIPTOR', 'Descriptor', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblmerchantsTableMap
