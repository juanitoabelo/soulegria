<?php



/**
 * This class defines the structure of the 'tblSearchListingStaff' table.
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
class TblsearchlistingstaffTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchlistingstaffTableMap';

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
		$this->setName('tblSearchListingStaff');
		$this->setPhpName('Tblsearchlistingstaff');
		$this->setClassname('Tblsearchlistingstaff');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('STAFFID', 'StaffID', 'INTEGER', true, null, null);
		$this->addColumn('SEARCHLISTINGID', 'SearchListingID', 'INTEGER', false, 10, null);
		$this->addColumn('USERID', 'UserID', 'INTEGER', false, 10, null);
		$this->addColumn('STAFFNAME', 'StaffName', 'VARCHAR', false, 255, null);
		$this->addColumn('STAFFTITLE', 'StaffTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('STAFFBIO', 'StaffBio', 'LONGVARCHAR', false, null, null);
		$this->addColumn('STAFFIMAGE', 'StaffImage', 'VARCHAR', false, 255, null);
		$this->addColumn('PRIORITY', 'Priority', 'INTEGER', false, 11, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearchlistingstaffTableMap
