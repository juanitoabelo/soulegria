<?php


/**
 * Base static class for performing query and update operations on the 'tblSearchListing' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblSearchListing';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblsearchlisting';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblsearchlisting';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblsearchlistingTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 91;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the SEARCHLISTINGID field */
	const SEARCHLISTINGID = 'tblSearchListing.SEARCHLISTINGID';

	/** the column name for the LISTINGTITLE field */
	const LISTINGTITLE = 'tblSearchListing.LISTINGTITLE';

	/** the column name for the LISTINGCONTENT field */
	const LISTINGCONTENT = 'tblSearchListing.LISTINGCONTENT';

	/** the column name for the LISTINGKEYWORDS field */
	const LISTINGKEYWORDS = 'tblSearchListing.LISTINGKEYWORDS';

	/** the column name for the LISTINGDATE field */
	const LISTINGDATE = 'tblSearchListing.LISTINGDATE';

	/** the column name for the LISTINGURL field */
	const LISTINGURL = 'tblSearchListing.LISTINGURL';

	/** the column name for the COMPANYID field */
	const COMPANYID = 'tblSearchListing.COMPANYID';

	/** the column name for the LANDINGPAGEID field */
	const LANDINGPAGEID = 'tblSearchListing.LANDINGPAGEID';

	/** the column name for the LISTINGDESC field */
	const LISTINGDESC = 'tblSearchListing.LISTINGDESC';

	/** the column name for the ISLANDINGPAGE field */
	const ISLANDINGPAGE = 'tblSearchListing.ISLANDINGPAGE';

	/** the column name for the COMPANYADDRESS field */
	const COMPANYADDRESS = 'tblSearchListing.COMPANYADDRESS';

	/** the column name for the COMPANYCITY field */
	const COMPANYCITY = 'tblSearchListing.COMPANYCITY';

	/** the column name for the COMPANYSTATE field */
	const COMPANYSTATE = 'tblSearchListing.COMPANYSTATE';

	/** the column name for the COMPANYZIP field */
	const COMPANYZIP = 'tblSearchListing.COMPANYZIP';

	/** the column name for the COMPANYURL field */
	const COMPANYURL = 'tblSearchListing.COMPANYURL';

	/** the column name for the ISARTICLEPAGE field */
	const ISARTICLEPAGE = 'tblSearchListing.ISARTICLEPAGE';

	/** the column name for the ARTICLETEMPLATE field */
	const ARTICLETEMPLATE = 'tblSearchListing.ARTICLETEMPLATE';

	/** the column name for the REGIONCODE field */
	const REGIONCODE = 'tblSearchListing.REGIONCODE';

	/** the column name for the ISPREMIUM field */
	const ISPREMIUM = 'tblSearchListing.ISPREMIUM';

	/** the column name for the IGNORECONTENT field */
	const IGNORECONTENT = 'tblSearchListing.IGNORECONTENT';

	/** the column name for the DOMAINKEY field */
	const DOMAINKEY = 'tblSearchListing.DOMAINKEY';

	/** the column name for the STAFF field */
	const STAFF = 'tblSearchListing.STAFF';

	/** the column name for the CLIENTFOCUS field */
	const CLIENTFOCUS = 'tblSearchListing.CLIENTFOCUS';

	/** the column name for the COMPANYIMAGE field */
	const COMPANYIMAGE = 'tblSearchListing.COMPANYIMAGE';

	/** the column name for the COMPANYPHONE field */
	const COMPANYPHONE = 'tblSearchListing.COMPANYPHONE';

	/** the column name for the SUBTITLE field */
	const SUBTITLE = 'tblSearchListing.SUBTITLE';

	/** the column name for the AVATARIMAGE field */
	const AVATARIMAGE = 'tblSearchListing.AVATARIMAGE';

	/** the column name for the FBURL field */
	const FBURL = 'tblSearchListing.FBURL';

	/** the column name for the TWURL field */
	const TWURL = 'tblSearchListing.TWURL';

	/** the column name for the YTURL field */
	const YTURL = 'tblSearchListing.YTURL';

	/** the column name for the LIURL field */
	const LIURL = 'tblSearchListing.LIURL';

	/** the column name for the USERID field */
	const USERID = 'tblSearchListing.USERID';

	/** the column name for the COMPANYNAME field */
	const COMPANYNAME = 'tblSearchListing.COMPANYNAME';

	/** the column name for the FIRSTNAME field */
	const FIRSTNAME = 'tblSearchListing.FIRSTNAME';

	/** the column name for the MIDDLENAME field */
	const MIDDLENAME = 'tblSearchListing.MIDDLENAME';

	/** the column name for the LASTNAME field */
	const LASTNAME = 'tblSearchListing.LASTNAME';

	/** the column name for the NAMETITLE field */
	const NAMETITLE = 'tblSearchListing.NAMETITLE';

	/** the column name for the CREDENTIALS field */
	const CREDENTIALS = 'tblSearchListing.CREDENTIALS';

	/** the column name for the GENDER field */
	const GENDER = 'tblSearchListing.GENDER';

	/** the column name for the USECOMPANYNAME field */
	const USECOMPANYNAME = 'tblSearchListing.USECOMPANYNAME';

	/** the column name for the SKYPENAME field */
	const SKYPENAME = 'tblSearchListing.SKYPENAME';

	/** the column name for the HIDESTREET field */
	const HIDESTREET = 'tblSearchListing.HIDESTREET';

	/** the column name for the AGECHILDREN field */
	const AGECHILDREN = 'tblSearchListing.AGECHILDREN';

	/** the column name for the AGEPRETEEN field */
	const AGEPRETEEN = 'tblSearchListing.AGEPRETEEN';

	/** the column name for the AGETEEN field */
	const AGETEEN = 'tblSearchListing.AGETEEN';

	/** the column name for the AGEADULT field */
	const AGEADULT = 'tblSearchListing.AGEADULT';

	/** the column name for the AGEELDERLY field */
	const AGEELDERLY = 'tblSearchListing.AGEELDERLY';

	/** the column name for the AGETODDLER field */
	const AGETODDLER = 'tblSearchListing.AGETODDLER';

	/** the column name for the CLIENTGENDER field */
	const CLIENTGENDER = 'tblSearchListing.CLIENTGENDER';

	/** the column name for the RELIGION field */
	const RELIGION = 'tblSearchListing.RELIGION';

	/** the column name for the CLIENTETHNICITY1 field */
	const CLIENTETHNICITY1 = 'tblSearchListing.CLIENTETHNICITY1';

	/** the column name for the CLIENTETHNICITY2 field */
	const CLIENTETHNICITY2 = 'tblSearchListing.CLIENTETHNICITY2';

	/** the column name for the LANGUAGE1 field */
	const LANGUAGE1 = 'tblSearchListing.LANGUAGE1';

	/** the column name for the LANGUAGE2 field */
	const LANGUAGE2 = 'tblSearchListing.LANGUAGE2';

	/** the column name for the GPURL field */
	const GPURL = 'tblSearchListing.GPURL';

	/** the column name for the ISSLIDINGSCALE field */
	const ISSLIDINGSCALE = 'tblSearchListing.ISSLIDINGSCALE';

	/** the column name for the FREEINITIAL field */
	const FREEINITIAL = 'tblSearchListing.FREEINITIAL';

	/** the column name for the FREEPHONE field */
	const FREEPHONE = 'tblSearchListing.FREEPHONE';

	/** the column name for the ACCEPTACH field */
	const ACCEPTACH = 'tblSearchListing.ACCEPTACH';

	/** the column name for the ACCEPTAMEX field */
	const ACCEPTAMEX = 'tblSearchListing.ACCEPTAMEX';

	/** the column name for the ACCEPTCASH field */
	const ACCEPTCASH = 'tblSearchListing.ACCEPTCASH';

	/** the column name for the ACCEPTCHECK field */
	const ACCEPTCHECK = 'tblSearchListing.ACCEPTCHECK';

	/** the column name for the ACCEPTDISCOVER field */
	const ACCEPTDISCOVER = 'tblSearchListing.ACCEPTDISCOVER';

	/** the column name for the ACCEPTMASTERCARD field */
	const ACCEPTMASTERCARD = 'tblSearchListing.ACCEPTMASTERCARD';

	/** the column name for the ACCEPTVISA field */
	const ACCEPTVISA = 'tblSearchListing.ACCEPTVISA';

	/** the column name for the ACCEPTPAYPAL field */
	const ACCEPTPAYPAL = 'tblSearchListing.ACCEPTPAYPAL';

	/** the column name for the ACCEPTWIRE field */
	const ACCEPTWIRE = 'tblSearchListing.ACCEPTWIRE';

	/** the column name for the ACCEPTINSURANCE field */
	const ACCEPTINSURANCE = 'tblSearchListing.ACCEPTINSURANCE';

	/** the column name for the ACCEPTOON field */
	const ACCEPTOON = 'tblSearchListing.ACCEPTOON';

	/** the column name for the HASMALPRACTICE field */
	const HASMALPRACTICE = 'tblSearchListing.HASMALPRACTICE';

	/** the column name for the FEEDIMAGE field */
	const FEEDIMAGE = 'tblSearchListing.FEEDIMAGE';

	/** the column name for the PINTERESTURL field */
	const PINTERESTURL = 'tblSearchListing.PINTERESTURL';

	/** the column name for the QUORAURL field */
	const QUORAURL = 'tblSearchListing.QUORAURL';

	/** the column name for the COMPANYPHONE2 field */
	const COMPANYPHONE2 = 'tblSearchListing.COMPANYPHONE2';

	/** the column name for the COMPANYPHONE3 field */
	const COMPANYPHONE3 = 'tblSearchListing.COMPANYPHONE3';

	/** the column name for the COMPANYEMAIL field */
	const COMPANYEMAIL = 'tblSearchListing.COMPANYEMAIL';

	/** the column name for the COMPANYADDRESS2 field */
	const COMPANYADDRESS2 = 'tblSearchListing.COMPANYADDRESS2';

	/** the column name for the COMPANYCITY2 field */
	const COMPANYCITY2 = 'tblSearchListing.COMPANYCITY2';

	/** the column name for the COMPANYSTATE2 field */
	const COMPANYSTATE2 = 'tblSearchListing.COMPANYSTATE2';

	/** the column name for the COMPANYZIP2 field */
	const COMPANYZIP2 = 'tblSearchListing.COMPANYZIP2';

	/** the column name for the IGURL field */
	const IGURL = 'tblSearchListing.IGURL';

	/** the column name for the SUMMARY field */
	const SUMMARY = 'tblSearchListing.SUMMARY';

	/** the column name for the VIDEOURL field */
	const VIDEOURL = 'tblSearchListing.VIDEOURL';

	/** the column name for the PRICE1 field */
	const PRICE1 = 'tblSearchListing.PRICE1';

	/** the column name for the PRICE2 field */
	const PRICE2 = 'tblSearchListing.PRICE2';

	/** the column name for the DURATION1 field */
	const DURATION1 = 'tblSearchListing.DURATION1';

	/** the column name for the DURATION2 field */
	const DURATION2 = 'tblSearchListing.DURATION2';

	/** the column name for the DATEBEGIN field */
	const DATEBEGIN = 'tblSearchListing.DATEBEGIN';

	/** the column name for the DATEEND field */
	const DATEEND = 'tblSearchListing.DATEEND';

	/** the column name for the MISC1 field */
	const MISC1 = 'tblSearchListing.MISC1';

	/** the column name for the MISC2 field */
	const MISC2 = 'tblSearchListing.MISC2';

	/**
	 * An identiy map to hold any loaded instances of Tblsearchlisting objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblsearchlisting[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('SearchListingID', 'ListingTitle', 'ListingContent', 'ListingKeywords', 'ListingDate', 'ListingURL', 'CompanyID', 'LandingPageID', 'ListingDesc', 'IsLandingPage', 'CompanyAddress', 'CompanyCity', 'CompanyState', 'CompanyZip', 'CompanyURL', 'IsArticlePage', 'ArticleTemplate', 'RegionCode', 'IsPremium', 'IgnoreContent', 'DomainKey', 'Staff', 'ClientFocus', 'CompanyImage', 'CompanyPhone', 'SubTitle', 'AvatarImage', 'FBURL', 'TWURL', 'YTURL', 'LIURL', 'UserID', 'CompanyName', 'FirstName', 'MiddleName', 'LastName', 'NameTitle', 'Credentials', 'Gender', 'UseCompanyName', 'SkypeName', 'HideStreet', 'AgeChildren', 'AgePreteen', 'AgeTeen', 'AgeAdult', 'AgeElderly', 'AgeToddler', 'ClientGender', 'Religion', 'ClientEthnicity1', 'ClientEthnicity2', 'Language1', 'Language2', 'GPURL', 'IsSlidingScale', 'FreeInitial', 'FreePhone', 'AcceptACH', 'AcceptAmex', 'AcceptCash', 'AcceptCheck', 'AcceptDiscover', 'AcceptMastercard', 'AcceptVisa', 'AcceptPaypal', 'AcceptWire', 'AcceptInsurance', 'AcceptOON', 'HasMalpractice', 'FeedImage', 'PinterestURL', 'QuoraURL', 'CompanyPhone2', 'CompanyPhone3', 'CompanyEmail', 'CompanyAddress2', 'CompanyCity2', 'CompanyState2', 'CompanyZip2', 'IGURL', 'Summary', 'VideoURL', 'Price1', 'Price2', 'Duration1', 'Duration2', 'DateBegin', 'DateEnd', 'Misc1', 'Misc2', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('searchListingID', 'listingTitle', 'listingContent', 'listingKeywords', 'listingDate', 'listingURL', 'companyID', 'landingPageID', 'listingDesc', 'isLandingPage', 'companyAddress', 'companyCity', 'companyState', 'companyZip', 'companyURL', 'isArticlePage', 'articleTemplate', 'regionCode', 'isPremium', 'ignoreContent', 'domainKey', 'staff', 'clientFocus', 'companyImage', 'companyPhone', 'subTitle', 'avatarImage', 'fBURL', 'tWURL', 'yTURL', 'lIURL', 'userID', 'companyName', 'firstName', 'middleName', 'lastName', 'nameTitle', 'credentials', 'gender', 'useCompanyName', 'skypeName', 'hideStreet', 'ageChildren', 'agePreteen', 'ageTeen', 'ageAdult', 'ageElderly', 'ageToddler', 'clientGender', 'religion', 'clientEthnicity1', 'clientEthnicity2', 'language1', 'language2', 'gPURL', 'isSlidingScale', 'freeInitial', 'freePhone', 'acceptACH', 'acceptAmex', 'acceptCash', 'acceptCheck', 'acceptDiscover', 'acceptMastercard', 'acceptVisa', 'acceptPaypal', 'acceptWire', 'acceptInsurance', 'acceptOON', 'hasMalpractice', 'feedImage', 'pinterestURL', 'quoraURL', 'companyPhone2', 'companyPhone3', 'companyEmail', 'companyAddress2', 'companyCity2', 'companyState2', 'companyZip2', 'iGURL', 'summary', 'videoURL', 'price1', 'price2', 'duration1', 'duration2', 'dateBegin', 'dateEnd', 'misc1', 'misc2', ),
		BasePeer::TYPE_COLNAME => array (self::SEARCHLISTINGID, self::LISTINGTITLE, self::LISTINGCONTENT, self::LISTINGKEYWORDS, self::LISTINGDATE, self::LISTINGURL, self::COMPANYID, self::LANDINGPAGEID, self::LISTINGDESC, self::ISLANDINGPAGE, self::COMPANYADDRESS, self::COMPANYCITY, self::COMPANYSTATE, self::COMPANYZIP, self::COMPANYURL, self::ISARTICLEPAGE, self::ARTICLETEMPLATE, self::REGIONCODE, self::ISPREMIUM, self::IGNORECONTENT, self::DOMAINKEY, self::STAFF, self::CLIENTFOCUS, self::COMPANYIMAGE, self::COMPANYPHONE, self::SUBTITLE, self::AVATARIMAGE, self::FBURL, self::TWURL, self::YTURL, self::LIURL, self::USERID, self::COMPANYNAME, self::FIRSTNAME, self::MIDDLENAME, self::LASTNAME, self::NAMETITLE, self::CREDENTIALS, self::GENDER, self::USECOMPANYNAME, self::SKYPENAME, self::HIDESTREET, self::AGECHILDREN, self::AGEPRETEEN, self::AGETEEN, self::AGEADULT, self::AGEELDERLY, self::AGETODDLER, self::CLIENTGENDER, self::RELIGION, self::CLIENTETHNICITY1, self::CLIENTETHNICITY2, self::LANGUAGE1, self::LANGUAGE2, self::GPURL, self::ISSLIDINGSCALE, self::FREEINITIAL, self::FREEPHONE, self::ACCEPTACH, self::ACCEPTAMEX, self::ACCEPTCASH, self::ACCEPTCHECK, self::ACCEPTDISCOVER, self::ACCEPTMASTERCARD, self::ACCEPTVISA, self::ACCEPTPAYPAL, self::ACCEPTWIRE, self::ACCEPTINSURANCE, self::ACCEPTOON, self::HASMALPRACTICE, self::FEEDIMAGE, self::PINTERESTURL, self::QUORAURL, self::COMPANYPHONE2, self::COMPANYPHONE3, self::COMPANYEMAIL, self::COMPANYADDRESS2, self::COMPANYCITY2, self::COMPANYSTATE2, self::COMPANYZIP2, self::IGURL, self::SUMMARY, self::VIDEOURL, self::PRICE1, self::PRICE2, self::DURATION1, self::DURATION2, self::DATEBEGIN, self::DATEEND, self::MISC1, self::MISC2, ),
		BasePeer::TYPE_RAW_COLNAME => array ('SEARCHLISTINGID', 'LISTINGTITLE', 'LISTINGCONTENT', 'LISTINGKEYWORDS', 'LISTINGDATE', 'LISTINGURL', 'COMPANYID', 'LANDINGPAGEID', 'LISTINGDESC', 'ISLANDINGPAGE', 'COMPANYADDRESS', 'COMPANYCITY', 'COMPANYSTATE', 'COMPANYZIP', 'COMPANYURL', 'ISARTICLEPAGE', 'ARTICLETEMPLATE', 'REGIONCODE', 'ISPREMIUM', 'IGNORECONTENT', 'DOMAINKEY', 'STAFF', 'CLIENTFOCUS', 'COMPANYIMAGE', 'COMPANYPHONE', 'SUBTITLE', 'AVATARIMAGE', 'FBURL', 'TWURL', 'YTURL', 'LIURL', 'USERID', 'COMPANYNAME', 'FIRSTNAME', 'MIDDLENAME', 'LASTNAME', 'NAMETITLE', 'CREDENTIALS', 'GENDER', 'USECOMPANYNAME', 'SKYPENAME', 'HIDESTREET', 'AGECHILDREN', 'AGEPRETEEN', 'AGETEEN', 'AGEADULT', 'AGEELDERLY', 'AGETODDLER', 'CLIENTGENDER', 'RELIGION', 'CLIENTETHNICITY1', 'CLIENTETHNICITY2', 'LANGUAGE1', 'LANGUAGE2', 'GPURL', 'ISSLIDINGSCALE', 'FREEINITIAL', 'FREEPHONE', 'ACCEPTACH', 'ACCEPTAMEX', 'ACCEPTCASH', 'ACCEPTCHECK', 'ACCEPTDISCOVER', 'ACCEPTMASTERCARD', 'ACCEPTVISA', 'ACCEPTPAYPAL', 'ACCEPTWIRE', 'ACCEPTINSURANCE', 'ACCEPTOON', 'HASMALPRACTICE', 'FEEDIMAGE', 'PINTERESTURL', 'QUORAURL', 'COMPANYPHONE2', 'COMPANYPHONE3', 'COMPANYEMAIL', 'COMPANYADDRESS2', 'COMPANYCITY2', 'COMPANYSTATE2', 'COMPANYZIP2', 'IGURL', 'SUMMARY', 'VIDEOURL', 'PRICE1', 'PRICE2', 'DURATION1', 'DURATION2', 'DATEBEGIN', 'DATEEND', 'MISC1', 'MISC2', ),
		BasePeer::TYPE_FIELDNAME => array ('SearchListingID', 'ListingTitle', 'ListingContent', 'ListingKeywords', 'ListingDate', 'ListingURL', 'CompanyID', 'LandingPageID', 'ListingDesc', 'IsLandingPage', 'CompanyAddress', 'CompanyCity', 'CompanyState', 'CompanyZip', 'CompanyURL', 'IsArticlePage', 'ArticleTemplate', 'RegionCode', 'IsPremium', 'IgnoreContent', 'DomainKey', 'Staff', 'ClientFocus', 'CompanyImage', 'CompanyPhone', 'SubTitle', 'AvatarImage', 'FBURL', 'TWURL', 'YTURL', 'LIURL', 'UserID', 'CompanyName', 'FirstName', 'MiddleName', 'LastName', 'NameTitle', 'Credentials', 'Gender', 'UseCompanyName', 'SkypeName', 'HideStreet', 'AgeChildren', 'AgePreteen', 'AgeTeen', 'AgeAdult', 'AgeElderly', 'AgeToddler', 'ClientGender', 'Religion', 'ClientEthnicity1', 'ClientEthnicity2', 'Language1', 'Language2', 'GPURL', 'IsSlidingScale', 'FreeInitial', 'FreePhone', 'AcceptACH', 'AcceptAmex', 'AcceptCash', 'AcceptCheck', 'AcceptDiscover', 'AcceptMastercard', 'AcceptVisa', 'AcceptPaypal', 'AcceptWire', 'AcceptInsurance', 'AcceptOON', 'HasMalpractice', 'FeedImage', 'PinterestURL', 'QuoraURL', 'CompanyPhone2', 'CompanyPhone3', 'CompanyEmail', 'CompanyAddress2', 'CompanyCity2', 'CompanyState2', 'CompanyZip2', 'IGURL', 'Summary', 'VideoURL', 'Price1', 'Price2', 'Duration1', 'Duration2', 'DateBegin', 'DateEnd', 'Misc1', 'Misc2', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83, 84, 85, 86, 87, 88, 89, 90, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('SearchListingID' => 0, 'ListingTitle' => 1, 'ListingContent' => 2, 'ListingKeywords' => 3, 'ListingDate' => 4, 'ListingURL' => 5, 'CompanyID' => 6, 'LandingPageID' => 7, 'ListingDesc' => 8, 'IsLandingPage' => 9, 'CompanyAddress' => 10, 'CompanyCity' => 11, 'CompanyState' => 12, 'CompanyZip' => 13, 'CompanyURL' => 14, 'IsArticlePage' => 15, 'ArticleTemplate' => 16, 'RegionCode' => 17, 'IsPremium' => 18, 'IgnoreContent' => 19, 'DomainKey' => 20, 'Staff' => 21, 'ClientFocus' => 22, 'CompanyImage' => 23, 'CompanyPhone' => 24, 'SubTitle' => 25, 'AvatarImage' => 26, 'FBURL' => 27, 'TWURL' => 28, 'YTURL' => 29, 'LIURL' => 30, 'UserID' => 31, 'CompanyName' => 32, 'FirstName' => 33, 'MiddleName' => 34, 'LastName' => 35, 'NameTitle' => 36, 'Credentials' => 37, 'Gender' => 38, 'UseCompanyName' => 39, 'SkypeName' => 40, 'HideStreet' => 41, 'AgeChildren' => 42, 'AgePreteen' => 43, 'AgeTeen' => 44, 'AgeAdult' => 45, 'AgeElderly' => 46, 'AgeToddler' => 47, 'ClientGender' => 48, 'Religion' => 49, 'ClientEthnicity1' => 50, 'ClientEthnicity2' => 51, 'Language1' => 52, 'Language2' => 53, 'GPURL' => 54, 'IsSlidingScale' => 55, 'FreeInitial' => 56, 'FreePhone' => 57, 'AcceptACH' => 58, 'AcceptAmex' => 59, 'AcceptCash' => 60, 'AcceptCheck' => 61, 'AcceptDiscover' => 62, 'AcceptMastercard' => 63, 'AcceptVisa' => 64, 'AcceptPaypal' => 65, 'AcceptWire' => 66, 'AcceptInsurance' => 67, 'AcceptOON' => 68, 'HasMalpractice' => 69, 'FeedImage' => 70, 'PinterestURL' => 71, 'QuoraURL' => 72, 'CompanyPhone2' => 73, 'CompanyPhone3' => 74, 'CompanyEmail' => 75, 'CompanyAddress2' => 76, 'CompanyCity2' => 77, 'CompanyState2' => 78, 'CompanyZip2' => 79, 'IGURL' => 80, 'Summary' => 81, 'VideoURL' => 82, 'Price1' => 83, 'Price2' => 84, 'Duration1' => 85, 'Duration2' => 86, 'DateBegin' => 87, 'DateEnd' => 88, 'Misc1' => 89, 'Misc2' => 90, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('searchListingID' => 0, 'listingTitle' => 1, 'listingContent' => 2, 'listingKeywords' => 3, 'listingDate' => 4, 'listingURL' => 5, 'companyID' => 6, 'landingPageID' => 7, 'listingDesc' => 8, 'isLandingPage' => 9, 'companyAddress' => 10, 'companyCity' => 11, 'companyState' => 12, 'companyZip' => 13, 'companyURL' => 14, 'isArticlePage' => 15, 'articleTemplate' => 16, 'regionCode' => 17, 'isPremium' => 18, 'ignoreContent' => 19, 'domainKey' => 20, 'staff' => 21, 'clientFocus' => 22, 'companyImage' => 23, 'companyPhone' => 24, 'subTitle' => 25, 'avatarImage' => 26, 'fBURL' => 27, 'tWURL' => 28, 'yTURL' => 29, 'lIURL' => 30, 'userID' => 31, 'companyName' => 32, 'firstName' => 33, 'middleName' => 34, 'lastName' => 35, 'nameTitle' => 36, 'credentials' => 37, 'gender' => 38, 'useCompanyName' => 39, 'skypeName' => 40, 'hideStreet' => 41, 'ageChildren' => 42, 'agePreteen' => 43, 'ageTeen' => 44, 'ageAdult' => 45, 'ageElderly' => 46, 'ageToddler' => 47, 'clientGender' => 48, 'religion' => 49, 'clientEthnicity1' => 50, 'clientEthnicity2' => 51, 'language1' => 52, 'language2' => 53, 'gPURL' => 54, 'isSlidingScale' => 55, 'freeInitial' => 56, 'freePhone' => 57, 'acceptACH' => 58, 'acceptAmex' => 59, 'acceptCash' => 60, 'acceptCheck' => 61, 'acceptDiscover' => 62, 'acceptMastercard' => 63, 'acceptVisa' => 64, 'acceptPaypal' => 65, 'acceptWire' => 66, 'acceptInsurance' => 67, 'acceptOON' => 68, 'hasMalpractice' => 69, 'feedImage' => 70, 'pinterestURL' => 71, 'quoraURL' => 72, 'companyPhone2' => 73, 'companyPhone3' => 74, 'companyEmail' => 75, 'companyAddress2' => 76, 'companyCity2' => 77, 'companyState2' => 78, 'companyZip2' => 79, 'iGURL' => 80, 'summary' => 81, 'videoURL' => 82, 'price1' => 83, 'price2' => 84, 'duration1' => 85, 'duration2' => 86, 'dateBegin' => 87, 'dateEnd' => 88, 'misc1' => 89, 'misc2' => 90, ),
		BasePeer::TYPE_COLNAME => array (self::SEARCHLISTINGID => 0, self::LISTINGTITLE => 1, self::LISTINGCONTENT => 2, self::LISTINGKEYWORDS => 3, self::LISTINGDATE => 4, self::LISTINGURL => 5, self::COMPANYID => 6, self::LANDINGPAGEID => 7, self::LISTINGDESC => 8, self::ISLANDINGPAGE => 9, self::COMPANYADDRESS => 10, self::COMPANYCITY => 11, self::COMPANYSTATE => 12, self::COMPANYZIP => 13, self::COMPANYURL => 14, self::ISARTICLEPAGE => 15, self::ARTICLETEMPLATE => 16, self::REGIONCODE => 17, self::ISPREMIUM => 18, self::IGNORECONTENT => 19, self::DOMAINKEY => 20, self::STAFF => 21, self::CLIENTFOCUS => 22, self::COMPANYIMAGE => 23, self::COMPANYPHONE => 24, self::SUBTITLE => 25, self::AVATARIMAGE => 26, self::FBURL => 27, self::TWURL => 28, self::YTURL => 29, self::LIURL => 30, self::USERID => 31, self::COMPANYNAME => 32, self::FIRSTNAME => 33, self::MIDDLENAME => 34, self::LASTNAME => 35, self::NAMETITLE => 36, self::CREDENTIALS => 37, self::GENDER => 38, self::USECOMPANYNAME => 39, self::SKYPENAME => 40, self::HIDESTREET => 41, self::AGECHILDREN => 42, self::AGEPRETEEN => 43, self::AGETEEN => 44, self::AGEADULT => 45, self::AGEELDERLY => 46, self::AGETODDLER => 47, self::CLIENTGENDER => 48, self::RELIGION => 49, self::CLIENTETHNICITY1 => 50, self::CLIENTETHNICITY2 => 51, self::LANGUAGE1 => 52, self::LANGUAGE2 => 53, self::GPURL => 54, self::ISSLIDINGSCALE => 55, self::FREEINITIAL => 56, self::FREEPHONE => 57, self::ACCEPTACH => 58, self::ACCEPTAMEX => 59, self::ACCEPTCASH => 60, self::ACCEPTCHECK => 61, self::ACCEPTDISCOVER => 62, self::ACCEPTMASTERCARD => 63, self::ACCEPTVISA => 64, self::ACCEPTPAYPAL => 65, self::ACCEPTWIRE => 66, self::ACCEPTINSURANCE => 67, self::ACCEPTOON => 68, self::HASMALPRACTICE => 69, self::FEEDIMAGE => 70, self::PINTERESTURL => 71, self::QUORAURL => 72, self::COMPANYPHONE2 => 73, self::COMPANYPHONE3 => 74, self::COMPANYEMAIL => 75, self::COMPANYADDRESS2 => 76, self::COMPANYCITY2 => 77, self::COMPANYSTATE2 => 78, self::COMPANYZIP2 => 79, self::IGURL => 80, self::SUMMARY => 81, self::VIDEOURL => 82, self::PRICE1 => 83, self::PRICE2 => 84, self::DURATION1 => 85, self::DURATION2 => 86, self::DATEBEGIN => 87, self::DATEEND => 88, self::MISC1 => 89, self::MISC2 => 90, ),
		BasePeer::TYPE_RAW_COLNAME => array ('SEARCHLISTINGID' => 0, 'LISTINGTITLE' => 1, 'LISTINGCONTENT' => 2, 'LISTINGKEYWORDS' => 3, 'LISTINGDATE' => 4, 'LISTINGURL' => 5, 'COMPANYID' => 6, 'LANDINGPAGEID' => 7, 'LISTINGDESC' => 8, 'ISLANDINGPAGE' => 9, 'COMPANYADDRESS' => 10, 'COMPANYCITY' => 11, 'COMPANYSTATE' => 12, 'COMPANYZIP' => 13, 'COMPANYURL' => 14, 'ISARTICLEPAGE' => 15, 'ARTICLETEMPLATE' => 16, 'REGIONCODE' => 17, 'ISPREMIUM' => 18, 'IGNORECONTENT' => 19, 'DOMAINKEY' => 20, 'STAFF' => 21, 'CLIENTFOCUS' => 22, 'COMPANYIMAGE' => 23, 'COMPANYPHONE' => 24, 'SUBTITLE' => 25, 'AVATARIMAGE' => 26, 'FBURL' => 27, 'TWURL' => 28, 'YTURL' => 29, 'LIURL' => 30, 'USERID' => 31, 'COMPANYNAME' => 32, 'FIRSTNAME' => 33, 'MIDDLENAME' => 34, 'LASTNAME' => 35, 'NAMETITLE' => 36, 'CREDENTIALS' => 37, 'GENDER' => 38, 'USECOMPANYNAME' => 39, 'SKYPENAME' => 40, 'HIDESTREET' => 41, 'AGECHILDREN' => 42, 'AGEPRETEEN' => 43, 'AGETEEN' => 44, 'AGEADULT' => 45, 'AGEELDERLY' => 46, 'AGETODDLER' => 47, 'CLIENTGENDER' => 48, 'RELIGION' => 49, 'CLIENTETHNICITY1' => 50, 'CLIENTETHNICITY2' => 51, 'LANGUAGE1' => 52, 'LANGUAGE2' => 53, 'GPURL' => 54, 'ISSLIDINGSCALE' => 55, 'FREEINITIAL' => 56, 'FREEPHONE' => 57, 'ACCEPTACH' => 58, 'ACCEPTAMEX' => 59, 'ACCEPTCASH' => 60, 'ACCEPTCHECK' => 61, 'ACCEPTDISCOVER' => 62, 'ACCEPTMASTERCARD' => 63, 'ACCEPTVISA' => 64, 'ACCEPTPAYPAL' => 65, 'ACCEPTWIRE' => 66, 'ACCEPTINSURANCE' => 67, 'ACCEPTOON' => 68, 'HASMALPRACTICE' => 69, 'FEEDIMAGE' => 70, 'PINTERESTURL' => 71, 'QUORAURL' => 72, 'COMPANYPHONE2' => 73, 'COMPANYPHONE3' => 74, 'COMPANYEMAIL' => 75, 'COMPANYADDRESS2' => 76, 'COMPANYCITY2' => 77, 'COMPANYSTATE2' => 78, 'COMPANYZIP2' => 79, 'IGURL' => 80, 'SUMMARY' => 81, 'VIDEOURL' => 82, 'PRICE1' => 83, 'PRICE2' => 84, 'DURATION1' => 85, 'DURATION2' => 86, 'DATEBEGIN' => 87, 'DATEEND' => 88, 'MISC1' => 89, 'MISC2' => 90, ),
		BasePeer::TYPE_FIELDNAME => array ('SearchListingID' => 0, 'ListingTitle' => 1, 'ListingContent' => 2, 'ListingKeywords' => 3, 'ListingDate' => 4, 'ListingURL' => 5, 'CompanyID' => 6, 'LandingPageID' => 7, 'ListingDesc' => 8, 'IsLandingPage' => 9, 'CompanyAddress' => 10, 'CompanyCity' => 11, 'CompanyState' => 12, 'CompanyZip' => 13, 'CompanyURL' => 14, 'IsArticlePage' => 15, 'ArticleTemplate' => 16, 'RegionCode' => 17, 'IsPremium' => 18, 'IgnoreContent' => 19, 'DomainKey' => 20, 'Staff' => 21, 'ClientFocus' => 22, 'CompanyImage' => 23, 'CompanyPhone' => 24, 'SubTitle' => 25, 'AvatarImage' => 26, 'FBURL' => 27, 'TWURL' => 28, 'YTURL' => 29, 'LIURL' => 30, 'UserID' => 31, 'CompanyName' => 32, 'FirstName' => 33, 'MiddleName' => 34, 'LastName' => 35, 'NameTitle' => 36, 'Credentials' => 37, 'Gender' => 38, 'UseCompanyName' => 39, 'SkypeName' => 40, 'HideStreet' => 41, 'AgeChildren' => 42, 'AgePreteen' => 43, 'AgeTeen' => 44, 'AgeAdult' => 45, 'AgeElderly' => 46, 'AgeToddler' => 47, 'ClientGender' => 48, 'Religion' => 49, 'ClientEthnicity1' => 50, 'ClientEthnicity2' => 51, 'Language1' => 52, 'Language2' => 53, 'GPURL' => 54, 'IsSlidingScale' => 55, 'FreeInitial' => 56, 'FreePhone' => 57, 'AcceptACH' => 58, 'AcceptAmex' => 59, 'AcceptCash' => 60, 'AcceptCheck' => 61, 'AcceptDiscover' => 62, 'AcceptMastercard' => 63, 'AcceptVisa' => 64, 'AcceptPaypal' => 65, 'AcceptWire' => 66, 'AcceptInsurance' => 67, 'AcceptOON' => 68, 'HasMalpractice' => 69, 'FeedImage' => 70, 'PinterestURL' => 71, 'QuoraURL' => 72, 'CompanyPhone2' => 73, 'CompanyPhone3' => 74, 'CompanyEmail' => 75, 'CompanyAddress2' => 76, 'CompanyCity2' => 77, 'CompanyState2' => 78, 'CompanyZip2' => 79, 'IGURL' => 80, 'Summary' => 81, 'VideoURL' => 82, 'Price1' => 83, 'Price2' => 84, 'Duration1' => 85, 'Duration2' => 86, 'DateBegin' => 87, 'DateEnd' => 88, 'Misc1' => 89, 'Misc2' => 90, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83, 84, 85, 86, 87, 88, 89, 90, )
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
	 * @param      string $column The column name for current table. (i.e. TblsearchlistingPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblsearchlistingPeer::TABLE_NAME.'.', $alias.'.', $column);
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
			$criteria->addSelectColumn(TblsearchlistingPeer::SEARCHLISTINGID);
			$criteria->addSelectColumn(TblsearchlistingPeer::LISTINGTITLE);
			$criteria->addSelectColumn(TblsearchlistingPeer::LISTINGCONTENT);
			$criteria->addSelectColumn(TblsearchlistingPeer::LISTINGKEYWORDS);
			$criteria->addSelectColumn(TblsearchlistingPeer::LISTINGDATE);
			$criteria->addSelectColumn(TblsearchlistingPeer::LISTINGURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYID);
			$criteria->addSelectColumn(TblsearchlistingPeer::LANDINGPAGEID);
			$criteria->addSelectColumn(TblsearchlistingPeer::LISTINGDESC);
			$criteria->addSelectColumn(TblsearchlistingPeer::ISLANDINGPAGE);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYADDRESS);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYCITY);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYSTATE);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYZIP);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::ISARTICLEPAGE);
			$criteria->addSelectColumn(TblsearchlistingPeer::ARTICLETEMPLATE);
			$criteria->addSelectColumn(TblsearchlistingPeer::REGIONCODE);
			$criteria->addSelectColumn(TblsearchlistingPeer::ISPREMIUM);
			$criteria->addSelectColumn(TblsearchlistingPeer::IGNORECONTENT);
			$criteria->addSelectColumn(TblsearchlistingPeer::DOMAINKEY);
			$criteria->addSelectColumn(TblsearchlistingPeer::STAFF);
			$criteria->addSelectColumn(TblsearchlistingPeer::CLIENTFOCUS);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYIMAGE);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYPHONE);
			$criteria->addSelectColumn(TblsearchlistingPeer::SUBTITLE);
			$criteria->addSelectColumn(TblsearchlistingPeer::AVATARIMAGE);
			$criteria->addSelectColumn(TblsearchlistingPeer::FBURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::TWURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::YTURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::LIURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::USERID);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYNAME);
			$criteria->addSelectColumn(TblsearchlistingPeer::FIRSTNAME);
			$criteria->addSelectColumn(TblsearchlistingPeer::MIDDLENAME);
			$criteria->addSelectColumn(TblsearchlistingPeer::LASTNAME);
			$criteria->addSelectColumn(TblsearchlistingPeer::NAMETITLE);
			$criteria->addSelectColumn(TblsearchlistingPeer::CREDENTIALS);
			$criteria->addSelectColumn(TblsearchlistingPeer::GENDER);
			$criteria->addSelectColumn(TblsearchlistingPeer::USECOMPANYNAME);
			$criteria->addSelectColumn(TblsearchlistingPeer::SKYPENAME);
			$criteria->addSelectColumn(TblsearchlistingPeer::HIDESTREET);
			$criteria->addSelectColumn(TblsearchlistingPeer::AGECHILDREN);
			$criteria->addSelectColumn(TblsearchlistingPeer::AGEPRETEEN);
			$criteria->addSelectColumn(TblsearchlistingPeer::AGETEEN);
			$criteria->addSelectColumn(TblsearchlistingPeer::AGEADULT);
			$criteria->addSelectColumn(TblsearchlistingPeer::AGEELDERLY);
			$criteria->addSelectColumn(TblsearchlistingPeer::AGETODDLER);
			$criteria->addSelectColumn(TblsearchlistingPeer::CLIENTGENDER);
			$criteria->addSelectColumn(TblsearchlistingPeer::RELIGION);
			$criteria->addSelectColumn(TblsearchlistingPeer::CLIENTETHNICITY1);
			$criteria->addSelectColumn(TblsearchlistingPeer::CLIENTETHNICITY2);
			$criteria->addSelectColumn(TblsearchlistingPeer::LANGUAGE1);
			$criteria->addSelectColumn(TblsearchlistingPeer::LANGUAGE2);
			$criteria->addSelectColumn(TblsearchlistingPeer::GPURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::ISSLIDINGSCALE);
			$criteria->addSelectColumn(TblsearchlistingPeer::FREEINITIAL);
			$criteria->addSelectColumn(TblsearchlistingPeer::FREEPHONE);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTACH);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTAMEX);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTCASH);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTCHECK);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTDISCOVER);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTMASTERCARD);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTVISA);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTPAYPAL);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTWIRE);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTINSURANCE);
			$criteria->addSelectColumn(TblsearchlistingPeer::ACCEPTOON);
			$criteria->addSelectColumn(TblsearchlistingPeer::HASMALPRACTICE);
			$criteria->addSelectColumn(TblsearchlistingPeer::FEEDIMAGE);
			$criteria->addSelectColumn(TblsearchlistingPeer::PINTERESTURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::QUORAURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYPHONE2);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYPHONE3);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYEMAIL);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYADDRESS2);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYCITY2);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYSTATE2);
			$criteria->addSelectColumn(TblsearchlistingPeer::COMPANYZIP2);
			$criteria->addSelectColumn(TblsearchlistingPeer::IGURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::SUMMARY);
			$criteria->addSelectColumn(TblsearchlistingPeer::VIDEOURL);
			$criteria->addSelectColumn(TblsearchlistingPeer::PRICE1);
			$criteria->addSelectColumn(TblsearchlistingPeer::PRICE2);
			$criteria->addSelectColumn(TblsearchlistingPeer::DURATION1);
			$criteria->addSelectColumn(TblsearchlistingPeer::DURATION2);
			$criteria->addSelectColumn(TblsearchlistingPeer::DATEBEGIN);
			$criteria->addSelectColumn(TblsearchlistingPeer::DATEEND);
			$criteria->addSelectColumn(TblsearchlistingPeer::MISC1);
			$criteria->addSelectColumn(TblsearchlistingPeer::MISC2);
		} else {
			$criteria->addSelectColumn($alias . '.SEARCHLISTINGID');
			$criteria->addSelectColumn($alias . '.LISTINGTITLE');
			$criteria->addSelectColumn($alias . '.LISTINGCONTENT');
			$criteria->addSelectColumn($alias . '.LISTINGKEYWORDS');
			$criteria->addSelectColumn($alias . '.LISTINGDATE');
			$criteria->addSelectColumn($alias . '.LISTINGURL');
			$criteria->addSelectColumn($alias . '.COMPANYID');
			$criteria->addSelectColumn($alias . '.LANDINGPAGEID');
			$criteria->addSelectColumn($alias . '.LISTINGDESC');
			$criteria->addSelectColumn($alias . '.ISLANDINGPAGE');
			$criteria->addSelectColumn($alias . '.COMPANYADDRESS');
			$criteria->addSelectColumn($alias . '.COMPANYCITY');
			$criteria->addSelectColumn($alias . '.COMPANYSTATE');
			$criteria->addSelectColumn($alias . '.COMPANYZIP');
			$criteria->addSelectColumn($alias . '.COMPANYURL');
			$criteria->addSelectColumn($alias . '.ISARTICLEPAGE');
			$criteria->addSelectColumn($alias . '.ARTICLETEMPLATE');
			$criteria->addSelectColumn($alias . '.REGIONCODE');
			$criteria->addSelectColumn($alias . '.ISPREMIUM');
			$criteria->addSelectColumn($alias . '.IGNORECONTENT');
			$criteria->addSelectColumn($alias . '.DOMAINKEY');
			$criteria->addSelectColumn($alias . '.STAFF');
			$criteria->addSelectColumn($alias . '.CLIENTFOCUS');
			$criteria->addSelectColumn($alias . '.COMPANYIMAGE');
			$criteria->addSelectColumn($alias . '.COMPANYPHONE');
			$criteria->addSelectColumn($alias . '.SUBTITLE');
			$criteria->addSelectColumn($alias . '.AVATARIMAGE');
			$criteria->addSelectColumn($alias . '.FBURL');
			$criteria->addSelectColumn($alias . '.TWURL');
			$criteria->addSelectColumn($alias . '.YTURL');
			$criteria->addSelectColumn($alias . '.LIURL');
			$criteria->addSelectColumn($alias . '.USERID');
			$criteria->addSelectColumn($alias . '.COMPANYNAME');
			$criteria->addSelectColumn($alias . '.FIRSTNAME');
			$criteria->addSelectColumn($alias . '.MIDDLENAME');
			$criteria->addSelectColumn($alias . '.LASTNAME');
			$criteria->addSelectColumn($alias . '.NAMETITLE');
			$criteria->addSelectColumn($alias . '.CREDENTIALS');
			$criteria->addSelectColumn($alias . '.GENDER');
			$criteria->addSelectColumn($alias . '.USECOMPANYNAME');
			$criteria->addSelectColumn($alias . '.SKYPENAME');
			$criteria->addSelectColumn($alias . '.HIDESTREET');
			$criteria->addSelectColumn($alias . '.AGECHILDREN');
			$criteria->addSelectColumn($alias . '.AGEPRETEEN');
			$criteria->addSelectColumn($alias . '.AGETEEN');
			$criteria->addSelectColumn($alias . '.AGEADULT');
			$criteria->addSelectColumn($alias . '.AGEELDERLY');
			$criteria->addSelectColumn($alias . '.AGETODDLER');
			$criteria->addSelectColumn($alias . '.CLIENTGENDER');
			$criteria->addSelectColumn($alias . '.RELIGION');
			$criteria->addSelectColumn($alias . '.CLIENTETHNICITY1');
			$criteria->addSelectColumn($alias . '.CLIENTETHNICITY2');
			$criteria->addSelectColumn($alias . '.LANGUAGE1');
			$criteria->addSelectColumn($alias . '.LANGUAGE2');
			$criteria->addSelectColumn($alias . '.GPURL');
			$criteria->addSelectColumn($alias . '.ISSLIDINGSCALE');
			$criteria->addSelectColumn($alias . '.FREEINITIAL');
			$criteria->addSelectColumn($alias . '.FREEPHONE');
			$criteria->addSelectColumn($alias . '.ACCEPTACH');
			$criteria->addSelectColumn($alias . '.ACCEPTAMEX');
			$criteria->addSelectColumn($alias . '.ACCEPTCASH');
			$criteria->addSelectColumn($alias . '.ACCEPTCHECK');
			$criteria->addSelectColumn($alias . '.ACCEPTDISCOVER');
			$criteria->addSelectColumn($alias . '.ACCEPTMASTERCARD');
			$criteria->addSelectColumn($alias . '.ACCEPTVISA');
			$criteria->addSelectColumn($alias . '.ACCEPTPAYPAL');
			$criteria->addSelectColumn($alias . '.ACCEPTWIRE');
			$criteria->addSelectColumn($alias . '.ACCEPTINSURANCE');
			$criteria->addSelectColumn($alias . '.ACCEPTOON');
			$criteria->addSelectColumn($alias . '.HASMALPRACTICE');
			$criteria->addSelectColumn($alias . '.FEEDIMAGE');
			$criteria->addSelectColumn($alias . '.PINTERESTURL');
			$criteria->addSelectColumn($alias . '.QUORAURL');
			$criteria->addSelectColumn($alias . '.COMPANYPHONE2');
			$criteria->addSelectColumn($alias . '.COMPANYPHONE3');
			$criteria->addSelectColumn($alias . '.COMPANYEMAIL');
			$criteria->addSelectColumn($alias . '.COMPANYADDRESS2');
			$criteria->addSelectColumn($alias . '.COMPANYCITY2');
			$criteria->addSelectColumn($alias . '.COMPANYSTATE2');
			$criteria->addSelectColumn($alias . '.COMPANYZIP2');
			$criteria->addSelectColumn($alias . '.IGURL');
			$criteria->addSelectColumn($alias . '.SUMMARY');
			$criteria->addSelectColumn($alias . '.VIDEOURL');
			$criteria->addSelectColumn($alias . '.PRICE1');
			$criteria->addSelectColumn($alias . '.PRICE2');
			$criteria->addSelectColumn($alias . '.DURATION1');
			$criteria->addSelectColumn($alias . '.DURATION2');
			$criteria->addSelectColumn($alias . '.DATEBEGIN');
			$criteria->addSelectColumn($alias . '.DATEEND');
			$criteria->addSelectColumn($alias . '.MISC1');
			$criteria->addSelectColumn($alias . '.MISC2');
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
		$criteria->setPrimaryTableName(TblsearchlistingPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblsearchlistingPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_READ);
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
	 * @return     Tblsearchlisting
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblsearchlistingPeer::doSelect($critcopy, $con);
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
		return TblsearchlistingPeer::populateObjects(TblsearchlistingPeer::doSelectStmt($criteria, $con));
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
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblsearchlistingPeer::addSelectColumns($criteria);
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
	 * @param      Tblsearchlisting $value A Tblsearchlisting object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblsearchlisting $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getSearchListingID();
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
	 * @param      mixed $value A Tblsearchlisting object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblsearchlisting) {
				$key = (string) $value->getSearchListingID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblsearchlisting object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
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
	 * @return     Tblsearchlisting Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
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
	 * Method to invalidate the instance pool of all tables related to tblSearchListing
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
		$cls = TblsearchlistingPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblsearchlistingPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblsearchlistingPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblsearchlistingPeer::addInstanceToPool($obj, $key);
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
	 * @return     array (Tblsearchlisting object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblsearchlistingPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblsearchlistingPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblsearchlistingPeer::NUM_COLUMNS;
		} else {
			$cls = TblsearchlistingPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblsearchlistingPeer::addInstanceToPool($obj, $key);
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
	  $dbMap = Propel::getDatabaseMap(BaseTblsearchlistingPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblsearchlistingPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblsearchlistingTableMap());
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
		return $withPrefix ? TblsearchlistingPeer::CLASS_DEFAULT : TblsearchlistingPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblsearchlisting or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblsearchlisting object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblsearchlisting object
		}

		if ($criteria->containsKey(TblsearchlistingPeer::SEARCHLISTINGID) && $criteria->keyContainsValue(TblsearchlistingPeer::SEARCHLISTINGID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblsearchlistingPeer::SEARCHLISTINGID.')');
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
	 * Method perform an UPDATE on the database, given a Tblsearchlisting or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblsearchlisting object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblsearchlistingPeer::SEARCHLISTINGID);
			$value = $criteria->remove(TblsearchlistingPeer::SEARCHLISTINGID);
			if ($value) {
				$selectCriteria->add(TblsearchlistingPeer::SEARCHLISTINGID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblsearchlistingPeer::TABLE_NAME);
			}

		} else { // $values is Tblsearchlisting object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblSearchListing table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblsearchlistingPeer::TABLE_NAME, $con, TblsearchlistingPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblsearchlistingPeer::clearInstancePool();
			TblsearchlistingPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblsearchlisting or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblsearchlisting object or primary key or array of primary keys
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
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblsearchlistingPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblsearchlisting) { // it's a model object
			// invalidate the cache for this single object
			TblsearchlistingPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblsearchlistingPeer::SEARCHLISTINGID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblsearchlistingPeer::removeInstanceFromPool($singleval);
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
			TblsearchlistingPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblsearchlisting object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblsearchlisting $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblsearchlisting $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblsearchlistingPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblsearchlistingPeer::TABLE_NAME);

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

		return BasePeer::doValidate(TblsearchlistingPeer::DATABASE_NAME, TblsearchlistingPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblsearchlisting
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblsearchlistingPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblsearchlistingPeer::DATABASE_NAME);
		$criteria->add(TblsearchlistingPeer::SEARCHLISTINGID, $pk);

		$v = TblsearchlistingPeer::doSelect($criteria, $con);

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
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblsearchlistingPeer::DATABASE_NAME);
			$criteria->add(TblsearchlistingPeer::SEARCHLISTINGID, $pks, Criteria::IN);
			$objs = TblsearchlistingPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblsearchlistingPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblsearchlistingPeer::buildTableMap();

