<?php



/**
 * This class defines the structure of the 'tblWebhooks' table.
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
class TblwebhooksTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblwebhooksTableMap';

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
		$this->setName('tblWebhooks');
		$this->setPhpName('Tblwebhooks');
		$this->setClassname('Tblwebhooks');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('WEBHOOKID', 'WebhookID', 'INTEGER', true, null, null);
		$this->addColumn('WEBHOOKDUMP', 'WebhookDump', 'LONGVARCHAR', false, null, null);
		$this->addColumn('ISFULFILLED', 'IsFulfilled', 'TINYINT', false, null, 0);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('FULFILLDATE', 'FulfillDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('WEBHOOKTYPE', 'WebhookType', 'VARCHAR', false, 255, null);
		$this->addColumn('HOOKDATA1', 'HookData1', 'VARCHAR', false, 255, null);
		$this->addColumn('HOOKDATA2', 'HookData2', 'VARCHAR', false, 255, null);
		$this->addColumn('HOOKDATA3', 'HookData3', 'VARCHAR', false, 255, null);
		$this->addColumn('HOOKDATA4', 'HookData4', 'VARCHAR', false, 255, null);
		$this->addColumn('HOOKDATA5', 'HookData5', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblwebhooksTableMap
