<?php


/**
 * Base class that represents a row from the 'tblCompany' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcompany extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblcompanyPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblcompanyPeer
	 */
	protected static $peer;

	/**
	 * The value for the companyid field.
	 * @var        int
	 */
	protected $companyid;

	/**
	 * The value for the companyname field.
	 * @var        string
	 */
	protected $companyname;

	/**
	 * The value for the companylogo field.
	 * @var        string
	 */
	protected $companylogo;

	/**
	 * The value for the companytype field.
	 * @var        int
	 */
	protected $companytype;

	/**
	 * The value for the influenceroradvocate field.
	 * Note: this column has a database default value of: 'Influencer'
	 * @var        string
	 */
	protected $influenceroradvocate;

	/**
	 * The value for the enteredby field.
	 * @var        int
	 */
	protected $enteredby;

	/**
	 * The value for the slogan field.
	 * @var        string
	 */
	protected $slogan;

	/**
	 * The value for the address field.
	 * @var        string
	 */
	protected $address;

	/**
	 * The value for the city field.
	 * @var        string
	 */
	protected $city;

	/**
	 * The value for the state field.
	 * @var        string
	 */
	protected $state;

	/**
	 * The value for the zip field.
	 * @var        string
	 */
	protected $zip;

	/**
	 * The value for the country field.
	 * @var        string
	 */
	protected $country;

	/**
	 * The value for the phone field.
	 * @var        string
	 */
	protected $phone;

	/**
	 * The value for the phonelink field.
	 * @var        string
	 */
	protected $phonelink;

	/**
	 * The value for the email field.
	 * @var        string
	 */
	protected $email;

	/**
	 * The value for the facebookurl field.
	 * @var        string
	 */
	protected $facebookurl;

	/**
	 * The value for the twitterurl field.
	 * @var        string
	 */
	protected $twitterurl;

	/**
	 * The value for the typecompany field.
	 * @var        string
	 */
	protected $typecompany;

	/**
	 * The value for the typecompanylevel2 field.
	 * @var        string
	 */
	protected $typecompanylevel2;

	/**
	 * The value for the typecompanylevel3 field.
	 * @var        string
	 */
	protected $typecompanylevel3;

	/**
	 * The value for the companydescription field.
	 * @var        string
	 */
	protected $companydescription;

	/**
	 * The value for the language1 field.
	 * @var        string
	 */
	protected $language1;

	/**
	 * The value for the language2 field.
	 * @var        string
	 */
	protected $language2;

	/**
	 * The value for the contactphone field.
	 * @var        string
	 */
	protected $contactphone;

	/**
	 * The value for the lat field.
	 * @var        string
	 */
	protected $lat;

	/**
	 * The value for the lon field.
	 * @var        string
	 */
	protected $lon;

	/**
	 * The value for the logoonebyone field.
	 * @var        string
	 */
	protected $logoonebyone;

	/**
	 * The value for the logofourbythree field.
	 * @var        string
	 */
	protected $logofourbythree;

	/**
	 * The value for the logosixteenbynine field.
	 * @var        string
	 */
	protected $logosixteenbynine;

	/**
	 * The value for the fax field.
	 * @var        string
	 */
	protected $fax;

	/**
	 * The value for the facebookpixel field.
	 * @var        string
	 */
	protected $facebookpixel;

	/**
	 * The value for the analyticsid field.
	 * @var        string
	 */
	protected $analyticsid;

	/**
	 * The value for the analyticsapiid field.
	 * @var        string
	 */
	protected $analyticsapiid;

	/**
	 * The value for the googleverification field.
	 * @var        string
	 */
	protected $googleverification;

	/**
	 * The value for the youtubeurl field.
	 * @var        string
	 */
	protected $youtubeurl;

	/**
	 * The value for the instagramurl field.
	 * @var        string
	 */
	protected $instagramurl;

	/**
	 * The value for the linkedinurl field.
	 * @var        string
	 */
	protected $linkedinurl;

	/**
	 * The value for the pinteresturl field.
	 * @var        string
	 */
	protected $pinteresturl;

	/**
	 * The value for the companymap field.
	 * @var        string
	 */
	protected $companymap;

	/**
	 * The value for the newpatients field.
	 * @var        string
	 */
	protected $newpatients;

	/**
	 * The value for the medicalspecialty field.
	 * @var        string
	 */
	protected $medicalspecialty;

	/**
	 * The value for the availableservice field.
	 * @var        string
	 */
	protected $availableservice;

	/**
	 * The value for the pricerange field.
	 * @var        string
	 */
	protected $pricerange;

	/**
	 * The value for the paymentaccepted field.
	 * @var        string
	 */
	protected $paymentaccepted;

	/**
	 * The value for the mondayopen field.
	 * @var        string
	 */
	protected $mondayopen;

	/**
	 * The value for the mondayclose field.
	 * @var        string
	 */
	protected $mondayclose;

	/**
	 * The value for the tuesdayopen field.
	 * @var        string
	 */
	protected $tuesdayopen;

	/**
	 * The value for the tuesdayclose field.
	 * @var        string
	 */
	protected $tuesdayclose;

	/**
	 * The value for the wednesdayopen field.
	 * @var        string
	 */
	protected $wednesdayopen;

	/**
	 * The value for the wednesdayclose field.
	 * @var        string
	 */
	protected $wednesdayclose;

	/**
	 * The value for the thursdayopen field.
	 * @var        string
	 */
	protected $thursdayopen;

	/**
	 * The value for the thursdayclose field.
	 * @var        string
	 */
	protected $thursdayclose;

	/**
	 * The value for the fridayopen field.
	 * @var        string
	 */
	protected $fridayopen;

	/**
	 * The value for the fridayclose field.
	 * @var        string
	 */
	protected $fridayclose;

	/**
	 * The value for the saturdayopen field.
	 * @var        string
	 */
	protected $saturdayopen;

	/**
	 * The value for the saturdayclose field.
	 * @var        string
	 */
	protected $saturdayclose;

	/**
	 * The value for the sundayopen field.
	 * @var        string
	 */
	protected $sundayopen;

	/**
	 * The value for the sundayclose field.
	 * @var        string
	 */
	protected $sundayclose;

	/**
	 * The value for the recaptchakey field.
	 * @var        string
	 */
	protected $recaptchakey;

	/**
	 * The value for the recaptchasecret field.
	 * @var        string
	 */
	protected $recaptchasecret;

	/**
	 * The value for the contentaudience1 field.
	 * @var        string
	 */
	protected $contentaudience1;

	/**
	 * The value for the contentaudience2 field.
	 * @var        string
	 */
	protected $contentaudience2;

	/**
	 * The value for the contentaudience3 field.
	 * @var        string
	 */
	protected $contentaudience3;

	/**
	 * The value for the companymaplink field.
	 * @var        string
	 */
	protected $companymaplink;

	/**
	 * Flag to prevent endless save loop, if this object is referenced
	 * by another object which falls in this transaction.
	 * @var        boolean
	 */
	protected $alreadyInSave = false;

	/**
	 * Flag to prevent endless validation loop, if this object is referenced
	 * by another object which falls in this transaction.
	 * @var        boolean
	 */
	protected $alreadyInValidation = false;

	/**
	 * Applies default values to this object.
	 * This method should be called from the object's constructor (or
	 * equivalent initialization method).
	 * @see        __construct()
	 */
	public function applyDefaultValues()
	{
		$this->influenceroradvocate = 'Influencer';
	}

	/**
	 * Initializes internal state of BaseTblcompany object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [companyid] column value.
	 * 
	 * @return     int
	 */
	public function getCompanyID()
	{
		return $this->companyid;
	}

	/**
	 * Get the [companyname] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyName()
	{
		return $this->companyname;
	}

	/**
	 * Get the [companylogo] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyLogo()
	{
		return $this->companylogo;
	}

	/**
	 * Get the [companytype] column value.
	 * 
	 * @return     int
	 */
	public function getCompanyType()
	{
		return $this->companytype;
	}

	/**
	 * Get the [influenceroradvocate] column value.
	 * 
	 * @return     string
	 */
	public function getInfluencerOrAdvocate()
	{
		return $this->influenceroradvocate;
	}

	/**
	 * Get the [enteredby] column value.
	 * 
	 * @return     int
	 */
	public function getEnteredBy()
	{
		return $this->enteredby;
	}

	/**
	 * Get the [slogan] column value.
	 * 
	 * @return     string
	 */
	public function getSlogan()
	{
		return $this->slogan;
	}

	/**
	 * Get the [address] column value.
	 * 
	 * @return     string
	 */
	public function getAddress()
	{
		return $this->address;
	}

	/**
	 * Get the [city] column value.
	 * 
	 * @return     string
	 */
	public function getCity()
	{
		return $this->city;
	}

	/**
	 * Get the [state] column value.
	 * 
	 * @return     string
	 */
	public function getState()
	{
		return $this->state;
	}

	/**
	 * Get the [zip] column value.
	 * 
	 * @return     string
	 */
	public function getZip()
	{
		return $this->zip;
	}

	/**
	 * Get the [country] column value.
	 * 
	 * @return     string
	 */
	public function getCountry()
	{
		return $this->country;
	}

	/**
	 * Get the [phone] column value.
	 * 
	 * @return     string
	 */
	public function getPhone()
	{
		return $this->phone;
	}

	/**
	 * Get the [phonelink] column value.
	 * 
	 * @return     string
	 */
	public function getPhoneLink()
	{
		return $this->phonelink;
	}

	/**
	 * Get the [email] column value.
	 * 
	 * @return     string
	 */
	public function getEmail()
	{
		return $this->email;
	}

	/**
	 * Get the [facebookurl] column value.
	 * 
	 * @return     string
	 */
	public function getFacebookURL()
	{
		return $this->facebookurl;
	}

	/**
	 * Get the [twitterurl] column value.
	 * 
	 * @return     string
	 */
	public function getTwitterURL()
	{
		return $this->twitterurl;
	}

	/**
	 * Get the [typecompany] column value.
	 * 
	 * @return     string
	 */
	public function getTypeCompany()
	{
		return $this->typecompany;
	}

	/**
	 * Get the [typecompanylevel2] column value.
	 * 
	 * @return     string
	 */
	public function getTypeCompanyLevel2()
	{
		return $this->typecompanylevel2;
	}

	/**
	 * Get the [typecompanylevel3] column value.
	 * 
	 * @return     string
	 */
	public function getTypeCompanyLevel3()
	{
		return $this->typecompanylevel3;
	}

	/**
	 * Get the [companydescription] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyDescription()
	{
		return $this->companydescription;
	}

	/**
	 * Get the [language1] column value.
	 * 
	 * @return     string
	 */
	public function getLanguage1()
	{
		return $this->language1;
	}

	/**
	 * Get the [language2] column value.
	 * 
	 * @return     string
	 */
	public function getLanguage2()
	{
		return $this->language2;
	}

	/**
	 * Get the [contactphone] column value.
	 * 
	 * @return     string
	 */
	public function getContactPhone()
	{
		return $this->contactphone;
	}

	/**
	 * Get the [lat] column value.
	 * 
	 * @return     string
	 */
	public function getLat()
	{
		return $this->lat;
	}

	/**
	 * Get the [lon] column value.
	 * 
	 * @return     string
	 */
	public function getLon()
	{
		return $this->lon;
	}

	/**
	 * Get the [logoonebyone] column value.
	 * 
	 * @return     string
	 */
	public function getLogoOneByOne()
	{
		return $this->logoonebyone;
	}

	/**
	 * Get the [logofourbythree] column value.
	 * 
	 * @return     string
	 */
	public function getLogoFourByThree()
	{
		return $this->logofourbythree;
	}

	/**
	 * Get the [logosixteenbynine] column value.
	 * 
	 * @return     string
	 */
	public function getLogoSixteenByNine()
	{
		return $this->logosixteenbynine;
	}

	/**
	 * Get the [fax] column value.
	 * 
	 * @return     string
	 */
	public function getFax()
	{
		return $this->fax;
	}

	/**
	 * Get the [facebookpixel] column value.
	 * 
	 * @return     string
	 */
	public function getFacebookPixel()
	{
		return $this->facebookpixel;
	}

	/**
	 * Get the [analyticsid] column value.
	 * 
	 * @return     string
	 */
	public function getAnalyticsID()
	{
		return $this->analyticsid;
	}

	/**
	 * Get the [analyticsapiid] column value.
	 * 
	 * @return     string
	 */
	public function getAnalyticsAPIID()
	{
		return $this->analyticsapiid;
	}

	/**
	 * Get the [googleverification] column value.
	 * 
	 * @return     string
	 */
	public function getGoogleVerification()
	{
		return $this->googleverification;
	}

	/**
	 * Get the [youtubeurl] column value.
	 * 
	 * @return     string
	 */
	public function getYoutubeURL()
	{
		return $this->youtubeurl;
	}

	/**
	 * Get the [instagramurl] column value.
	 * 
	 * @return     string
	 */
	public function getInstagramURL()
	{
		return $this->instagramurl;
	}

	/**
	 * Get the [linkedinurl] column value.
	 * 
	 * @return     string
	 */
	public function getLinkedInURL()
	{
		return $this->linkedinurl;
	}

	/**
	 * Get the [pinteresturl] column value.
	 * 
	 * @return     string
	 */
	public function getPinterestURL()
	{
		return $this->pinteresturl;
	}

	/**
	 * Get the [companymap] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyMap()
	{
		return $this->companymap;
	}

	/**
	 * Get the [newpatients] column value.
	 * 
	 * @return     string
	 */
	public function getNewPatients()
	{
		return $this->newpatients;
	}

	/**
	 * Get the [medicalspecialty] column value.
	 * 
	 * @return     string
	 */
	public function getMedicalSpecialty()
	{
		return $this->medicalspecialty;
	}

	/**
	 * Get the [availableservice] column value.
	 * 
	 * @return     string
	 */
	public function getAvailableService()
	{
		return $this->availableservice;
	}

	/**
	 * Get the [pricerange] column value.
	 * 
	 * @return     string
	 */
	public function getPriceRange()
	{
		return $this->pricerange;
	}

	/**
	 * Get the [paymentaccepted] column value.
	 * 
	 * @return     string
	 */
	public function getPaymentAccepted()
	{
		return $this->paymentaccepted;
	}

	/**
	 * Get the [mondayopen] column value.
	 * 
	 * @return     string
	 */
	public function getMondayOpen()
	{
		return $this->mondayopen;
	}

	/**
	 * Get the [mondayclose] column value.
	 * 
	 * @return     string
	 */
	public function getMondayClose()
	{
		return $this->mondayclose;
	}

	/**
	 * Get the [tuesdayopen] column value.
	 * 
	 * @return     string
	 */
	public function getTuesdayOpen()
	{
		return $this->tuesdayopen;
	}

	/**
	 * Get the [tuesdayclose] column value.
	 * 
	 * @return     string
	 */
	public function getTuesdayClose()
	{
		return $this->tuesdayclose;
	}

	/**
	 * Get the [wednesdayopen] column value.
	 * 
	 * @return     string
	 */
	public function getWednesdayOpen()
	{
		return $this->wednesdayopen;
	}

	/**
	 * Get the [wednesdayclose] column value.
	 * 
	 * @return     string
	 */
	public function getWednesdayClose()
	{
		return $this->wednesdayclose;
	}

	/**
	 * Get the [thursdayopen] column value.
	 * 
	 * @return     string
	 */
	public function getThursdayOpen()
	{
		return $this->thursdayopen;
	}

	/**
	 * Get the [thursdayclose] column value.
	 * 
	 * @return     string
	 */
	public function getThursdayClose()
	{
		return $this->thursdayclose;
	}

	/**
	 * Get the [fridayopen] column value.
	 * 
	 * @return     string
	 */
	public function getFridayOpen()
	{
		return $this->fridayopen;
	}

	/**
	 * Get the [fridayclose] column value.
	 * 
	 * @return     string
	 */
	public function getFridayClose()
	{
		return $this->fridayclose;
	}

	/**
	 * Get the [saturdayopen] column value.
	 * 
	 * @return     string
	 */
	public function getSaturdayOpen()
	{
		return $this->saturdayopen;
	}

	/**
	 * Get the [saturdayclose] column value.
	 * 
	 * @return     string
	 */
	public function getSaturdayClose()
	{
		return $this->saturdayclose;
	}

	/**
	 * Get the [sundayopen] column value.
	 * 
	 * @return     string
	 */
	public function getSundayOpen()
	{
		return $this->sundayopen;
	}

	/**
	 * Get the [sundayclose] column value.
	 * 
	 * @return     string
	 */
	public function getSundayClose()
	{
		return $this->sundayclose;
	}

	/**
	 * Get the [recaptchakey] column value.
	 * 
	 * @return     string
	 */
	public function getRecaptchaKey()
	{
		return $this->recaptchakey;
	}

	/**
	 * Get the [recaptchasecret] column value.
	 * 
	 * @return     string
	 */
	public function getRecaptchaSecret()
	{
		return $this->recaptchasecret;
	}

	/**
	 * Get the [contentaudience1] column value.
	 * 
	 * @return     string
	 */
	public function getContentAudience1()
	{
		return $this->contentaudience1;
	}

	/**
	 * Get the [contentaudience2] column value.
	 * 
	 * @return     string
	 */
	public function getContentAudience2()
	{
		return $this->contentaudience2;
	}

	/**
	 * Get the [contentaudience3] column value.
	 * 
	 * @return     string
	 */
	public function getContentAudience3()
	{
		return $this->contentaudience3;
	}

	/**
	 * Get the [companymaplink] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyMapLink()
	{
		return $this->companymaplink;
	}

	/**
	 * Set the value of [companyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companyid !== $v) {
			$this->companyid = $v;
			$this->modifiedColumns[] = TblcompanyPeer::COMPANYID;
		}

		return $this;
	} // setCompanyID()

	/**
	 * Set the value of [companyname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCompanyName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyname !== $v) {
			$this->companyname = $v;
			$this->modifiedColumns[] = TblcompanyPeer::COMPANYNAME;
		}

		return $this;
	} // setCompanyName()

	/**
	 * Set the value of [companylogo] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCompanyLogo($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companylogo !== $v) {
			$this->companylogo = $v;
			$this->modifiedColumns[] = TblcompanyPeer::COMPANYLOGO;
		}

		return $this;
	} // setCompanyLogo()

	/**
	 * Set the value of [companytype] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCompanyType($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companytype !== $v) {
			$this->companytype = $v;
			$this->modifiedColumns[] = TblcompanyPeer::COMPANYTYPE;
		}

		return $this;
	} // setCompanyType()

	/**
	 * Set the value of [influenceroradvocate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setInfluencerOrAdvocate($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->influenceroradvocate !== $v || $this->isNew()) {
			$this->influenceroradvocate = $v;
			$this->modifiedColumns[] = TblcompanyPeer::INFLUENCERORADVOCATE;
		}

		return $this;
	} // setInfluencerOrAdvocate()

	/**
	 * Set the value of [enteredby] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setEnteredBy($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->enteredby !== $v) {
			$this->enteredby = $v;
			$this->modifiedColumns[] = TblcompanyPeer::ENTEREDBY;
		}

		return $this;
	} // setEnteredBy()

	/**
	 * Set the value of [slogan] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setSlogan($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->slogan !== $v) {
			$this->slogan = $v;
			$this->modifiedColumns[] = TblcompanyPeer::SLOGAN;
		}

		return $this;
	} // setSlogan()

	/**
	 * Set the value of [address] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->address !== $v) {
			$this->address = $v;
			$this->modifiedColumns[] = TblcompanyPeer::ADDRESS;
		}

		return $this;
	} // setAddress()

	/**
	 * Set the value of [city] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->city !== $v) {
			$this->city = $v;
			$this->modifiedColumns[] = TblcompanyPeer::CITY;
		}

		return $this;
	} // setCity()

	/**
	 * Set the value of [state] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->state !== $v) {
			$this->state = $v;
			$this->modifiedColumns[] = TblcompanyPeer::STATE;
		}

		return $this;
	} // setState()

	/**
	 * Set the value of [zip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->zip !== $v) {
			$this->zip = $v;
			$this->modifiedColumns[] = TblcompanyPeer::ZIP;
		}

		return $this;
	} // setZip()

	/**
	 * Set the value of [country] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCountry($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->country !== $v) {
			$this->country = $v;
			$this->modifiedColumns[] = TblcompanyPeer::COUNTRY;
		}

		return $this;
	} // setCountry()

	/**
	 * Set the value of [phone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->phone !== $v) {
			$this->phone = $v;
			$this->modifiedColumns[] = TblcompanyPeer::PHONE;
		}

		return $this;
	} // setPhone()

	/**
	 * Set the value of [phonelink] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setPhoneLink($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->phonelink !== $v) {
			$this->phonelink = $v;
			$this->modifiedColumns[] = TblcompanyPeer::PHONELINK;
		}

		return $this;
	} // setPhoneLink()

	/**
	 * Set the value of [email] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setEmail($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->email !== $v) {
			$this->email = $v;
			$this->modifiedColumns[] = TblcompanyPeer::EMAIL;
		}

		return $this;
	} // setEmail()

	/**
	 * Set the value of [facebookurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setFacebookURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->facebookurl !== $v) {
			$this->facebookurl = $v;
			$this->modifiedColumns[] = TblcompanyPeer::FACEBOOKURL;
		}

		return $this;
	} // setFacebookURL()

	/**
	 * Set the value of [twitterurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setTwitterURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->twitterurl !== $v) {
			$this->twitterurl = $v;
			$this->modifiedColumns[] = TblcompanyPeer::TWITTERURL;
		}

		return $this;
	} // setTwitterURL()

	/**
	 * Set the value of [typecompany] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setTypeCompany($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->typecompany !== $v) {
			$this->typecompany = $v;
			$this->modifiedColumns[] = TblcompanyPeer::TYPECOMPANY;
		}

		return $this;
	} // setTypeCompany()

	/**
	 * Set the value of [typecompanylevel2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setTypeCompanyLevel2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->typecompanylevel2 !== $v) {
			$this->typecompanylevel2 = $v;
			$this->modifiedColumns[] = TblcompanyPeer::TYPECOMPANYLEVEL2;
		}

		return $this;
	} // setTypeCompanyLevel2()

	/**
	 * Set the value of [typecompanylevel3] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setTypeCompanyLevel3($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->typecompanylevel3 !== $v) {
			$this->typecompanylevel3 = $v;
			$this->modifiedColumns[] = TblcompanyPeer::TYPECOMPANYLEVEL3;
		}

		return $this;
	} // setTypeCompanyLevel3()

	/**
	 * Set the value of [companydescription] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCompanyDescription($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companydescription !== $v) {
			$this->companydescription = $v;
			$this->modifiedColumns[] = TblcompanyPeer::COMPANYDESCRIPTION;
		}

		return $this;
	} // setCompanyDescription()

	/**
	 * Set the value of [language1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setLanguage1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->language1 !== $v) {
			$this->language1 = $v;
			$this->modifiedColumns[] = TblcompanyPeer::LANGUAGE1;
		}

		return $this;
	} // setLanguage1()

	/**
	 * Set the value of [language2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setLanguage2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->language2 !== $v) {
			$this->language2 = $v;
			$this->modifiedColumns[] = TblcompanyPeer::LANGUAGE2;
		}

		return $this;
	} // setLanguage2()

	/**
	 * Set the value of [contactphone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setContactPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->contactphone !== $v) {
			$this->contactphone = $v;
			$this->modifiedColumns[] = TblcompanyPeer::CONTACTPHONE;
		}

		return $this;
	} // setContactPhone()

	/**
	 * Set the value of [lat] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setLat($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->lat !== $v) {
			$this->lat = $v;
			$this->modifiedColumns[] = TblcompanyPeer::LAT;
		}

		return $this;
	} // setLat()

	/**
	 * Set the value of [lon] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setLon($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->lon !== $v) {
			$this->lon = $v;
			$this->modifiedColumns[] = TblcompanyPeer::LON;
		}

		return $this;
	} // setLon()

	/**
	 * Set the value of [logoonebyone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setLogoOneByOne($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->logoonebyone !== $v) {
			$this->logoonebyone = $v;
			$this->modifiedColumns[] = TblcompanyPeer::LOGOONEBYONE;
		}

		return $this;
	} // setLogoOneByOne()

	/**
	 * Set the value of [logofourbythree] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setLogoFourByThree($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->logofourbythree !== $v) {
			$this->logofourbythree = $v;
			$this->modifiedColumns[] = TblcompanyPeer::LOGOFOURBYTHREE;
		}

		return $this;
	} // setLogoFourByThree()

	/**
	 * Set the value of [logosixteenbynine] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setLogoSixteenByNine($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->logosixteenbynine !== $v) {
			$this->logosixteenbynine = $v;
			$this->modifiedColumns[] = TblcompanyPeer::LOGOSIXTEENBYNINE;
		}

		return $this;
	} // setLogoSixteenByNine()

	/**
	 * Set the value of [fax] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setFax($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->fax !== $v) {
			$this->fax = $v;
			$this->modifiedColumns[] = TblcompanyPeer::FAX;
		}

		return $this;
	} // setFax()

	/**
	 * Set the value of [facebookpixel] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setFacebookPixel($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->facebookpixel !== $v) {
			$this->facebookpixel = $v;
			$this->modifiedColumns[] = TblcompanyPeer::FACEBOOKPIXEL;
		}

		return $this;
	} // setFacebookPixel()

	/**
	 * Set the value of [analyticsid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setAnalyticsID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->analyticsid !== $v) {
			$this->analyticsid = $v;
			$this->modifiedColumns[] = TblcompanyPeer::ANALYTICSID;
		}

		return $this;
	} // setAnalyticsID()

	/**
	 * Set the value of [analyticsapiid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setAnalyticsAPIID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->analyticsapiid !== $v) {
			$this->analyticsapiid = $v;
			$this->modifiedColumns[] = TblcompanyPeer::ANALYTICSAPIID;
		}

		return $this;
	} // setAnalyticsAPIID()

	/**
	 * Set the value of [googleverification] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setGoogleVerification($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->googleverification !== $v) {
			$this->googleverification = $v;
			$this->modifiedColumns[] = TblcompanyPeer::GOOGLEVERIFICATION;
		}

		return $this;
	} // setGoogleVerification()

	/**
	 * Set the value of [youtubeurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setYoutubeURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->youtubeurl !== $v) {
			$this->youtubeurl = $v;
			$this->modifiedColumns[] = TblcompanyPeer::YOUTUBEURL;
		}

		return $this;
	} // setYoutubeURL()

	/**
	 * Set the value of [instagramurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setInstagramURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->instagramurl !== $v) {
			$this->instagramurl = $v;
			$this->modifiedColumns[] = TblcompanyPeer::INSTAGRAMURL;
		}

		return $this;
	} // setInstagramURL()

	/**
	 * Set the value of [linkedinurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setLinkedInURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->linkedinurl !== $v) {
			$this->linkedinurl = $v;
			$this->modifiedColumns[] = TblcompanyPeer::LINKEDINURL;
		}

		return $this;
	} // setLinkedInURL()

	/**
	 * Set the value of [pinteresturl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setPinterestURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pinteresturl !== $v) {
			$this->pinteresturl = $v;
			$this->modifiedColumns[] = TblcompanyPeer::PINTERESTURL;
		}

		return $this;
	} // setPinterestURL()

	/**
	 * Set the value of [companymap] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCompanyMap($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companymap !== $v) {
			$this->companymap = $v;
			$this->modifiedColumns[] = TblcompanyPeer::COMPANYMAP;
		}

		return $this;
	} // setCompanyMap()

	/**
	 * Set the value of [newpatients] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setNewPatients($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->newpatients !== $v) {
			$this->newpatients = $v;
			$this->modifiedColumns[] = TblcompanyPeer::NEWPATIENTS;
		}

		return $this;
	} // setNewPatients()

	/**
	 * Set the value of [medicalspecialty] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setMedicalSpecialty($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->medicalspecialty !== $v) {
			$this->medicalspecialty = $v;
			$this->modifiedColumns[] = TblcompanyPeer::MEDICALSPECIALTY;
		}

		return $this;
	} // setMedicalSpecialty()

	/**
	 * Set the value of [availableservice] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setAvailableService($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->availableservice !== $v) {
			$this->availableservice = $v;
			$this->modifiedColumns[] = TblcompanyPeer::AVAILABLESERVICE;
		}

		return $this;
	} // setAvailableService()

	/**
	 * Set the value of [pricerange] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setPriceRange($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pricerange !== $v) {
			$this->pricerange = $v;
			$this->modifiedColumns[] = TblcompanyPeer::PRICERANGE;
		}

		return $this;
	} // setPriceRange()

	/**
	 * Set the value of [paymentaccepted] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setPaymentAccepted($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->paymentaccepted !== $v) {
			$this->paymentaccepted = $v;
			$this->modifiedColumns[] = TblcompanyPeer::PAYMENTACCEPTED;
		}

		return $this;
	} // setPaymentAccepted()

	/**
	 * Set the value of [mondayopen] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setMondayOpen($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->mondayopen !== $v) {
			$this->mondayopen = $v;
			$this->modifiedColumns[] = TblcompanyPeer::MONDAYOPEN;
		}

		return $this;
	} // setMondayOpen()

	/**
	 * Set the value of [mondayclose] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setMondayClose($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->mondayclose !== $v) {
			$this->mondayclose = $v;
			$this->modifiedColumns[] = TblcompanyPeer::MONDAYCLOSE;
		}

		return $this;
	} // setMondayClose()

	/**
	 * Set the value of [tuesdayopen] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setTuesdayOpen($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->tuesdayopen !== $v) {
			$this->tuesdayopen = $v;
			$this->modifiedColumns[] = TblcompanyPeer::TUESDAYOPEN;
		}

		return $this;
	} // setTuesdayOpen()

	/**
	 * Set the value of [tuesdayclose] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setTuesdayClose($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->tuesdayclose !== $v) {
			$this->tuesdayclose = $v;
			$this->modifiedColumns[] = TblcompanyPeer::TUESDAYCLOSE;
		}

		return $this;
	} // setTuesdayClose()

	/**
	 * Set the value of [wednesdayopen] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setWednesdayOpen($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->wednesdayopen !== $v) {
			$this->wednesdayopen = $v;
			$this->modifiedColumns[] = TblcompanyPeer::WEDNESDAYOPEN;
		}

		return $this;
	} // setWednesdayOpen()

	/**
	 * Set the value of [wednesdayclose] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setWednesdayClose($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->wednesdayclose !== $v) {
			$this->wednesdayclose = $v;
			$this->modifiedColumns[] = TblcompanyPeer::WEDNESDAYCLOSE;
		}

		return $this;
	} // setWednesdayClose()

	/**
	 * Set the value of [thursdayopen] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setThursdayOpen($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->thursdayopen !== $v) {
			$this->thursdayopen = $v;
			$this->modifiedColumns[] = TblcompanyPeer::THURSDAYOPEN;
		}

		return $this;
	} // setThursdayOpen()

	/**
	 * Set the value of [thursdayclose] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setThursdayClose($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->thursdayclose !== $v) {
			$this->thursdayclose = $v;
			$this->modifiedColumns[] = TblcompanyPeer::THURSDAYCLOSE;
		}

		return $this;
	} // setThursdayClose()

	/**
	 * Set the value of [fridayopen] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setFridayOpen($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->fridayopen !== $v) {
			$this->fridayopen = $v;
			$this->modifiedColumns[] = TblcompanyPeer::FRIDAYOPEN;
		}

		return $this;
	} // setFridayOpen()

	/**
	 * Set the value of [fridayclose] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setFridayClose($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->fridayclose !== $v) {
			$this->fridayclose = $v;
			$this->modifiedColumns[] = TblcompanyPeer::FRIDAYCLOSE;
		}

		return $this;
	} // setFridayClose()

	/**
	 * Set the value of [saturdayopen] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setSaturdayOpen($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->saturdayopen !== $v) {
			$this->saturdayopen = $v;
			$this->modifiedColumns[] = TblcompanyPeer::SATURDAYOPEN;
		}

		return $this;
	} // setSaturdayOpen()

	/**
	 * Set the value of [saturdayclose] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setSaturdayClose($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->saturdayclose !== $v) {
			$this->saturdayclose = $v;
			$this->modifiedColumns[] = TblcompanyPeer::SATURDAYCLOSE;
		}

		return $this;
	} // setSaturdayClose()

	/**
	 * Set the value of [sundayopen] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setSundayOpen($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->sundayopen !== $v) {
			$this->sundayopen = $v;
			$this->modifiedColumns[] = TblcompanyPeer::SUNDAYOPEN;
		}

		return $this;
	} // setSundayOpen()

	/**
	 * Set the value of [sundayclose] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setSundayClose($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->sundayclose !== $v) {
			$this->sundayclose = $v;
			$this->modifiedColumns[] = TblcompanyPeer::SUNDAYCLOSE;
		}

		return $this;
	} // setSundayClose()

	/**
	 * Set the value of [recaptchakey] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setRecaptchaKey($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->recaptchakey !== $v) {
			$this->recaptchakey = $v;
			$this->modifiedColumns[] = TblcompanyPeer::RECAPTCHAKEY;
		}

		return $this;
	} // setRecaptchaKey()

	/**
	 * Set the value of [recaptchasecret] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setRecaptchaSecret($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->recaptchasecret !== $v) {
			$this->recaptchasecret = $v;
			$this->modifiedColumns[] = TblcompanyPeer::RECAPTCHASECRET;
		}

		return $this;
	} // setRecaptchaSecret()

	/**
	 * Set the value of [contentaudience1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setContentAudience1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->contentaudience1 !== $v) {
			$this->contentaudience1 = $v;
			$this->modifiedColumns[] = TblcompanyPeer::CONTENTAUDIENCE1;
		}

		return $this;
	} // setContentAudience1()

	/**
	 * Set the value of [contentaudience2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setContentAudience2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->contentaudience2 !== $v) {
			$this->contentaudience2 = $v;
			$this->modifiedColumns[] = TblcompanyPeer::CONTENTAUDIENCE2;
		}

		return $this;
	} // setContentAudience2()

	/**
	 * Set the value of [contentaudience3] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setContentAudience3($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->contentaudience3 !== $v) {
			$this->contentaudience3 = $v;
			$this->modifiedColumns[] = TblcompanyPeer::CONTENTAUDIENCE3;
		}

		return $this;
	} // setContentAudience3()

	/**
	 * Set the value of [companymaplink] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblcompany The current object (for fluent API support)
	 */
	public function setCompanyMapLink($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companymaplink !== $v) {
			$this->companymaplink = $v;
			$this->modifiedColumns[] = TblcompanyPeer::COMPANYMAPLINK;
		}

		return $this;
	} // setCompanyMapLink()

	/**
	 * Indicates whether the columns in this object are only set to default values.
	 *
	 * This method can be used in conjunction with isModified() to indicate whether an object is both
	 * modified _and_ has some values set which are non-default.
	 *
	 * @return     boolean Whether the columns in this object are only been set with default values.
	 */
	public function hasOnlyDefaultValues()
	{
			if ($this->influenceroradvocate !== 'Influencer') {
				return false;
			}

		// otherwise, everything was equal, so return TRUE
		return true;
	} // hasOnlyDefaultValues()

	/**
	 * Hydrates (populates) the object variables with values from the database resultset.
	 *
	 * An offset (0-based "start column") is specified so that objects can be hydrated
	 * with a subset of the columns in the resultset rows.  This is needed, for example,
	 * for results of JOIN queries where the resultset row includes columns from two or
	 * more tables.
	 *
	 * @param      array $row The row returned by PDOStatement->fetch(PDO::FETCH_NUM)
	 * @param      int $startcol 0-based offset column which indicates which restultset column to start with.
	 * @param      boolean $rehydrate Whether this object is being re-hydrated from the database.
	 * @return     int next starting column
	 * @throws     PropelException  - Any caught Exception will be rewrapped as a PropelException.
	 */
	public function hydrate($row, $startcol = 0, $rehydrate = false)
	{
		try {

			$this->companyid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->companyname = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->companylogo = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->companytype = ($row[$startcol + 3] !== null) ? (int) $row[$startcol + 3] : null;
			$this->influenceroradvocate = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->enteredby = ($row[$startcol + 5] !== null) ? (int) $row[$startcol + 5] : null;
			$this->slogan = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->address = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->city = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->state = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->zip = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->country = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->phone = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->phonelink = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->email = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->facebookurl = ($row[$startcol + 15] !== null) ? (string) $row[$startcol + 15] : null;
			$this->twitterurl = ($row[$startcol + 16] !== null) ? (string) $row[$startcol + 16] : null;
			$this->typecompany = ($row[$startcol + 17] !== null) ? (string) $row[$startcol + 17] : null;
			$this->typecompanylevel2 = ($row[$startcol + 18] !== null) ? (string) $row[$startcol + 18] : null;
			$this->typecompanylevel3 = ($row[$startcol + 19] !== null) ? (string) $row[$startcol + 19] : null;
			$this->companydescription = ($row[$startcol + 20] !== null) ? (string) $row[$startcol + 20] : null;
			$this->language1 = ($row[$startcol + 21] !== null) ? (string) $row[$startcol + 21] : null;
			$this->language2 = ($row[$startcol + 22] !== null) ? (string) $row[$startcol + 22] : null;
			$this->contactphone = ($row[$startcol + 23] !== null) ? (string) $row[$startcol + 23] : null;
			$this->lat = ($row[$startcol + 24] !== null) ? (string) $row[$startcol + 24] : null;
			$this->lon = ($row[$startcol + 25] !== null) ? (string) $row[$startcol + 25] : null;
			$this->logoonebyone = ($row[$startcol + 26] !== null) ? (string) $row[$startcol + 26] : null;
			$this->logofourbythree = ($row[$startcol + 27] !== null) ? (string) $row[$startcol + 27] : null;
			$this->logosixteenbynine = ($row[$startcol + 28] !== null) ? (string) $row[$startcol + 28] : null;
			$this->fax = ($row[$startcol + 29] !== null) ? (string) $row[$startcol + 29] : null;
			$this->facebookpixel = ($row[$startcol + 30] !== null) ? (string) $row[$startcol + 30] : null;
			$this->analyticsid = ($row[$startcol + 31] !== null) ? (string) $row[$startcol + 31] : null;
			$this->analyticsapiid = ($row[$startcol + 32] !== null) ? (string) $row[$startcol + 32] : null;
			$this->googleverification = ($row[$startcol + 33] !== null) ? (string) $row[$startcol + 33] : null;
			$this->youtubeurl = ($row[$startcol + 34] !== null) ? (string) $row[$startcol + 34] : null;
			$this->instagramurl = ($row[$startcol + 35] !== null) ? (string) $row[$startcol + 35] : null;
			$this->linkedinurl = ($row[$startcol + 36] !== null) ? (string) $row[$startcol + 36] : null;
			$this->pinteresturl = ($row[$startcol + 37] !== null) ? (string) $row[$startcol + 37] : null;
			$this->companymap = ($row[$startcol + 38] !== null) ? (string) $row[$startcol + 38] : null;
			$this->newpatients = ($row[$startcol + 39] !== null) ? (string) $row[$startcol + 39] : null;
			$this->medicalspecialty = ($row[$startcol + 40] !== null) ? (string) $row[$startcol + 40] : null;
			$this->availableservice = ($row[$startcol + 41] !== null) ? (string) $row[$startcol + 41] : null;
			$this->pricerange = ($row[$startcol + 42] !== null) ? (string) $row[$startcol + 42] : null;
			$this->paymentaccepted = ($row[$startcol + 43] !== null) ? (string) $row[$startcol + 43] : null;
			$this->mondayopen = ($row[$startcol + 44] !== null) ? (string) $row[$startcol + 44] : null;
			$this->mondayclose = ($row[$startcol + 45] !== null) ? (string) $row[$startcol + 45] : null;
			$this->tuesdayopen = ($row[$startcol + 46] !== null) ? (string) $row[$startcol + 46] : null;
			$this->tuesdayclose = ($row[$startcol + 47] !== null) ? (string) $row[$startcol + 47] : null;
			$this->wednesdayopen = ($row[$startcol + 48] !== null) ? (string) $row[$startcol + 48] : null;
			$this->wednesdayclose = ($row[$startcol + 49] !== null) ? (string) $row[$startcol + 49] : null;
			$this->thursdayopen = ($row[$startcol + 50] !== null) ? (string) $row[$startcol + 50] : null;
			$this->thursdayclose = ($row[$startcol + 51] !== null) ? (string) $row[$startcol + 51] : null;
			$this->fridayopen = ($row[$startcol + 52] !== null) ? (string) $row[$startcol + 52] : null;
			$this->fridayclose = ($row[$startcol + 53] !== null) ? (string) $row[$startcol + 53] : null;
			$this->saturdayopen = ($row[$startcol + 54] !== null) ? (string) $row[$startcol + 54] : null;
			$this->saturdayclose = ($row[$startcol + 55] !== null) ? (string) $row[$startcol + 55] : null;
			$this->sundayopen = ($row[$startcol + 56] !== null) ? (string) $row[$startcol + 56] : null;
			$this->sundayclose = ($row[$startcol + 57] !== null) ? (string) $row[$startcol + 57] : null;
			$this->recaptchakey = ($row[$startcol + 58] !== null) ? (string) $row[$startcol + 58] : null;
			$this->recaptchasecret = ($row[$startcol + 59] !== null) ? (string) $row[$startcol + 59] : null;
			$this->contentaudience1 = ($row[$startcol + 60] !== null) ? (string) $row[$startcol + 60] : null;
			$this->contentaudience2 = ($row[$startcol + 61] !== null) ? (string) $row[$startcol + 61] : null;
			$this->contentaudience3 = ($row[$startcol + 62] !== null) ? (string) $row[$startcol + 62] : null;
			$this->companymaplink = ($row[$startcol + 63] !== null) ? (string) $row[$startcol + 63] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 64; // 64 = TblcompanyPeer::NUM_COLUMNS - TblcompanyPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblcompany object", $e);
		}
	}

	/**
	 * Checks and repairs the internal consistency of the object.
	 *
	 * This method is executed after an already-instantiated object is re-hydrated
	 * from the database.  It exists to check any foreign keys to make sure that
	 * the objects related to the current object are correct based on foreign key.
	 *
	 * You can override this method in the stub class, but you should always invoke
	 * the base method from the overridden method (i.e. parent::ensureConsistency()),
	 * in case your model changes.
	 *
	 * @throws     PropelException
	 */
	public function ensureConsistency()
	{

	} // ensureConsistency

	/**
	 * Reloads this object from datastore based on primary key and (optionally) resets all associated objects.
	 *
	 * This will only work if the object has been saved and has a valid primary key set.
	 *
	 * @param      boolean $deep (optional) Whether to also de-associated any related objects.
	 * @param      PropelPDO $con (optional) The PropelPDO connection to use.
	 * @return     void
	 * @throws     PropelException - if this object is deleted, unsaved or doesn't have pk match in db
	 */
	public function reload($deep = false, PropelPDO $con = null)
	{
		if ($this->isDeleted()) {
			throw new PropelException("Cannot reload a deleted object.");
		}

		if ($this->isNew()) {
			throw new PropelException("Cannot reload an unsaved object.");
		}

		if ($con === null) {
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblcompanyPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
		$row = $stmt->fetch(PDO::FETCH_NUM);
		$stmt->closeCursor();
		if (!$row) {
			throw new PropelException('Cannot find matching row in the database to reload object values.');
		}
		$this->hydrate($row, 0, true); // rehydrate

		if ($deep) {  // also de-associate any related objects?

		} // if (deep)
	}

	/**
	 * Removes this object from datastore and sets delete attribute.
	 *
	 * @param      PropelPDO $con
	 * @return     void
	 * @throws     PropelException
	 * @see        BaseObject::setDeleted()
	 * @see        BaseObject::isDeleted()
	 */
	public function delete(PropelPDO $con = null)
	{
		if ($this->isDeleted()) {
			throw new PropelException("This object has already been deleted.");
		}

		if ($con === null) {
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblcompanyQuery::create()
					->filterByPrimaryKey($this->getPrimaryKey())
					->delete($con);
				$this->postDelete($con);
				$con->commit();
				$this->setDeleted(true);
			} else {
				$con->commit();
			}
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Persists this object to the database.
	 *
	 * If the object is new, it inserts it; otherwise an update is performed.
	 * All modified related objects will also be persisted in the doSave()
	 * method.  This method wraps all precipitate database operations in a
	 * single transaction.
	 *
	 * @param      PropelPDO $con
	 * @return     int The number of rows affected by this insert/update and any referring fk objects' save() operations.
	 * @throws     PropelException
	 * @see        doSave()
	 */
	public function save(PropelPDO $con = null)
	{
		if ($this->isDeleted()) {
			throw new PropelException("You cannot save an object that has been deleted.");
		}

		if ($con === null) {
			$con = Propel::getConnection(TblcompanyPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		$isInsert = $this->isNew();
		try {
			$ret = $this->preSave($con);
			if ($isInsert) {
				$ret = $ret && $this->preInsert($con);
			} else {
				$ret = $ret && $this->preUpdate($con);
			}
			if ($ret) {
				$affectedRows = $this->doSave($con);
				if ($isInsert) {
					$this->postInsert($con);
				} else {
					$this->postUpdate($con);
				}
				$this->postSave($con);
				TblcompanyPeer::addInstanceToPool($this);
			} else {
				$affectedRows = 0;
			}
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Performs the work of inserting or updating the row in the database.
	 *
	 * If the object is new, it inserts it; otherwise an update is performed.
	 * All related objects are also updated in this method.
	 *
	 * @param      PropelPDO $con
	 * @return     int The number of rows affected by this insert/update and any referring fk objects' save() operations.
	 * @throws     PropelException
	 * @see        save()
	 */
	protected function doSave(PropelPDO $con)
	{
		$affectedRows = 0; // initialize var to track total num of affected rows
		if (!$this->alreadyInSave) {
			$this->alreadyInSave = true;

			if ($this->isNew() ) {
				$this->modifiedColumns[] = TblcompanyPeer::COMPANYID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblcompanyPeer::COMPANYID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblcompanyPeer::COMPANYID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setCompanyID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblcompanyPeer::doUpdate($this, $con);
				}

				$this->resetModified(); // [HL] After being saved an object is no longer 'modified'
			}

			$this->alreadyInSave = false;

		}
		return $affectedRows;
	} // doSave()

	/**
	 * Array of ValidationFailed objects.
	 * @var        array ValidationFailed[]
	 */
	protected $validationFailures = array();

	/**
	 * Gets any ValidationFailed objects that resulted from last call to validate().
	 *
	 *
	 * @return     array ValidationFailed[]
	 * @see        validate()
	 */
	public function getValidationFailures()
	{
		return $this->validationFailures;
	}

	/**
	 * Validates the objects modified field values and all objects related to this table.
	 *
	 * If $columns is either a column name or an array of column names
	 * only those columns are validated.
	 *
	 * @param      mixed $columns Column name or an array of column names.
	 * @return     boolean Whether all columns pass validation.
	 * @see        doValidate()
	 * @see        getValidationFailures()
	 */
	public function validate($columns = null)
	{
		$res = $this->doValidate($columns);
		if ($res === true) {
			$this->validationFailures = array();
			return true;
		} else {
			$this->validationFailures = $res;
			return false;
		}
	}

	/**
	 * This function performs the validation work for complex object models.
	 *
	 * In addition to checking the current object, all related objects will
	 * also be validated.  If all pass then <code>true</code> is returned; otherwise
	 * an aggreagated array of ValidationFailed objects will be returned.
	 *
	 * @param      array $columns Array of column names to validate.
	 * @return     mixed <code>true</code> if all validations pass; array of <code>ValidationFailed</code> objets otherwise.
	 */
	protected function doValidate($columns = null)
	{
		if (!$this->alreadyInValidation) {
			$this->alreadyInValidation = true;
			$retval = null;

			$failureMap = array();


			if (($retval = TblcompanyPeer::doValidate($this, $columns)) !== true) {
				$failureMap = array_merge($failureMap, $retval);
			}



			$this->alreadyInValidation = false;
		}

		return (!empty($failureMap) ? $failureMap : true);
	}

	/**
	 * Retrieves a field from the object by name passed in as a string.
	 *
	 * @param      string $name name
	 * @param      string $type The type of fieldname the $name is of:
	 *                     one of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                     BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @return     mixed Value of field.
	 */
	public function getByName($name, $type = BasePeer::TYPE_PHPNAME)
	{
		$pos = TblcompanyPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
		$field = $this->getByPosition($pos);
		return $field;
	}

	/**
	 * Retrieves a field from the object by Position as specified in the xml schema.
	 * Zero-based.
	 *
	 * @param      int $pos position in xml schema
	 * @return     mixed Value of field at $pos
	 */
	public function getByPosition($pos)
	{
		switch($pos) {
			case 0:
				return $this->getCompanyID();
				break;
			case 1:
				return $this->getCompanyName();
				break;
			case 2:
				return $this->getCompanyLogo();
				break;
			case 3:
				return $this->getCompanyType();
				break;
			case 4:
				return $this->getInfluencerOrAdvocate();
				break;
			case 5:
				return $this->getEnteredBy();
				break;
			case 6:
				return $this->getSlogan();
				break;
			case 7:
				return $this->getAddress();
				break;
			case 8:
				return $this->getCity();
				break;
			case 9:
				return $this->getState();
				break;
			case 10:
				return $this->getZip();
				break;
			case 11:
				return $this->getCountry();
				break;
			case 12:
				return $this->getPhone();
				break;
			case 13:
				return $this->getPhoneLink();
				break;
			case 14:
				return $this->getEmail();
				break;
			case 15:
				return $this->getFacebookURL();
				break;
			case 16:
				return $this->getTwitterURL();
				break;
			case 17:
				return $this->getTypeCompany();
				break;
			case 18:
				return $this->getTypeCompanyLevel2();
				break;
			case 19:
				return $this->getTypeCompanyLevel3();
				break;
			case 20:
				return $this->getCompanyDescription();
				break;
			case 21:
				return $this->getLanguage1();
				break;
			case 22:
				return $this->getLanguage2();
				break;
			case 23:
				return $this->getContactPhone();
				break;
			case 24:
				return $this->getLat();
				break;
			case 25:
				return $this->getLon();
				break;
			case 26:
				return $this->getLogoOneByOne();
				break;
			case 27:
				return $this->getLogoFourByThree();
				break;
			case 28:
				return $this->getLogoSixteenByNine();
				break;
			case 29:
				return $this->getFax();
				break;
			case 30:
				return $this->getFacebookPixel();
				break;
			case 31:
				return $this->getAnalyticsID();
				break;
			case 32:
				return $this->getAnalyticsAPIID();
				break;
			case 33:
				return $this->getGoogleVerification();
				break;
			case 34:
				return $this->getYoutubeURL();
				break;
			case 35:
				return $this->getInstagramURL();
				break;
			case 36:
				return $this->getLinkedInURL();
				break;
			case 37:
				return $this->getPinterestURL();
				break;
			case 38:
				return $this->getCompanyMap();
				break;
			case 39:
				return $this->getNewPatients();
				break;
			case 40:
				return $this->getMedicalSpecialty();
				break;
			case 41:
				return $this->getAvailableService();
				break;
			case 42:
				return $this->getPriceRange();
				break;
			case 43:
				return $this->getPaymentAccepted();
				break;
			case 44:
				return $this->getMondayOpen();
				break;
			case 45:
				return $this->getMondayClose();
				break;
			case 46:
				return $this->getTuesdayOpen();
				break;
			case 47:
				return $this->getTuesdayClose();
				break;
			case 48:
				return $this->getWednesdayOpen();
				break;
			case 49:
				return $this->getWednesdayClose();
				break;
			case 50:
				return $this->getThursdayOpen();
				break;
			case 51:
				return $this->getThursdayClose();
				break;
			case 52:
				return $this->getFridayOpen();
				break;
			case 53:
				return $this->getFridayClose();
				break;
			case 54:
				return $this->getSaturdayOpen();
				break;
			case 55:
				return $this->getSaturdayClose();
				break;
			case 56:
				return $this->getSundayOpen();
				break;
			case 57:
				return $this->getSundayClose();
				break;
			case 58:
				return $this->getRecaptchaKey();
				break;
			case 59:
				return $this->getRecaptchaSecret();
				break;
			case 60:
				return $this->getContentAudience1();
				break;
			case 61:
				return $this->getContentAudience2();
				break;
			case 62:
				return $this->getContentAudience3();
				break;
			case 63:
				return $this->getCompanyMapLink();
				break;
			default:
				return null;
				break;
		} // switch()
	}

	/**
	 * Exports the object as an array.
	 *
	 * You can specify the key type of the array by passing one of the class
	 * type constants.
	 *
	 * @param     string  $keyType (optional) One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME,
	 *                    BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM.
	 *                    Defaults to BasePeer::TYPE_PHPNAME.
	 * @param     boolean $includeLazyLoadColumns (optional) Whether to include lazy loaded columns. Defaults to TRUE.
	 *
	 * @return    array an associative array containing the field names (as keys) and field values
	 */
	public function toArray($keyType = BasePeer::TYPE_PHPNAME, $includeLazyLoadColumns = true)
	{
		$keys = TblcompanyPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getCompanyID(),
			$keys[1] => $this->getCompanyName(),
			$keys[2] => $this->getCompanyLogo(),
			$keys[3] => $this->getCompanyType(),
			$keys[4] => $this->getInfluencerOrAdvocate(),
			$keys[5] => $this->getEnteredBy(),
			$keys[6] => $this->getSlogan(),
			$keys[7] => $this->getAddress(),
			$keys[8] => $this->getCity(),
			$keys[9] => $this->getState(),
			$keys[10] => $this->getZip(),
			$keys[11] => $this->getCountry(),
			$keys[12] => $this->getPhone(),
			$keys[13] => $this->getPhoneLink(),
			$keys[14] => $this->getEmail(),
			$keys[15] => $this->getFacebookURL(),
			$keys[16] => $this->getTwitterURL(),
			$keys[17] => $this->getTypeCompany(),
			$keys[18] => $this->getTypeCompanyLevel2(),
			$keys[19] => $this->getTypeCompanyLevel3(),
			$keys[20] => $this->getCompanyDescription(),
			$keys[21] => $this->getLanguage1(),
			$keys[22] => $this->getLanguage2(),
			$keys[23] => $this->getContactPhone(),
			$keys[24] => $this->getLat(),
			$keys[25] => $this->getLon(),
			$keys[26] => $this->getLogoOneByOne(),
			$keys[27] => $this->getLogoFourByThree(),
			$keys[28] => $this->getLogoSixteenByNine(),
			$keys[29] => $this->getFax(),
			$keys[30] => $this->getFacebookPixel(),
			$keys[31] => $this->getAnalyticsID(),
			$keys[32] => $this->getAnalyticsAPIID(),
			$keys[33] => $this->getGoogleVerification(),
			$keys[34] => $this->getYoutubeURL(),
			$keys[35] => $this->getInstagramURL(),
			$keys[36] => $this->getLinkedInURL(),
			$keys[37] => $this->getPinterestURL(),
			$keys[38] => $this->getCompanyMap(),
			$keys[39] => $this->getNewPatients(),
			$keys[40] => $this->getMedicalSpecialty(),
			$keys[41] => $this->getAvailableService(),
			$keys[42] => $this->getPriceRange(),
			$keys[43] => $this->getPaymentAccepted(),
			$keys[44] => $this->getMondayOpen(),
			$keys[45] => $this->getMondayClose(),
			$keys[46] => $this->getTuesdayOpen(),
			$keys[47] => $this->getTuesdayClose(),
			$keys[48] => $this->getWednesdayOpen(),
			$keys[49] => $this->getWednesdayClose(),
			$keys[50] => $this->getThursdayOpen(),
			$keys[51] => $this->getThursdayClose(),
			$keys[52] => $this->getFridayOpen(),
			$keys[53] => $this->getFridayClose(),
			$keys[54] => $this->getSaturdayOpen(),
			$keys[55] => $this->getSaturdayClose(),
			$keys[56] => $this->getSundayOpen(),
			$keys[57] => $this->getSundayClose(),
			$keys[58] => $this->getRecaptchaKey(),
			$keys[59] => $this->getRecaptchaSecret(),
			$keys[60] => $this->getContentAudience1(),
			$keys[61] => $this->getContentAudience2(),
			$keys[62] => $this->getContentAudience3(),
			$keys[63] => $this->getCompanyMapLink(),
		);
		return $result;
	}

	/**
	 * Sets a field from the object by name passed in as a string.
	 *
	 * @param      string $name peer name
	 * @param      mixed $value field value
	 * @param      string $type The type of fieldname the $name is of:
	 *                     one of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                     BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @return     void
	 */
	public function setByName($name, $value, $type = BasePeer::TYPE_PHPNAME)
	{
		$pos = TblcompanyPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
		return $this->setByPosition($pos, $value);
	}

	/**
	 * Sets a field from the object by Position as specified in the xml schema.
	 * Zero-based.
	 *
	 * @param      int $pos position in xml schema
	 * @param      mixed $value field value
	 * @return     void
	 */
	public function setByPosition($pos, $value)
	{
		switch($pos) {
			case 0:
				$this->setCompanyID($value);
				break;
			case 1:
				$this->setCompanyName($value);
				break;
			case 2:
				$this->setCompanyLogo($value);
				break;
			case 3:
				$this->setCompanyType($value);
				break;
			case 4:
				$this->setInfluencerOrAdvocate($value);
				break;
			case 5:
				$this->setEnteredBy($value);
				break;
			case 6:
				$this->setSlogan($value);
				break;
			case 7:
				$this->setAddress($value);
				break;
			case 8:
				$this->setCity($value);
				break;
			case 9:
				$this->setState($value);
				break;
			case 10:
				$this->setZip($value);
				break;
			case 11:
				$this->setCountry($value);
				break;
			case 12:
				$this->setPhone($value);
				break;
			case 13:
				$this->setPhoneLink($value);
				break;
			case 14:
				$this->setEmail($value);
				break;
			case 15:
				$this->setFacebookURL($value);
				break;
			case 16:
				$this->setTwitterURL($value);
				break;
			case 17:
				$this->setTypeCompany($value);
				break;
			case 18:
				$this->setTypeCompanyLevel2($value);
				break;
			case 19:
				$this->setTypeCompanyLevel3($value);
				break;
			case 20:
				$this->setCompanyDescription($value);
				break;
			case 21:
				$this->setLanguage1($value);
				break;
			case 22:
				$this->setLanguage2($value);
				break;
			case 23:
				$this->setContactPhone($value);
				break;
			case 24:
				$this->setLat($value);
				break;
			case 25:
				$this->setLon($value);
				break;
			case 26:
				$this->setLogoOneByOne($value);
				break;
			case 27:
				$this->setLogoFourByThree($value);
				break;
			case 28:
				$this->setLogoSixteenByNine($value);
				break;
			case 29:
				$this->setFax($value);
				break;
			case 30:
				$this->setFacebookPixel($value);
				break;
			case 31:
				$this->setAnalyticsID($value);
				break;
			case 32:
				$this->setAnalyticsAPIID($value);
				break;
			case 33:
				$this->setGoogleVerification($value);
				break;
			case 34:
				$this->setYoutubeURL($value);
				break;
			case 35:
				$this->setInstagramURL($value);
				break;
			case 36:
				$this->setLinkedInURL($value);
				break;
			case 37:
				$this->setPinterestURL($value);
				break;
			case 38:
				$this->setCompanyMap($value);
				break;
			case 39:
				$this->setNewPatients($value);
				break;
			case 40:
				$this->setMedicalSpecialty($value);
				break;
			case 41:
				$this->setAvailableService($value);
				break;
			case 42:
				$this->setPriceRange($value);
				break;
			case 43:
				$this->setPaymentAccepted($value);
				break;
			case 44:
				$this->setMondayOpen($value);
				break;
			case 45:
				$this->setMondayClose($value);
				break;
			case 46:
				$this->setTuesdayOpen($value);
				break;
			case 47:
				$this->setTuesdayClose($value);
				break;
			case 48:
				$this->setWednesdayOpen($value);
				break;
			case 49:
				$this->setWednesdayClose($value);
				break;
			case 50:
				$this->setThursdayOpen($value);
				break;
			case 51:
				$this->setThursdayClose($value);
				break;
			case 52:
				$this->setFridayOpen($value);
				break;
			case 53:
				$this->setFridayClose($value);
				break;
			case 54:
				$this->setSaturdayOpen($value);
				break;
			case 55:
				$this->setSaturdayClose($value);
				break;
			case 56:
				$this->setSundayOpen($value);
				break;
			case 57:
				$this->setSundayClose($value);
				break;
			case 58:
				$this->setRecaptchaKey($value);
				break;
			case 59:
				$this->setRecaptchaSecret($value);
				break;
			case 60:
				$this->setContentAudience1($value);
				break;
			case 61:
				$this->setContentAudience2($value);
				break;
			case 62:
				$this->setContentAudience3($value);
				break;
			case 63:
				$this->setCompanyMapLink($value);
				break;
		} // switch()
	}

	/**
	 * Populates the object using an array.
	 *
	 * This is particularly useful when populating an object from one of the
	 * request arrays (e.g. $_POST).  This method goes through the column
	 * names, checking to see whether a matching key exists in populated
	 * array. If so the setByName() method is called for that column.
	 *
	 * You can specify the key type of the array by additionally passing one
	 * of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME,
	 * BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM.
	 * The default key type is the column's phpname (e.g. 'AuthorId')
	 *
	 * @param      array  $arr     An array to populate the object from.
	 * @param      string $keyType The type of keys the array uses.
	 * @return     void
	 */
	public function fromArray($arr, $keyType = BasePeer::TYPE_PHPNAME)
	{
		$keys = TblcompanyPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setCompanyID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setCompanyName($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setCompanyLogo($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setCompanyType($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setInfluencerOrAdvocate($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setEnteredBy($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setSlogan($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setAddress($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setCity($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setState($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setZip($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setCountry($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setPhone($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setPhoneLink($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setEmail($arr[$keys[14]]);
		if (array_key_exists($keys[15], $arr)) $this->setFacebookURL($arr[$keys[15]]);
		if (array_key_exists($keys[16], $arr)) $this->setTwitterURL($arr[$keys[16]]);
		if (array_key_exists($keys[17], $arr)) $this->setTypeCompany($arr[$keys[17]]);
		if (array_key_exists($keys[18], $arr)) $this->setTypeCompanyLevel2($arr[$keys[18]]);
		if (array_key_exists($keys[19], $arr)) $this->setTypeCompanyLevel3($arr[$keys[19]]);
		if (array_key_exists($keys[20], $arr)) $this->setCompanyDescription($arr[$keys[20]]);
		if (array_key_exists($keys[21], $arr)) $this->setLanguage1($arr[$keys[21]]);
		if (array_key_exists($keys[22], $arr)) $this->setLanguage2($arr[$keys[22]]);
		if (array_key_exists($keys[23], $arr)) $this->setContactPhone($arr[$keys[23]]);
		if (array_key_exists($keys[24], $arr)) $this->setLat($arr[$keys[24]]);
		if (array_key_exists($keys[25], $arr)) $this->setLon($arr[$keys[25]]);
		if (array_key_exists($keys[26], $arr)) $this->setLogoOneByOne($arr[$keys[26]]);
		if (array_key_exists($keys[27], $arr)) $this->setLogoFourByThree($arr[$keys[27]]);
		if (array_key_exists($keys[28], $arr)) $this->setLogoSixteenByNine($arr[$keys[28]]);
		if (array_key_exists($keys[29], $arr)) $this->setFax($arr[$keys[29]]);
		if (array_key_exists($keys[30], $arr)) $this->setFacebookPixel($arr[$keys[30]]);
		if (array_key_exists($keys[31], $arr)) $this->setAnalyticsID($arr[$keys[31]]);
		if (array_key_exists($keys[32], $arr)) $this->setAnalyticsAPIID($arr[$keys[32]]);
		if (array_key_exists($keys[33], $arr)) $this->setGoogleVerification($arr[$keys[33]]);
		if (array_key_exists($keys[34], $arr)) $this->setYoutubeURL($arr[$keys[34]]);
		if (array_key_exists($keys[35], $arr)) $this->setInstagramURL($arr[$keys[35]]);
		if (array_key_exists($keys[36], $arr)) $this->setLinkedInURL($arr[$keys[36]]);
		if (array_key_exists($keys[37], $arr)) $this->setPinterestURL($arr[$keys[37]]);
		if (array_key_exists($keys[38], $arr)) $this->setCompanyMap($arr[$keys[38]]);
		if (array_key_exists($keys[39], $arr)) $this->setNewPatients($arr[$keys[39]]);
		if (array_key_exists($keys[40], $arr)) $this->setMedicalSpecialty($arr[$keys[40]]);
		if (array_key_exists($keys[41], $arr)) $this->setAvailableService($arr[$keys[41]]);
		if (array_key_exists($keys[42], $arr)) $this->setPriceRange($arr[$keys[42]]);
		if (array_key_exists($keys[43], $arr)) $this->setPaymentAccepted($arr[$keys[43]]);
		if (array_key_exists($keys[44], $arr)) $this->setMondayOpen($arr[$keys[44]]);
		if (array_key_exists($keys[45], $arr)) $this->setMondayClose($arr[$keys[45]]);
		if (array_key_exists($keys[46], $arr)) $this->setTuesdayOpen($arr[$keys[46]]);
		if (array_key_exists($keys[47], $arr)) $this->setTuesdayClose($arr[$keys[47]]);
		if (array_key_exists($keys[48], $arr)) $this->setWednesdayOpen($arr[$keys[48]]);
		if (array_key_exists($keys[49], $arr)) $this->setWednesdayClose($arr[$keys[49]]);
		if (array_key_exists($keys[50], $arr)) $this->setThursdayOpen($arr[$keys[50]]);
		if (array_key_exists($keys[51], $arr)) $this->setThursdayClose($arr[$keys[51]]);
		if (array_key_exists($keys[52], $arr)) $this->setFridayOpen($arr[$keys[52]]);
		if (array_key_exists($keys[53], $arr)) $this->setFridayClose($arr[$keys[53]]);
		if (array_key_exists($keys[54], $arr)) $this->setSaturdayOpen($arr[$keys[54]]);
		if (array_key_exists($keys[55], $arr)) $this->setSaturdayClose($arr[$keys[55]]);
		if (array_key_exists($keys[56], $arr)) $this->setSundayOpen($arr[$keys[56]]);
		if (array_key_exists($keys[57], $arr)) $this->setSundayClose($arr[$keys[57]]);
		if (array_key_exists($keys[58], $arr)) $this->setRecaptchaKey($arr[$keys[58]]);
		if (array_key_exists($keys[59], $arr)) $this->setRecaptchaSecret($arr[$keys[59]]);
		if (array_key_exists($keys[60], $arr)) $this->setContentAudience1($arr[$keys[60]]);
		if (array_key_exists($keys[61], $arr)) $this->setContentAudience2($arr[$keys[61]]);
		if (array_key_exists($keys[62], $arr)) $this->setContentAudience3($arr[$keys[62]]);
		if (array_key_exists($keys[63], $arr)) $this->setCompanyMapLink($arr[$keys[63]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblcompanyPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblcompanyPeer::COMPANYID)) $criteria->add(TblcompanyPeer::COMPANYID, $this->companyid);
		if ($this->isColumnModified(TblcompanyPeer::COMPANYNAME)) $criteria->add(TblcompanyPeer::COMPANYNAME, $this->companyname);
		if ($this->isColumnModified(TblcompanyPeer::COMPANYLOGO)) $criteria->add(TblcompanyPeer::COMPANYLOGO, $this->companylogo);
		if ($this->isColumnModified(TblcompanyPeer::COMPANYTYPE)) $criteria->add(TblcompanyPeer::COMPANYTYPE, $this->companytype);
		if ($this->isColumnModified(TblcompanyPeer::INFLUENCERORADVOCATE)) $criteria->add(TblcompanyPeer::INFLUENCERORADVOCATE, $this->influenceroradvocate);
		if ($this->isColumnModified(TblcompanyPeer::ENTEREDBY)) $criteria->add(TblcompanyPeer::ENTEREDBY, $this->enteredby);
		if ($this->isColumnModified(TblcompanyPeer::SLOGAN)) $criteria->add(TblcompanyPeer::SLOGAN, $this->slogan);
		if ($this->isColumnModified(TblcompanyPeer::ADDRESS)) $criteria->add(TblcompanyPeer::ADDRESS, $this->address);
		if ($this->isColumnModified(TblcompanyPeer::CITY)) $criteria->add(TblcompanyPeer::CITY, $this->city);
		if ($this->isColumnModified(TblcompanyPeer::STATE)) $criteria->add(TblcompanyPeer::STATE, $this->state);
		if ($this->isColumnModified(TblcompanyPeer::ZIP)) $criteria->add(TblcompanyPeer::ZIP, $this->zip);
		if ($this->isColumnModified(TblcompanyPeer::COUNTRY)) $criteria->add(TblcompanyPeer::COUNTRY, $this->country);
		if ($this->isColumnModified(TblcompanyPeer::PHONE)) $criteria->add(TblcompanyPeer::PHONE, $this->phone);
		if ($this->isColumnModified(TblcompanyPeer::PHONELINK)) $criteria->add(TblcompanyPeer::PHONELINK, $this->phonelink);
		if ($this->isColumnModified(TblcompanyPeer::EMAIL)) $criteria->add(TblcompanyPeer::EMAIL, $this->email);
		if ($this->isColumnModified(TblcompanyPeer::FACEBOOKURL)) $criteria->add(TblcompanyPeer::FACEBOOKURL, $this->facebookurl);
		if ($this->isColumnModified(TblcompanyPeer::TWITTERURL)) $criteria->add(TblcompanyPeer::TWITTERURL, $this->twitterurl);
		if ($this->isColumnModified(TblcompanyPeer::TYPECOMPANY)) $criteria->add(TblcompanyPeer::TYPECOMPANY, $this->typecompany);
		if ($this->isColumnModified(TblcompanyPeer::TYPECOMPANYLEVEL2)) $criteria->add(TblcompanyPeer::TYPECOMPANYLEVEL2, $this->typecompanylevel2);
		if ($this->isColumnModified(TblcompanyPeer::TYPECOMPANYLEVEL3)) $criteria->add(TblcompanyPeer::TYPECOMPANYLEVEL3, $this->typecompanylevel3);
		if ($this->isColumnModified(TblcompanyPeer::COMPANYDESCRIPTION)) $criteria->add(TblcompanyPeer::COMPANYDESCRIPTION, $this->companydescription);
		if ($this->isColumnModified(TblcompanyPeer::LANGUAGE1)) $criteria->add(TblcompanyPeer::LANGUAGE1, $this->language1);
		if ($this->isColumnModified(TblcompanyPeer::LANGUAGE2)) $criteria->add(TblcompanyPeer::LANGUAGE2, $this->language2);
		if ($this->isColumnModified(TblcompanyPeer::CONTACTPHONE)) $criteria->add(TblcompanyPeer::CONTACTPHONE, $this->contactphone);
		if ($this->isColumnModified(TblcompanyPeer::LAT)) $criteria->add(TblcompanyPeer::LAT, $this->lat);
		if ($this->isColumnModified(TblcompanyPeer::LON)) $criteria->add(TblcompanyPeer::LON, $this->lon);
		if ($this->isColumnModified(TblcompanyPeer::LOGOONEBYONE)) $criteria->add(TblcompanyPeer::LOGOONEBYONE, $this->logoonebyone);
		if ($this->isColumnModified(TblcompanyPeer::LOGOFOURBYTHREE)) $criteria->add(TblcompanyPeer::LOGOFOURBYTHREE, $this->logofourbythree);
		if ($this->isColumnModified(TblcompanyPeer::LOGOSIXTEENBYNINE)) $criteria->add(TblcompanyPeer::LOGOSIXTEENBYNINE, $this->logosixteenbynine);
		if ($this->isColumnModified(TblcompanyPeer::FAX)) $criteria->add(TblcompanyPeer::FAX, $this->fax);
		if ($this->isColumnModified(TblcompanyPeer::FACEBOOKPIXEL)) $criteria->add(TblcompanyPeer::FACEBOOKPIXEL, $this->facebookpixel);
		if ($this->isColumnModified(TblcompanyPeer::ANALYTICSID)) $criteria->add(TblcompanyPeer::ANALYTICSID, $this->analyticsid);
		if ($this->isColumnModified(TblcompanyPeer::ANALYTICSAPIID)) $criteria->add(TblcompanyPeer::ANALYTICSAPIID, $this->analyticsapiid);
		if ($this->isColumnModified(TblcompanyPeer::GOOGLEVERIFICATION)) $criteria->add(TblcompanyPeer::GOOGLEVERIFICATION, $this->googleverification);
		if ($this->isColumnModified(TblcompanyPeer::YOUTUBEURL)) $criteria->add(TblcompanyPeer::YOUTUBEURL, $this->youtubeurl);
		if ($this->isColumnModified(TblcompanyPeer::INSTAGRAMURL)) $criteria->add(TblcompanyPeer::INSTAGRAMURL, $this->instagramurl);
		if ($this->isColumnModified(TblcompanyPeer::LINKEDINURL)) $criteria->add(TblcompanyPeer::LINKEDINURL, $this->linkedinurl);
		if ($this->isColumnModified(TblcompanyPeer::PINTERESTURL)) $criteria->add(TblcompanyPeer::PINTERESTURL, $this->pinteresturl);
		if ($this->isColumnModified(TblcompanyPeer::COMPANYMAP)) $criteria->add(TblcompanyPeer::COMPANYMAP, $this->companymap);
		if ($this->isColumnModified(TblcompanyPeer::NEWPATIENTS)) $criteria->add(TblcompanyPeer::NEWPATIENTS, $this->newpatients);
		if ($this->isColumnModified(TblcompanyPeer::MEDICALSPECIALTY)) $criteria->add(TblcompanyPeer::MEDICALSPECIALTY, $this->medicalspecialty);
		if ($this->isColumnModified(TblcompanyPeer::AVAILABLESERVICE)) $criteria->add(TblcompanyPeer::AVAILABLESERVICE, $this->availableservice);
		if ($this->isColumnModified(TblcompanyPeer::PRICERANGE)) $criteria->add(TblcompanyPeer::PRICERANGE, $this->pricerange);
		if ($this->isColumnModified(TblcompanyPeer::PAYMENTACCEPTED)) $criteria->add(TblcompanyPeer::PAYMENTACCEPTED, $this->paymentaccepted);
		if ($this->isColumnModified(TblcompanyPeer::MONDAYOPEN)) $criteria->add(TblcompanyPeer::MONDAYOPEN, $this->mondayopen);
		if ($this->isColumnModified(TblcompanyPeer::MONDAYCLOSE)) $criteria->add(TblcompanyPeer::MONDAYCLOSE, $this->mondayclose);
		if ($this->isColumnModified(TblcompanyPeer::TUESDAYOPEN)) $criteria->add(TblcompanyPeer::TUESDAYOPEN, $this->tuesdayopen);
		if ($this->isColumnModified(TblcompanyPeer::TUESDAYCLOSE)) $criteria->add(TblcompanyPeer::TUESDAYCLOSE, $this->tuesdayclose);
		if ($this->isColumnModified(TblcompanyPeer::WEDNESDAYOPEN)) $criteria->add(TblcompanyPeer::WEDNESDAYOPEN, $this->wednesdayopen);
		if ($this->isColumnModified(TblcompanyPeer::WEDNESDAYCLOSE)) $criteria->add(TblcompanyPeer::WEDNESDAYCLOSE, $this->wednesdayclose);
		if ($this->isColumnModified(TblcompanyPeer::THURSDAYOPEN)) $criteria->add(TblcompanyPeer::THURSDAYOPEN, $this->thursdayopen);
		if ($this->isColumnModified(TblcompanyPeer::THURSDAYCLOSE)) $criteria->add(TblcompanyPeer::THURSDAYCLOSE, $this->thursdayclose);
		if ($this->isColumnModified(TblcompanyPeer::FRIDAYOPEN)) $criteria->add(TblcompanyPeer::FRIDAYOPEN, $this->fridayopen);
		if ($this->isColumnModified(TblcompanyPeer::FRIDAYCLOSE)) $criteria->add(TblcompanyPeer::FRIDAYCLOSE, $this->fridayclose);
		if ($this->isColumnModified(TblcompanyPeer::SATURDAYOPEN)) $criteria->add(TblcompanyPeer::SATURDAYOPEN, $this->saturdayopen);
		if ($this->isColumnModified(TblcompanyPeer::SATURDAYCLOSE)) $criteria->add(TblcompanyPeer::SATURDAYCLOSE, $this->saturdayclose);
		if ($this->isColumnModified(TblcompanyPeer::SUNDAYOPEN)) $criteria->add(TblcompanyPeer::SUNDAYOPEN, $this->sundayopen);
		if ($this->isColumnModified(TblcompanyPeer::SUNDAYCLOSE)) $criteria->add(TblcompanyPeer::SUNDAYCLOSE, $this->sundayclose);
		if ($this->isColumnModified(TblcompanyPeer::RECAPTCHAKEY)) $criteria->add(TblcompanyPeer::RECAPTCHAKEY, $this->recaptchakey);
		if ($this->isColumnModified(TblcompanyPeer::RECAPTCHASECRET)) $criteria->add(TblcompanyPeer::RECAPTCHASECRET, $this->recaptchasecret);
		if ($this->isColumnModified(TblcompanyPeer::CONTENTAUDIENCE1)) $criteria->add(TblcompanyPeer::CONTENTAUDIENCE1, $this->contentaudience1);
		if ($this->isColumnModified(TblcompanyPeer::CONTENTAUDIENCE2)) $criteria->add(TblcompanyPeer::CONTENTAUDIENCE2, $this->contentaudience2);
		if ($this->isColumnModified(TblcompanyPeer::CONTENTAUDIENCE3)) $criteria->add(TblcompanyPeer::CONTENTAUDIENCE3, $this->contentaudience3);
		if ($this->isColumnModified(TblcompanyPeer::COMPANYMAPLINK)) $criteria->add(TblcompanyPeer::COMPANYMAPLINK, $this->companymaplink);

		return $criteria;
	}

	/**
	 * Builds a Criteria object containing the primary key for this object.
	 *
	 * Unlike buildCriteria() this method includes the primary key values regardless
	 * of whether or not they have been modified.
	 *
	 * @return     Criteria The Criteria object containing value(s) for primary key(s).
	 */
	public function buildPkeyCriteria()
	{
		$criteria = new Criteria(TblcompanyPeer::DATABASE_NAME);
		$criteria->add(TblcompanyPeer::COMPANYID, $this->companyid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getCompanyID();
	}

	/**
	 * Generic method to set the primary key (companyid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setCompanyID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getCompanyID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblcompany (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setCompanyName($this->companyname);
		$copyObj->setCompanyLogo($this->companylogo);
		$copyObj->setCompanyType($this->companytype);
		$copyObj->setInfluencerOrAdvocate($this->influenceroradvocate);
		$copyObj->setEnteredBy($this->enteredby);
		$copyObj->setSlogan($this->slogan);
		$copyObj->setAddress($this->address);
		$copyObj->setCity($this->city);
		$copyObj->setState($this->state);
		$copyObj->setZip($this->zip);
		$copyObj->setCountry($this->country);
		$copyObj->setPhone($this->phone);
		$copyObj->setPhoneLink($this->phonelink);
		$copyObj->setEmail($this->email);
		$copyObj->setFacebookURL($this->facebookurl);
		$copyObj->setTwitterURL($this->twitterurl);
		$copyObj->setTypeCompany($this->typecompany);
		$copyObj->setTypeCompanyLevel2($this->typecompanylevel2);
		$copyObj->setTypeCompanyLevel3($this->typecompanylevel3);
		$copyObj->setCompanyDescription($this->companydescription);
		$copyObj->setLanguage1($this->language1);
		$copyObj->setLanguage2($this->language2);
		$copyObj->setContactPhone($this->contactphone);
		$copyObj->setLat($this->lat);
		$copyObj->setLon($this->lon);
		$copyObj->setLogoOneByOne($this->logoonebyone);
		$copyObj->setLogoFourByThree($this->logofourbythree);
		$copyObj->setLogoSixteenByNine($this->logosixteenbynine);
		$copyObj->setFax($this->fax);
		$copyObj->setFacebookPixel($this->facebookpixel);
		$copyObj->setAnalyticsID($this->analyticsid);
		$copyObj->setAnalyticsAPIID($this->analyticsapiid);
		$copyObj->setGoogleVerification($this->googleverification);
		$copyObj->setYoutubeURL($this->youtubeurl);
		$copyObj->setInstagramURL($this->instagramurl);
		$copyObj->setLinkedInURL($this->linkedinurl);
		$copyObj->setPinterestURL($this->pinteresturl);
		$copyObj->setCompanyMap($this->companymap);
		$copyObj->setNewPatients($this->newpatients);
		$copyObj->setMedicalSpecialty($this->medicalspecialty);
		$copyObj->setAvailableService($this->availableservice);
		$copyObj->setPriceRange($this->pricerange);
		$copyObj->setPaymentAccepted($this->paymentaccepted);
		$copyObj->setMondayOpen($this->mondayopen);
		$copyObj->setMondayClose($this->mondayclose);
		$copyObj->setTuesdayOpen($this->tuesdayopen);
		$copyObj->setTuesdayClose($this->tuesdayclose);
		$copyObj->setWednesdayOpen($this->wednesdayopen);
		$copyObj->setWednesdayClose($this->wednesdayclose);
		$copyObj->setThursdayOpen($this->thursdayopen);
		$copyObj->setThursdayClose($this->thursdayclose);
		$copyObj->setFridayOpen($this->fridayopen);
		$copyObj->setFridayClose($this->fridayclose);
		$copyObj->setSaturdayOpen($this->saturdayopen);
		$copyObj->setSaturdayClose($this->saturdayclose);
		$copyObj->setSundayOpen($this->sundayopen);
		$copyObj->setSundayClose($this->sundayclose);
		$copyObj->setRecaptchaKey($this->recaptchakey);
		$copyObj->setRecaptchaSecret($this->recaptchasecret);
		$copyObj->setContentAudience1($this->contentaudience1);
		$copyObj->setContentAudience2($this->contentaudience2);
		$copyObj->setContentAudience3($this->contentaudience3);
		$copyObj->setCompanyMapLink($this->companymaplink);

		$copyObj->setNew(true);
		$copyObj->setCompanyID(NULL); // this is a auto-increment column, so set to default value
	}

	/**
	 * Makes a copy of this object that will be inserted as a new row in table when saved.
	 * It creates a new object filling in the simple attributes, but skipping any primary
	 * keys that are defined for the table.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @return     Tblcompany Clone of current object.
	 * @throws     PropelException
	 */
	public function copy($deepCopy = false)
	{
		// we use get_class(), because this might be a subclass
		$clazz = get_class($this);
		$copyObj = new $clazz();
		$this->copyInto($copyObj, $deepCopy);
		return $copyObj;
	}

	/**
	 * Returns a peer instance associated with this om.
	 *
	 * Since Peer classes are not to have any instance attributes, this method returns the
	 * same instance for all member of this class. The method could therefore
	 * be static, but this would prevent one from overriding the behavior.
	 *
	 * @return     TblcompanyPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblcompanyPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->companyid = null;
		$this->companyname = null;
		$this->companylogo = null;
		$this->companytype = null;
		$this->influenceroradvocate = null;
		$this->enteredby = null;
		$this->slogan = null;
		$this->address = null;
		$this->city = null;
		$this->state = null;
		$this->zip = null;
		$this->country = null;
		$this->phone = null;
		$this->phonelink = null;
		$this->email = null;
		$this->facebookurl = null;
		$this->twitterurl = null;
		$this->typecompany = null;
		$this->typecompanylevel2 = null;
		$this->typecompanylevel3 = null;
		$this->companydescription = null;
		$this->language1 = null;
		$this->language2 = null;
		$this->contactphone = null;
		$this->lat = null;
		$this->lon = null;
		$this->logoonebyone = null;
		$this->logofourbythree = null;
		$this->logosixteenbynine = null;
		$this->fax = null;
		$this->facebookpixel = null;
		$this->analyticsid = null;
		$this->analyticsapiid = null;
		$this->googleverification = null;
		$this->youtubeurl = null;
		$this->instagramurl = null;
		$this->linkedinurl = null;
		$this->pinteresturl = null;
		$this->companymap = null;
		$this->newpatients = null;
		$this->medicalspecialty = null;
		$this->availableservice = null;
		$this->pricerange = null;
		$this->paymentaccepted = null;
		$this->mondayopen = null;
		$this->mondayclose = null;
		$this->tuesdayopen = null;
		$this->tuesdayclose = null;
		$this->wednesdayopen = null;
		$this->wednesdayclose = null;
		$this->thursdayopen = null;
		$this->thursdayclose = null;
		$this->fridayopen = null;
		$this->fridayclose = null;
		$this->saturdayopen = null;
		$this->saturdayclose = null;
		$this->sundayopen = null;
		$this->sundayclose = null;
		$this->recaptchakey = null;
		$this->recaptchasecret = null;
		$this->contentaudience1 = null;
		$this->contentaudience2 = null;
		$this->contentaudience3 = null;
		$this->companymaplink = null;
		$this->alreadyInSave = false;
		$this->alreadyInValidation = false;
		$this->clearAllReferences();
		$this->applyDefaultValues();
		$this->resetModified();
		$this->setNew(true);
		$this->setDeleted(false);
	}

	/**
	 * Resets all collections of referencing foreign keys.
	 *
	 * This method is a user-space workaround for PHP's inability to garbage collect objects
	 * with circular references.  This is currently necessary when using Propel in certain
	 * daemon or large-volumne/high-memory operations.
	 *
	 * @param      boolean $deep Whether to also clear the references on all associated objects.
	 */
	public function clearAllReferences($deep = false)
	{
		if ($deep) {
		} // if ($deep)

	}

	/**
	 * Catches calls to virtual methods
	 */
	public function __call($name, $params)
	{
		if (preg_match('/get(\w+)/', $name, $matches)) {
			$virtualColumn = $matches[1];
			if ($this->hasVirtualColumn($virtualColumn)) {
				return $this->getVirtualColumn($virtualColumn);
			}
			// no lcfirst in php<5.3...
			$virtualColumn[0] = strtolower($virtualColumn[0]);
			if ($this->hasVirtualColumn($virtualColumn)) {
				return $this->getVirtualColumn($virtualColumn);
			}
		}
		return parent::__call($name, $params);
	}

} // BaseTblcompany
