<?php



/**
 * This class defines the structure of the 'tblExportBatch' table.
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
class TblexportbatchTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblexportbatchTableMap';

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
		$this->setName('tblExportBatch');
		$this->setPhpName('Tblexportbatch');
		$this->setClassname('Tblexportbatch');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('EXPORTBATCHID', 'ExportBatchID', 'INTEGER', true, null, null);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('CREATEDBY', 'CreatedBy', 'INTEGER', false, null, null);
		$this->addColumn('SENTTO', 'SentTo', 'VARCHAR', false, 255, null);
		$this->addColumn('EXPORTCOUNT', 'ExportCount', 'VARCHAR', false, 45, null);
		$this->addColumn('EXPORTTYPE', 'ExportType', 'VARCHAR', false, 45, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblexportbatchTableMap
