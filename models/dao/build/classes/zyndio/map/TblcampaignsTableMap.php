<?php



/**
 * This class defines the structure of the 'tblCampaigns' table.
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
class TblcampaignsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblcampaignsTableMap';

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
		$this->setName('tblCampaigns');
		$this->setPhpName('Tblcampaigns');
		$this->setClassname('Tblcampaigns');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CAMPAIGNID', 'CampaignID', 'INTEGER', true, null, null);
		$this->addColumn('CAMPAIGNNAME', 'CampaignName', 'VARCHAR', false, 255, null);
		$this->addColumn('CAMPAIGNTYPE', 'CampaignType', 'INTEGER', false, null, null);
		$this->addColumn('CAMPAIGNSTATUS', 'CampaignStatus', 'VARCHAR', false, 45, '\'Active\'');
		$this->addColumn('PRODUCTID', 'ProductID', 'INTEGER', false, null, null);
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('BILLAMOUNT', 'BillAmount', 'DECIMAL', false, 10, null);
		$this->addColumn('BILLTRIALDAYS', 'BillTrialDays', 'INTEGER', false, null, null);
		$this->addColumn('BILLAMOUNTFIRSTRECUR', 'BillAmountFirstRecur', 'DECIMAL', false, 10, null);
		$this->addColumn('BILLAMOUNTRECUR', 'BillAmountRecur', 'DECIMAL', false, 10, null);
		$this->addColumn('BILLINTERVAL', 'BillInterval', 'VARCHAR', false, 255, null);
		$this->addColumn('RETRYNUM', 'RetryNum', 'INTEGER', false, null, null);
		$this->addColumn('RETRYINTERVALDAYS', 'RetryIntervalDays', 'INTEGER', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblcampaignsTableMap
