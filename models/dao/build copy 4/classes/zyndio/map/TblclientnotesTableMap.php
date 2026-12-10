<?php



/**
 * This class defines the structure of the 'tblClientNotes' table.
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
class TblclientnotesTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblclientnotesTableMap';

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
		$this->setName('tblClientNotes');
		$this->setPhpName('Tblclientnotes');
		$this->setClassname('Tblclientnotes');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CLIENTNOTEID', 'ClientNoteID', 'INTEGER', true, null, null);
		$this->addColumn('CLIENTID', 'ClientID', 'INTEGER', false, null, null);
		$this->addColumn('ENTEREDBY', 'EnteredBy', 'INTEGER', false, null, null);
		$this->addColumn('ENTEREDDATE', 'EnteredDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('NOTETEXT', 'NoteText', 'LONGVARCHAR', false, null, null);
		$this->addColumn('NOTETYPE', 'NoteType', 'INTEGER', false, null, null);
		$this->addColumn('NOTESTATUS', 'NoteStatus', 'VARCHAR', false, 45, null);
		$this->addColumn('STATUSDATE', 'StatusDate', 'TIMESTAMP', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblclientnotesTableMap
