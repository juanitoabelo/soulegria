<?php



/**
 * This class defines the structure of the 'tblSearchTopics' table.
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
class TblsearchtopicsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchtopicsTableMap';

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
		$this->setName('tblSearchTopics');
		$this->setPhpName('Tblsearchtopics');
		$this->setClassname('Tblsearchtopics');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('SEARCHTOPICID', 'SearchTopicID', 'INTEGER', true, null, null);
		$this->addColumn('TOPICNAME', 'TopicName', 'VARCHAR', false, 255, null);
		$this->addColumn('TOPICDESC', 'TopicDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('TOPICGROUP', 'TopicGroup', 'INTEGER', false, null, 0);
		$this->addColumn('USERID', 'UserID', 'INTEGER', false, null, null);
		$this->addColumn('FEEDIMAGE', 'FeedImage', 'VARCHAR', false, 255, null);
		$this->addColumn('ISSECTION1', 'IsSection1', 'TINYINT', false, null, 0);
		$this->addColumn('ISSECTION2', 'IsSection2', 'TINYINT', false, null, 0);
		$this->addColumn('ISSECTION3', 'IsSection3', 'TINYINT', false, null, 0);
		$this->addColumn('ISSECTION4', 'IsSection4', 'TINYINT', false, null, 0);
		$this->addColumn('ISSECTION5', 'IsSection5', 'TINYINT', false, null, 0);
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

} // TblsearchtopicsTableMap
