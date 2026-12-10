<?php



/**
 * This class defines the structure of the 'tblTroubleTickets' table.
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
class TbltroubleticketsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TbltroubleticketsTableMap';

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
		$this->setName('tblTroubleTickets');
		$this->setPhpName('Tbltroubletickets');
		$this->setClassname('Tbltroubletickets');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('TROUBLETICKETID', 'TroubleTicketID', 'INTEGER', true, null, null);
		$this->addColumn('USERID', 'UserID', 'INTEGER', false, null, null);
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('TICKETMESSAGE', 'TicketMessage', 'LONGVARCHAR', false, null, null);
		$this->addColumn('TICKETDATE', 'TicketDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('TICKETSTATUS', 'TicketStatus', 'VARCHAR', false, 45, '\'Active\'');
		$this->addColumn('TICKETREPLY', 'TicketReply', 'LONGVARCHAR', false, null, null);
		$this->addColumn('REPLYBY', 'ReplyBy', 'INTEGER', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TbltroubleticketsTableMap
