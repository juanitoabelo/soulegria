<?php



/**
 * This class defines the structure of the 'tblSearchTopicGroups' table.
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
class TblsearchtopicgroupsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchtopicgroupsTableMap';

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
		$this->setName('tblSearchTopicGroups');
		$this->setPhpName('Tblsearchtopicgroups');
		$this->setClassname('Tblsearchtopicgroups');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('TOPICGROUPID', 'TopicGroupID', 'INTEGER', true, null, null);
		$this->addColumn('GROUPNAME', 'GroupName', 'VARCHAR', false, 255, null);
		$this->addColumn('GROUPDESC', 'GroupDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('USERID', 'UserID', 'INTEGER', false, null, null);
		$this->addColumn('FEEDIMAGE', 'FeedImage', 'VARCHAR', false, 255, null);
		$this->addColumn('DOMAINKEY', 'DomainKey', 'VARCHAR', false, 255, null);
		$this->addColumn('SECTION2', 'Section2', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SECTION3', 'Section3', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SECTION4', 'Section4', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SECTION5', 'Section5', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SEARCHCATEGORYID', 'SearchCategoryID', 'INTEGER', false, null, null);
		$this->addColumn('POSTDATE', 'PostDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('MODDATE', 'ModDate', 'TIMESTAMP', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearchtopicgroupsTableMap
