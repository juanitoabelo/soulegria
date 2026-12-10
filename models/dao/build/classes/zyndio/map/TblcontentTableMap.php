<?php



/**
 * This class defines the structure of the 'tblContent' table.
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
class TblcontentTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblcontentTableMap';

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
		$this->setName('tblContent');
		$this->setPhpName('Tblcontent');
		$this->setClassname('Tblcontent');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CONTENTID', 'ContentID', 'INTEGER', true, null, null);
		$this->addColumn('ENTEREDBY', 'EnteredBy', 'INTEGER', false, null, null);
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('ASSIGNEDTO', 'AssignedTo', 'INTEGER', false, null, null);
		$this->addColumn('COMPLETEDDATE', 'CompletedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('MATCHUSERID', 'MatchUserID', 'INTEGER', false, null, null);
		$this->addColumn('ISSUBMITTED', 'IsSubmitted', 'TINYINT', false, null, 0);
		$this->addColumn('CONTENTTYPE', 'ContentType', 'VARCHAR', false, 255, null);
		$this->addColumn('CONTENTTITLE', 'ContentTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('FRONTENDURL', 'FrontEndURL', 'VARCHAR', false, 255, null);
		$this->addColumn('BACKENDURL', 'BackEndURL', 'VARCHAR', false, 255, null);
		$this->addColumn('STATUS', 'Status', 'VARCHAR', false, 255, null);
		$this->addColumn('ENTEREDDATE', 'EnteredDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('CONTENTMANAGERNOTES', 'ContentManagerNotes', 'LONGVARCHAR', false, null, null);
		$this->addColumn('CONTENTWRITERNOTES', 'ContentWriterNotes', 'LONGVARCHAR', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblcontentTableMap
