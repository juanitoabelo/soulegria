<?php



/**
 * This class defines the structure of the 'tblCryptData' table.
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
class TblcryptdataTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblcryptdataTableMap';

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
		$this->setName('tblCryptData');
		$this->setPhpName('Tblcryptdata');
		$this->setClassname('Tblcryptdata');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CRYPTDATAID', 'CryptDataID', 'INTEGER', true, null, null);
		$this->addColumn('CRYPTKEY', 'CryptKey', 'BLOB', false, null, null);
		$this->addColumn('MASTERCRYPTKEYID', 'MasterCryptKeyID', 'INTEGER', false, null, null);
		$this->addColumn('CRYPTKEYSTATUS', 'CryptKeyStatus', 'VARCHAR', false, 45, '\'Active\'');
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblcryptdataTableMap
