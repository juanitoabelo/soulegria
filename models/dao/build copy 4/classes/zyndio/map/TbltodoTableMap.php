<?php



/**
 * This class defines the structure of the 'tblToDo' table.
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
class TbltodoTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TbltodoTableMap';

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
		$this->setName('tblToDo');
		$this->setPhpName('Tbltodo');
		$this->setClassname('Tbltodo');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('TODOID', 'ToDoID', 'INTEGER', true, null, null);
		$this->addColumn('USERID', 'UserID', 'INTEGER', false, null, null);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('REMINDERDATE', 'ReminderDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('FINISHEDDATE', 'FinishedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('TODOTEXT', 'ToDoText', 'LONGVARCHAR', false, null, null);
		$this->addColumn('STATUS', 'Status', 'VARCHAR', false, 45, null);
		$this->addColumn('CLIENTID', 'ClientID', 'INTEGER', false, null, null);
		$this->addColumn('LEADID', 'LeadID', 'INTEGER', false, null, null);
		$this->addColumn('ISREAD', 'IsRead', 'TINYINT', false, 1, 0);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TbltodoTableMap
