<?php



/**
 * This class defines the structure of the 'tblCD2' table.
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
class Tblcd2TableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.Tblcd2TableMap';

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
		$this->setName('tblCD2');
		$this->setPhpName('Tblcd2');
		$this->setClassname('Tblcd2');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CD2ID', 'CD2ID', 'INTEGER', true, null, null);
		$this->addColumn('CD1ID', 'CD1ID', 'INTEGER', false, null, null);
		$this->addColumn('CD2DATA', 'CD2Data', 'BLOB', false, null, null);
		$this->addColumn('CRYPTDATAID', 'CryptDataID', 'INTEGER', false, null, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // Tblcd2TableMap
