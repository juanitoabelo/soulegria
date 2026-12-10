<?php



/**
 * This class defines the structure of the 'tblClientCampaigns' table.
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
class TblclientcampaignsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblclientcampaignsTableMap';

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
		$this->setName('tblClientCampaigns');
		$this->setPhpName('Tblclientcampaigns');
		$this->setClassname('Tblclientcampaigns');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CLIENTCAMPAIGNID', 'ClientCampaignID', 'INTEGER', true, null, null);
		$this->addColumn('CLIENTID', 'ClientID', 'INTEGER', false, null, null);
		$this->addColumn('CAMPAIGNID', 'CampaignID', 'INTEGER', false, null, null);
		$this->addColumn('FULFILLMENTID', 'FulfillmentID', 'INTEGER', false, null, null);
		$this->addColumn('TRACKINGNUMBER', 'TrackingNumber', 'VARCHAR', false, 255, null);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('STATUS', 'Status', 'VARCHAR', false, 45, '\'Active\'');
		$this->addColumn('STATUSDATE', 'StatusDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('ISUPGRADE', 'IsUpgrade', 'TINYINT', false, null, 0);
		$this->addColumn('PUBLISHERID', 'PublisherID', 'INTEGER', false, null, null);
		$this->addColumn('SUBID', 'SubID', 'INTEGER', false, null, null);
		$this->addColumn('CLICKID', 'ClickID', 'INTEGER', false, null, null);
		$this->addColumn('LANDINGPAGEID', 'LandingPageID', 'INTEGER', false, null, null);
		$this->addColumn('PRODUCTID', 'ProductID', 'INTEGER', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblclientcampaignsTableMap
