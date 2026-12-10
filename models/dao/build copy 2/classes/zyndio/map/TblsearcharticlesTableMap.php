<?php



/**
 * This class defines the structure of the 'tblSearchArticles' table.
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
class TblsearcharticlesTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearcharticlesTableMap';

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
		$this->setName('tblSearchArticles');
		$this->setPhpName('Tblsearcharticles');
		$this->setClassname('Tblsearcharticles');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('SEARCHARTICLEID', 'SearchArticleID', 'INTEGER', true, null, null);
		$this->addColumn('SEARCHLISTINGID', 'SearchListingID', 'INTEGER', false, null, null);
		$this->addColumn('USERID', 'UserID', 'INTEGER', false, null, null);
		$this->addColumn('ISAPPROVED', 'IsApproved', 'TINYINT', false, null, 0);
		$this->addColumn('ISREJECTED', 'IsRejected', 'TINYINT', false, null, 0);
		$this->addColumn('REVIEWEDBY', 'ReviewedBy', 'INTEGER', false, null, null);
		$this->addColumn('REVIEWEDDATE', 'ReviewedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('POSTDATE', 'PostDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('ARTICLETITLE', 'ArticleTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('ARTICLETEXT', 'ArticleText', 'LONGVARCHAR', false, null, null);
		$this->addColumn('DOMAINKEY', 'DomainKey', 'VARCHAR', false, 255, null);
		$this->addColumn('TAGS', 'Tags', 'VARCHAR', false, 255, null);
		$this->addColumn('FEEDIMAGE', 'FeedImage', 'VARCHAR', false, 255, null);
		$this->addColumn('FEEDQUOTE', 'FeedQuote', 'VARCHAR', false, 255, null);
		$this->addColumn('ARTICLEFEEDBACK', 'ArticleFeedback', 'LONGVARCHAR', false, null, null);
		$this->addColumn('METADESC', 'MetaDesc', 'VARCHAR', false, 255, null);
		$this->addColumn('PAGE2', 'Page2', 'LONGVARCHAR', false, null, null);
		$this->addColumn('CANON', 'Canon', 'VARCHAR', false, 255, null);
		$this->addColumn('GUID', 'GUID', 'VARCHAR', false, 255, null);
		$this->addColumn('ISAPPLIED', 'IsApplied', 'TINYINT', false, null, 0);
		$this->addColumn('MODDATE', 'ModDate', 'TIMESTAMP', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearcharticlesTableMap
