<?php



/**
 * This class defines the structure of the 'tblTopicListings' table.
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
class TbltopiclistingsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TbltopiclistingsTableMap';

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
		$this->setName('tblTopicListings');
		$this->setPhpName('Tbltopiclistings');
		$this->setClassname('Tbltopiclistings');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('TOPICLISTINGID', 'TopicListingID', 'INTEGER', true, null, null);
		$this->addColumn('TOPICID', 'TopicID', 'INTEGER', false, null, null);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('SEARCHARTICLEID', 'SearchArticleID', 'INTEGER', false, null, null);
		$this->addColumn('SEARCHLISTINGID', 'SearchListingID', 'INTEGER', false, null, null);
		$this->addColumn('TESTIMONIALID', 'TestimonialID', 'INTEGER', false, null, null);
		$this->addColumn('SEARCHTOPICID', 'SearchTopicID', 'INTEGER', false, null, null);
		$this->addColumn('LISTINGTYPE', 'ListingType', 'VARCHAR', false, 255, null);
		$this->addColumn('TOPICGROUPID', 'TopicGroupID', 'INTEGER', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TbltopiclistingsTableMap
