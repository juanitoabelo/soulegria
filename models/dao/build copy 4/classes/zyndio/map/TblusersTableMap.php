<?php



/**
 * This class defines the structure of the 'tblUsers' table.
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
class TblusersTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblusersTableMap';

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
		$this->setName('tblUsers');
		$this->setPhpName('Tblusers');
		$this->setClassname('Tblusers');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('USERID', 'UserID', 'INTEGER', true, null, null);
		$this->addColumn('EMAILADDRESS', 'EmailAddress', 'VARCHAR', false, 255, null);
		$this->addColumn('MYPASSWORD', 'MyPassword', 'VARCHAR', false, 255, null);
		$this->addColumn('FIRSTNAME', 'FirstName', 'VARCHAR', false, 45, null);
		$this->addColumn('LASTNAME', 'LastName', 'VARCHAR', false, 45, null);
		$this->addColumn('DEPARTMENT', 'Department', 'INTEGER', false, null, null);
		$this->addColumn('USERSTATUS', 'UserStatus', 'VARCHAR', false, 45, '\'Active\'');
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('USERTYPE', 'UserType', 'INTEGER', false, null, null);
		$this->addColumn('ISCLOSER', 'IsCloser', 'TINYINT', false, null, 0);
		$this->addColumn('ISREP', 'IsRep', 'TINYINT', false, null, 0);
		$this->addColumn('AUTHORURL', 'AuthorURL', 'VARCHAR', false, 255, null);
		$this->addColumn('FACEBOOKURL', 'FacebookURL', 'VARCHAR', false, 255, null);
		$this->addColumn('GPLUSURL', 'GPlusURL', 'VARCHAR', false, 255, null);
		$this->addColumn('TWITTERURL', 'TwitterURL', 'VARCHAR', false, 255, null);
		$this->addColumn('IMAGEURL', 'ImageURL', 'VARCHAR', false, 255, null);
		$this->addColumn('AUTHORBIO', 'AuthorBio', 'LONGVARCHAR', false, null, null);
		$this->addColumn('CRMID', 'CRMID', 'INTEGER', false, null, null);
		$this->addColumn('LINKEDURL', 'LinkedURL', 'VARCHAR', false, 255, null);
		$this->addColumn('INSTAURL', 'InstaURL', 'VARCHAR', false, 255, null);
		$this->addColumn('CLIENTID', 'ClientID', 'INTEGER', false, null, null);
		$this->addColumn('STAFFPAGE', 'StaffPage', 'TINYINT', false, null, 0);
		$this->addColumn('JOBTITLE', 'JobTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('PHONE', 'Phone', 'VARCHAR', false, 45, null);
		$this->addColumn('VIDEOURL', 'VideoURL', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblusersTableMap
