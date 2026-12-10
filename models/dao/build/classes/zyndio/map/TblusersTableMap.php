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
		$this->addColumn('ALTERNATENAME', 'AlternateName', 'VARCHAR', false, 255, null);
		$this->addColumn('USEALTERNATENAME', 'UseAlternateName', 'TINYINT', false, null, 0);
		$this->addColumn('EMAILADDRESS2', 'EmailAddress2', 'VARCHAR', false, 255, null);
		$this->addColumn('DEPARTMENT2', 'Department2', 'INTEGER', false, null, null);
		$this->addColumn('PROFILEIMAGE1', 'ProfileImage1', 'VARCHAR', false, 255, null);
		$this->addColumn('PROFILEIMAGE2', 'ProfileImage2', 'VARCHAR', false, 255, null);
		$this->addColumn('PROFILEIMAGE3', 'ProfileImage3', 'VARCHAR', false, 255, null);
		$this->addColumn('PINTERESTURL', 'PinterestURL', 'VARCHAR', false, 255, null);
		$this->addColumn('SUMMARY', 'Summary', 'VARCHAR', false, 255, null);
		$this->addColumn('UNDERGRADDEGREE', 'UnderGradDegree', 'VARCHAR', false, 255, null);
		$this->addColumn('UNDERGRADINSTITUTE', 'UnderGradInstitute', 'VARCHAR', false, 255, null);
		$this->addColumn('POSTGRADDEGREE', 'PostGradDegree', 'VARCHAR', false, 255, null);
		$this->addColumn('POSTGRADINSTITUTE', 'PostGradInstitute', 'VARCHAR', false, 255, null);
		$this->addColumn('DOCTORATEDEGREE', 'DoctorateDegree', 'VARCHAR', false, 255, null);
		$this->addColumn('DOCTORATEINSTITUTE', 'DoctorateInstitute', 'VARCHAR', false, 255, null);
		$this->addColumn('HONORIFICPREFIX', 'HonorificPrefix', 'VARCHAR', false, 255, null);
		$this->addColumn('HONORIFICSUFFIX', 'HonorificSuffix', 'VARCHAR', false, 255, null);
		$this->addColumn('MEMBERSHIP', 'Membership', 'VARCHAR', false, 255, null);
		$this->addColumn('SPECIALTY', 'Specialty', 'LONGVARCHAR', false, null, null);
		$this->addColumn('TESTIMONIAL', 'Testimonial', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SORT', 'Sort', 'INTEGER', false, null, 0);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblusersTableMap
