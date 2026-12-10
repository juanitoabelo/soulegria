<?php



/**
 * This class defines the structure of the 'tblCompany' table.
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
class TblcompanyTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblcompanyTableMap';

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
		$this->setName('tblCompany');
		$this->setPhpName('Tblcompany');
		$this->setClassname('Tblcompany');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('COMPANYID', 'CompanyID', 'INTEGER', true, null, null);
		$this->addColumn('COMPANYNAME', 'CompanyName', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYLOGO', 'CompanyLogo', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYTYPE', 'CompanyType', 'INTEGER', false, null, null);
		$this->addColumn('INFLUENCERORADVOCATE', 'InfluencerOrAdvocate', 'VARCHAR', false, 100, 'Influencer');
		$this->addColumn('ENTEREDBY', 'EnteredBy', 'INTEGER', false, null, null);
		$this->addColumn('SLOGAN', 'Slogan', 'VARCHAR', false, 255, null);
		$this->addColumn('ADDRESS', 'Address', 'VARCHAR', false, 255, null);
		$this->addColumn('CITY', 'City', 'VARCHAR', false, 255, null);
		$this->addColumn('STATE', 'State', 'VARCHAR', false, 255, null);
		$this->addColumn('ZIP', 'Zip', 'VARCHAR', false, 50, null);
		$this->addColumn('COUNTRY', 'Country', 'VARCHAR', false, 255, null);
		$this->addColumn('PHONE', 'Phone', 'VARCHAR', false, 50, null);
		$this->addColumn('PHONELINK', 'PhoneLink', 'VARCHAR', false, 50, null);
		$this->addColumn('EMAIL', 'Email', 'VARCHAR', false, 255, null);
		$this->addColumn('FACEBOOKURL', 'FacebookURL', 'VARCHAR', false, 255, null);
		$this->addColumn('TWITTERURL', 'TwitterURL', 'VARCHAR', false, 255, null);
		$this->addColumn('TYPECOMPANY', 'TypeCompany', 'VARCHAR', false, 255, null);
		$this->addColumn('TYPECOMPANYLEVEL2', 'TypeCompanyLevel2', 'VARCHAR', false, 255, null);
		$this->addColumn('TYPECOMPANYLEVEL3', 'TypeCompanyLevel3', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYDESCRIPTION', 'CompanyDescription', 'VARCHAR', false, 255, null);
		$this->addColumn('LANGUAGE1', 'Language1', 'VARCHAR', false, 255, null);
		$this->addColumn('LANGUAGE2', 'Language2', 'VARCHAR', false, 255, null);
		$this->addColumn('CONTACTPHONE', 'ContactPhone', 'VARCHAR', false, 255, null);
		$this->addColumn('LAT', 'Lat', 'VARCHAR', false, 255, null);
		$this->addColumn('LON', 'Lon', 'VARCHAR', false, 255, null);
		$this->addColumn('LOGOONEBYONE', 'LogoOneByOne', 'VARCHAR', false, 255, null);
		$this->addColumn('LOGOFOURBYTHREE', 'LogoFourByThree', 'VARCHAR', false, 255, null);
		$this->addColumn('LOGOSIXTEENBYNINE', 'LogoSixteenByNine', 'VARCHAR', false, 255, null);
		$this->addColumn('FAX', 'Fax', 'VARCHAR', false, 255, null);
		$this->addColumn('FACEBOOKPIXEL', 'FacebookPixel', 'VARCHAR', false, 255, null);
		$this->addColumn('ANALYTICSID', 'AnalyticsID', 'VARCHAR', false, 255, null);
		$this->addColumn('ANALYTICSAPIID', 'AnalyticsAPIID', 'VARCHAR', false, 255, null);
		$this->addColumn('GOOGLEVERIFICATION', 'GoogleVerification', 'VARCHAR', false, 255, null);
		$this->addColumn('YOUTUBEURL', 'YoutubeURL', 'VARCHAR', false, 255, null);
		$this->addColumn('INSTAGRAMURL', 'InstagramURL', 'VARCHAR', false, 255, null);
		$this->addColumn('LINKEDINURL', 'LinkedInURL', 'VARCHAR', false, 255, null);
		$this->addColumn('PINTERESTURL', 'PinterestURL', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYMAP', 'CompanyMap', 'VARCHAR', false, 255, null);
		$this->addColumn('NEWPATIENTS', 'NewPatients', 'VARCHAR', false, 255, null);
		$this->addColumn('MEDICALSPECIALTY', 'MedicalSpecialty', 'VARCHAR', false, 255, null);
		$this->addColumn('AVAILABLESERVICE', 'AvailableService', 'VARCHAR', false, 255, null);
		$this->addColumn('PRICERANGE', 'PriceRange', 'VARCHAR', false, 255, null);
		$this->addColumn('PAYMENTACCEPTED', 'PaymentAccepted', 'VARCHAR', false, 255, null);
		$this->addColumn('MONDAYOPEN', 'MondayOpen', 'VARCHAR', false, 50, null);
		$this->addColumn('MONDAYCLOSE', 'MondayClose', 'VARCHAR', false, 50, null);
		$this->addColumn('TUESDAYOPEN', 'TuesdayOpen', 'VARCHAR', false, 50, null);
		$this->addColumn('TUESDAYCLOSE', 'TuesdayClose', 'VARCHAR', false, 50, null);
		$this->addColumn('WEDNESDAYOPEN', 'WednesdayOpen', 'VARCHAR', false, 50, null);
		$this->addColumn('WEDNESDAYCLOSE', 'WednesdayClose', 'VARCHAR', false, 50, null);
		$this->addColumn('THURSDAYOPEN', 'ThursdayOpen', 'VARCHAR', false, 50, null);
		$this->addColumn('THURSDAYCLOSE', 'ThursdayClose', 'VARCHAR', false, 50, null);
		$this->addColumn('FRIDAYOPEN', 'FridayOpen', 'VARCHAR', false, 50, null);
		$this->addColumn('FRIDAYCLOSE', 'FridayClose', 'VARCHAR', false, 50, null);
		$this->addColumn('SATURDAYOPEN', 'SaturdayOpen', 'VARCHAR', false, 50, null);
		$this->addColumn('SATURDAYCLOSE', 'SaturdayClose', 'VARCHAR', false, 50, null);
		$this->addColumn('SUNDAYOPEN', 'SundayOpen', 'VARCHAR', false, 50, null);
		$this->addColumn('SUNDAYCLOSE', 'SundayClose', 'VARCHAR', false, 50, null);
		$this->addColumn('RECAPTCHAKEY', 'RecaptchaKey', 'VARCHAR', false, 255, null);
		$this->addColumn('RECAPTCHASECRET', 'RecaptchaSecret', 'VARCHAR', false, 255, null);
		$this->addColumn('CONTENTAUDIENCE1', 'ContentAudience1', 'VARCHAR', false, 255, null);
		$this->addColumn('CONTENTAUDIENCE2', 'ContentAudience2', 'VARCHAR', false, 255, null);
		$this->addColumn('CONTENTAUDIENCE3', 'ContentAudience3', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYMAPLINK', 'CompanyMapLink', 'VARCHAR', false, 255, null);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblcompanyTableMap
