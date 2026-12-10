<?php


/**
 * Base static class for performing query and update operations on the 'tblUsers' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblusersPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblUsers';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblusers';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblusers';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblusersTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 46;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the USERID field */
	const USERID = 'tblUsers.USERID';

	/** the column name for the EMAILADDRESS field */
	const EMAILADDRESS = 'tblUsers.EMAILADDRESS';

	/** the column name for the MYPASSWORD field */
	const MYPASSWORD = 'tblUsers.MYPASSWORD';

	/** the column name for the FIRSTNAME field */
	const FIRSTNAME = 'tblUsers.FIRSTNAME';

	/** the column name for the LASTNAME field */
	const LASTNAME = 'tblUsers.LASTNAME';

	/** the column name for the DEPARTMENT field */
	const DEPARTMENT = 'tblUsers.DEPARTMENT';

	/** the column name for the USERSTATUS field */
	const USERSTATUS = 'tblUsers.USERSTATUS';

	/** the column name for the COMPANYID field */
	const COMPANYID = 'tblUsers.COMPANYID';

	/** the column name for the USERTYPE field */
	const USERTYPE = 'tblUsers.USERTYPE';

	/** the column name for the ISCLOSER field */
	const ISCLOSER = 'tblUsers.ISCLOSER';

	/** the column name for the ISREP field */
	const ISREP = 'tblUsers.ISREP';

	/** the column name for the AUTHORURL field */
	const AUTHORURL = 'tblUsers.AUTHORURL';

	/** the column name for the FACEBOOKURL field */
	const FACEBOOKURL = 'tblUsers.FACEBOOKURL';

	/** the column name for the GPLUSURL field */
	const GPLUSURL = 'tblUsers.GPLUSURL';

	/** the column name for the TWITTERURL field */
	const TWITTERURL = 'tblUsers.TWITTERURL';

	/** the column name for the IMAGEURL field */
	const IMAGEURL = 'tblUsers.IMAGEURL';

	/** the column name for the AUTHORBIO field */
	const AUTHORBIO = 'tblUsers.AUTHORBIO';

	/** the column name for the CRMID field */
	const CRMID = 'tblUsers.CRMID';

	/** the column name for the LINKEDURL field */
	const LINKEDURL = 'tblUsers.LINKEDURL';

	/** the column name for the INSTAURL field */
	const INSTAURL = 'tblUsers.INSTAURL';

	/** the column name for the CLIENTID field */
	const CLIENTID = 'tblUsers.CLIENTID';

	/** the column name for the STAFFPAGE field */
	const STAFFPAGE = 'tblUsers.STAFFPAGE';

	/** the column name for the JOBTITLE field */
	const JOBTITLE = 'tblUsers.JOBTITLE';

	/** the column name for the PHONE field */
	const PHONE = 'tblUsers.PHONE';

	/** the column name for the VIDEOURL field */
	const VIDEOURL = 'tblUsers.VIDEOURL';

	/** the column name for the ALTERNATENAME field */
	const ALTERNATENAME = 'tblUsers.ALTERNATENAME';

	/** the column name for the USEALTERNATENAME field */
	const USEALTERNATENAME = 'tblUsers.USEALTERNATENAME';

	/** the column name for the EMAILADDRESS2 field */
	const EMAILADDRESS2 = 'tblUsers.EMAILADDRESS2';

	/** the column name for the DEPARTMENT2 field */
	const DEPARTMENT2 = 'tblUsers.DEPARTMENT2';

	/** the column name for the PROFILEIMAGE1 field */
	const PROFILEIMAGE1 = 'tblUsers.PROFILEIMAGE1';

	/** the column name for the PROFILEIMAGE2 field */
	const PROFILEIMAGE2 = 'tblUsers.PROFILEIMAGE2';

	/** the column name for the PROFILEIMAGE3 field */
	const PROFILEIMAGE3 = 'tblUsers.PROFILEIMAGE3';

	/** the column name for the PINTERESTURL field */
	const PINTERESTURL = 'tblUsers.PINTERESTURL';

	/** the column name for the SUMMARY field */
	const SUMMARY = 'tblUsers.SUMMARY';

	/** the column name for the UNDERGRADDEGREE field */
	const UNDERGRADDEGREE = 'tblUsers.UNDERGRADDEGREE';

	/** the column name for the UNDERGRADINSTITUTE field */
	const UNDERGRADINSTITUTE = 'tblUsers.UNDERGRADINSTITUTE';

	/** the column name for the POSTGRADDEGREE field */
	const POSTGRADDEGREE = 'tblUsers.POSTGRADDEGREE';

	/** the column name for the POSTGRADINSTITUTE field */
	const POSTGRADINSTITUTE = 'tblUsers.POSTGRADINSTITUTE';

	/** the column name for the DOCTORATEDEGREE field */
	const DOCTORATEDEGREE = 'tblUsers.DOCTORATEDEGREE';

	/** the column name for the DOCTORATEINSTITUTE field */
	const DOCTORATEINSTITUTE = 'tblUsers.DOCTORATEINSTITUTE';

	/** the column name for the HONORIFICPREFIX field */
	const HONORIFICPREFIX = 'tblUsers.HONORIFICPREFIX';

	/** the column name for the HONORIFICSUFFIX field */
	const HONORIFICSUFFIX = 'tblUsers.HONORIFICSUFFIX';

	/** the column name for the MEMBERSHIP field */
	const MEMBERSHIP = 'tblUsers.MEMBERSHIP';

	/** the column name for the SPECIALTY field */
	const SPECIALTY = 'tblUsers.SPECIALTY';

	/** the column name for the TESTIMONIAL field */
	const TESTIMONIAL = 'tblUsers.TESTIMONIAL';

	/** the column name for the SORT field */
	const SORT = 'tblUsers.SORT';

	/**
	 * An identiy map to hold any loaded instances of Tblusers objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblusers[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('UserID', 'EmailAddress', 'MyPassword', 'FirstName', 'LastName', 'Department', 'UserStatus', 'CompanyID', 'UserType', 'IsCloser', 'IsRep', 'AuthorURL', 'FacebookURL', 'GPlusURL', 'TwitterURL', 'ImageURL', 'AuthorBio', 'CRMID', 'LinkedURL', 'InstaURL', 'ClientID', 'StaffPage', 'JobTitle', 'Phone', 'VideoURL', 'AlternateName', 'UseAlternateName', 'EmailAddress2', 'Department2', 'ProfileImage1', 'ProfileImage2', 'ProfileImage3', 'PinterestURL', 'Summary', 'UnderGradDegree', 'UnderGradInstitute', 'PostGradDegree', 'PostGradInstitute', 'DoctorateDegree', 'DoctorateInstitute', 'HonorificPrefix', 'HonorificSuffix', 'Membership', 'Specialty', 'Testimonial', 'Sort', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('userID', 'emailAddress', 'myPassword', 'firstName', 'lastName', 'department', 'userStatus', 'companyID', 'userType', 'isCloser', 'isRep', 'authorURL', 'facebookURL', 'gPlusURL', 'twitterURL', 'imageURL', 'authorBio', 'cRMID', 'linkedURL', 'instaURL', 'clientID', 'staffPage', 'jobTitle', 'phone', 'videoURL', 'alternateName', 'useAlternateName', 'emailAddress2', 'department2', 'profileImage1', 'profileImage2', 'profileImage3', 'pinterestURL', 'summary', 'underGradDegree', 'underGradInstitute', 'postGradDegree', 'postGradInstitute', 'doctorateDegree', 'doctorateInstitute', 'honorificPrefix', 'honorificSuffix', 'membership', 'specialty', 'testimonial', 'sort', ),
		BasePeer::TYPE_COLNAME => array (self::USERID, self::EMAILADDRESS, self::MYPASSWORD, self::FIRSTNAME, self::LASTNAME, self::DEPARTMENT, self::USERSTATUS, self::COMPANYID, self::USERTYPE, self::ISCLOSER, self::ISREP, self::AUTHORURL, self::FACEBOOKURL, self::GPLUSURL, self::TWITTERURL, self::IMAGEURL, self::AUTHORBIO, self::CRMID, self::LINKEDURL, self::INSTAURL, self::CLIENTID, self::STAFFPAGE, self::JOBTITLE, self::PHONE, self::VIDEOURL, self::ALTERNATENAME, self::USEALTERNATENAME, self::EMAILADDRESS2, self::DEPARTMENT2, self::PROFILEIMAGE1, self::PROFILEIMAGE2, self::PROFILEIMAGE3, self::PINTERESTURL, self::SUMMARY, self::UNDERGRADDEGREE, self::UNDERGRADINSTITUTE, self::POSTGRADDEGREE, self::POSTGRADINSTITUTE, self::DOCTORATEDEGREE, self::DOCTORATEINSTITUTE, self::HONORIFICPREFIX, self::HONORIFICSUFFIX, self::MEMBERSHIP, self::SPECIALTY, self::TESTIMONIAL, self::SORT, ),
		BasePeer::TYPE_RAW_COLNAME => array ('USERID', 'EMAILADDRESS', 'MYPASSWORD', 'FIRSTNAME', 'LASTNAME', 'DEPARTMENT', 'USERSTATUS', 'COMPANYID', 'USERTYPE', 'ISCLOSER', 'ISREP', 'AUTHORURL', 'FACEBOOKURL', 'GPLUSURL', 'TWITTERURL', 'IMAGEURL', 'AUTHORBIO', 'CRMID', 'LINKEDURL', 'INSTAURL', 'CLIENTID', 'STAFFPAGE', 'JOBTITLE', 'PHONE', 'VIDEOURL', 'ALTERNATENAME', 'USEALTERNATENAME', 'EMAILADDRESS2', 'DEPARTMENT2', 'PROFILEIMAGE1', 'PROFILEIMAGE2', 'PROFILEIMAGE3', 'PINTERESTURL', 'SUMMARY', 'UNDERGRADDEGREE', 'UNDERGRADINSTITUTE', 'POSTGRADDEGREE', 'POSTGRADINSTITUTE', 'DOCTORATEDEGREE', 'DOCTORATEINSTITUTE', 'HONORIFICPREFIX', 'HONORIFICSUFFIX', 'MEMBERSHIP', 'SPECIALTY', 'TESTIMONIAL', 'SORT', ),
		BasePeer::TYPE_FIELDNAME => array ('UserID', 'EmailAddress', 'MyPassword', 'FirstName', 'LastName', 'Department', 'UserStatus', 'CompanyID', 'UserType', 'IsCloser', 'IsRep', 'AuthorURL', 'FacebookURL', 'GPlusURL', 'TwitterURL', 'ImageURL', 'AuthorBio', 'CRMID', 'LinkedURL', 'InstaURL', 'ClientID', 'StaffPage', 'JobTitle', 'Phone', 'VideoURL', 'AlternateName', 'UseAlternateName', 'EmailAddress2', 'Department2', 'ProfileImage1', 'ProfileImage2', 'ProfileImage3', 'PinterestURL', 'Summary', 'UnderGradDegree', 'UnderGradInstitute', 'PostGradDegree', 'PostGradInstitute', 'DoctorateDegree', 'DoctorateInstitute', 'HonorificPrefix', 'HonorificSuffix', 'Membership', 'Specialty', 'Testimonial', 'Sort', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('UserID' => 0, 'EmailAddress' => 1, 'MyPassword' => 2, 'FirstName' => 3, 'LastName' => 4, 'Department' => 5, 'UserStatus' => 6, 'CompanyID' => 7, 'UserType' => 8, 'IsCloser' => 9, 'IsRep' => 10, 'AuthorURL' => 11, 'FacebookURL' => 12, 'GPlusURL' => 13, 'TwitterURL' => 14, 'ImageURL' => 15, 'AuthorBio' => 16, 'CRMID' => 17, 'LinkedURL' => 18, 'InstaURL' => 19, 'ClientID' => 20, 'StaffPage' => 21, 'JobTitle' => 22, 'Phone' => 23, 'VideoURL' => 24, 'AlternateName' => 25, 'UseAlternateName' => 26, 'EmailAddress2' => 27, 'Department2' => 28, 'ProfileImage1' => 29, 'ProfileImage2' => 30, 'ProfileImage3' => 31, 'PinterestURL' => 32, 'Summary' => 33, 'UnderGradDegree' => 34, 'UnderGradInstitute' => 35, 'PostGradDegree' => 36, 'PostGradInstitute' => 37, 'DoctorateDegree' => 38, 'DoctorateInstitute' => 39, 'HonorificPrefix' => 40, 'HonorificSuffix' => 41, 'Membership' => 42, 'Specialty' => 43, 'Testimonial' => 44, 'Sort' => 45, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('userID' => 0, 'emailAddress' => 1, 'myPassword' => 2, 'firstName' => 3, 'lastName' => 4, 'department' => 5, 'userStatus' => 6, 'companyID' => 7, 'userType' => 8, 'isCloser' => 9, 'isRep' => 10, 'authorURL' => 11, 'facebookURL' => 12, 'gPlusURL' => 13, 'twitterURL' => 14, 'imageURL' => 15, 'authorBio' => 16, 'cRMID' => 17, 'linkedURL' => 18, 'instaURL' => 19, 'clientID' => 20, 'staffPage' => 21, 'jobTitle' => 22, 'phone' => 23, 'videoURL' => 24, 'alternateName' => 25, 'useAlternateName' => 26, 'emailAddress2' => 27, 'department2' => 28, 'profileImage1' => 29, 'profileImage2' => 30, 'profileImage3' => 31, 'pinterestURL' => 32, 'summary' => 33, 'underGradDegree' => 34, 'underGradInstitute' => 35, 'postGradDegree' => 36, 'postGradInstitute' => 37, 'doctorateDegree' => 38, 'doctorateInstitute' => 39, 'honorificPrefix' => 40, 'honorificSuffix' => 41, 'membership' => 42, 'specialty' => 43, 'testimonial' => 44, 'sort' => 45, ),
		BasePeer::TYPE_COLNAME => array (self::USERID => 0, self::EMAILADDRESS => 1, self::MYPASSWORD => 2, self::FIRSTNAME => 3, self::LASTNAME => 4, self::DEPARTMENT => 5, self::USERSTATUS => 6, self::COMPANYID => 7, self::USERTYPE => 8, self::ISCLOSER => 9, self::ISREP => 10, self::AUTHORURL => 11, self::FACEBOOKURL => 12, self::GPLUSURL => 13, self::TWITTERURL => 14, self::IMAGEURL => 15, self::AUTHORBIO => 16, self::CRMID => 17, self::LINKEDURL => 18, self::INSTAURL => 19, self::CLIENTID => 20, self::STAFFPAGE => 21, self::JOBTITLE => 22, self::PHONE => 23, self::VIDEOURL => 24, self::ALTERNATENAME => 25, self::USEALTERNATENAME => 26, self::EMAILADDRESS2 => 27, self::DEPARTMENT2 => 28, self::PROFILEIMAGE1 => 29, self::PROFILEIMAGE2 => 30, self::PROFILEIMAGE3 => 31, self::PINTERESTURL => 32, self::SUMMARY => 33, self::UNDERGRADDEGREE => 34, self::UNDERGRADINSTITUTE => 35, self::POSTGRADDEGREE => 36, self::POSTGRADINSTITUTE => 37, self::DOCTORATEDEGREE => 38, self::DOCTORATEINSTITUTE => 39, self::HONORIFICPREFIX => 40, self::HONORIFICSUFFIX => 41, self::MEMBERSHIP => 42, self::SPECIALTY => 43, self::TESTIMONIAL => 44, self::SORT => 45, ),
		BasePeer::TYPE_RAW_COLNAME => array ('USERID' => 0, 'EMAILADDRESS' => 1, 'MYPASSWORD' => 2, 'FIRSTNAME' => 3, 'LASTNAME' => 4, 'DEPARTMENT' => 5, 'USERSTATUS' => 6, 'COMPANYID' => 7, 'USERTYPE' => 8, 'ISCLOSER' => 9, 'ISREP' => 10, 'AUTHORURL' => 11, 'FACEBOOKURL' => 12, 'GPLUSURL' => 13, 'TWITTERURL' => 14, 'IMAGEURL' => 15, 'AUTHORBIO' => 16, 'CRMID' => 17, 'LINKEDURL' => 18, 'INSTAURL' => 19, 'CLIENTID' => 20, 'STAFFPAGE' => 21, 'JOBTITLE' => 22, 'PHONE' => 23, 'VIDEOURL' => 24, 'ALTERNATENAME' => 25, 'USEALTERNATENAME' => 26, 'EMAILADDRESS2' => 27, 'DEPARTMENT2' => 28, 'PROFILEIMAGE1' => 29, 'PROFILEIMAGE2' => 30, 'PROFILEIMAGE3' => 31, 'PINTERESTURL' => 32, 'SUMMARY' => 33, 'UNDERGRADDEGREE' => 34, 'UNDERGRADINSTITUTE' => 35, 'POSTGRADDEGREE' => 36, 'POSTGRADINSTITUTE' => 37, 'DOCTORATEDEGREE' => 38, 'DOCTORATEINSTITUTE' => 39, 'HONORIFICPREFIX' => 40, 'HONORIFICSUFFIX' => 41, 'MEMBERSHIP' => 42, 'SPECIALTY' => 43, 'TESTIMONIAL' => 44, 'SORT' => 45, ),
		BasePeer::TYPE_FIELDNAME => array ('UserID' => 0, 'EmailAddress' => 1, 'MyPassword' => 2, 'FirstName' => 3, 'LastName' => 4, 'Department' => 5, 'UserStatus' => 6, 'CompanyID' => 7, 'UserType' => 8, 'IsCloser' => 9, 'IsRep' => 10, 'AuthorURL' => 11, 'FacebookURL' => 12, 'GPlusURL' => 13, 'TwitterURL' => 14, 'ImageURL' => 15, 'AuthorBio' => 16, 'CRMID' => 17, 'LinkedURL' => 18, 'InstaURL' => 19, 'ClientID' => 20, 'StaffPage' => 21, 'JobTitle' => 22, 'Phone' => 23, 'VideoURL' => 24, 'AlternateName' => 25, 'UseAlternateName' => 26, 'EmailAddress2' => 27, 'Department2' => 28, 'ProfileImage1' => 29, 'ProfileImage2' => 30, 'ProfileImage3' => 31, 'PinterestURL' => 32, 'Summary' => 33, 'UnderGradDegree' => 34, 'UnderGradInstitute' => 35, 'PostGradDegree' => 36, 'PostGradInstitute' => 37, 'DoctorateDegree' => 38, 'DoctorateInstitute' => 39, 'HonorificPrefix' => 40, 'HonorificSuffix' => 41, 'Membership' => 42, 'Specialty' => 43, 'Testimonial' => 44, 'Sort' => 45, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, )
	);

	/**
	 * Translates a fieldname to another type
	 *
	 * @param      string $name field name
	 * @param      string $fromType One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                         BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @param      string $toType   One of the class type constants
	 * @return     string translated name of the field.
	 * @throws     PropelException - if the specified name could not be found in the fieldname mappings.
	 */
	static public function translateFieldName($name, $fromType, $toType)
	{
		$toNames = self::getFieldNames($toType);
		$key = isset(self::$fieldKeys[$fromType][$name]) ? self::$fieldKeys[$fromType][$name] : null;
		if ($key === null) {
			throw new PropelException("'$name' could not be found in the field names of type '$fromType'. These are: " . print_r(self::$fieldKeys[$fromType], true));
		}
		return $toNames[$key];
	}

	/**
	 * Returns an array of field names.
	 *
	 * @param      string $type The type of fieldnames to return:
	 *                      One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                      BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @return     array A list of field names
	 */

	static public function getFieldNames($type = BasePeer::TYPE_PHPNAME)
	{
		if (!array_key_exists($type, self::$fieldNames)) {
			throw new PropelException('Method getFieldNames() expects the parameter $type to be one of the class constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME, BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM. ' . $type . ' was given.');
		}
		return self::$fieldNames[$type];
	}

	/**
	 * Convenience method which changes table.column to alias.column.
	 *
	 * Using this method you can maintain SQL abstraction while using column aliases.
	 * <code>
	 *		$c->addAlias("alias1", TablePeer::TABLE_NAME);
	 *		$c->addJoin(TablePeer::alias("alias1", TablePeer::PRIMARY_KEY_COLUMN), TablePeer::PRIMARY_KEY_COLUMN);
	 * </code>
	 * @param      string $alias The alias for the current table.
	 * @param      string $column The column name for current table. (i.e. TblusersPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblusersPeer::TABLE_NAME.'.', $alias.'.', $column);
	}

	/**
	 * Add all the columns needed to create a new object.
	 *
	 * Note: any columns that were marked with lazyLoad="true" in the
	 * XML schema will not be added to the select list and only loaded
	 * on demand.
	 *
	 * @param      Criteria $criteria object containing the columns to add.
	 * @param      string   $alias    optional table alias
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function addSelectColumns(Criteria $criteria, $alias = null)
	{
		if (null === $alias) {
			$criteria->addSelectColumn(TblusersPeer::USERID);
			$criteria->addSelectColumn(TblusersPeer::EMAILADDRESS);
			$criteria->addSelectColumn(TblusersPeer::MYPASSWORD);
			$criteria->addSelectColumn(TblusersPeer::FIRSTNAME);
			$criteria->addSelectColumn(TblusersPeer::LASTNAME);
			$criteria->addSelectColumn(TblusersPeer::DEPARTMENT);
			$criteria->addSelectColumn(TblusersPeer::USERSTATUS);
			$criteria->addSelectColumn(TblusersPeer::COMPANYID);
			$criteria->addSelectColumn(TblusersPeer::USERTYPE);
			$criteria->addSelectColumn(TblusersPeer::ISCLOSER);
			$criteria->addSelectColumn(TblusersPeer::ISREP);
			$criteria->addSelectColumn(TblusersPeer::AUTHORURL);
			$criteria->addSelectColumn(TblusersPeer::FACEBOOKURL);
			$criteria->addSelectColumn(TblusersPeer::GPLUSURL);
			$criteria->addSelectColumn(TblusersPeer::TWITTERURL);
			$criteria->addSelectColumn(TblusersPeer::IMAGEURL);
			$criteria->addSelectColumn(TblusersPeer::AUTHORBIO);
			$criteria->addSelectColumn(TblusersPeer::CRMID);
			$criteria->addSelectColumn(TblusersPeer::LINKEDURL);
			$criteria->addSelectColumn(TblusersPeer::INSTAURL);
			$criteria->addSelectColumn(TblusersPeer::CLIENTID);
			$criteria->addSelectColumn(TblusersPeer::STAFFPAGE);
			$criteria->addSelectColumn(TblusersPeer::JOBTITLE);
			$criteria->addSelectColumn(TblusersPeer::PHONE);
			$criteria->addSelectColumn(TblusersPeer::VIDEOURL);
			$criteria->addSelectColumn(TblusersPeer::ALTERNATENAME);
			$criteria->addSelectColumn(TblusersPeer::USEALTERNATENAME);
			$criteria->addSelectColumn(TblusersPeer::EMAILADDRESS2);
			$criteria->addSelectColumn(TblusersPeer::DEPARTMENT2);
			$criteria->addSelectColumn(TblusersPeer::PROFILEIMAGE1);
			$criteria->addSelectColumn(TblusersPeer::PROFILEIMAGE2);
			$criteria->addSelectColumn(TblusersPeer::PROFILEIMAGE3);
			$criteria->addSelectColumn(TblusersPeer::PINTERESTURL);
			$criteria->addSelectColumn(TblusersPeer::SUMMARY);
			$criteria->addSelectColumn(TblusersPeer::UNDERGRADDEGREE);
			$criteria->addSelectColumn(TblusersPeer::UNDERGRADINSTITUTE);
			$criteria->addSelectColumn(TblusersPeer::POSTGRADDEGREE);
			$criteria->addSelectColumn(TblusersPeer::POSTGRADINSTITUTE);
			$criteria->addSelectColumn(TblusersPeer::DOCTORATEDEGREE);
			$criteria->addSelectColumn(TblusersPeer::DOCTORATEINSTITUTE);
			$criteria->addSelectColumn(TblusersPeer::HONORIFICPREFIX);
			$criteria->addSelectColumn(TblusersPeer::HONORIFICSUFFIX);
			$criteria->addSelectColumn(TblusersPeer::MEMBERSHIP);
			$criteria->addSelectColumn(TblusersPeer::SPECIALTY);
			$criteria->addSelectColumn(TblusersPeer::TESTIMONIAL);
			$criteria->addSelectColumn(TblusersPeer::SORT);
		} else {
			$criteria->addSelectColumn($alias . '.USERID');
			$criteria->addSelectColumn($alias . '.EMAILADDRESS');
			$criteria->addSelectColumn($alias . '.MYPASSWORD');
			$criteria->addSelectColumn($alias . '.FIRSTNAME');
			$criteria->addSelectColumn($alias . '.LASTNAME');
			$criteria->addSelectColumn($alias . '.DEPARTMENT');
			$criteria->addSelectColumn($alias . '.USERSTATUS');
			$criteria->addSelectColumn($alias . '.COMPANYID');
			$criteria->addSelectColumn($alias . '.USERTYPE');
			$criteria->addSelectColumn($alias . '.ISCLOSER');
			$criteria->addSelectColumn($alias . '.ISREP');
			$criteria->addSelectColumn($alias . '.AUTHORURL');
			$criteria->addSelectColumn($alias . '.FACEBOOKURL');
			$criteria->addSelectColumn($alias . '.GPLUSURL');
			$criteria->addSelectColumn($alias . '.TWITTERURL');
			$criteria->addSelectColumn($alias . '.IMAGEURL');
			$criteria->addSelectColumn($alias . '.AUTHORBIO');
			$criteria->addSelectColumn($alias . '.CRMID');
			$criteria->addSelectColumn($alias . '.LINKEDURL');
			$criteria->addSelectColumn($alias . '.INSTAURL');
			$criteria->addSelectColumn($alias . '.CLIENTID');
			$criteria->addSelectColumn($alias . '.STAFFPAGE');
			$criteria->addSelectColumn($alias . '.JOBTITLE');
			$criteria->addSelectColumn($alias . '.PHONE');
			$criteria->addSelectColumn($alias . '.VIDEOURL');
			$criteria->addSelectColumn($alias . '.ALTERNATENAME');
			$criteria->addSelectColumn($alias . '.USEALTERNATENAME');
			$criteria->addSelectColumn($alias . '.EMAILADDRESS2');
			$criteria->addSelectColumn($alias . '.DEPARTMENT2');
			$criteria->addSelectColumn($alias . '.PROFILEIMAGE1');
			$criteria->addSelectColumn($alias . '.PROFILEIMAGE2');
			$criteria->addSelectColumn($alias . '.PROFILEIMAGE3');
			$criteria->addSelectColumn($alias . '.PINTERESTURL');
			$criteria->addSelectColumn($alias . '.SUMMARY');
			$criteria->addSelectColumn($alias . '.UNDERGRADDEGREE');
			$criteria->addSelectColumn($alias . '.UNDERGRADINSTITUTE');
			$criteria->addSelectColumn($alias . '.POSTGRADDEGREE');
			$criteria->addSelectColumn($alias . '.POSTGRADINSTITUTE');
			$criteria->addSelectColumn($alias . '.DOCTORATEDEGREE');
			$criteria->addSelectColumn($alias . '.DOCTORATEINSTITUTE');
			$criteria->addSelectColumn($alias . '.HONORIFICPREFIX');
			$criteria->addSelectColumn($alias . '.HONORIFICSUFFIX');
			$criteria->addSelectColumn($alias . '.MEMBERSHIP');
			$criteria->addSelectColumn($alias . '.SPECIALTY');
			$criteria->addSelectColumn($alias . '.TESTIMONIAL');
			$criteria->addSelectColumn($alias . '.SORT');
		}
	}

	/**
	 * Returns the number of rows matching criteria.
	 *
	 * @param      Criteria $criteria
	 * @param      boolean $distinct Whether to select only distinct columns; deprecated: use Criteria->setDistinct() instead.
	 * @param      PropelPDO $con
	 * @return     int Number of matching rows.
	 */
	public static function doCount(Criteria $criteria, $distinct = false, PropelPDO $con = null)
	{
		// we may modify criteria, so copy it first
		$criteria = clone $criteria;

		// We need to set the primary table name, since in the case that there are no WHERE columns
		// it will be impossible for the BasePeer::createSelectSql() method to determine which
		// tables go into the FROM clause.
		$criteria->setPrimaryTableName(TblusersPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblusersPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}
		// BasePeer returns a PDOStatement
		$stmt = BasePeer::doCount($criteria, $con);

		if ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$count = (int) $row[0];
		} else {
			$count = 0; // no rows returned; we infer that means 0 matches.
		}
		$stmt->closeCursor();
		return $count;
	}
	/**
	 * Method to select one object from the DB.
	 *
	 * @param      Criteria $criteria object used to create the SELECT statement.
	 * @param      PropelPDO $con
	 * @return     Tblusers
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblusersPeer::doSelect($critcopy, $con);
		if ($objects) {
			return $objects[0];
		}
		return null;
	}
	/**
	 * Method to do selects.
	 *
	 * @param      Criteria $criteria The Criteria object used to build the SELECT statement.
	 * @param      PropelPDO $con
	 * @return     array Array of selected Objects
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelect(Criteria $criteria, PropelPDO $con = null)
	{
		return TblusersPeer::populateObjects(TblusersPeer::doSelectStmt($criteria, $con));
	}
	/**
	 * Prepares the Criteria object and uses the parent doSelect() method to execute a PDOStatement.
	 *
	 * Use this method directly if you want to work with an executed statement durirectly (for example
	 * to perform your own object hydration).
	 *
	 * @param      Criteria $criteria The Criteria object used to build the SELECT statement.
	 * @param      PropelPDO $con The connection to use
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 * @return     PDOStatement The executed PDOStatement object.
	 * @see        BasePeer::doSelect()
	 */
	public static function doSelectStmt(Criteria $criteria, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblusersPeer::addSelectColumns($criteria);
		}

		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		// BasePeer returns a PDOStatement
		return BasePeer::doSelect($criteria, $con);
	}
	/**
	 * Adds an object to the instance pool.
	 *
	 * Propel keeps cached copies of objects in an instance pool when they are retrieved
	 * from the database.  In some cases -- especially when you override doSelect*()
	 * methods in your stub classes -- you may need to explicitly add objects
	 * to the cache in order to ensure that the same objects are always returned by doSelect*()
	 * and retrieveByPK*() calls.
	 *
	 * @param      Tblusers $value A Tblusers object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblusers $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getUserID();
			} // if key === null
			self::$instances[$key] = $obj;
		}
	}

	/**
	 * Removes an object from the instance pool.
	 *
	 * Propel keeps cached copies of objects in an instance pool when they are retrieved
	 * from the database.  In some cases -- especially when you override doDelete
	 * methods in your stub classes -- you may need to explicitly remove objects
	 * from the cache in order to prevent returning objects that no longer exist.
	 *
	 * @param      mixed $value A Tblusers object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblusers) {
				$key = (string) $value->getUserID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblusers object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
				throw $e;
			}

			unset(self::$instances[$key]);
		}
	} // removeInstanceFromPool()

	/**
	 * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
	 *
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, a serialize()d version of the primary key will be returned.
	 *
	 * @param      string $key The key (@see getPrimaryKeyHash()) for this instance.
	 * @return     Tblusers Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
	 * @see        getPrimaryKeyHash()
	 */
	public static function getInstanceFromPool($key)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if (isset(self::$instances[$key])) {
				return self::$instances[$key];
			}
		}
		return null; // just to be explicit
	}
	
	/**
	 * Clear the instance pool.
	 *
	 * @return     void
	 */
	public static function clearInstancePool()
	{
		self::$instances = array();
	}
	
	/**
	 * Method to invalidate the instance pool of all tables related to tblUsers
	 * by a foreign key with ON DELETE CASCADE
	 */
	public static function clearRelatedInstancePool()
	{
	}

	/**
	 * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
	 *
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, a serialize()d version of the primary key will be returned.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @return     string A string version of PK or NULL if the components of primary key in result array are all null.
	 */
	public static function getPrimaryKeyHashFromRow($row, $startcol = 0)
	{
		// If the PK cannot be derived from the row, return NULL.
		if ($row[$startcol] === null) {
			return null;
		}
		return (string) $row[$startcol];
	}

	/**
	 * Retrieves the primary key from the DB resultset row 
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, an array of the primary key columns will be returned.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @return     mixed The primary key of the row
	 */
	public static function getPrimaryKeyFromRow($row, $startcol = 0)
	{
		return (int) $row[$startcol];
	}
	
	/**
	 * The returned array will contain objects of the default type or
	 * objects that inherit from the default.
	 *
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function populateObjects(PDOStatement $stmt)
	{
		$results = array();
	
		// set the class once to avoid overhead in the loop
		$cls = TblusersPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblusersPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblusersPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblusersPeer::addInstanceToPool($obj, $key);
			} // if key exists
		}
		$stmt->closeCursor();
		return $results;
	}
	/**
	 * Populates an object of the default type or an object that inherit from the default.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 * @return     array (Tblusers object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblusersPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblusersPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblusersPeer::NUM_COLUMNS;
		} else {
			$cls = TblusersPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblusersPeer::addInstanceToPool($obj, $key);
		}
		return array($obj, $col);
	}
	/**
	 * Returns the TableMap related to this peer.
	 * This method is not needed for general use but a specific application could have a need.
	 * @return     TableMap
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function getTableMap()
	{
		return Propel::getDatabaseMap(self::DATABASE_NAME)->getTable(self::TABLE_NAME);
	}

	/**
	 * Add a TableMap instance to the database for this peer class.
	 */
	public static function buildTableMap()
	{
	  $dbMap = Propel::getDatabaseMap(BaseTblusersPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblusersPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblusersTableMap());
	  }
	}

	/**
	 * The class that the Peer will make instances of.
	 *
	 * If $withPrefix is true, the returned path
	 * uses a dot-path notation which is tranalted into a path
	 * relative to a location on the PHP include_path.
	 * (e.g. path.to.MyClass -> 'path/to/MyClass.php')
	 *
	 * @param      boolean $withPrefix Whether or not to return the path with the class name
	 * @return     string path.to.ClassName
	 */
	public static function getOMClass($withPrefix = true)
	{
		return $withPrefix ? TblusersPeer::CLASS_DEFAULT : TblusersPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblusers or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblusers object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblusers object
		}

		if ($criteria->containsKey(TblusersPeer::USERID) && $criteria->keyContainsValue(TblusersPeer::USERID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblusersPeer::USERID.')');
		}


		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		try {
			// use transaction because $criteria could contain info
			// for more than one table (I guess, conceivably)
			$con->beginTransaction();
			$pk = BasePeer::doInsert($criteria, $con);
			$con->commit();
		} catch(PropelException $e) {
			$con->rollBack();
			throw $e;
		}

		return $pk;
	}

	/**
	 * Method perform an UPDATE on the database, given a Tblusers or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblusers object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblusersPeer::USERID);
			$value = $criteria->remove(TblusersPeer::USERID);
			if ($value) {
				$selectCriteria->add(TblusersPeer::USERID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblusersPeer::TABLE_NAME);
			}

		} else { // $values is Tblusers object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblUsers table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblusersPeer::TABLE_NAME, $con, TblusersPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblusersPeer::clearInstancePool();
			TblusersPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblusers or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblusers object or primary key or array of primary keys
	 *              which is used to create the DELETE statement
	 * @param      PropelPDO $con the connection to use
	 * @return     int 	The number of affected rows (if supported by underlying database driver).  This includes CASCADE-related rows
	 *				if supported by native driver or if emulated using Propel.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	 public static function doDelete($values, PropelPDO $con = null)
	 {
		if ($con === null) {
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblusersPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblusers) { // it's a model object
			// invalidate the cache for this single object
			TblusersPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblusersPeer::USERID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblusersPeer::removeInstanceFromPool($singleval);
			}
		}

		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		$affectedRows = 0; // initialize var to track total num of affected rows

		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			
			$affectedRows += BasePeer::doDelete($criteria, $con);
			TblusersPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblusers object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblusers $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblusers $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblusersPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblusersPeer::TABLE_NAME);

			if (! is_array($cols)) {
				$cols = array($cols);
			}

			foreach ($cols as $colName) {
				if ($tableMap->containsColumn($colName)) {
					$get = 'get' . $tableMap->getColumn($colName)->getPhpName();
					$columns[$colName] = $obj->$get();
				}
			}
		} else {

		}

		return BasePeer::doValidate(TblusersPeer::DATABASE_NAME, TblusersPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblusers
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblusersPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblusersPeer::DATABASE_NAME);
		$criteria->add(TblusersPeer::USERID, $pk);

		$v = TblusersPeer::doSelect($criteria, $con);

		return !empty($v) > 0 ? $v[0] : null;
	}

	/**
	 * Retrieve multiple objects by pkey.
	 *
	 * @param      array $pks List of primary keys
	 * @param      PropelPDO $con the connection to use
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function retrieveByPKs($pks, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblusersPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblusersPeer::DATABASE_NAME);
			$criteria->add(TblusersPeer::USERID, $pks, Criteria::IN);
			$objs = TblusersPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblusersPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblusersPeer::buildTableMap();

