<?php



/**
 * This class defines the structure of the 'tblSearchListing' table.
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
class TblsearchlistingTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblsearchlistingTableMap';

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
		$this->setName('tblSearchListing');
		$this->setPhpName('Tblsearchlisting');
		$this->setClassname('Tblsearchlisting');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('SEARCHLISTINGID', 'SearchListingID', 'INTEGER', true, null, null);
		$this->addColumn('LISTINGTITLE', 'ListingTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('LISTINGCONTENT', 'ListingContent', 'LONGVARCHAR', false, null, null);
		$this->addColumn('LISTINGKEYWORDS', 'ListingKeywords', 'LONGVARCHAR', false, null, null);
		$this->addColumn('LISTINGDATE', 'ListingDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('LISTINGURL', 'ListingURL', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('LANDINGPAGEID', 'LandingPageID', 'INTEGER', false, null, null);
		$this->addColumn('LISTINGDESC', 'ListingDesc', 'VARCHAR', false, 255, null);
		$this->addColumn('ISLANDINGPAGE', 'IsLandingPage', 'TINYINT', false, null, 0);
		$this->addColumn('COMPANYADDRESS', 'CompanyAddress', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYCITY', 'CompanyCity', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYSTATE', 'CompanyState', 'VARCHAR', false, 50, null);
		$this->addColumn('COMPANYZIP', 'CompanyZip', 'VARCHAR', false, 50, null);
		$this->addColumn('COMPANYURL', 'CompanyURL', 'VARCHAR', false, 255, null);
		$this->addColumn('ISARTICLEPAGE', 'IsArticlePage', 'TINYINT', false, null, 0);
		$this->addColumn('ARTICLETEMPLATE', 'ArticleTemplate', 'INTEGER', false, null, null);
		$this->addColumn('REGIONCODE', 'RegionCode', 'VARCHAR', false, 255, null);
		$this->addColumn('ISPREMIUM', 'IsPremium', 'TINYINT', false, null, 0);
		$this->addColumn('IGNORECONTENT', 'IgnoreContent', 'TINYINT', false, null, 0);
		$this->addColumn('DOMAINKEY', 'DomainKey', 'VARCHAR', false, 255, null);
		$this->addColumn('STAFF', 'Staff', 'LONGVARCHAR', false, null, null);
		$this->addColumn('CLIENTFOCUS', 'ClientFocus', 'LONGVARCHAR', false, null, null);
		$this->addColumn('COMPANYIMAGE', 'CompanyImage', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYPHONE', 'CompanyPhone', 'VARCHAR', false, 20, null);
		$this->addColumn('SUBTITLE', 'SubTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('AVATARIMAGE', 'AvatarImage', 'VARCHAR', false, 255, null);
		$this->addColumn('FBURL', 'FBURL', 'VARCHAR', false, 255, null);
		$this->addColumn('TWURL', 'TWURL', 'VARCHAR', false, 255, null);
		$this->addColumn('YTURL', 'YTURL', 'VARCHAR', false, 255, null);
		$this->addColumn('LIURL', 'LIURL', 'VARCHAR', false, 255, null);
		$this->addColumn('USERID', 'UserID', 'INTEGER', false, 10, null);
		$this->addColumn('COMPANYNAME', 'CompanyName', 'VARCHAR', false, 255, null);
		$this->addColumn('FIRSTNAME', 'FirstName', 'VARCHAR', false, 255, null);
		$this->addColumn('MIDDLENAME', 'MiddleName', 'VARCHAR', false, 255, null);
		$this->addColumn('LASTNAME', 'LastName', 'VARCHAR', false, 255, null);
		$this->addColumn('NAMETITLE', 'NameTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('CREDENTIALS', 'Credentials', 'VARCHAR', false, 255, null);
		$this->addColumn('GENDER', 'Gender', 'VARCHAR', false, 255, null);
		$this->addColumn('USECOMPANYNAME', 'UseCompanyName', 'TINYINT', false, null, 0);
		$this->addColumn('SKYPENAME', 'SkypeName', 'VARCHAR', false, 100, null);
		$this->addColumn('HIDESTREET', 'HideStreet', 'TINYINT', false, null, 0);
		$this->addColumn('AGECHILDREN', 'AgeChildren', 'TINYINT', false, null, 0);
		$this->addColumn('AGEPRETEEN', 'AgePreteen', 'TINYINT', false, null, 0);
		$this->addColumn('AGETEEN', 'AgeTeen', 'TINYINT', false, null, 0);
		$this->addColumn('AGEADULT', 'AgeAdult', 'TINYINT', false, null, 0);
		$this->addColumn('AGEELDERLY', 'AgeElderly', 'TINYINT', false, null, 0);
		$this->addColumn('AGETODDLER', 'AgeToddler', 'TINYINT', false, null, 0);
		$this->addColumn('CLIENTGENDER', 'ClientGender', 'VARCHAR', false, 50, null);
		$this->addColumn('RELIGION', 'Religion', 'VARCHAR', false, 255, null);
		$this->addColumn('CLIENTETHNICITY1', 'ClientEthnicity1', 'VARCHAR', false, 100, null);
		$this->addColumn('CLIENTETHNICITY2', 'ClientEthnicity2', 'VARCHAR', false, 100, null);
		$this->addColumn('LANGUAGE1', 'Language1', 'VARCHAR', false, 100, null);
		$this->addColumn('LANGUAGE2', 'Language2', 'VARCHAR', false, 100, null);
		$this->addColumn('GPURL', 'GPURL', 'VARCHAR', false, 255, null);
		$this->addColumn('ISSLIDINGSCALE', 'IsSlidingScale', 'TINYINT', false, null, 0);
		$this->addColumn('FREEINITIAL', 'FreeInitial', 'TINYINT', false, null, 0);
		$this->addColumn('FREEPHONE', 'FreePhone', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTACH', 'AcceptACH', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTAMEX', 'AcceptAmex', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTCASH', 'AcceptCash', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTCHECK', 'AcceptCheck', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTDISCOVER', 'AcceptDiscover', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTMASTERCARD', 'AcceptMastercard', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTVISA', 'AcceptVisa', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTPAYPAL', 'AcceptPaypal', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTWIRE', 'AcceptWire', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTINSURANCE', 'AcceptInsurance', 'TINYINT', false, null, 0);
		$this->addColumn('ACCEPTOON', 'AcceptOON', 'TINYINT', false, null, 0);
		$this->addColumn('HASMALPRACTICE', 'HasMalpractice', 'TINYINT', false, null, 0);
		$this->addColumn('FEEDIMAGE', 'FeedImage', 'VARCHAR', false, 255, null);
		$this->addColumn('PINTERESTURL', 'PinterestURL', 'VARCHAR', false, 255, null);
		$this->addColumn('QUORAURL', 'QuoraURL', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYPHONE2', 'CompanyPhone2', 'VARCHAR', false, 20, null);
		$this->addColumn('COMPANYPHONE3', 'CompanyPhone3', 'VARCHAR', false, 20, null);
		$this->addColumn('COMPANYEMAIL', 'CompanyEmail', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYADDRESS2', 'CompanyAddress2', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYCITY2', 'CompanyCity2', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYSTATE2', 'CompanyState2', 'VARCHAR', false, 50, null);
		$this->addColumn('COMPANYZIP2', 'CompanyZip2', 'VARCHAR', false, 50, null);
		$this->addColumn('IGURL', 'IGURL', 'VARCHAR', false, 255, null);
		$this->addColumn('SUMMARY', 'Summary', 'VARCHAR', false, 255, null);
		$this->addColumn('VIDEOURL', 'VideoURL', 'VARCHAR', false, 255, null);
		$this->addColumn('PRICE1', 'Price1', 'VARCHAR', false, 255, null);
		$this->addColumn('PRICE2', 'Price2', 'VARCHAR', false, 255, null);
		$this->addColumn('DURATION1', 'Duration1', 'VARCHAR', false, 255, null);
		$this->addColumn('DURATION2', 'Duration2', 'VARCHAR', false, 255, null);
		$this->addColumn('DATEBEGIN', 'DateBegin', 'VARCHAR', false, 255, null);
		$this->addColumn('DATEEND', 'DateEnd', 'VARCHAR', false, 255, null);
		$this->addColumn('MISC1', 'Misc1', 'VARCHAR', false, 255, null);
		$this->addColumn('MISC2', 'Misc2', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblsearchlistingTableMap
