<?php



/**
 * This class defines the structure of the 'tblMerchantRating' table.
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
class TblmerchantratingTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblmerchantratingTableMap';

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
		$this->setName('tblMerchantRating');
		$this->setPhpName('Tblmerchantrating');
		$this->setClassname('Tblmerchantrating');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('MERCHANTRATINGID', 'MerchantRatingID', 'INTEGER', true, null, null);
		$this->addColumn('RATINGNAME', 'RatingName', 'VARCHAR', false, 155, null);
		$this->addColumn('LOADPERCENT', 'LoadPercent', 'INTEGER', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblmerchantratingTableMap
