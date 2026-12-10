<?php



/**
 * This class defines the structure of the 'tblPages' table.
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
class TblpagesTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblpagesTableMap';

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
		$this->setName('tblPages');
		$this->setPhpName('Tblpages');
		$this->setClassname('Tblpages');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('PAGEID', 'PageID', 'INTEGER', true, null, null);
		$this->addColumn('DOMAINKEY', 'DomainKey', 'VARCHAR', false, 255, null);
		$this->addColumn('PAGETITLE', 'PageTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('METADESC', 'MetaDesc', 'VARCHAR', false, 255, null);
		$this->addColumn('OTHERTAGS', 'OtherTags', 'LONGVARCHAR', false, null, null);
		$this->addColumn('PAGEHTML', 'PageHTML', 'LONGVARCHAR', false, null, null);
		$this->addColumn('PAGESTATUS', 'PageStatus', 'VARCHAR', false, 255, '\'Active\'');
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('MODIFIEDDATE', 'ModifiedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('CREATEDBY', 'CreatedBy', 'INTEGER', false, 10, null);
		$this->addColumn('LAYOUT', 'Layout', 'VARCHAR', false, 255, null);
		$this->addColumn('HEADTEXT1', 'HeadText1', 'VARCHAR', false, 255, null);
		$this->addColumn('HEADTEXT2', 'HeadText2', 'VARCHAR', false, 255, null);
		$this->addColumn('HEADIMAGE', 'HeadImage', 'VARCHAR', false, 255, null);
		$this->addColumn('RIGHTCONTENT', 'RightContent', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK1', 'Block1', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK2', 'Block2', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK3', 'Block3', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK4', 'Block4', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK5', 'Block5', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK6', 'Block6', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK7', 'Block7', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK8', 'Block8', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK9', 'Block9', 'LONGVARCHAR', false, null, null);
		$this->addColumn('BLOCK10', 'Block10', 'LONGVARCHAR', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblpagesTableMap
