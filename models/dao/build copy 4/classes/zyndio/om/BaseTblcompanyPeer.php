<?php


/**
 * Base static class for performing query and update operations on the 'tblCompany' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcompanyPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblCompany';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblcompany';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblcompany';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblcompanyTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 64;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the COMPANYID field */
	const COMPANYID = 'tblCompany.COMPANYID';

	/** the column name for the COMPANYNAME field */
	const COMPANYNAME = 'tblCompany.COMPANYNAME';

	/** the column name for the COMPANYLOGO field */
	const COMPANYLOGO = 'tblCompany.COMPANYLOGO';

	/** the column name for the COMPANYTYPE field */
	const COMPANYTYPE = 'tblCompany.COMPANYTYPE';

	/** the column name for the INFLUENCERORADVOCATE field */
	const INFLUENCERORADVOCATE = 'tblCompany.INFLUENCERORADVOCATE';

	/** the column name for the ENTEREDBY field */
	const ENTEREDBY = 'tblCompany.ENTEREDBY';

	/** the column name for the SLOGAN field */
	const SLOGAN = 'tblCompany.SLOGAN';

	/** the column name for the ADDRESS field */
	const ADDRESS = 'tblCompany.ADDRESS';

	/** the column name for the CITY field */
	const CITY = 'tblCompany.CITY';

	/** the column name for the STATE field */
	const STATE = 'tblCompany.STATE';

	/** the column name for the ZIP field */
	const ZIP = 'tblCompany.ZIP';

	/** the column name for the COUNTRY field */
	const COUNTRY = 'tblCompany.COUNTRY';

	/** the column name for the PHONE field */
	const PHONE = 'tblCompany.PHONE';

	/** the column name for the PHONELINK field */
	const PHONELINK = 'tblCompany.PHONELINK';

	/** the column name for the EMAIL field */
	const EMAIL = 'tblCompany.EMAIL';

	/** the column name for the FACEBOOKURL field */
	const FACEBOOKURL = 'tblCompany.FACEBOOKURL';

	/** the column name for the TWITTERURL field */
	const TWITTERURL = 'tblCompany.TWITTERURL';

	/** the column name for the TYPECOMPANY field */
	const TYPECOMPANY = 'tblCompany.TYPECOMPANY';

	/** the column name for the TYPECOMPANYLEVEL2 field */
	const TYPECOMPANYLEVEL2 = 'tblCompany.TYPECOMPANYLEVEL2';

	/** the column name for the TYPECOMPANYLEVEL3 field */
	const TYPECOMPANYLEVEL3 = 'tblCompany.TYPECOMPANYLEVEL3';

	/** the column name for the COMPANYDESCRIPTION field */
	const COMPANYDESCRIPTION = 'tblCompany.COMPANYDESCRIPTION';

	/** the column name for the LANGUAGE1 field */
	const LANGUAGE1 = 'tblCompany.LANGUAGE1';

	/** the column name for the LANGUAGE2 field */
	const LANGUAGE2 = 'tblCompany.LANGUAGE2';

	/** the column name for the CONTACTPHONE field */
	const CONTACTPHONE = 'tblCompany.CONTACTPHONE';

	/** the column name for the LAT field */
	const LAT = 'tblCompany.LAT';

	/** the column name for the LON field */
	const LON = 'tblCompany.LON';

	/** the column name for the LOGOONEBYONE field */
	const LOGOONEBYONE = 'tblCompany.LOGOONEBYONE';

	/** the column name for the LOGOFOURBYTHREE field */
	const LOGOFOURBYTHREE = 'tblCompany.LOGOFOURBYTHREE';

	/** the column name for the LOGOSIXTEENBYNINE field */
	const LOGOSIXTEENBYNINE = 'tblCompany.LOGOSIXTEENBYNINE';

	/** the column name for the FAX field */
	const FAX = 'tblCompany.FAX';

	/** the column name for the FACEBOOKPIXEL field */
	const FACEBOOKPIXEL = 'tblCompany.FACEBOOKPIXEL';

	/** the column name for the ANALYTICSID field */
	const ANALYTICSID = 'tblCompany.ANALYTICSID';

	/** the column name for the ANALYTICSAPIID field */
	const ANALYTICSAPIID = 'tblCompany.ANALYTICSAPIID';

	/** the column name for the GOOGLEVERIFICATION field */
	const GOOGLEVERIFICATION = 'tblCompany.GOOGLEVERIFICATION';

	/** the column name for the YOUTUBEURL field */
	const YOUTUBEURL = 'tblCompany.YOUTUBEURL';

	/** the column name for the INSTAGRAMURL field */
	const INSTAGRAMURL = 'tblCompany.INSTAGRAMURL';

	/** the column name for the LINKEDINURL field */
	const LINKEDINURL = 'tblCompany.LINKEDINURL';

	/** the column name for the PINTERESTURL field */
	const PINTERESTURL = 'tblCompany.PINTERESTURL';

	/** the column name for the COMPANYMAP field */
	const COMPANYMAP = 'tblCompany.COMPANYMAP';

	/** the column name for the NEWPATIENTS field */
	const NEWPATIENTS = 'tblCompany.NEWPATIENTS';

	/** the column name for the MEDICALSPECIALTY field */
	const MEDICALSPECIALTY = 'tblCompany.MEDICALSPECIALTY';

	/** the column name for the AVAILABLESERVICE field */
	const AVAILABLESERVICE = 'tblCompany.AVAILABLESERVICE';

	/** the column name for the PRICERANGE field */
	const PRICERANGE = 'tblCompany.PRICERANGE';

	/** the column name for the PAYMENTACCEPTED field */
	const PAYMENTACCEPTED = 'tblCompany.PAYMENTACCEPTED';

	/** the column name for the MONDAYOPEN field */
	const MONDAYOPEN = 'tblCompany.MONDAYOPEN';

	/** the column name for the MONDAYCLOSE field */
	const MONDAYCLOSE = 'tblCompany.MONDAYCLOSE';

	/** the column name for the TUESDAYOPEN field */
	const TUESDAYOPEN = 'tblCompany.TUESDAYOPEN';

	/** the column name for the TUESDAYCLOSE field */
	const TUESDAYCLOSE = 'tblCompany.TUESDAYCLOSE';

	/** the column name for the WEDNESDAYOPEN field */
	const WEDNESDAYOPEN = 'tblCompany.WEDNESDAYOPEN';

	/** the column name for the WEDNESDAYCLOSE field */
	const WEDNESDAYCLOSE = 'tblCompany.WEDNESDAYCLOSE';

	/** the column name for the THURSDAYOPEN field */
	const THURSDAYOPEN = 'tblCompany.THURSDAYOPEN';

	/** the column name for the THURSDAYCLOSE field */
	const THURSDAYCLOSE = 'tblCompany.THURSDAYCLOSE';

	/** the column name for the FRIDAYOPEN field */
	const FRIDAYOPEN = 'tblCompany.FRIDAYOPEN';

	/** the column name for the FRIDAYCLOSE field */
	const FRIDAYCLOSE = 'tblCompany.FRIDAYCLOSE';

	/** the column name for the SATURDAYOPEN field */
	const SATURDAYOPEN = 'tblCompany.SATURDAYOPEN';

	/** the column name for the SATURDAYCLOSE field */
	const SATURDAYCLOSE = 'tblCompany.SATURDAYCLOSE';

	/** the column name for the SUNDAYOPEN field */
	const SUNDAYOPEN = 'tblCompany.SUNDAYOPEN';

	/** the column name for the SUNDAYCLOSE field */
	const SUNDAYCLOSE = 'tblCompany.SUNDAYCLOSE';

	/** the column name for the RECAPTCHAKEY field */
	const RECAPTCHAKEY = 'tblCompany.RECAPTCHAKEY';

	/** the column name for the RECAPTCHASECRET field */
	const RECAPTCHASECRET = 'tblCompany.RECAPTCHASECRET';

	/** the column name for the CONTENTAUDIENCE1 field */
	const CONTENTAUDIENCE1 = 'tblCompany.CONTENTAUDIENCE1';

	/** the column name for the CONTENTAUDIENCE2 field */
	const CONTENTAUDIENCE2 = 'tblCompany.CONTENTAUDIENCE2';

	/** the column name for the CONTENTAUDIENCE3 field */
	const CONTENTAUDIENCE3 = 'tblCompany.CONTENTAUDIENCE3';

	/** the column name for the COMPANYMAPLINK field */
	const COMPANYMAPLINK = 'tblCompany.COMPANYMAPLINK';

	/**
	 * An identiy map to hold any loaded instances of Tblcompany objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblcompany[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('CompanyID', 'CompanyName', 'CompanyLogo', 'CompanyType', 'InfluencerOrAdvocate', 'EnteredBy', 'Slogan', 'Address', 'City', 'State', 'Zip', 'Country', 'Phone', 'PhoneLink', 'Email', 'FacebookURL', 'TwitterURL', 'TypeCompany', 'TypeCompanyLevel2', 'TypeCompanyLevel3', 'CompanyDescription', 'Language1', 'Language2', 'ContactPhone', 'Lat', 'Lon', 'LogoOneByOne', 'LogoFourByThree', 'LogoSixteenByNine', 'Fax', 'FacebookPixel', 'AnalyticsID', 'AnalyticsAPIID', 'GoogleVerification', 'YoutubeURL', 'InstagramURL', 'LinkedInURL', 'PinterestURL', 'CompanyMap', 'NewPatients', 'MedicalSpecialty', 'AvailableService', 'PriceRange', 'PaymentAccepted', 'MondayOpen', 'MondayClose', 'TuesdayOpen', 'TuesdayClose', 'WednesdayOpen', 'WednesdayClose', 'ThursdayOpen', 'ThursdayClose', 'FridayOpen', 'FridayClose', 'SaturdayOpen', 'SaturdayClose', 'SundayOpen', 'SundayClose', 'RecaptchaKey', 'RecaptchaSecret', 'ContentAudience1', 'ContentAudience2', 'ContentAudience3', 'CompanyMapLink', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('companyID', 'companyName', 'companyLogo', 'companyType', 'influencerOrAdvocate', 'enteredBy', 'slogan', 'address', 'city', 'state', 'zip', 'country', 'phone', 'phoneLink', 'email', 'facebookURL', 'twitterURL', 'typeCompany', 'typeCompanyLevel2', 'typeCompanyLevel3', 'companyDescription', 'language1', 'language2', 'contactPhone', 'lat', 'lon', 'logoOneByOne', 'logoFourByThree', 'logoSixteenByNine', 'fax', 'facebookPixel', 'analyticsID', 'analyticsAPIID', 'googleVerification', 'youtubeURL', 'instagramURL', 'linkedInURL', 'pinterestURL', 'companyMap', 'newPatients', 'medicalSpecialty', 'availableService', 'priceRange', 'paymentAccepted', 'mondayOpen', 'mondayClose', 'tuesdayOpen', 'tuesdayClose', 'wednesdayOpen', 'wednesdayClose', 'thursdayOpen', 'thursdayClose', 'fridayOpen', 'fridayClose', 'saturdayOpen', 'saturdayClose', 'sundayOpen', 'sundayClose', 'recaptchaKey', 'recaptchaSecret', 'contentAudience1', 'contentAudience2', 'contentAudience3', 'companyMapLink', ),
		BasePeer::TYPE_COLNAME => array (self::COMPANYID, self::COMPANYNAME, self::COMPANYLOGO, self::COMPANYTYPE, self::INFLUENCERORADVOCATE, self::ENTEREDBY, self::SLOGAN, self::ADDRESS, self::CITY, self::STATE, self::ZIP, self::COUNTRY, self::PHONE, self::PHONELINK, self::EMAIL, self::FACEBOOKURL, self::TWITTERURL, self::TYPECOMPANY, self::TYPECOMPANYLEVEL2, self::TYPECOMPANYLEVEL3, self::COMPANYDESCRIPTION, self::LANGUAGE1, self::LANGUAGE2, self::CONTACTPHONE, self::LAT, self::LON, self::LOGOONEBYONE, self::LOGOFOURBYTHREE, self::LOGOSIXTEENBYNINE, self::FAX, self::FACEBOOKPIXEL, self::ANALYTICSID, self::ANALYTICSAPIID, self::GOOGLEVERIFICATION, self::YOUTUBEURL, self::INSTAGRAMURL, self::LINKEDINURL, self::PINTERESTURL, self::COMPANYMAP, self::NEWPATIENTS, self::MEDICALSPECIALTY, self::AVAILABLESERVICE, self::PRICERANGE, self::PAYMENTACCEPTED, self::MONDAYOPEN, self::MONDAYCLOSE, self::TUESDAYOPEN, self::TUESDAYCLOSE, self::WEDNESDAYOPEN, self::WEDNESDAYCLOSE, self::THURSDAYOPEN, self::THURSDAYCLOSE, self::FRIDAYOPEN, self::FRIDAYCLOSE, self::SATURDAYOPEN, self::SATURDAYCLOSE, self::SUNDAYOPEN, self::SUNDAYCLOSE, self::RECAPTCHAKEY, self::RECAPTCHASECRET, self::CONTENTAUDIENCE1, self::CONTENTAUDIENCE2, self::CONTENTAUDIENCE3, self::COMPANYMAPLINK, ),
		BasePeer::TYPE_RAW_COLNAME => array ('COMPANYID', 'COMPANYNAME', 'COMPANYLOGO', 'COMPANYTYPE', 'INFLUENCERORADVOCATE', 'ENTEREDBY', 'SLOGAN', 'ADDRESS', 'CITY', 'STATE', 'ZIP', 'COUNTRY', 'PHONE', 'PHONELINK', 'EMAIL', 'FACEBOOKURL', 'TWITTERURL', 'TYPECOMPANY', 'TYPECOMPANYLEVEL2', 'TYPECOMPANYLEVEL3', 'COMPANYDESCRIPTION', 'LANGUAGE1', 'LANGUAGE2', 'CONTACTPHONE', 'LAT', 'LON', 'LOGOONEBYONE', 'LOGOFOURBYTHREE', 'LOGOSIXTEENBYNINE', 'FAX', 'FACEBOOKPIXEL', 'ANALYTICSID', 'ANALYTICSAPIID', 'GOOGLEVERIFICATION', 'YOUTUBEURL', 'INSTAGRAMURL', 'LINKEDINURL', 'PINTERESTURL', 'COMPANYMAP', 'NEWPATIENTS', 'MEDICALSPECIALTY', 'AVAILABLESERVICE', 'PRICERANGE', 'PAYMENTACCEPTED', 'MONDAYOPEN', 'MONDAYCLOSE', 'TUESDAYOPEN', 'TUESDAYCLOSE', 'WEDNESDAYOPEN', 'WEDNESDAYCLOSE', 'THURSDAYOPEN', 'THURSDAYCLOSE', 'FRIDAYOPEN', 'FRIDAYCLOSE', 'SATURDAYOPEN', 'SATURDAYCLOSE', 'SUNDAYOPEN', 'SUNDAYCLOSE', 'RECAPTCHAKEY', 'RECAPTCHASECRET', 'CONTENTAUDIENCE1', 'CONTENTAUDIENCE2', 'CONTENTAUDIENCE3', 'COMPANYMAPLINK', ),
		BasePeer::TYPE_FIELDNAME => array ('CompanyID', 'CompanyName', 'CompanyLogo', 'CompanyType', 'InfluencerOrAdvocate', 'EnteredBy', 'Slogan', 'Address', 'City', 'State', 'Zip', 'Country', 'Phone', 'PhoneLink', 'Email', 'FacebookURL', 'TwitterURL', 'TypeCompany', 'TypeCompanyLevel2', 'TypeCompanyLevel3', 'CompanyDescription', 'Language1', 'Language2', 'ContactPhone', 'Lat', 'Lon', 'LogoOneByOne', 'LogoFourByThree', 'LogoSixteenByNine', 'Fax', 'FacebookPixel', 'AnalyticsID', 'AnalyticsAPIID', 'GoogleVerification', 'YoutubeURL', 'InstagramURL', 'LinkedInURL', 'PinterestURL', 'CompanyMap', 'NewPatients', 'MedicalSpecialty', 'AvailableService', 'PriceRange', 'PaymentAccepted', 'MondayOpen', 'MondayClose', 'TuesdayOpen', 'TuesdayClose', 'WednesdayOpen', 'WednesdayClose', 'ThursdayOpen', 'ThursdayClose', 'FridayOpen', 'FridayClose', 'SaturdayOpen', 'SaturdayClose', 'SundayOpen', 'SundayClose', 'RecaptchaKey', 'RecaptchaSecret', 'ContentAudience1', 'ContentAudience2', 'ContentAudience3', 'CompanyMapLink', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('CompanyID' => 0, 'CompanyName' => 1, 'CompanyLogo' => 2, 'CompanyType' => 3, 'InfluencerOrAdvocate' => 4, 'EnteredBy' => 5, 'Slogan' => 6, 'Address' => 7, 'City' => 8, 'State' => 9, 'Zip' => 10, 'Country' => 11, 'Phone' => 12, 'PhoneLink' => 13, 'Email' => 14, 'FacebookURL' => 15, 'TwitterURL' => 16, 'TypeCompany' => 17, 'TypeCompanyLevel2' => 18, 'TypeCompanyLevel3' => 19, 'CompanyDescription' => 20, 'Language1' => 21, 'Language2' => 22, 'ContactPhone' => 23, 'Lat' => 24, 'Lon' => 25, 'LogoOneByOne' => 26, 'LogoFourByThree' => 27, 'LogoSixteenByNine' => 28, 'Fax' => 29, 'FacebookPixel' => 30, 'AnalyticsID' => 31, 'AnalyticsAPIID' => 32, 'GoogleVerification' => 33, 'YoutubeURL' => 34, 'InstagramURL' => 35, 'LinkedInURL' => 36, 'PinterestURL' => 37, 'CompanyMap' => 38, 'NewPatients' => 39, 'MedicalSpecialty' => 40, 'AvailableService' => 41, 'PriceRange' => 42, 'PaymentAccepted' => 43, 'MondayOpen' => 44, 'MondayClose' => 45, 'TuesdayOpen' => 46, 'TuesdayClose' => 47, 'WednesdayOpen' => 48, 'WednesdayClose' => 49, 'ThursdayOpen' => 50, 'ThursdayClose' => 51, 'FridayOpen' => 52, 'FridayClose' => 53, 'SaturdayOpen' => 54, 'SaturdayClose' => 55, 'SundayOpen' => 56, 'SundayClose' => 57, 'RecaptchaKey' => 58, 'RecaptchaSecret' => 59, 'ContentAudience1' => 60, 'ContentAudience2' => 61, 'ContentAudience3' => 62, 'CompanyMapLink' => 63, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('companyID' => 0, 'companyName' => 1, 'companyLogo' => 2, 'companyType' => 3, 'influencerOrAdvocate' => 4, 'enteredBy' => 5, 'slogan' => 6, 'address' => 7, 'city' => 8, 'state' => 9, 'zip' => 10, 'country' => 11, 'phone' => 12, 'phoneLink' => 13, 'email' => 14, 'facebookURL' => 15, 'twitterURL' => 16, 'typeCompany' => 17, 'typeCompanyLevel2' => 18, 'typeCompanyLevel3' => 19, 'companyDescription' => 20, 'language1' => 21, 'language2' => 22, 'contactPhone' => 23, 'lat' => 24, 'lon' => 25, 'logoOneByOne' => 26, 'logoFourByThree' => 27, 'logoSixteenByNine' => 28, 'fax' => 29, 'facebookPixel' => 30, 'analyticsID' => 31, 'analyticsAPIID' => 32, 'googleVerification' => 33, 'youtubeURL' => 34, 'instagramURL' => 35, 'linkedInURL' => 36, 'pinterestURL' => 37, 'companyMap' => 38, 'newPatients' => 39, 'medicalSpecialty' => 40, 'availableService' => 41, 'priceRange' => 42, 'paymentAccepted' => 43, 'mondayOpen' => 44, 'mondayClose' => 45, 'tuesdayOpen' => 46, 'tuesdayClose' => 47, 'wednesdayOpen' => 48, 'wednesdayClose' => 49, 'thursdayOpen' => 50, 'thursdayClose' => 51, 'fridayOpen' => 52, 'fridayClose' => 53, 'saturdayOpen' => 54, 'saturdayClose' => 55, 'sundayOpen' => 56, 'sundayClose' => 57, 'recaptchaKey' => 58, 'recaptchaSecret' => 59, 'contentAudience1' => 60, 'contentAudience2' => 61, 'contentAudience3' => 62, 'companyMapLink' => 63, ),
		BasePeer::TYPE_COLNAME => array (self::COMPANYID => 0, self::COMPANYNAME => 1, self::COMPANYLOGO => 2, self::COMPANYTYPE => 3, self::INFLUENCERORADVOCATE => 4, self::ENTEREDBY => 5, self::SLOGAN => 6, self::ADDRESS => 7, self::CITY => 8, self::STATE => 9, self::ZIP => 10, self::COUNTRY => 11, self::PHONE => 12, self::PHONELINK => 13, self::EMAIL => 14, self::FACEBOOKURL => 15, self::TWITTERURL => 16, self::TYPECOMPANY => 17, self::TYPECOMPANYLEVEL2 => 18, self::TYPECOMPANYLEVEL3 => 19, self::COMPANYDESCRIPTION => 20, self::LANGUAGE1 => 21, self::LANGUAGE2 => 22, self::CONTACTPHONE => 23, self::LAT => 24, self::LON => 25, self::LOGOONEBYONE => 26, self::LOGOFOURBYTHREE => 27, self::LOGOSIXTEENBYNINE => 28, self::FAX => 29, self::FACEBOOKPIXEL => 30, self::ANALYTICSID => 31, self::ANALYTICSAPIID => 32, self::GOOGLEVERIFICATION => 33, self::YOUTUBEURL => 34, self::INSTAGRAMURL => 35, self::LINKEDINURL => 36, self::PINTERESTURL => 37, self::COMPANYMAP => 38, self::NEWPATIENTS => 39, self::MEDICALSPECIALTY => 40, self::AVAILABLESERVICE => 41, self::PRICERANGE => 42, self::PAYMENTACCEPTED => 43, self::MONDAYOPEN => 44, self::MONDAYCLOSE => 45, self::TUESDAYOPEN => 46, self::TUESDAYCLOSE => 47, self::WEDNESDAYOPEN => 48, self::WEDNESDAYCLOSE => 49, self::THURSDAYOPEN => 50, self::THURSDAYCLOSE => 51, self::FRIDAYOPEN => 52, self::FRIDAYCLOSE => 53, self::SATURDAYOPEN => 54, self::SATURDAYCLOSE => 55, self::SUNDAYOPEN => 56, self::SUNDAYCLOSE => 57, self::RECAPTCHAKEY => 58, self::RECAPTCHASECRET => 59, self::CONTENTAUDIENCE1 => 60, self::CONTENTAUDIENCE2 => 61, self::CONTENTAUDIENCE3 => 62, self::COMPANYMAPLINK => 63, ),
		BasePeer::TYPE_RAW_COLNAME => array ('COMPANYID' => 0, 'COMPANYNAME' => 1, 'COMPANYLOGO' => 2, 'COMPANYTYPE' => 3, 'INFLUENCERORADVOCATE' => 4, 'ENTEREDBY' => 5, 'SLOGAN' => 6, 'ADDRESS' => 7, 'CITY' => 8, 'STATE' => 9, 'ZIP' => 10, 'COUNTRY' => 11, 'PHONE' => 12, 'PHONELINK' => 13, 'EMAIL' => 14, 'FACEBOOKURL' => 15, 'TWITTERURL' => 16, 'TYPECOMPANY' => 17, 'TYPECOMPANYLEVEL2' => 18, 'TYPECOMPANYLEVEL3' => 19, 'COMPANYDESCRIPTION' => 20, 'LANGUAGE1' => 21, 'LANGUAGE2' => 22, 'CONTACTPHONE' => 23, 'LAT' => 24, 'LON' => 25, 'LOGOONEBYONE' => 26, 'LOGOFOURBYTHREE' => 27, 'LOGOSIXTEENBYNINE' => 28, 'FAX' => 29, 'FACEBOOKPIXEL' => 30, 'ANALYTICSID' => 31, 'ANALYTICSAPIID' => 32, 'GOOGLEVERIFICATION' => 33, 'YOUTUBEURL' => 34, 'INSTAGRAMURL' => 35, 'LINKEDINURL' => 36, 'PINTERESTURL' => 37, 'COMPANYMAP' => 38, 'NEWPATIENTS' => 39, 'MEDICALSPECIALTY' => 40, 'AVAILABLESERVICE' => 41, 'PRICERANGE' => 42, 'PAYMENTACCEPTED' => 43, 'MONDAYOPEN' => 44, 'MONDAYCLOSE' => 45, 'TUESDAYOPEN' => 46, 'TUESDAYCLOSE' => 47, 'WEDNESDAYOPEN' => 48, 'WEDNESDAYCLOSE' => 49, 'THURSDAYOPEN' => 50, 'THURSDAYCLOSE' => 51, 'FRIDAYOPEN' => 52, 'FRIDAYCLOSE' => 53, 'SATURDAYOPEN' => 54, 'SATURDAYCLOSE' => 55, 'SUNDAYOPEN' => 56, 'SUNDAYCLOSE' => 57, 'RECAPTCHAKEY' => 58, 'RECAPTCHASECRET' => 59, 'CONTENTAUDIENCE1' => 60, 'CONTENTAUDIENCE2' => 61, 'CONTENTAUDIENCE3' => 62, 'COMPANYMAPLINK' => 63, ),
		BasePeer::TYPE_FIELDNAME => array ('CompanyID' => 0, 'CompanyName' => 1, 'CompanyLogo' => 2, 'CompanyType' => 3, 'InfluencerOrAdvocate' => 4, 'EnteredBy' => 5, 'Slogan' => 6, 'Address' => 7, 'City' => 8, 'State' => 9, 'Zip' => 10, 'Country' => 11, 'Phone' => 12, 'PhoneLink' => 13, 'Email' => 14, 'FacebookURL' => 15, 'TwitterURL' => 16, 'TypeCompany' => 17, 'TypeCompanyLevel2' => 18, 'TypeCompanyLevel3' => 19, 'CompanyDescription' => 20, 'Language1' => 21, 'Language2' => 22, 'ContactPhone' => 23, 'Lat' => 24, 'Lon' => 25, 'LogoOneByOne' => 26, 'LogoFourByThree' => 27, 'LogoSixteenByNine' => 28, 'Fax' => 29, 'FacebookPixel' => 30, 'AnalyticsID' => 31, 'AnalyticsAPIID' => 32, 'GoogleVerification' => 33, 'YoutubeURL' => 34, 'InstagramURL' => 35, 'LinkedInURL' => 36, 'PinterestURL' => 37, 'CompanyMap' => 38, 'NewPatients' => 39, 'MedicalSpecialty' => 40, 'AvailableService' => 41, 'PriceRange' => 42, 'PaymentAccepted' => 43, 'MondayOpen' => 44, 'MondayClose' => 45, 'TuesdayOpen' => 46, 'TuesdayClose' => 47, 'WednesdayOpen' => 48, 'WednesdayClose' => 49, 'ThursdayOpen' => 50, 'ThursdayClose' => 51, 'FridayOpen' => 52, 'FridayClose' => 53, 'SaturdayOpen' => 54, 'SaturdayClose' => 55, 'SundayOpen' => 56, 'SundayClose' => 57, 'RecaptchaKey' => 58, 'RecaptchaSecret' => 59, 'ContentAudience1' => 60, 'ContentAudience2' => 61, 'ContentAudience3' => 62, 'CompanyMapLink' => 63, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, )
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
	 * @param      string $column The column name for current table. (i.e. TblcompanyPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblcompanyPeer::TABLE_NAME.'.', $alias.'.', $column);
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
			$criteria->addSelectColumn(TblcompanyPeer::COMPANYID);
			$criteria->addSelectColumn(TblcompanyPeer::COMPANYNAME);
			$criteria->addSelectColumn(TblcompanyPeer::COMPANYLOGO);
			$criteria->addSelectColumn(TblcompanyPeer::COMPANYTYPE);
			$criteria->addSelectColumn(TblcompanyPeer::INFLUENCERORADVOCATE);
			$criteria->addSelectColumn(TblcompanyPeer::ENTEREDBY);
			$criteria->addSelectColumn(TblcompanyPeer::SLOGAN);
			$criteria->addSelectColumn(TblcompanyPeer::ADDRESS);
			$criteria->addSelectColumn(TblcompanyPeer::CITY);
			$criteria->addSelectColumn(TblcompanyPeer::STATE);
			$criteria->addSelectColumn(TblcompanyPeer::ZIP);
			$criteria->addSelectColumn(TblcompanyPeer::COUNTRY);
			$criteria->addSelectColumn(TblcompanyPeer::PHONE);
			$criteria->addSelectColumn(TblcompanyPeer::PHONELINK);
			$criteria->addSelectColumn(TblcompanyPeer::EMAIL);
			$criteria->addSelectColumn(TblcompanyPeer::FACEBOOKURL);
			$criteria->addSelectColumn(TblcompanyPeer::TWITTERURL);
			$criteria->addSelectColumn(TblcompanyPeer::TYPECOMPANY);
			$criteria->addSelectColumn(TblcompanyPeer::TYPECOMPANYLEVEL2);
			$criteria->addSelectColumn(TblcompanyPeer::TYPECOMPANYLEVEL3);
			$criteria->addSelectColumn(TblcompanyPeer::COMPANYDESCRIPTION);
			$criteria->addSelectColumn(TblcompanyPeer::LANGUAGE1);
			$criteria->addSelectColumn(TblcompanyPeer::LANGUAGE2);
			$criteria->addSelectColumn(TblcompanyPeer::CONTACTPHONE);
			$criteria->addSelectColumn(TblcompanyPeer::LAT);
			$criteria->addSelectColumn(TblcompanyPeer::LON);
			$criteria->addSelectColumn(TblcompanyPeer::LOGOONEBYONE);
			$criteria->addSelectColumn(TblcompanyPeer::LOGOFOURBYTHREE);
			$criteria->addSelectColumn(TblcompanyPeer::LOGOSIXTEENBYNINE);
			$criteria->addSelectColumn(TblcompanyPeer::FAX);
			$criteria->addSelectColumn(TblcompanyPeer::FACEBOOKPIXEL);
			$criteria->addSelectColumn(TblcompanyPeer::ANALYTICSID);
			$criteria->addSelectColumn(TblcompanyPeer::ANALYTICSAPIID);
			$criteria->addSelectColumn(TblcompanyPeer::GOOGLEVERIFICATION);
			$criteria->addSelectColumn(TblcompanyPeer::YOUTUBEURL);
			$criteria->addSelectColumn(TblcompanyPeer::INSTAGRAMURL);
			$criteria->addSelectColumn(TblcompanyPeer::LINKEDINURL);
			$criteria->addSelectColumn(TblcompanyPeer::PINTERESTURL);
			$criteria->addSelectColumn(TblcompanyPeer::COMPANYMAP);
			$criteria->addSelectColumn(TblcompanyPeer::NEWPATIENTS);
			$criteria->addSelectColumn(TblcompanyPeer::MEDICALSPECIALTY);
			$criteria->addSelectColumn(TblcompanyPeer::AVAILABLESERVICE);
			$criteria->addSelectColumn(TblcompanyPeer::PRICERANGE);
			$criteria->addSelectColumn(TblcompanyPeer::PAYMENTACCEPTED);
			$criteria->addSelectColumn(TblcompanyPeer::MONDAYOPEN);
			$criteria->addSelectColumn(TblcompanyPeer::MONDAYCLOSE);
			$criteria->addSelectColumn(TblcompanyPeer::TUESDAYOPEN);
			$criteria->addSelectColumn(TblcompanyPeer::TUESDAYCLOSE);
			$criteria->addSelectColumn(TblcompanyPeer::WEDNESDAYOPEN);
			$criteria->addSelectColumn(TblcompanyPeer::WEDNESDAYCLOSE);
			$criteria->addSelectColumn(TblcompanyPeer::THURSDAYOPEN);
			$criteria->addSelectColumn(TblcompanyPeer::THURSDAYCLOSE);
			$criteria->addSelectColumn(TblcompanyPeer::FRIDAYOPEN);
			$criteria->addSelectColumn(TblcompanyPeer::FRIDAYCLOSE);
			$criteria->addSelectColumn(TblcompanyPeer::SATURDAYOPEN);
			$criteria->addSelectColumn(TblcompanyPeer::SATURDAYCLOSE);
			$criteria->addSelectColumn(TblcompanyPeer::SUNDAYOPEN);
			$criteria->addSelectColumn(TblcompanyPeer::SUNDAYCLOSE);
			$criteria->addSelectColumn(TblcompanyPeer::RECAPTCHAKEY);
			$criteria->addSelectColumn(TblcompanyPeer::RECAPTCHASECRET);
			$criteria->addSelectColumn(TblcompanyPeer::CONTENTAUDIENCE1);
			$criteria->addSelectColumn(TblcompanyPeer::CONTENTAUDIENCE2);
			$criteria->addSelectColumn(TblcompanyPeer::CONTENTAUDIENCE3);
			$criteria->addSelectColumn(TblcompanyPeer::COMPANYMAPLINK);
		} else {
			$criteria->addSelectColumn($alias . '.COMPANYID');
			$criteria->addSelectColumn($alias . '.COMPANYNAME');
			$criteria->addSelectColumn($alias . '.COMPANYLOGO');
			$criteria->addSelectColumn($alias . '.COMPANYTYPE');
			$criteria->addSelectColumn($alias . '.INFLUENCERORADVOCATE');
			$criteria->addSelectColumn($alias . '.ENTEREDBY');
			$criteria->addSelectColumn($alias . '.SLOGAN');
			$criteria->addSelectColumn($alias . '.ADDRESS');
			$criteria->addSelectColumn($alias . '.CITY');
			$criteria->addSelectColumn($alias . '.STATE');
			$criteria->addSelectColumn($alias . '.ZIP');
			$criteria->addSelectColumn($alias . '.COUNTRY');
			$criteria->addSelectColumn($alias . '.PHONE');
			$criteria->addSelectColumn($alias . '.PHONELINK');
			$criteria->addSelectColumn($alias . '.EMAIL');
			$criteria->addSelectColumn($alias . '.FACEBOOKURL');
			$criteria->addSelectColumn($alias . '.TWITTERURL');
			$criteria->addSelectColumn($alias . '.TYPECOMPANY');
			$criteria->addSelectColumn($alias . '.TYPECOMPANYLEVEL2');
			$criteria->addSelectColumn($alias . '.TYPECOMPANYLEVEL3');
			$criteria->addSelectColumn($alias . '.COMPANYDESCRIPTION');
			$criteria->addSelectColumn($alias . '.LANGUAGE1');
			$criteria->addSelectColumn($alias . '.LANGUAGE2');
			$criteria->addSelectColumn($alias . '.CONTACTPHONE');
			$criteria->addSelectColumn($alias . '.LAT');
			$criteria->addSelectColumn($alias . '.LON');
			$criteria->addSelectColumn($alias . '.LOGOONEBYONE');
			$criteria->addSelectColumn($alias . '.LOGOFOURBYTHREE');
			$criteria->addSelectColumn($alias . '.LOGOSIXTEENBYNINE');
			$criteria->addSelectColumn($alias . '.FAX');
			$criteria->addSelectColumn($alias . '.FACEBOOKPIXEL');
			$criteria->addSelectColumn($alias . '.ANALYTICSID');
			$criteria->addSelectColumn($alias . '.ANALYTICSAPIID');
			$criteria->addSelectColumn($alias . '.GOOGLEVERIFICATION');
			$criteria->addSelectColumn($alias . '.YOUTUBEURL');
			$criteria->addSelectColumn($alias . '.INSTAGRAMURL');
			$criteria->addSelectColumn($alias . '.LINKEDINURL');
			$criteria->addSelectColumn($alias . '.PINTERESTURL');
			$criteria->addSelectColumn($alias . '.COMPANYMAP');
			$criteria->addSelectColumn($alias . '.NEWPATIENTS');
			$criteria->addSelectColumn($alias . '.MEDICALSPECIALTY');
			$criteria->addSelectColumn($alias . '.AVAILABLESERVICE');
			$criteria->addSelectColumn($alias . '.PRICERANGE');
			$criteria->addSelectColumn($alias . '.PAYMENTACCEPTED');
			$criteria->addSelectColumn($alias . '.MONDAYOPEN');
			$criteria->addSelectColumn($alias . '.MONDAYCLOSE');
			$criteria->addSelectColumn($alias . '.TUESDAYOPEN');
			$criteria->addSelectColumn($alias . '.TUESDAYCLOSE');
			$criteria->addSelectColumn($alias . '.WEDNESDAYOPEN');
			$criteria->addSelectColumn($alias . '.WEDNESDAYCLOSE');
			$criteria->addSelectColumn($alias . '.THURSDAYOPEN');
			$criteria->addSelectColumn($alias . '.THURSDAYCLOSE');
			$criteria->addSelectColumn($alias . '.FRIDAYOPEN');
			$criteria->addSelectColumn($alias . '.FRIDAYCLOSE');
			$criteria->addSelectColumn($alias . '.SATURDAYOPEN');
			$criteria->addSelectColumn($alias . '.SATURDAYCLOSE');
			$criteria->addSelectColumn($alias . '.SUNDAYOPEN');
			$criteria->addSelectColumn($alias . '.SUNDAYCLOSE');
			$criteria->addSelectColumn($alias . '.RECAPTCHAKEY');
			$criteria->addSelectColumn($alias . '.RECAPTCHASECRET');
			$criteria->addSelectColumn($alias . '.CONTENTAUDIENCE1');
			$criteria->addSelectColumn($alias . '.CONTENTAUDIENCE2');
			$criteria->addSelectColumn($alias . '.CONTENTAUDIENCE3');
			$criteria->addSelectColumn($alias . '.COMPANYMAPLINK');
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
		$criteria->setPrimaryTableName(TblcompanyPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblcompanyPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_READ);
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
	 * @return     Tblcompany
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblcompanyPeer::doSelect($critcopy, $con);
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
		return TblcompanyPeer::populateObjects(TblcompanyPeer::doSelectStmt($criteria, $con));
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
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblcompanyPeer::addSelectColumns($criteria);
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
	 * @param      Tblcompany $value A Tblcompany object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblcompany $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getCompanyID();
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
	 * @param      mixed $value A Tblcompany object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblcompany) {
				$key = (string) $value->getCompanyID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblcompany object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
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
	 * @return     Tblcompany Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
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
	 * Method to invalidate the instance pool of all tables related to tblCompany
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
		$cls = TblcompanyPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblcompanyPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblcompanyPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblcompanyPeer::addInstanceToPool($obj, $key);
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
	 * @return     array (Tblcompany object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblcompanyPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblcompanyPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblcompanyPeer::NUM_COLUMNS;
		} else {
			$cls = TblcompanyPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblcompanyPeer::addInstanceToPool($obj, $key);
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
	  $dbMap = Propel::getDatabaseMap(BaseTblcompanyPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblcompanyPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblcompanyTableMap());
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
		return $withPrefix ? TblcompanyPeer::CLASS_DEFAULT : TblcompanyPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblcompany or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblcompany object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblcompany object
		}

		if ($criteria->containsKey(TblcompanyPeer::COMPANYID) && $criteria->keyContainsValue(TblcompanyPeer::COMPANYID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblcompanyPeer::COMPANYID.')');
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
	 * Method perform an UPDATE on the database, given a Tblcompany or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblcompany object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblcompanyPeer::COMPANYID);
			$value = $criteria->remove(TblcompanyPeer::COMPANYID);
			if ($value) {
				$selectCriteria->add(TblcompanyPeer::COMPANYID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblcompanyPeer::TABLE_NAME);
			}

		} else { // $values is Tblcompany object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblCompany table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblcompanyPeer::TABLE_NAME, $con, TblcompanyPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblcompanyPeer::clearInstancePool();
			TblcompanyPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblcompany or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblcompany object or primary key or array of primary keys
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
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblcompanyPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblcompany) { // it's a model object
			// invalidate the cache for this single object
			TblcompanyPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblcompanyPeer::COMPANYID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblcompanyPeer::removeInstanceFromPool($singleval);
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
			TblcompanyPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblcompany object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblcompany $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblcompany $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblcompanyPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblcompanyPeer::TABLE_NAME);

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

		return BasePeer::doValidate(TblcompanyPeer::DATABASE_NAME, TblcompanyPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblcompany
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblcompanyPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblcompanyPeer::DATABASE_NAME);
		$criteria->add(TblcompanyPeer::COMPANYID, $pk);

		$v = TblcompanyPeer::doSelect($criteria, $con);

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
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblcompanyPeer::DATABASE_NAME);
			$criteria->add(TblcompanyPeer::COMPANYID, $pks, Criteria::IN);
			$objs = TblcompanyPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblcompanyPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblcompanyPeer::buildTableMap();

