<?php



/**
 * This class defines the structure of the 'tblExportBatchItems' table.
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
class TblexportbatchitemsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblexportbatchitemsTableMap';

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
		$this->setName('tblExportBatchItems');
		$this->setPhpName('Tblexportbatchitems');
		$this->setClassname('Tblexportbatchitems');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('EXPORTBATCHITEMID', 'ExportBatchItemID', 'INTEGER', true, null, null);
		$this->addColumn('EXPORTBATCHID', 'ExportBatchID', 'INTEGER', false, null, null);
		$this->addColumn('LEADID', 'LeadID', 'INTEGER', false, null, 0);
		$this->addColumn('CLIENTID', 'ClientID', 'INTEGER', false, null, 0);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblexportbatchitemsTableMap
