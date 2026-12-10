<?php



/**
 * This class defines the structure of the 'tblSearchListingCredentials' table.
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
class TblsearchlistingcredentialsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchlistingcredentialsTableMap';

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
		$this->setName('tblSearchListingCredentials');
		$this->setPhpName('Tblsearchlistingcredentials');
		$this->setClassname('Tblsearchlistingcredentials');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('CREDENTIALID', 'CredentialID', 'INTEGER', true, null, null);
		$this->addColumn('SEARCHLISTINGID', 'SearchListingID', 'INTEGER', false, null, null);
		$this->addColumn('CREDENTIALTYPE', 'CredentialType', 'VARCHAR', false, 255, null);
		$this->addColumn('LICENSENUMBER', 'LicenseNumber', 'VARCHAR', false, 100, null);
		$this->addColumn('LICENSESTATE', 'LicenseState', 'VARCHAR', false, 100, null);
		$this->addColumn('LICENSEEXPIRE', 'LicenseExpire', 'TIMESTAMP', false, null, null);
		$this->addColumn('INSTITUTION', 'Institution', 'VARCHAR', false, 255, null);
		$this->addColumn('LICENSEDATE', 'LicenseDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('YEARSINBUSINESS', 'YearsInBusiness', 'VARCHAR', false, 50, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearchlistingcredentialsTableMap
