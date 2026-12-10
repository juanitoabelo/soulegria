<?php



/**
 * This class defines the structure of the 'tblCampaignFields' table.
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
class TblcampaignfieldsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblcampaignfieldsTableMap';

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
		$this->setName('tblCampaignFields');
		$this->setPhpName('Tblcampaignfields');
		$this->setClassname('Tblcampaignfields');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CAMPAIGNFIELDID', 'CampaignFieldID', 'INTEGER', true, null, null);
		$this->addColumn('CAMPAIGNID', 'CampaignID', 'INTEGER', false, null, null);
		$this->addColumn('FIELDNAME', 'FieldName', 'VARCHAR', false, 155, null);
		$this->addColumn('FIELDDISPLAYNAME', 'FieldDisplayName', 'VARCHAR', false, 155, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblcampaignfieldsTableMap
