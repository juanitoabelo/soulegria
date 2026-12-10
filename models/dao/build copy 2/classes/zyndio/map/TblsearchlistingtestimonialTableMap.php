<?php



/**
 * This class defines the structure of the 'tblSearchListingTestimonial' table.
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
class TblsearchlistingtestimonialTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchlistingtestimonialTableMap';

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
		$this->setName('tblSearchListingTestimonial');
		$this->setPhpName('Tblsearchlistingtestimonial');
		$this->setClassname('Tblsearchlistingtestimonial');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('TESTIMONIALID', 'TestimonialID', 'INTEGER', true, null, null);
		$this->addColumn('SEARCHLISTINGID', 'SearchListingID', 'INTEGER', false, null, null);
		$this->addColumn('TESTIMONIALSUBJECT', 'TestimonialSubject', 'VARCHAR', false, 255, null);
		$this->addColumn('TESTIMONIALTEXT', 'TestimonialText', 'LONGVARCHAR', false, null, null);
		$this->addColumn('ISAPPROVED', 'IsApproved', 'TINYINT', false, null, 0);
		$this->addColumn('ISREJECTED', 'IsRejected', 'TINYINT', false, null, 0);
		$this->addColumn('TESTIMONIALDATE', 'TestimonialDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('STARS', 'Stars', 'DECIMAL', false, 5, null);
		$this->addColumn('FEEDIMAGE', 'FeedImage', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearchlistingtestimonialTableMap
