<?php


/**
 * Base class that represents a row from the 'tblSearchListing' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlisting extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblsearchlistingPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblsearchlistingPeer
	 */
	protected static $peer;

	/**
	 * The value for the searchlistingid field.
	 * @var        int
	 */
	protected $searchlistingid;

	/**
	 * The value for the listingtitle field.
	 * @var        string
	 */
	protected $listingtitle;

	/**
	 * The value for the listingcontent field.
	 * @var        string
	 */
	protected $listingcontent;

	/**
	 * The value for the listingkeywords field.
	 * @var        string
	 */
	protected $listingkeywords;

	/**
	 * The value for the listingdate field.
	 * @var        string
	 */
	protected $listingdate;

	/**
	 * The value for the listingurl field.
	 * @var        string
	 */
	protected $listingurl;

	/**
	 * The value for the companyid field.
	 * @var        int
	 */
	protected $companyid;

	/**
	 * The value for the landingpageid field.
	 * @var        int
	 */
	protected $landingpageid;

	/**
	 * The value for the listingdesc field.
	 * @var        string
	 */
	protected $listingdesc;

	/**
	 * The value for the islandingpage field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $islandingpage;

	/**
	 * The value for the companyaddress field.
	 * @var        string
	 */
	protected $companyaddress;

	/**
	 * The value for the companycity field.
	 * @var        string
	 */
	protected $companycity;

	/**
	 * The value for the companystate field.
	 * @var        string
	 */
	protected $companystate;

	/**
	 * The value for the companyzip field.
	 * @var        string
	 */
	protected $companyzip;

	/**
	 * The value for the companyurl field.
	 * @var        string
	 */
	protected $companyurl;

	/**
	 * The value for the isarticlepage field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isarticlepage;

	/**
	 * The value for the articletemplate field.
	 * @var        int
	 */
	protected $articletemplate;

	/**
	 * The value for the regioncode field.
	 * @var        string
	 */
	protected $regioncode;

	/**
	 * The value for the ispremium field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $ispremium;

	/**
	 * The value for the ignorecontent field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $ignorecontent;

	/**
	 * The value for the domainkey field.
	 * @var        string
	 */
	protected $domainkey;

	/**
	 * The value for the staff field.
	 * @var        string
	 */
	protected $staff;

	/**
	 * The value for the clientfocus field.
	 * @var        string
	 */
	protected $clientfocus;

	/**
	 * The value for the companyimage field.
	 * @var        string
	 */
	protected $companyimage;

	/**
	 * The value for the companyphone field.
	 * @var        string
	 */
	protected $companyphone;

	/**
	 * The value for the subtitle field.
	 * @var        string
	 */
	protected $subtitle;

	/**
	 * The value for the avatarimage field.
	 * @var        string
	 */
	protected $avatarimage;

	/**
	 * The value for the fburl field.
	 * @var        string
	 */
	protected $fburl;

	/**
	 * The value for the twurl field.
	 * @var        string
	 */
	protected $twurl;

	/**
	 * The value for the yturl field.
	 * @var        string
	 */
	protected $yturl;

	/**
	 * The value for the liurl field.
	 * @var        string
	 */
	protected $liurl;

	/**
	 * The value for the userid field.
	 * @var        int
	 */
	protected $userid;

	/**
	 * The value for the companyname field.
	 * @var        string
	 */
	protected $companyname;

	/**
	 * The value for the firstname field.
	 * @var        string
	 */
	protected $firstname;

	/**
	 * The value for the middlename field.
	 * @var        string
	 */
	protected $middlename;

	/**
	 * The value for the lastname field.
	 * @var        string
	 */
	protected $lastname;

	/**
	 * The value for the nametitle field.
	 * @var        string
	 */
	protected $nametitle;

	/**
	 * The value for the credentials field.
	 * @var        string
	 */
	protected $credentials;

	/**
	 * The value for the gender field.
	 * @var        string
	 */
	protected $gender;

	/**
	 * The value for the usecompanyname field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $usecompanyname;

	/**
	 * The value for the skypename field.
	 * @var        string
	 */
	protected $skypename;

	/**
	 * The value for the hidestreet field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $hidestreet;

	/**
	 * The value for the agechildren field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $agechildren;

	/**
	 * The value for the agepreteen field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $agepreteen;

	/**
	 * The value for the ageteen field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $ageteen;

	/**
	 * The value for the ageadult field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $ageadult;

	/**
	 * The value for the ageelderly field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $ageelderly;

	/**
	 * The value for the agetoddler field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $agetoddler;

	/**
	 * The value for the clientgender field.
	 * @var        string
	 */
	protected $clientgender;

	/**
	 * The value for the religion field.
	 * @var        string
	 */
	protected $religion;

	/**
	 * The value for the clientethnicity1 field.
	 * @var        string
	 */
	protected $clientethnicity1;

	/**
	 * The value for the clientethnicity2 field.
	 * @var        string
	 */
	protected $clientethnicity2;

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
	 * The value for the gpurl field.
	 * @var        string
	 */
	protected $gpurl;

	/**
	 * The value for the isslidingscale field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isslidingscale;

	/**
	 * The value for the freeinitial field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $freeinitial;

	/**
	 * The value for the freephone field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $freephone;

	/**
	 * The value for the acceptach field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptach;

	/**
	 * The value for the acceptamex field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptamex;

	/**
	 * The value for the acceptcash field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptcash;

	/**
	 * The value for the acceptcheck field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptcheck;

	/**
	 * The value for the acceptdiscover field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptdiscover;

	/**
	 * The value for the acceptmastercard field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptmastercard;

	/**
	 * The value for the acceptvisa field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptvisa;

	/**
	 * The value for the acceptpaypal field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptpaypal;

	/**
	 * The value for the acceptwire field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptwire;

	/**
	 * The value for the acceptinsurance field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptinsurance;

	/**
	 * The value for the acceptoon field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $acceptoon;

	/**
	 * The value for the hasmalpractice field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $hasmalpractice;

	/**
	 * The value for the feedimage field.
	 * @var        string
	 */
	protected $feedimage;

	/**
	 * The value for the pinteresturl field.
	 * @var        string
	 */
	protected $pinteresturl;

	/**
	 * The value for the quoraurl field.
	 * @var        string
	 */
	protected $quoraurl;

	/**
	 * The value for the companyphone2 field.
	 * @var        string
	 */
	protected $companyphone2;

	/**
	 * The value for the companyphone3 field.
	 * @var        string
	 */
	protected $companyphone3;

	/**
	 * The value for the companyemail field.
	 * @var        string
	 */
	protected $companyemail;

	/**
	 * The value for the companyaddress2 field.
	 * @var        string
	 */
	protected $companyaddress2;

	/**
	 * The value for the companycity2 field.
	 * @var        string
	 */
	protected $companycity2;

	/**
	 * The value for the companystate2 field.
	 * @var        string
	 */
	protected $companystate2;

	/**
	 * The value for the companyzip2 field.
	 * @var        string
	 */
	protected $companyzip2;

	/**
	 * The value for the igurl field.
	 * @var        string
	 */
	protected $igurl;

	/**
	 * The value for the summary field.
	 * @var        string
	 */
	protected $summary;

	/**
	 * The value for the videourl field.
	 * @var        string
	 */
	protected $videourl;

	/**
	 * The value for the price1 field.
	 * @var        string
	 */
	protected $price1;

	/**
	 * The value for the price2 field.
	 * @var        string
	 */
	protected $price2;

	/**
	 * The value for the duration1 field.
	 * @var        string
	 */
	protected $duration1;

	/**
	 * The value for the duration2 field.
	 * @var        string
	 */
	protected $duration2;

	/**
	 * The value for the datebegin field.
	 * @var        string
	 */
	protected $datebegin;

	/**
	 * The value for the dateend field.
	 * @var        string
	 */
	protected $dateend;

	/**
	 * The value for the misc1 field.
	 * @var        string
	 */
	protected $misc1;

	/**
	 * The value for the misc2 field.
	 * @var        string
	 */
	protected $misc2;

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
		$this->islandingpage = 0;
		$this->isarticlepage = 0;
		$this->ispremium = 0;
		$this->ignorecontent = 0;
		$this->usecompanyname = 0;
		$this->hidestreet = 0;
		$this->agechildren = 0;
		$this->agepreteen = 0;
		$this->ageteen = 0;
		$this->ageadult = 0;
		$this->ageelderly = 0;
		$this->agetoddler = 0;
		$this->isslidingscale = 0;
		$this->freeinitial = 0;
		$this->freephone = 0;
		$this->acceptach = 0;
		$this->acceptamex = 0;
		$this->acceptcash = 0;
		$this->acceptcheck = 0;
		$this->acceptdiscover = 0;
		$this->acceptmastercard = 0;
		$this->acceptvisa = 0;
		$this->acceptpaypal = 0;
		$this->acceptwire = 0;
		$this->acceptinsurance = 0;
		$this->acceptoon = 0;
		$this->hasmalpractice = 0;
	}

	/**
	 * Initializes internal state of BaseTblsearchlisting object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [searchlistingid] column value.
	 * 
	 * @return     int
	 */
	public function getSearchListingID()
	{
		return $this->searchlistingid;
	}

	/**
	 * Get the [listingtitle] column value.
	 * 
	 * @return     string
	 */
	public function getListingTitle()
	{
		return $this->listingtitle;
	}

	/**
	 * Get the [listingcontent] column value.
	 * 
	 * @return     string
	 */
	public function getListingContent()
	{
		return $this->listingcontent;
	}

	/**
	 * Get the [listingkeywords] column value.
	 * 
	 * @return     string
	 */
	public function getListingKeywords()
	{
		return $this->listingkeywords;
	}

	/**
	 * Get the [optionally formatted] temporal [listingdate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getListingDate($format = 'Y-m-d H:i:s')
	{
		if ($this->listingdate === null) {
			return null;
		}


		if ($this->listingdate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->listingdate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->listingdate, true), $x);
			}
		}

		if ($format === null) {
			// Because propel.useDateTimeClass is TRUE, we return a DateTime object.
			return $dt;
		} elseif (strpos($format, '%') !== false) {
			return strftime($format, $dt->format('U'));
		} else {
			return $dt->format($format);
		}
	}

	/**
	 * Get the [listingurl] column value.
	 * 
	 * @return     string
	 */
	public function getListingURL()
	{
		return $this->listingurl;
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
	 * Get the [landingpageid] column value.
	 * 
	 * @return     int
	 */
	public function getLandingPageID()
	{
		return $this->landingpageid;
	}

	/**
	 * Get the [listingdesc] column value.
	 * 
	 * @return     string
	 */
	public function getListingDesc()
	{
		return $this->listingdesc;
	}

	/**
	 * Get the [islandingpage] column value.
	 * 
	 * @return     int
	 */
	public function getIsLandingPage()
	{
		return $this->islandingpage;
	}

	/**
	 * Get the [companyaddress] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyAddress()
	{
		return $this->companyaddress;
	}

	/**
	 * Get the [companycity] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyCity()
	{
		return $this->companycity;
	}

	/**
	 * Get the [companystate] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyState()
	{
		return $this->companystate;
	}

	/**
	 * Get the [companyzip] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyZip()
	{
		return $this->companyzip;
	}

	/**
	 * Get the [companyurl] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyURL()
	{
		return $this->companyurl;
	}

	/**
	 * Get the [isarticlepage] column value.
	 * 
	 * @return     int
	 */
	public function getIsArticlePage()
	{
		return $this->isarticlepage;
	}

	/**
	 * Get the [articletemplate] column value.
	 * 
	 * @return     int
	 */
	public function getArticleTemplate()
	{
		return $this->articletemplate;
	}

	/**
	 * Get the [regioncode] column value.
	 * 
	 * @return     string
	 */
	public function getRegionCode()
	{
		return $this->regioncode;
	}

	/**
	 * Get the [ispremium] column value.
	 * 
	 * @return     int
	 */
	public function getIsPremium()
	{
		return $this->ispremium;
	}

	/**
	 * Get the [ignorecontent] column value.
	 * 
	 * @return     int
	 */
	public function getIgnoreContent()
	{
		return $this->ignorecontent;
	}

	/**
	 * Get the [domainkey] column value.
	 * 
	 * @return     string
	 */
	public function getDomainKey()
	{
		return $this->domainkey;
	}

	/**
	 * Get the [staff] column value.
	 * 
	 * @return     string
	 */
	public function getStaff()
	{
		return $this->staff;
	}

	/**
	 * Get the [clientfocus] column value.
	 * 
	 * @return     string
	 */
	public function getClientFocus()
	{
		return $this->clientfocus;
	}

	/**
	 * Get the [companyimage] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyImage()
	{
		return $this->companyimage;
	}

	/**
	 * Get the [companyphone] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyPhone()
	{
		return $this->companyphone;
	}

	/**
	 * Get the [subtitle] column value.
	 * 
	 * @return     string
	 */
	public function getSubTitle()
	{
		return $this->subtitle;
	}

	/**
	 * Get the [avatarimage] column value.
	 * 
	 * @return     string
	 */
	public function getAvatarImage()
	{
		return $this->avatarimage;
	}

	/**
	 * Get the [fburl] column value.
	 * 
	 * @return     string
	 */
	public function getFBURL()
	{
		return $this->fburl;
	}

	/**
	 * Get the [twurl] column value.
	 * 
	 * @return     string
	 */
	public function getTWURL()
	{
		return $this->twurl;
	}

	/**
	 * Get the [yturl] column value.
	 * 
	 * @return     string
	 */
	public function getYTURL()
	{
		return $this->yturl;
	}

	/**
	 * Get the [liurl] column value.
	 * 
	 * @return     string
	 */
	public function getLIURL()
	{
		return $this->liurl;
	}

	/**
	 * Get the [userid] column value.
	 * 
	 * @return     int
	 */
	public function getUserID()
	{
		return $this->userid;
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
	 * Get the [firstname] column value.
	 * 
	 * @return     string
	 */
	public function getFirstName()
	{
		return $this->firstname;
	}

	/**
	 * Get the [middlename] column value.
	 * 
	 * @return     string
	 */
	public function getMiddleName()
	{
		return $this->middlename;
	}

	/**
	 * Get the [lastname] column value.
	 * 
	 * @return     string
	 */
	public function getLastName()
	{
		return $this->lastname;
	}

	/**
	 * Get the [nametitle] column value.
	 * 
	 * @return     string
	 */
	public function getNameTitle()
	{
		return $this->nametitle;
	}

	/**
	 * Get the [credentials] column value.
	 * 
	 * @return     string
	 */
	public function getCredentials()
	{
		return $this->credentials;
	}

	/**
	 * Get the [gender] column value.
	 * 
	 * @return     string
	 */
	public function getGender()
	{
		return $this->gender;
	}

	/**
	 * Get the [usecompanyname] column value.
	 * 
	 * @return     int
	 */
	public function getUseCompanyName()
	{
		return $this->usecompanyname;
	}

	/**
	 * Get the [skypename] column value.
	 * 
	 * @return     string
	 */
	public function getSkypeName()
	{
		return $this->skypename;
	}

	/**
	 * Get the [hidestreet] column value.
	 * 
	 * @return     int
	 */
	public function getHideStreet()
	{
		return $this->hidestreet;
	}

	/**
	 * Get the [agechildren] column value.
	 * 
	 * @return     int
	 */
	public function getAgeChildren()
	{
		return $this->agechildren;
	}

	/**
	 * Get the [agepreteen] column value.
	 * 
	 * @return     int
	 */
	public function getAgePreteen()
	{
		return $this->agepreteen;
	}

	/**
	 * Get the [ageteen] column value.
	 * 
	 * @return     int
	 */
	public function getAgeTeen()
	{
		return $this->ageteen;
	}

	/**
	 * Get the [ageadult] column value.
	 * 
	 * @return     int
	 */
	public function getAgeAdult()
	{
		return $this->ageadult;
	}

	/**
	 * Get the [ageelderly] column value.
	 * 
	 * @return     int
	 */
	public function getAgeElderly()
	{
		return $this->ageelderly;
	}

	/**
	 * Get the [agetoddler] column value.
	 * 
	 * @return     int
	 */
	public function getAgeToddler()
	{
		return $this->agetoddler;
	}

	/**
	 * Get the [clientgender] column value.
	 * 
	 * @return     string
	 */
	public function getClientGender()
	{
		return $this->clientgender;
	}

	/**
	 * Get the [religion] column value.
	 * 
	 * @return     string
	 */
	public function getReligion()
	{
		return $this->religion;
	}

	/**
	 * Get the [clientethnicity1] column value.
	 * 
	 * @return     string
	 */
	public function getClientEthnicity1()
	{
		return $this->clientethnicity1;
	}

	/**
	 * Get the [clientethnicity2] column value.
	 * 
	 * @return     string
	 */
	public function getClientEthnicity2()
	{
		return $this->clientethnicity2;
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
	 * Get the [gpurl] column value.
	 * 
	 * @return     string
	 */
	public function getGPURL()
	{
		return $this->gpurl;
	}

	/**
	 * Get the [isslidingscale] column value.
	 * 
	 * @return     int
	 */
	public function getIsSlidingScale()
	{
		return $this->isslidingscale;
	}

	/**
	 * Get the [freeinitial] column value.
	 * 
	 * @return     int
	 */
	public function getFreeInitial()
	{
		return $this->freeinitial;
	}

	/**
	 * Get the [freephone] column value.
	 * 
	 * @return     int
	 */
	public function getFreePhone()
	{
		return $this->freephone;
	}

	/**
	 * Get the [acceptach] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptACH()
	{
		return $this->acceptach;
	}

	/**
	 * Get the [acceptamex] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptAmex()
	{
		return $this->acceptamex;
	}

	/**
	 * Get the [acceptcash] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptCash()
	{
		return $this->acceptcash;
	}

	/**
	 * Get the [acceptcheck] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptCheck()
	{
		return $this->acceptcheck;
	}

	/**
	 * Get the [acceptdiscover] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptDiscover()
	{
		return $this->acceptdiscover;
	}

	/**
	 * Get the [acceptmastercard] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptMastercard()
	{
		return $this->acceptmastercard;
	}

	/**
	 * Get the [acceptvisa] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptVisa()
	{
		return $this->acceptvisa;
	}

	/**
	 * Get the [acceptpaypal] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptPaypal()
	{
		return $this->acceptpaypal;
	}

	/**
	 * Get the [acceptwire] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptWire()
	{
		return $this->acceptwire;
	}

	/**
	 * Get the [acceptinsurance] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptInsurance()
	{
		return $this->acceptinsurance;
	}

	/**
	 * Get the [acceptoon] column value.
	 * 
	 * @return     int
	 */
	public function getAcceptOON()
	{
		return $this->acceptoon;
	}

	/**
	 * Get the [hasmalpractice] column value.
	 * 
	 * @return     int
	 */
	public function getHasMalpractice()
	{
		return $this->hasmalpractice;
	}

	/**
	 * Get the [feedimage] column value.
	 * 
	 * @return     string
	 */
	public function getFeedImage()
	{
		return $this->feedimage;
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
	 * Get the [quoraurl] column value.
	 * 
	 * @return     string
	 */
	public function getQuoraURL()
	{
		return $this->quoraurl;
	}

	/**
	 * Get the [companyphone2] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyPhone2()
	{
		return $this->companyphone2;
	}

	/**
	 * Get the [companyphone3] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyPhone3()
	{
		return $this->companyphone3;
	}

	/**
	 * Get the [companyemail] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyEmail()
	{
		return $this->companyemail;
	}

	/**
	 * Get the [companyaddress2] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyAddress2()
	{
		return $this->companyaddress2;
	}

	/**
	 * Get the [companycity2] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyCity2()
	{
		return $this->companycity2;
	}

	/**
	 * Get the [companystate2] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyState2()
	{
		return $this->companystate2;
	}

	/**
	 * Get the [companyzip2] column value.
	 * 
	 * @return     string
	 */
	public function getCompanyZip2()
	{
		return $this->companyzip2;
	}

	/**
	 * Get the [igurl] column value.
	 * 
	 * @return     string
	 */
	public function getIGURL()
	{
		return $this->igurl;
	}

	/**
	 * Get the [summary] column value.
	 * 
	 * @return     string
	 */
	public function getSummary()
	{
		return $this->summary;
	}

	/**
	 * Get the [videourl] column value.
	 * 
	 * @return     string
	 */
	public function getVideoURL()
	{
		return $this->videourl;
	}

	/**
	 * Get the [price1] column value.
	 * 
	 * @return     string
	 */
	public function getPrice1()
	{
		return $this->price1;
	}

	/**
	 * Get the [price2] column value.
	 * 
	 * @return     string
	 */
	public function getPrice2()
	{
		return $this->price2;
	}

	/**
	 * Get the [duration1] column value.
	 * 
	 * @return     string
	 */
	public function getDuration1()
	{
		return $this->duration1;
	}

	/**
	 * Get the [duration2] column value.
	 * 
	 * @return     string
	 */
	public function getDuration2()
	{
		return $this->duration2;
	}

	/**
	 * Get the [datebegin] column value.
	 * 
	 * @return     string
	 */
	public function getDateBegin()
	{
		return $this->datebegin;
	}

	/**
	 * Get the [dateend] column value.
	 * 
	 * @return     string
	 */
	public function getDateEnd()
	{
		return $this->dateend;
	}

	/**
	 * Get the [misc1] column value.
	 * 
	 * @return     string
	 */
	public function getMisc1()
	{
		return $this->misc1;
	}

	/**
	 * Get the [misc2] column value.
	 * 
	 * @return     string
	 */
	public function getMisc2()
	{
		return $this->misc2;
	}

	/**
	 * Set the value of [searchlistingid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setSearchListingID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->searchlistingid !== $v) {
			$this->searchlistingid = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::SEARCHLISTINGID;
		}

		return $this;
	} // setSearchListingID()

	/**
	 * Set the value of [listingtitle] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setListingTitle($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->listingtitle !== $v) {
			$this->listingtitle = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LISTINGTITLE;
		}

		return $this;
	} // setListingTitle()

	/**
	 * Set the value of [listingcontent] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setListingContent($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->listingcontent !== $v) {
			$this->listingcontent = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LISTINGCONTENT;
		}

		return $this;
	} // setListingContent()

	/**
	 * Set the value of [listingkeywords] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setListingKeywords($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->listingkeywords !== $v) {
			$this->listingkeywords = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LISTINGKEYWORDS;
		}

		return $this;
	} // setListingKeywords()

	/**
	 * Sets the value of [listingdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setListingDate($v)
	{
		// we treat '' as NULL for temporal objects because DateTime('') == DateTime('now')
		// -- which is unexpected, to say the least.
		if ($v === null || $v === '') {
			$dt = null;
		} elseif ($v instanceof DateTime) {
			$dt = $v;
		} else {
			// some string/numeric value passed; we normalize that so that we can
			// validate it.
			try {
				if (is_numeric($v)) { // if it's a unix timestamp
					$dt = new DateTime('@'.$v, new DateTimeZone('UTC'));
					// We have to explicitly specify and then change the time zone because of a
					// DateTime bug: http://bugs.php.net/bug.php?id=43003
					$dt->setTimeZone(new DateTimeZone(date_default_timezone_get()));
				} else {
					$dt = new DateTime($v);
				}
			} catch (Exception $x) {
				throw new PropelException('Error parsing date/time value: ' . var_export($v, true), $x);
			}
		}

		if ( $this->listingdate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->listingdate !== null && $tmpDt = new DateTime($this->listingdate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->listingdate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblsearchlistingPeer::LISTINGDATE;
			}
		} // if either are not null

		return $this;
	} // setListingDate()

	/**
	 * Set the value of [listingurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setListingURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->listingurl !== $v) {
			$this->listingurl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LISTINGURL;
		}

		return $this;
	} // setListingURL()

	/**
	 * Set the value of [companyid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->companyid !== $v) {
			$this->companyid = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYID;
		}

		return $this;
	} // setCompanyID()

	/**
	 * Set the value of [landingpageid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setLandingPageID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->landingpageid !== $v) {
			$this->landingpageid = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LANDINGPAGEID;
		}

		return $this;
	} // setLandingPageID()

	/**
	 * Set the value of [listingdesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setListingDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->listingdesc !== $v) {
			$this->listingdesc = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LISTINGDESC;
		}

		return $this;
	} // setListingDesc()

	/**
	 * Set the value of [islandingpage] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setIsLandingPage($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->islandingpage !== $v || $this->isNew()) {
			$this->islandingpage = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ISLANDINGPAGE;
		}

		return $this;
	} // setIsLandingPage()

	/**
	 * Set the value of [companyaddress] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyAddress($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyaddress !== $v) {
			$this->companyaddress = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYADDRESS;
		}

		return $this;
	} // setCompanyAddress()

	/**
	 * Set the value of [companycity] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyCity($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companycity !== $v) {
			$this->companycity = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYCITY;
		}

		return $this;
	} // setCompanyCity()

	/**
	 * Set the value of [companystate] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyState($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companystate !== $v) {
			$this->companystate = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYSTATE;
		}

		return $this;
	} // setCompanyState()

	/**
	 * Set the value of [companyzip] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyZip($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyzip !== $v) {
			$this->companyzip = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYZIP;
		}

		return $this;
	} // setCompanyZip()

	/**
	 * Set the value of [companyurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyurl !== $v) {
			$this->companyurl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYURL;
		}

		return $this;
	} // setCompanyURL()

	/**
	 * Set the value of [isarticlepage] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setIsArticlePage($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isarticlepage !== $v || $this->isNew()) {
			$this->isarticlepage = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ISARTICLEPAGE;
		}

		return $this;
	} // setIsArticlePage()

	/**
	 * Set the value of [articletemplate] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setArticleTemplate($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->articletemplate !== $v) {
			$this->articletemplate = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ARTICLETEMPLATE;
		}

		return $this;
	} // setArticleTemplate()

	/**
	 * Set the value of [regioncode] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setRegionCode($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->regioncode !== $v) {
			$this->regioncode = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::REGIONCODE;
		}

		return $this;
	} // setRegionCode()

	/**
	 * Set the value of [ispremium] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setIsPremium($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ispremium !== $v || $this->isNew()) {
			$this->ispremium = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ISPREMIUM;
		}

		return $this;
	} // setIsPremium()

	/**
	 * Set the value of [ignorecontent] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setIgnoreContent($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ignorecontent !== $v || $this->isNew()) {
			$this->ignorecontent = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::IGNORECONTENT;
		}

		return $this;
	} // setIgnoreContent()

	/**
	 * Set the value of [domainkey] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setDomainKey($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->domainkey !== $v) {
			$this->domainkey = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::DOMAINKEY;
		}

		return $this;
	} // setDomainKey()

	/**
	 * Set the value of [staff] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setStaff($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->staff !== $v) {
			$this->staff = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::STAFF;
		}

		return $this;
	} // setStaff()

	/**
	 * Set the value of [clientfocus] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setClientFocus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->clientfocus !== $v) {
			$this->clientfocus = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::CLIENTFOCUS;
		}

		return $this;
	} // setClientFocus()

	/**
	 * Set the value of [companyimage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyImage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyimage !== $v) {
			$this->companyimage = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYIMAGE;
		}

		return $this;
	} // setCompanyImage()

	/**
	 * Set the value of [companyphone] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyPhone($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyphone !== $v) {
			$this->companyphone = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYPHONE;
		}

		return $this;
	} // setCompanyPhone()

	/**
	 * Set the value of [subtitle] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setSubTitle($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->subtitle !== $v) {
			$this->subtitle = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::SUBTITLE;
		}

		return $this;
	} // setSubTitle()

	/**
	 * Set the value of [avatarimage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAvatarImage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->avatarimage !== $v) {
			$this->avatarimage = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::AVATARIMAGE;
		}

		return $this;
	} // setAvatarImage()

	/**
	 * Set the value of [fburl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setFBURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->fburl !== $v) {
			$this->fburl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::FBURL;
		}

		return $this;
	} // setFBURL()

	/**
	 * Set the value of [twurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setTWURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->twurl !== $v) {
			$this->twurl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::TWURL;
		}

		return $this;
	} // setTWURL()

	/**
	 * Set the value of [yturl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setYTURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->yturl !== $v) {
			$this->yturl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::YTURL;
		}

		return $this;
	} // setYTURL()

	/**
	 * Set the value of [liurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setLIURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->liurl !== $v) {
			$this->liurl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LIURL;
		}

		return $this;
	} // setLIURL()

	/**
	 * Set the value of [userid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setUserID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->userid !== $v) {
			$this->userid = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::USERID;
		}

		return $this;
	} // setUserID()

	/**
	 * Set the value of [companyname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyname !== $v) {
			$this->companyname = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYNAME;
		}

		return $this;
	} // setCompanyName()

	/**
	 * Set the value of [firstname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setFirstName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->firstname !== $v) {
			$this->firstname = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::FIRSTNAME;
		}

		return $this;
	} // setFirstName()

	/**
	 * Set the value of [middlename] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setMiddleName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->middlename !== $v) {
			$this->middlename = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::MIDDLENAME;
		}

		return $this;
	} // setMiddleName()

	/**
	 * Set the value of [lastname] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setLastName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->lastname !== $v) {
			$this->lastname = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LASTNAME;
		}

		return $this;
	} // setLastName()

	/**
	 * Set the value of [nametitle] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setNameTitle($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->nametitle !== $v) {
			$this->nametitle = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::NAMETITLE;
		}

		return $this;
	} // setNameTitle()

	/**
	 * Set the value of [credentials] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCredentials($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->credentials !== $v) {
			$this->credentials = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::CREDENTIALS;
		}

		return $this;
	} // setCredentials()

	/**
	 * Set the value of [gender] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setGender($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->gender !== $v) {
			$this->gender = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::GENDER;
		}

		return $this;
	} // setGender()

	/**
	 * Set the value of [usecompanyname] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setUseCompanyName($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->usecompanyname !== $v || $this->isNew()) {
			$this->usecompanyname = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::USECOMPANYNAME;
		}

		return $this;
	} // setUseCompanyName()

	/**
	 * Set the value of [skypename] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setSkypeName($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->skypename !== $v) {
			$this->skypename = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::SKYPENAME;
		}

		return $this;
	} // setSkypeName()

	/**
	 * Set the value of [hidestreet] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setHideStreet($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->hidestreet !== $v || $this->isNew()) {
			$this->hidestreet = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::HIDESTREET;
		}

		return $this;
	} // setHideStreet()

	/**
	 * Set the value of [agechildren] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAgeChildren($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->agechildren !== $v || $this->isNew()) {
			$this->agechildren = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::AGECHILDREN;
		}

		return $this;
	} // setAgeChildren()

	/**
	 * Set the value of [agepreteen] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAgePreteen($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->agepreteen !== $v || $this->isNew()) {
			$this->agepreteen = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::AGEPRETEEN;
		}

		return $this;
	} // setAgePreteen()

	/**
	 * Set the value of [ageteen] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAgeTeen($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ageteen !== $v || $this->isNew()) {
			$this->ageteen = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::AGETEEN;
		}

		return $this;
	} // setAgeTeen()

	/**
	 * Set the value of [ageadult] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAgeAdult($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ageadult !== $v || $this->isNew()) {
			$this->ageadult = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::AGEADULT;
		}

		return $this;
	} // setAgeAdult()

	/**
	 * Set the value of [ageelderly] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAgeElderly($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->ageelderly !== $v || $this->isNew()) {
			$this->ageelderly = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::AGEELDERLY;
		}

		return $this;
	} // setAgeElderly()

	/**
	 * Set the value of [agetoddler] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAgeToddler($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->agetoddler !== $v || $this->isNew()) {
			$this->agetoddler = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::AGETODDLER;
		}

		return $this;
	} // setAgeToddler()

	/**
	 * Set the value of [clientgender] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setClientGender($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->clientgender !== $v) {
			$this->clientgender = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::CLIENTGENDER;
		}

		return $this;
	} // setClientGender()

	/**
	 * Set the value of [religion] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setReligion($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->religion !== $v) {
			$this->religion = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::RELIGION;
		}

		return $this;
	} // setReligion()

	/**
	 * Set the value of [clientethnicity1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setClientEthnicity1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->clientethnicity1 !== $v) {
			$this->clientethnicity1 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::CLIENTETHNICITY1;
		}

		return $this;
	} // setClientEthnicity1()

	/**
	 * Set the value of [clientethnicity2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setClientEthnicity2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->clientethnicity2 !== $v) {
			$this->clientethnicity2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::CLIENTETHNICITY2;
		}

		return $this;
	} // setClientEthnicity2()

	/**
	 * Set the value of [language1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setLanguage1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->language1 !== $v) {
			$this->language1 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LANGUAGE1;
		}

		return $this;
	} // setLanguage1()

	/**
	 * Set the value of [language2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setLanguage2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->language2 !== $v) {
			$this->language2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::LANGUAGE2;
		}

		return $this;
	} // setLanguage2()

	/**
	 * Set the value of [gpurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setGPURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->gpurl !== $v) {
			$this->gpurl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::GPURL;
		}

		return $this;
	} // setGPURL()

	/**
	 * Set the value of [isslidingscale] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setIsSlidingScale($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isslidingscale !== $v || $this->isNew()) {
			$this->isslidingscale = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ISSLIDINGSCALE;
		}

		return $this;
	} // setIsSlidingScale()

	/**
	 * Set the value of [freeinitial] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setFreeInitial($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->freeinitial !== $v || $this->isNew()) {
			$this->freeinitial = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::FREEINITIAL;
		}

		return $this;
	} // setFreeInitial()

	/**
	 * Set the value of [freephone] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setFreePhone($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->freephone !== $v || $this->isNew()) {
			$this->freephone = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::FREEPHONE;
		}

		return $this;
	} // setFreePhone()

	/**
	 * Set the value of [acceptach] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptACH($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptach !== $v || $this->isNew()) {
			$this->acceptach = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTACH;
		}

		return $this;
	} // setAcceptACH()

	/**
	 * Set the value of [acceptamex] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptAmex($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptamex !== $v || $this->isNew()) {
			$this->acceptamex = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTAMEX;
		}

		return $this;
	} // setAcceptAmex()

	/**
	 * Set the value of [acceptcash] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptCash($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptcash !== $v || $this->isNew()) {
			$this->acceptcash = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTCASH;
		}

		return $this;
	} // setAcceptCash()

	/**
	 * Set the value of [acceptcheck] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptCheck($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptcheck !== $v || $this->isNew()) {
			$this->acceptcheck = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTCHECK;
		}

		return $this;
	} // setAcceptCheck()

	/**
	 * Set the value of [acceptdiscover] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptDiscover($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptdiscover !== $v || $this->isNew()) {
			$this->acceptdiscover = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTDISCOVER;
		}

		return $this;
	} // setAcceptDiscover()

	/**
	 * Set the value of [acceptmastercard] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptMastercard($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptmastercard !== $v || $this->isNew()) {
			$this->acceptmastercard = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTMASTERCARD;
		}

		return $this;
	} // setAcceptMastercard()

	/**
	 * Set the value of [acceptvisa] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptVisa($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptvisa !== $v || $this->isNew()) {
			$this->acceptvisa = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTVISA;
		}

		return $this;
	} // setAcceptVisa()

	/**
	 * Set the value of [acceptpaypal] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptPaypal($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptpaypal !== $v || $this->isNew()) {
			$this->acceptpaypal = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTPAYPAL;
		}

		return $this;
	} // setAcceptPaypal()

	/**
	 * Set the value of [acceptwire] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptWire($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptwire !== $v || $this->isNew()) {
			$this->acceptwire = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTWIRE;
		}

		return $this;
	} // setAcceptWire()

	/**
	 * Set the value of [acceptinsurance] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptInsurance($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptinsurance !== $v || $this->isNew()) {
			$this->acceptinsurance = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTINSURANCE;
		}

		return $this;
	} // setAcceptInsurance()

	/**
	 * Set the value of [acceptoon] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setAcceptOON($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->acceptoon !== $v || $this->isNew()) {
			$this->acceptoon = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::ACCEPTOON;
		}

		return $this;
	} // setAcceptOON()

	/**
	 * Set the value of [hasmalpractice] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setHasMalpractice($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->hasmalpractice !== $v || $this->isNew()) {
			$this->hasmalpractice = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::HASMALPRACTICE;
		}

		return $this;
	} // setHasMalpractice()

	/**
	 * Set the value of [feedimage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setFeedImage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->feedimage !== $v) {
			$this->feedimage = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::FEEDIMAGE;
		}

		return $this;
	} // setFeedImage()

	/**
	 * Set the value of [pinteresturl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setPinterestURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pinteresturl !== $v) {
			$this->pinteresturl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::PINTERESTURL;
		}

		return $this;
	} // setPinterestURL()

	/**
	 * Set the value of [quoraurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setQuoraURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->quoraurl !== $v) {
			$this->quoraurl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::QUORAURL;
		}

		return $this;
	} // setQuoraURL()

	/**
	 * Set the value of [companyphone2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyPhone2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyphone2 !== $v) {
			$this->companyphone2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYPHONE2;
		}

		return $this;
	} // setCompanyPhone2()

	/**
	 * Set the value of [companyphone3] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyPhone3($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyphone3 !== $v) {
			$this->companyphone3 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYPHONE3;
		}

		return $this;
	} // setCompanyPhone3()

	/**
	 * Set the value of [companyemail] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyEmail($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyemail !== $v) {
			$this->companyemail = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYEMAIL;
		}

		return $this;
	} // setCompanyEmail()

	/**
	 * Set the value of [companyaddress2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyAddress2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyaddress2 !== $v) {
			$this->companyaddress2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYADDRESS2;
		}

		return $this;
	} // setCompanyAddress2()

	/**
	 * Set the value of [companycity2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyCity2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companycity2 !== $v) {
			$this->companycity2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYCITY2;
		}

		return $this;
	} // setCompanyCity2()

	/**
	 * Set the value of [companystate2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyState2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companystate2 !== $v) {
			$this->companystate2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYSTATE2;
		}

		return $this;
	} // setCompanyState2()

	/**
	 * Set the value of [companyzip2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setCompanyZip2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->companyzip2 !== $v) {
			$this->companyzip2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::COMPANYZIP2;
		}

		return $this;
	} // setCompanyZip2()

	/**
	 * Set the value of [igurl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setIGURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->igurl !== $v) {
			$this->igurl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::IGURL;
		}

		return $this;
	} // setIGURL()

	/**
	 * Set the value of [summary] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setSummary($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->summary !== $v) {
			$this->summary = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::SUMMARY;
		}

		return $this;
	} // setSummary()

	/**
	 * Set the value of [videourl] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setVideoURL($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->videourl !== $v) {
			$this->videourl = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::VIDEOURL;
		}

		return $this;
	} // setVideoURL()

	/**
	 * Set the value of [price1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setPrice1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->price1 !== $v) {
			$this->price1 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::PRICE1;
		}

		return $this;
	} // setPrice1()

	/**
	 * Set the value of [price2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setPrice2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->price2 !== $v) {
			$this->price2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::PRICE2;
		}

		return $this;
	} // setPrice2()

	/**
	 * Set the value of [duration1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setDuration1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->duration1 !== $v) {
			$this->duration1 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::DURATION1;
		}

		return $this;
	} // setDuration1()

	/**
	 * Set the value of [duration2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setDuration2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->duration2 !== $v) {
			$this->duration2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::DURATION2;
		}

		return $this;
	} // setDuration2()

	/**
	 * Set the value of [datebegin] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setDateBegin($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->datebegin !== $v) {
			$this->datebegin = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::DATEBEGIN;
		}

		return $this;
	} // setDateBegin()

	/**
	 * Set the value of [dateend] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setDateEnd($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->dateend !== $v) {
			$this->dateend = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::DATEEND;
		}

		return $this;
	} // setDateEnd()

	/**
	 * Set the value of [misc1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setMisc1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->misc1 !== $v) {
			$this->misc1 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::MISC1;
		}

		return $this;
	} // setMisc1()

	/**
	 * Set the value of [misc2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearchlisting The current object (for fluent API support)
	 */
	public function setMisc2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->misc2 !== $v) {
			$this->misc2 = $v;
			$this->modifiedColumns[] = TblsearchlistingPeer::MISC2;
		}

		return $this;
	} // setMisc2()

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
			if ($this->islandingpage !== 0) {
				return false;
			}

			if ($this->isarticlepage !== 0) {
				return false;
			}

			if ($this->ispremium !== 0) {
				return false;
			}

			if ($this->ignorecontent !== 0) {
				return false;
			}

			if ($this->usecompanyname !== 0) {
				return false;
			}

			if ($this->hidestreet !== 0) {
				return false;
			}

			if ($this->agechildren !== 0) {
				return false;
			}

			if ($this->agepreteen !== 0) {
				return false;
			}

			if ($this->ageteen !== 0) {
				return false;
			}

			if ($this->ageadult !== 0) {
				return false;
			}

			if ($this->ageelderly !== 0) {
				return false;
			}

			if ($this->agetoddler !== 0) {
				return false;
			}

			if ($this->isslidingscale !== 0) {
				return false;
			}

			if ($this->freeinitial !== 0) {
				return false;
			}

			if ($this->freephone !== 0) {
				return false;
			}

			if ($this->acceptach !== 0) {
				return false;
			}

			if ($this->acceptamex !== 0) {
				return false;
			}

			if ($this->acceptcash !== 0) {
				return false;
			}

			if ($this->acceptcheck !== 0) {
				return false;
			}

			if ($this->acceptdiscover !== 0) {
				return false;
			}

			if ($this->acceptmastercard !== 0) {
				return false;
			}

			if ($this->acceptvisa !== 0) {
				return false;
			}

			if ($this->acceptpaypal !== 0) {
				return false;
			}

			if ($this->acceptwire !== 0) {
				return false;
			}

			if ($this->acceptinsurance !== 0) {
				return false;
			}

			if ($this->acceptoon !== 0) {
				return false;
			}

			if ($this->hasmalpractice !== 0) {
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

			$this->searchlistingid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->listingtitle = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->listingcontent = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->listingkeywords = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->listingdate = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->listingurl = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->companyid = ($row[$startcol + 6] !== null) ? (int) $row[$startcol + 6] : null;
			$this->landingpageid = ($row[$startcol + 7] !== null) ? (int) $row[$startcol + 7] : null;
			$this->listingdesc = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->islandingpage = ($row[$startcol + 9] !== null) ? (int) $row[$startcol + 9] : null;
			$this->companyaddress = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->companycity = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->companystate = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->companyzip = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->companyurl = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->isarticlepage = ($row[$startcol + 15] !== null) ? (int) $row[$startcol + 15] : null;
			$this->articletemplate = ($row[$startcol + 16] !== null) ? (int) $row[$startcol + 16] : null;
			$this->regioncode = ($row[$startcol + 17] !== null) ? (string) $row[$startcol + 17] : null;
			$this->ispremium = ($row[$startcol + 18] !== null) ? (int) $row[$startcol + 18] : null;
			$this->ignorecontent = ($row[$startcol + 19] !== null) ? (int) $row[$startcol + 19] : null;
			$this->domainkey = ($row[$startcol + 20] !== null) ? (string) $row[$startcol + 20] : null;
			$this->staff = ($row[$startcol + 21] !== null) ? (string) $row[$startcol + 21] : null;
			$this->clientfocus = ($row[$startcol + 22] !== null) ? (string) $row[$startcol + 22] : null;
			$this->companyimage = ($row[$startcol + 23] !== null) ? (string) $row[$startcol + 23] : null;
			$this->companyphone = ($row[$startcol + 24] !== null) ? (string) $row[$startcol + 24] : null;
			$this->subtitle = ($row[$startcol + 25] !== null) ? (string) $row[$startcol + 25] : null;
			$this->avatarimage = ($row[$startcol + 26] !== null) ? (string) $row[$startcol + 26] : null;
			$this->fburl = ($row[$startcol + 27] !== null) ? (string) $row[$startcol + 27] : null;
			$this->twurl = ($row[$startcol + 28] !== null) ? (string) $row[$startcol + 28] : null;
			$this->yturl = ($row[$startcol + 29] !== null) ? (string) $row[$startcol + 29] : null;
			$this->liurl = ($row[$startcol + 30] !== null) ? (string) $row[$startcol + 30] : null;
			$this->userid = ($row[$startcol + 31] !== null) ? (int) $row[$startcol + 31] : null;
			$this->companyname = ($row[$startcol + 32] !== null) ? (string) $row[$startcol + 32] : null;
			$this->firstname = ($row[$startcol + 33] !== null) ? (string) $row[$startcol + 33] : null;
			$this->middlename = ($row[$startcol + 34] !== null) ? (string) $row[$startcol + 34] : null;
			$this->lastname = ($row[$startcol + 35] !== null) ? (string) $row[$startcol + 35] : null;
			$this->nametitle = ($row[$startcol + 36] !== null) ? (string) $row[$startcol + 36] : null;
			$this->credentials = ($row[$startcol + 37] !== null) ? (string) $row[$startcol + 37] : null;
			$this->gender = ($row[$startcol + 38] !== null) ? (string) $row[$startcol + 38] : null;
			$this->usecompanyname = ($row[$startcol + 39] !== null) ? (int) $row[$startcol + 39] : null;
			$this->skypename = ($row[$startcol + 40] !== null) ? (string) $row[$startcol + 40] : null;
			$this->hidestreet = ($row[$startcol + 41] !== null) ? (int) $row[$startcol + 41] : null;
			$this->agechildren = ($row[$startcol + 42] !== null) ? (int) $row[$startcol + 42] : null;
			$this->agepreteen = ($row[$startcol + 43] !== null) ? (int) $row[$startcol + 43] : null;
			$this->ageteen = ($row[$startcol + 44] !== null) ? (int) $row[$startcol + 44] : null;
			$this->ageadult = ($row[$startcol + 45] !== null) ? (int) $row[$startcol + 45] : null;
			$this->ageelderly = ($row[$startcol + 46] !== null) ? (int) $row[$startcol + 46] : null;
			$this->agetoddler = ($row[$startcol + 47] !== null) ? (int) $row[$startcol + 47] : null;
			$this->clientgender = ($row[$startcol + 48] !== null) ? (string) $row[$startcol + 48] : null;
			$this->religion = ($row[$startcol + 49] !== null) ? (string) $row[$startcol + 49] : null;
			$this->clientethnicity1 = ($row[$startcol + 50] !== null) ? (string) $row[$startcol + 50] : null;
			$this->clientethnicity2 = ($row[$startcol + 51] !== null) ? (string) $row[$startcol + 51] : null;
			$this->language1 = ($row[$startcol + 52] !== null) ? (string) $row[$startcol + 52] : null;
			$this->language2 = ($row[$startcol + 53] !== null) ? (string) $row[$startcol + 53] : null;
			$this->gpurl = ($row[$startcol + 54] !== null) ? (string) $row[$startcol + 54] : null;
			$this->isslidingscale = ($row[$startcol + 55] !== null) ? (int) $row[$startcol + 55] : null;
			$this->freeinitial = ($row[$startcol + 56] !== null) ? (int) $row[$startcol + 56] : null;
			$this->freephone = ($row[$startcol + 57] !== null) ? (int) $row[$startcol + 57] : null;
			$this->acceptach = ($row[$startcol + 58] !== null) ? (int) $row[$startcol + 58] : null;
			$this->acceptamex = ($row[$startcol + 59] !== null) ? (int) $row[$startcol + 59] : null;
			$this->acceptcash = ($row[$startcol + 60] !== null) ? (int) $row[$startcol + 60] : null;
			$this->acceptcheck = ($row[$startcol + 61] !== null) ? (int) $row[$startcol + 61] : null;
			$this->acceptdiscover = ($row[$startcol + 62] !== null) ? (int) $row[$startcol + 62] : null;
			$this->acceptmastercard = ($row[$startcol + 63] !== null) ? (int) $row[$startcol + 63] : null;
			$this->acceptvisa = ($row[$startcol + 64] !== null) ? (int) $row[$startcol + 64] : null;
			$this->acceptpaypal = ($row[$startcol + 65] !== null) ? (int) $row[$startcol + 65] : null;
			$this->acceptwire = ($row[$startcol + 66] !== null) ? (int) $row[$startcol + 66] : null;
			$this->acceptinsurance = ($row[$startcol + 67] !== null) ? (int) $row[$startcol + 67] : null;
			$this->acceptoon = ($row[$startcol + 68] !== null) ? (int) $row[$startcol + 68] : null;
			$this->hasmalpractice = ($row[$startcol + 69] !== null) ? (int) $row[$startcol + 69] : null;
			$this->feedimage = ($row[$startcol + 70] !== null) ? (string) $row[$startcol + 70] : null;
			$this->pinteresturl = ($row[$startcol + 71] !== null) ? (string) $row[$startcol + 71] : null;
			$this->quoraurl = ($row[$startcol + 72] !== null) ? (string) $row[$startcol + 72] : null;
			$this->companyphone2 = ($row[$startcol + 73] !== null) ? (string) $row[$startcol + 73] : null;
			$this->companyphone3 = ($row[$startcol + 74] !== null) ? (string) $row[$startcol + 74] : null;
			$this->companyemail = ($row[$startcol + 75] !== null) ? (string) $row[$startcol + 75] : null;
			$this->companyaddress2 = ($row[$startcol + 76] !== null) ? (string) $row[$startcol + 76] : null;
			$this->companycity2 = ($row[$startcol + 77] !== null) ? (string) $row[$startcol + 77] : null;
			$this->companystate2 = ($row[$startcol + 78] !== null) ? (string) $row[$startcol + 78] : null;
			$this->companyzip2 = ($row[$startcol + 79] !== null) ? (string) $row[$startcol + 79] : null;
			$this->igurl = ($row[$startcol + 80] !== null) ? (string) $row[$startcol + 80] : null;
			$this->summary = ($row[$startcol + 81] !== null) ? (string) $row[$startcol + 81] : null;
			$this->videourl = ($row[$startcol + 82] !== null) ? (string) $row[$startcol + 82] : null;
			$this->price1 = ($row[$startcol + 83] !== null) ? (string) $row[$startcol + 83] : null;
			$this->price2 = ($row[$startcol + 84] !== null) ? (string) $row[$startcol + 84] : null;
			$this->duration1 = ($row[$startcol + 85] !== null) ? (string) $row[$startcol + 85] : null;
			$this->duration2 = ($row[$startcol + 86] !== null) ? (string) $row[$startcol + 86] : null;
			$this->datebegin = ($row[$startcol + 87] !== null) ? (string) $row[$startcol + 87] : null;
			$this->dateend = ($row[$startcol + 88] !== null) ? (string) $row[$startcol + 88] : null;
			$this->misc1 = ($row[$startcol + 89] !== null) ? (string) $row[$startcol + 89] : null;
			$this->misc2 = ($row[$startcol + 90] !== null) ? (string) $row[$startcol + 90] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 91; // 91 = TblsearchlistingPeer::NUM_COLUMNS - TblsearchlistingPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblsearchlisting object", $e);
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
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblsearchlistingPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblsearchlistingQuery::create()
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
			$con = Propel::getConnection(TblsearchlistingPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblsearchlistingPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblsearchlistingPeer::SEARCHLISTINGID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblsearchlistingPeer::SEARCHLISTINGID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblsearchlistingPeer::SEARCHLISTINGID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setSearchListingID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblsearchlistingPeer::doUpdate($this, $con);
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


			if (($retval = TblsearchlistingPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblsearchlistingPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getSearchListingID();
				break;
			case 1:
				return $this->getListingTitle();
				break;
			case 2:
				return $this->getListingContent();
				break;
			case 3:
				return $this->getListingKeywords();
				break;
			case 4:
				return $this->getListingDate();
				break;
			case 5:
				return $this->getListingURL();
				break;
			case 6:
				return $this->getCompanyID();
				break;
			case 7:
				return $this->getLandingPageID();
				break;
			case 8:
				return $this->getListingDesc();
				break;
			case 9:
				return $this->getIsLandingPage();
				break;
			case 10:
				return $this->getCompanyAddress();
				break;
			case 11:
				return $this->getCompanyCity();
				break;
			case 12:
				return $this->getCompanyState();
				break;
			case 13:
				return $this->getCompanyZip();
				break;
			case 14:
				return $this->getCompanyURL();
				break;
			case 15:
				return $this->getIsArticlePage();
				break;
			case 16:
				return $this->getArticleTemplate();
				break;
			case 17:
				return $this->getRegionCode();
				break;
			case 18:
				return $this->getIsPremium();
				break;
			case 19:
				return $this->getIgnoreContent();
				break;
			case 20:
				return $this->getDomainKey();
				break;
			case 21:
				return $this->getStaff();
				break;
			case 22:
				return $this->getClientFocus();
				break;
			case 23:
				return $this->getCompanyImage();
				break;
			case 24:
				return $this->getCompanyPhone();
				break;
			case 25:
				return $this->getSubTitle();
				break;
			case 26:
				return $this->getAvatarImage();
				break;
			case 27:
				return $this->getFBURL();
				break;
			case 28:
				return $this->getTWURL();
				break;
			case 29:
				return $this->getYTURL();
				break;
			case 30:
				return $this->getLIURL();
				break;
			case 31:
				return $this->getUserID();
				break;
			case 32:
				return $this->getCompanyName();
				break;
			case 33:
				return $this->getFirstName();
				break;
			case 34:
				return $this->getMiddleName();
				break;
			case 35:
				return $this->getLastName();
				break;
			case 36:
				return $this->getNameTitle();
				break;
			case 37:
				return $this->getCredentials();
				break;
			case 38:
				return $this->getGender();
				break;
			case 39:
				return $this->getUseCompanyName();
				break;
			case 40:
				return $this->getSkypeName();
				break;
			case 41:
				return $this->getHideStreet();
				break;
			case 42:
				return $this->getAgeChildren();
				break;
			case 43:
				return $this->getAgePreteen();
				break;
			case 44:
				return $this->getAgeTeen();
				break;
			case 45:
				return $this->getAgeAdult();
				break;
			case 46:
				return $this->getAgeElderly();
				break;
			case 47:
				return $this->getAgeToddler();
				break;
			case 48:
				return $this->getClientGender();
				break;
			case 49:
				return $this->getReligion();
				break;
			case 50:
				return $this->getClientEthnicity1();
				break;
			case 51:
				return $this->getClientEthnicity2();
				break;
			case 52:
				return $this->getLanguage1();
				break;
			case 53:
				return $this->getLanguage2();
				break;
			case 54:
				return $this->getGPURL();
				break;
			case 55:
				return $this->getIsSlidingScale();
				break;
			case 56:
				return $this->getFreeInitial();
				break;
			case 57:
				return $this->getFreePhone();
				break;
			case 58:
				return $this->getAcceptACH();
				break;
			case 59:
				return $this->getAcceptAmex();
				break;
			case 60:
				return $this->getAcceptCash();
				break;
			case 61:
				return $this->getAcceptCheck();
				break;
			case 62:
				return $this->getAcceptDiscover();
				break;
			case 63:
				return $this->getAcceptMastercard();
				break;
			case 64:
				return $this->getAcceptVisa();
				break;
			case 65:
				return $this->getAcceptPaypal();
				break;
			case 66:
				return $this->getAcceptWire();
				break;
			case 67:
				return $this->getAcceptInsurance();
				break;
			case 68:
				return $this->getAcceptOON();
				break;
			case 69:
				return $this->getHasMalpractice();
				break;
			case 70:
				return $this->getFeedImage();
				break;
			case 71:
				return $this->getPinterestURL();
				break;
			case 72:
				return $this->getQuoraURL();
				break;
			case 73:
				return $this->getCompanyPhone2();
				break;
			case 74:
				return $this->getCompanyPhone3();
				break;
			case 75:
				return $this->getCompanyEmail();
				break;
			case 76:
				return $this->getCompanyAddress2();
				break;
			case 77:
				return $this->getCompanyCity2();
				break;
			case 78:
				return $this->getCompanyState2();
				break;
			case 79:
				return $this->getCompanyZip2();
				break;
			case 80:
				return $this->getIGURL();
				break;
			case 81:
				return $this->getSummary();
				break;
			case 82:
				return $this->getVideoURL();
				break;
			case 83:
				return $this->getPrice1();
				break;
			case 84:
				return $this->getPrice2();
				break;
			case 85:
				return $this->getDuration1();
				break;
			case 86:
				return $this->getDuration2();
				break;
			case 87:
				return $this->getDateBegin();
				break;
			case 88:
				return $this->getDateEnd();
				break;
			case 89:
				return $this->getMisc1();
				break;
			case 90:
				return $this->getMisc2();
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
		$keys = TblsearchlistingPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getSearchListingID(),
			$keys[1] => $this->getListingTitle(),
			$keys[2] => $this->getListingContent(),
			$keys[3] => $this->getListingKeywords(),
			$keys[4] => $this->getListingDate(),
			$keys[5] => $this->getListingURL(),
			$keys[6] => $this->getCompanyID(),
			$keys[7] => $this->getLandingPageID(),
			$keys[8] => $this->getListingDesc(),
			$keys[9] => $this->getIsLandingPage(),
			$keys[10] => $this->getCompanyAddress(),
			$keys[11] => $this->getCompanyCity(),
			$keys[12] => $this->getCompanyState(),
			$keys[13] => $this->getCompanyZip(),
			$keys[14] => $this->getCompanyURL(),
			$keys[15] => $this->getIsArticlePage(),
			$keys[16] => $this->getArticleTemplate(),
			$keys[17] => $this->getRegionCode(),
			$keys[18] => $this->getIsPremium(),
			$keys[19] => $this->getIgnoreContent(),
			$keys[20] => $this->getDomainKey(),
			$keys[21] => $this->getStaff(),
			$keys[22] => $this->getClientFocus(),
			$keys[23] => $this->getCompanyImage(),
			$keys[24] => $this->getCompanyPhone(),
			$keys[25] => $this->getSubTitle(),
			$keys[26] => $this->getAvatarImage(),
			$keys[27] => $this->getFBURL(),
			$keys[28] => $this->getTWURL(),
			$keys[29] => $this->getYTURL(),
			$keys[30] => $this->getLIURL(),
			$keys[31] => $this->getUserID(),
			$keys[32] => $this->getCompanyName(),
			$keys[33] => $this->getFirstName(),
			$keys[34] => $this->getMiddleName(),
			$keys[35] => $this->getLastName(),
			$keys[36] => $this->getNameTitle(),
			$keys[37] => $this->getCredentials(),
			$keys[38] => $this->getGender(),
			$keys[39] => $this->getUseCompanyName(),
			$keys[40] => $this->getSkypeName(),
			$keys[41] => $this->getHideStreet(),
			$keys[42] => $this->getAgeChildren(),
			$keys[43] => $this->getAgePreteen(),
			$keys[44] => $this->getAgeTeen(),
			$keys[45] => $this->getAgeAdult(),
			$keys[46] => $this->getAgeElderly(),
			$keys[47] => $this->getAgeToddler(),
			$keys[48] => $this->getClientGender(),
			$keys[49] => $this->getReligion(),
			$keys[50] => $this->getClientEthnicity1(),
			$keys[51] => $this->getClientEthnicity2(),
			$keys[52] => $this->getLanguage1(),
			$keys[53] => $this->getLanguage2(),
			$keys[54] => $this->getGPURL(),
			$keys[55] => $this->getIsSlidingScale(),
			$keys[56] => $this->getFreeInitial(),
			$keys[57] => $this->getFreePhone(),
			$keys[58] => $this->getAcceptACH(),
			$keys[59] => $this->getAcceptAmex(),
			$keys[60] => $this->getAcceptCash(),
			$keys[61] => $this->getAcceptCheck(),
			$keys[62] => $this->getAcceptDiscover(),
			$keys[63] => $this->getAcceptMastercard(),
			$keys[64] => $this->getAcceptVisa(),
			$keys[65] => $this->getAcceptPaypal(),
			$keys[66] => $this->getAcceptWire(),
			$keys[67] => $this->getAcceptInsurance(),
			$keys[68] => $this->getAcceptOON(),
			$keys[69] => $this->getHasMalpractice(),
			$keys[70] => $this->getFeedImage(),
			$keys[71] => $this->getPinterestURL(),
			$keys[72] => $this->getQuoraURL(),
			$keys[73] => $this->getCompanyPhone2(),
			$keys[74] => $this->getCompanyPhone3(),
			$keys[75] => $this->getCompanyEmail(),
			$keys[76] => $this->getCompanyAddress2(),
			$keys[77] => $this->getCompanyCity2(),
			$keys[78] => $this->getCompanyState2(),
			$keys[79] => $this->getCompanyZip2(),
			$keys[80] => $this->getIGURL(),
			$keys[81] => $this->getSummary(),
			$keys[82] => $this->getVideoURL(),
			$keys[83] => $this->getPrice1(),
			$keys[84] => $this->getPrice2(),
			$keys[85] => $this->getDuration1(),
			$keys[86] => $this->getDuration2(),
			$keys[87] => $this->getDateBegin(),
			$keys[88] => $this->getDateEnd(),
			$keys[89] => $this->getMisc1(),
			$keys[90] => $this->getMisc2(),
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
		$pos = TblsearchlistingPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setSearchListingID($value);
				break;
			case 1:
				$this->setListingTitle($value);
				break;
			case 2:
				$this->setListingContent($value);
				break;
			case 3:
				$this->setListingKeywords($value);
				break;
			case 4:
				$this->setListingDate($value);
				break;
			case 5:
				$this->setListingURL($value);
				break;
			case 6:
				$this->setCompanyID($value);
				break;
			case 7:
				$this->setLandingPageID($value);
				break;
			case 8:
				$this->setListingDesc($value);
				break;
			case 9:
				$this->setIsLandingPage($value);
				break;
			case 10:
				$this->setCompanyAddress($value);
				break;
			case 11:
				$this->setCompanyCity($value);
				break;
			case 12:
				$this->setCompanyState($value);
				break;
			case 13:
				$this->setCompanyZip($value);
				break;
			case 14:
				$this->setCompanyURL($value);
				break;
			case 15:
				$this->setIsArticlePage($value);
				break;
			case 16:
				$this->setArticleTemplate($value);
				break;
			case 17:
				$this->setRegionCode($value);
				break;
			case 18:
				$this->setIsPremium($value);
				break;
			case 19:
				$this->setIgnoreContent($value);
				break;
			case 20:
				$this->setDomainKey($value);
				break;
			case 21:
				$this->setStaff($value);
				break;
			case 22:
				$this->setClientFocus($value);
				break;
			case 23:
				$this->setCompanyImage($value);
				break;
			case 24:
				$this->setCompanyPhone($value);
				break;
			case 25:
				$this->setSubTitle($value);
				break;
			case 26:
				$this->setAvatarImage($value);
				break;
			case 27:
				$this->setFBURL($value);
				break;
			case 28:
				$this->setTWURL($value);
				break;
			case 29:
				$this->setYTURL($value);
				break;
			case 30:
				$this->setLIURL($value);
				break;
			case 31:
				$this->setUserID($value);
				break;
			case 32:
				$this->setCompanyName($value);
				break;
			case 33:
				$this->setFirstName($value);
				break;
			case 34:
				$this->setMiddleName($value);
				break;
			case 35:
				$this->setLastName($value);
				break;
			case 36:
				$this->setNameTitle($value);
				break;
			case 37:
				$this->setCredentials($value);
				break;
			case 38:
				$this->setGender($value);
				break;
			case 39:
				$this->setUseCompanyName($value);
				break;
			case 40:
				$this->setSkypeName($value);
				break;
			case 41:
				$this->setHideStreet($value);
				break;
			case 42:
				$this->setAgeChildren($value);
				break;
			case 43:
				$this->setAgePreteen($value);
				break;
			case 44:
				$this->setAgeTeen($value);
				break;
			case 45:
				$this->setAgeAdult($value);
				break;
			case 46:
				$this->setAgeElderly($value);
				break;
			case 47:
				$this->setAgeToddler($value);
				break;
			case 48:
				$this->setClientGender($value);
				break;
			case 49:
				$this->setReligion($value);
				break;
			case 50:
				$this->setClientEthnicity1($value);
				break;
			case 51:
				$this->setClientEthnicity2($value);
				break;
			case 52:
				$this->setLanguage1($value);
				break;
			case 53:
				$this->setLanguage2($value);
				break;
			case 54:
				$this->setGPURL($value);
				break;
			case 55:
				$this->setIsSlidingScale($value);
				break;
			case 56:
				$this->setFreeInitial($value);
				break;
			case 57:
				$this->setFreePhone($value);
				break;
			case 58:
				$this->setAcceptACH($value);
				break;
			case 59:
				$this->setAcceptAmex($value);
				break;
			case 60:
				$this->setAcceptCash($value);
				break;
			case 61:
				$this->setAcceptCheck($value);
				break;
			case 62:
				$this->setAcceptDiscover($value);
				break;
			case 63:
				$this->setAcceptMastercard($value);
				break;
			case 64:
				$this->setAcceptVisa($value);
				break;
			case 65:
				$this->setAcceptPaypal($value);
				break;
			case 66:
				$this->setAcceptWire($value);
				break;
			case 67:
				$this->setAcceptInsurance($value);
				break;
			case 68:
				$this->setAcceptOON($value);
				break;
			case 69:
				$this->setHasMalpractice($value);
				break;
			case 70:
				$this->setFeedImage($value);
				break;
			case 71:
				$this->setPinterestURL($value);
				break;
			case 72:
				$this->setQuoraURL($value);
				break;
			case 73:
				$this->setCompanyPhone2($value);
				break;
			case 74:
				$this->setCompanyPhone3($value);
				break;
			case 75:
				$this->setCompanyEmail($value);
				break;
			case 76:
				$this->setCompanyAddress2($value);
				break;
			case 77:
				$this->setCompanyCity2($value);
				break;
			case 78:
				$this->setCompanyState2($value);
				break;
			case 79:
				$this->setCompanyZip2($value);
				break;
			case 80:
				$this->setIGURL($value);
				break;
			case 81:
				$this->setSummary($value);
				break;
			case 82:
				$this->setVideoURL($value);
				break;
			case 83:
				$this->setPrice1($value);
				break;
			case 84:
				$this->setPrice2($value);
				break;
			case 85:
				$this->setDuration1($value);
				break;
			case 86:
				$this->setDuration2($value);
				break;
			case 87:
				$this->setDateBegin($value);
				break;
			case 88:
				$this->setDateEnd($value);
				break;
			case 89:
				$this->setMisc1($value);
				break;
			case 90:
				$this->setMisc2($value);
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
		$keys = TblsearchlistingPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setSearchListingID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setListingTitle($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setListingContent($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setListingKeywords($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setListingDate($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setListingURL($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setCompanyID($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setLandingPageID($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setListingDesc($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setIsLandingPage($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setCompanyAddress($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setCompanyCity($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setCompanyState($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setCompanyZip($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setCompanyURL($arr[$keys[14]]);
		if (array_key_exists($keys[15], $arr)) $this->setIsArticlePage($arr[$keys[15]]);
		if (array_key_exists($keys[16], $arr)) $this->setArticleTemplate($arr[$keys[16]]);
		if (array_key_exists($keys[17], $arr)) $this->setRegionCode($arr[$keys[17]]);
		if (array_key_exists($keys[18], $arr)) $this->setIsPremium($arr[$keys[18]]);
		if (array_key_exists($keys[19], $arr)) $this->setIgnoreContent($arr[$keys[19]]);
		if (array_key_exists($keys[20], $arr)) $this->setDomainKey($arr[$keys[20]]);
		if (array_key_exists($keys[21], $arr)) $this->setStaff($arr[$keys[21]]);
		if (array_key_exists($keys[22], $arr)) $this->setClientFocus($arr[$keys[22]]);
		if (array_key_exists($keys[23], $arr)) $this->setCompanyImage($arr[$keys[23]]);
		if (array_key_exists($keys[24], $arr)) $this->setCompanyPhone($arr[$keys[24]]);
		if (array_key_exists($keys[25], $arr)) $this->setSubTitle($arr[$keys[25]]);
		if (array_key_exists($keys[26], $arr)) $this->setAvatarImage($arr[$keys[26]]);
		if (array_key_exists($keys[27], $arr)) $this->setFBURL($arr[$keys[27]]);
		if (array_key_exists($keys[28], $arr)) $this->setTWURL($arr[$keys[28]]);
		if (array_key_exists($keys[29], $arr)) $this->setYTURL($arr[$keys[29]]);
		if (array_key_exists($keys[30], $arr)) $this->setLIURL($arr[$keys[30]]);
		if (array_key_exists($keys[31], $arr)) $this->setUserID($arr[$keys[31]]);
		if (array_key_exists($keys[32], $arr)) $this->setCompanyName($arr[$keys[32]]);
		if (array_key_exists($keys[33], $arr)) $this->setFirstName($arr[$keys[33]]);
		if (array_key_exists($keys[34], $arr)) $this->setMiddleName($arr[$keys[34]]);
		if (array_key_exists($keys[35], $arr)) $this->setLastName($arr[$keys[35]]);
		if (array_key_exists($keys[36], $arr)) $this->setNameTitle($arr[$keys[36]]);
		if (array_key_exists($keys[37], $arr)) $this->setCredentials($arr[$keys[37]]);
		if (array_key_exists($keys[38], $arr)) $this->setGender($arr[$keys[38]]);
		if (array_key_exists($keys[39], $arr)) $this->setUseCompanyName($arr[$keys[39]]);
		if (array_key_exists($keys[40], $arr)) $this->setSkypeName($arr[$keys[40]]);
		if (array_key_exists($keys[41], $arr)) $this->setHideStreet($arr[$keys[41]]);
		if (array_key_exists($keys[42], $arr)) $this->setAgeChildren($arr[$keys[42]]);
		if (array_key_exists($keys[43], $arr)) $this->setAgePreteen($arr[$keys[43]]);
		if (array_key_exists($keys[44], $arr)) $this->setAgeTeen($arr[$keys[44]]);
		if (array_key_exists($keys[45], $arr)) $this->setAgeAdult($arr[$keys[45]]);
		if (array_key_exists($keys[46], $arr)) $this->setAgeElderly($arr[$keys[46]]);
		if (array_key_exists($keys[47], $arr)) $this->setAgeToddler($arr[$keys[47]]);
		if (array_key_exists($keys[48], $arr)) $this->setClientGender($arr[$keys[48]]);
		if (array_key_exists($keys[49], $arr)) $this->setReligion($arr[$keys[49]]);
		if (array_key_exists($keys[50], $arr)) $this->setClientEthnicity1($arr[$keys[50]]);
		if (array_key_exists($keys[51], $arr)) $this->setClientEthnicity2($arr[$keys[51]]);
		if (array_key_exists($keys[52], $arr)) $this->setLanguage1($arr[$keys[52]]);
		if (array_key_exists($keys[53], $arr)) $this->setLanguage2($arr[$keys[53]]);
		if (array_key_exists($keys[54], $arr)) $this->setGPURL($arr[$keys[54]]);
		if (array_key_exists($keys[55], $arr)) $this->setIsSlidingScale($arr[$keys[55]]);
		if (array_key_exists($keys[56], $arr)) $this->setFreeInitial($arr[$keys[56]]);
		if (array_key_exists($keys[57], $arr)) $this->setFreePhone($arr[$keys[57]]);
		if (array_key_exists($keys[58], $arr)) $this->setAcceptACH($arr[$keys[58]]);
		if (array_key_exists($keys[59], $arr)) $this->setAcceptAmex($arr[$keys[59]]);
		if (array_key_exists($keys[60], $arr)) $this->setAcceptCash($arr[$keys[60]]);
		if (array_key_exists($keys[61], $arr)) $this->setAcceptCheck($arr[$keys[61]]);
		if (array_key_exists($keys[62], $arr)) $this->setAcceptDiscover($arr[$keys[62]]);
		if (array_key_exists($keys[63], $arr)) $this->setAcceptMastercard($arr[$keys[63]]);
		if (array_key_exists($keys[64], $arr)) $this->setAcceptVisa($arr[$keys[64]]);
		if (array_key_exists($keys[65], $arr)) $this->setAcceptPaypal($arr[$keys[65]]);
		if (array_key_exists($keys[66], $arr)) $this->setAcceptWire($arr[$keys[66]]);
		if (array_key_exists($keys[67], $arr)) $this->setAcceptInsurance($arr[$keys[67]]);
		if (array_key_exists($keys[68], $arr)) $this->setAcceptOON($arr[$keys[68]]);
		if (array_key_exists($keys[69], $arr)) $this->setHasMalpractice($arr[$keys[69]]);
		if (array_key_exists($keys[70], $arr)) $this->setFeedImage($arr[$keys[70]]);
		if (array_key_exists($keys[71], $arr)) $this->setPinterestURL($arr[$keys[71]]);
		if (array_key_exists($keys[72], $arr)) $this->setQuoraURL($arr[$keys[72]]);
		if (array_key_exists($keys[73], $arr)) $this->setCompanyPhone2($arr[$keys[73]]);
		if (array_key_exists($keys[74], $arr)) $this->setCompanyPhone3($arr[$keys[74]]);
		if (array_key_exists($keys[75], $arr)) $this->setCompanyEmail($arr[$keys[75]]);
		if (array_key_exists($keys[76], $arr)) $this->setCompanyAddress2($arr[$keys[76]]);
		if (array_key_exists($keys[77], $arr)) $this->setCompanyCity2($arr[$keys[77]]);
		if (array_key_exists($keys[78], $arr)) $this->setCompanyState2($arr[$keys[78]]);
		if (array_key_exists($keys[79], $arr)) $this->setCompanyZip2($arr[$keys[79]]);
		if (array_key_exists($keys[80], $arr)) $this->setIGURL($arr[$keys[80]]);
		if (array_key_exists($keys[81], $arr)) $this->setSummary($arr[$keys[81]]);
		if (array_key_exists($keys[82], $arr)) $this->setVideoURL($arr[$keys[82]]);
		if (array_key_exists($keys[83], $arr)) $this->setPrice1($arr[$keys[83]]);
		if (array_key_exists($keys[84], $arr)) $this->setPrice2($arr[$keys[84]]);
		if (array_key_exists($keys[85], $arr)) $this->setDuration1($arr[$keys[85]]);
		if (array_key_exists($keys[86], $arr)) $this->setDuration2($arr[$keys[86]]);
		if (array_key_exists($keys[87], $arr)) $this->setDateBegin($arr[$keys[87]]);
		if (array_key_exists($keys[88], $arr)) $this->setDateEnd($arr[$keys[88]]);
		if (array_key_exists($keys[89], $arr)) $this->setMisc1($arr[$keys[89]]);
		if (array_key_exists($keys[90], $arr)) $this->setMisc2($arr[$keys[90]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblsearchlistingPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblsearchlistingPeer::SEARCHLISTINGID)) $criteria->add(TblsearchlistingPeer::SEARCHLISTINGID, $this->searchlistingid);
		if ($this->isColumnModified(TblsearchlistingPeer::LISTINGTITLE)) $criteria->add(TblsearchlistingPeer::LISTINGTITLE, $this->listingtitle);
		if ($this->isColumnModified(TblsearchlistingPeer::LISTINGCONTENT)) $criteria->add(TblsearchlistingPeer::LISTINGCONTENT, $this->listingcontent);
		if ($this->isColumnModified(TblsearchlistingPeer::LISTINGKEYWORDS)) $criteria->add(TblsearchlistingPeer::LISTINGKEYWORDS, $this->listingkeywords);
		if ($this->isColumnModified(TblsearchlistingPeer::LISTINGDATE)) $criteria->add(TblsearchlistingPeer::LISTINGDATE, $this->listingdate);
		if ($this->isColumnModified(TblsearchlistingPeer::LISTINGURL)) $criteria->add(TblsearchlistingPeer::LISTINGURL, $this->listingurl);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYID)) $criteria->add(TblsearchlistingPeer::COMPANYID, $this->companyid);
		if ($this->isColumnModified(TblsearchlistingPeer::LANDINGPAGEID)) $criteria->add(TblsearchlistingPeer::LANDINGPAGEID, $this->landingpageid);
		if ($this->isColumnModified(TblsearchlistingPeer::LISTINGDESC)) $criteria->add(TblsearchlistingPeer::LISTINGDESC, $this->listingdesc);
		if ($this->isColumnModified(TblsearchlistingPeer::ISLANDINGPAGE)) $criteria->add(TblsearchlistingPeer::ISLANDINGPAGE, $this->islandingpage);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYADDRESS)) $criteria->add(TblsearchlistingPeer::COMPANYADDRESS, $this->companyaddress);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYCITY)) $criteria->add(TblsearchlistingPeer::COMPANYCITY, $this->companycity);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYSTATE)) $criteria->add(TblsearchlistingPeer::COMPANYSTATE, $this->companystate);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYZIP)) $criteria->add(TblsearchlistingPeer::COMPANYZIP, $this->companyzip);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYURL)) $criteria->add(TblsearchlistingPeer::COMPANYURL, $this->companyurl);
		if ($this->isColumnModified(TblsearchlistingPeer::ISARTICLEPAGE)) $criteria->add(TblsearchlistingPeer::ISARTICLEPAGE, $this->isarticlepage);
		if ($this->isColumnModified(TblsearchlistingPeer::ARTICLETEMPLATE)) $criteria->add(TblsearchlistingPeer::ARTICLETEMPLATE, $this->articletemplate);
		if ($this->isColumnModified(TblsearchlistingPeer::REGIONCODE)) $criteria->add(TblsearchlistingPeer::REGIONCODE, $this->regioncode);
		if ($this->isColumnModified(TblsearchlistingPeer::ISPREMIUM)) $criteria->add(TblsearchlistingPeer::ISPREMIUM, $this->ispremium);
		if ($this->isColumnModified(TblsearchlistingPeer::IGNORECONTENT)) $criteria->add(TblsearchlistingPeer::IGNORECONTENT, $this->ignorecontent);
		if ($this->isColumnModified(TblsearchlistingPeer::DOMAINKEY)) $criteria->add(TblsearchlistingPeer::DOMAINKEY, $this->domainkey);
		if ($this->isColumnModified(TblsearchlistingPeer::STAFF)) $criteria->add(TblsearchlistingPeer::STAFF, $this->staff);
		if ($this->isColumnModified(TblsearchlistingPeer::CLIENTFOCUS)) $criteria->add(TblsearchlistingPeer::CLIENTFOCUS, $this->clientfocus);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYIMAGE)) $criteria->add(TblsearchlistingPeer::COMPANYIMAGE, $this->companyimage);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYPHONE)) $criteria->add(TblsearchlistingPeer::COMPANYPHONE, $this->companyphone);
		if ($this->isColumnModified(TblsearchlistingPeer::SUBTITLE)) $criteria->add(TblsearchlistingPeer::SUBTITLE, $this->subtitle);
		if ($this->isColumnModified(TblsearchlistingPeer::AVATARIMAGE)) $criteria->add(TblsearchlistingPeer::AVATARIMAGE, $this->avatarimage);
		if ($this->isColumnModified(TblsearchlistingPeer::FBURL)) $criteria->add(TblsearchlistingPeer::FBURL, $this->fburl);
		if ($this->isColumnModified(TblsearchlistingPeer::TWURL)) $criteria->add(TblsearchlistingPeer::TWURL, $this->twurl);
		if ($this->isColumnModified(TblsearchlistingPeer::YTURL)) $criteria->add(TblsearchlistingPeer::YTURL, $this->yturl);
		if ($this->isColumnModified(TblsearchlistingPeer::LIURL)) $criteria->add(TblsearchlistingPeer::LIURL, $this->liurl);
		if ($this->isColumnModified(TblsearchlistingPeer::USERID)) $criteria->add(TblsearchlistingPeer::USERID, $this->userid);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYNAME)) $criteria->add(TblsearchlistingPeer::COMPANYNAME, $this->companyname);
		if ($this->isColumnModified(TblsearchlistingPeer::FIRSTNAME)) $criteria->add(TblsearchlistingPeer::FIRSTNAME, $this->firstname);
		if ($this->isColumnModified(TblsearchlistingPeer::MIDDLENAME)) $criteria->add(TblsearchlistingPeer::MIDDLENAME, $this->middlename);
		if ($this->isColumnModified(TblsearchlistingPeer::LASTNAME)) $criteria->add(TblsearchlistingPeer::LASTNAME, $this->lastname);
		if ($this->isColumnModified(TblsearchlistingPeer::NAMETITLE)) $criteria->add(TblsearchlistingPeer::NAMETITLE, $this->nametitle);
		if ($this->isColumnModified(TblsearchlistingPeer::CREDENTIALS)) $criteria->add(TblsearchlistingPeer::CREDENTIALS, $this->credentials);
		if ($this->isColumnModified(TblsearchlistingPeer::GENDER)) $criteria->add(TblsearchlistingPeer::GENDER, $this->gender);
		if ($this->isColumnModified(TblsearchlistingPeer::USECOMPANYNAME)) $criteria->add(TblsearchlistingPeer::USECOMPANYNAME, $this->usecompanyname);
		if ($this->isColumnModified(TblsearchlistingPeer::SKYPENAME)) $criteria->add(TblsearchlistingPeer::SKYPENAME, $this->skypename);
		if ($this->isColumnModified(TblsearchlistingPeer::HIDESTREET)) $criteria->add(TblsearchlistingPeer::HIDESTREET, $this->hidestreet);
		if ($this->isColumnModified(TblsearchlistingPeer::AGECHILDREN)) $criteria->add(TblsearchlistingPeer::AGECHILDREN, $this->agechildren);
		if ($this->isColumnModified(TblsearchlistingPeer::AGEPRETEEN)) $criteria->add(TblsearchlistingPeer::AGEPRETEEN, $this->agepreteen);
		if ($this->isColumnModified(TblsearchlistingPeer::AGETEEN)) $criteria->add(TblsearchlistingPeer::AGETEEN, $this->ageteen);
		if ($this->isColumnModified(TblsearchlistingPeer::AGEADULT)) $criteria->add(TblsearchlistingPeer::AGEADULT, $this->ageadult);
		if ($this->isColumnModified(TblsearchlistingPeer::AGEELDERLY)) $criteria->add(TblsearchlistingPeer::AGEELDERLY, $this->ageelderly);
		if ($this->isColumnModified(TblsearchlistingPeer::AGETODDLER)) $criteria->add(TblsearchlistingPeer::AGETODDLER, $this->agetoddler);
		if ($this->isColumnModified(TblsearchlistingPeer::CLIENTGENDER)) $criteria->add(TblsearchlistingPeer::CLIENTGENDER, $this->clientgender);
		if ($this->isColumnModified(TblsearchlistingPeer::RELIGION)) $criteria->add(TblsearchlistingPeer::RELIGION, $this->religion);
		if ($this->isColumnModified(TblsearchlistingPeer::CLIENTETHNICITY1)) $criteria->add(TblsearchlistingPeer::CLIENTETHNICITY1, $this->clientethnicity1);
		if ($this->isColumnModified(TblsearchlistingPeer::CLIENTETHNICITY2)) $criteria->add(TblsearchlistingPeer::CLIENTETHNICITY2, $this->clientethnicity2);
		if ($this->isColumnModified(TblsearchlistingPeer::LANGUAGE1)) $criteria->add(TblsearchlistingPeer::LANGUAGE1, $this->language1);
		if ($this->isColumnModified(TblsearchlistingPeer::LANGUAGE2)) $criteria->add(TblsearchlistingPeer::LANGUAGE2, $this->language2);
		if ($this->isColumnModified(TblsearchlistingPeer::GPURL)) $criteria->add(TblsearchlistingPeer::GPURL, $this->gpurl);
		if ($this->isColumnModified(TblsearchlistingPeer::ISSLIDINGSCALE)) $criteria->add(TblsearchlistingPeer::ISSLIDINGSCALE, $this->isslidingscale);
		if ($this->isColumnModified(TblsearchlistingPeer::FREEINITIAL)) $criteria->add(TblsearchlistingPeer::FREEINITIAL, $this->freeinitial);
		if ($this->isColumnModified(TblsearchlistingPeer::FREEPHONE)) $criteria->add(TblsearchlistingPeer::FREEPHONE, $this->freephone);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTACH)) $criteria->add(TblsearchlistingPeer::ACCEPTACH, $this->acceptach);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTAMEX)) $criteria->add(TblsearchlistingPeer::ACCEPTAMEX, $this->acceptamex);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTCASH)) $criteria->add(TblsearchlistingPeer::ACCEPTCASH, $this->acceptcash);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTCHECK)) $criteria->add(TblsearchlistingPeer::ACCEPTCHECK, $this->acceptcheck);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTDISCOVER)) $criteria->add(TblsearchlistingPeer::ACCEPTDISCOVER, $this->acceptdiscover);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTMASTERCARD)) $criteria->add(TblsearchlistingPeer::ACCEPTMASTERCARD, $this->acceptmastercard);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTVISA)) $criteria->add(TblsearchlistingPeer::ACCEPTVISA, $this->acceptvisa);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTPAYPAL)) $criteria->add(TblsearchlistingPeer::ACCEPTPAYPAL, $this->acceptpaypal);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTWIRE)) $criteria->add(TblsearchlistingPeer::ACCEPTWIRE, $this->acceptwire);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTINSURANCE)) $criteria->add(TblsearchlistingPeer::ACCEPTINSURANCE, $this->acceptinsurance);
		if ($this->isColumnModified(TblsearchlistingPeer::ACCEPTOON)) $criteria->add(TblsearchlistingPeer::ACCEPTOON, $this->acceptoon);
		if ($this->isColumnModified(TblsearchlistingPeer::HASMALPRACTICE)) $criteria->add(TblsearchlistingPeer::HASMALPRACTICE, $this->hasmalpractice);
		if ($this->isColumnModified(TblsearchlistingPeer::FEEDIMAGE)) $criteria->add(TblsearchlistingPeer::FEEDIMAGE, $this->feedimage);
		if ($this->isColumnModified(TblsearchlistingPeer::PINTERESTURL)) $criteria->add(TblsearchlistingPeer::PINTERESTURL, $this->pinteresturl);
		if ($this->isColumnModified(TblsearchlistingPeer::QUORAURL)) $criteria->add(TblsearchlistingPeer::QUORAURL, $this->quoraurl);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYPHONE2)) $criteria->add(TblsearchlistingPeer::COMPANYPHONE2, $this->companyphone2);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYPHONE3)) $criteria->add(TblsearchlistingPeer::COMPANYPHONE3, $this->companyphone3);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYEMAIL)) $criteria->add(TblsearchlistingPeer::COMPANYEMAIL, $this->companyemail);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYADDRESS2)) $criteria->add(TblsearchlistingPeer::COMPANYADDRESS2, $this->companyaddress2);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYCITY2)) $criteria->add(TblsearchlistingPeer::COMPANYCITY2, $this->companycity2);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYSTATE2)) $criteria->add(TblsearchlistingPeer::COMPANYSTATE2, $this->companystate2);
		if ($this->isColumnModified(TblsearchlistingPeer::COMPANYZIP2)) $criteria->add(TblsearchlistingPeer::COMPANYZIP2, $this->companyzip2);
		if ($this->isColumnModified(TblsearchlistingPeer::IGURL)) $criteria->add(TblsearchlistingPeer::IGURL, $this->igurl);
		if ($this->isColumnModified(TblsearchlistingPeer::SUMMARY)) $criteria->add(TblsearchlistingPeer::SUMMARY, $this->summary);
		if ($this->isColumnModified(TblsearchlistingPeer::VIDEOURL)) $criteria->add(TblsearchlistingPeer::VIDEOURL, $this->videourl);
		if ($this->isColumnModified(TblsearchlistingPeer::PRICE1)) $criteria->add(TblsearchlistingPeer::PRICE1, $this->price1);
		if ($this->isColumnModified(TblsearchlistingPeer::PRICE2)) $criteria->add(TblsearchlistingPeer::PRICE2, $this->price2);
		if ($this->isColumnModified(TblsearchlistingPeer::DURATION1)) $criteria->add(TblsearchlistingPeer::DURATION1, $this->duration1);
		if ($this->isColumnModified(TblsearchlistingPeer::DURATION2)) $criteria->add(TblsearchlistingPeer::DURATION2, $this->duration2);
		if ($this->isColumnModified(TblsearchlistingPeer::DATEBEGIN)) $criteria->add(TblsearchlistingPeer::DATEBEGIN, $this->datebegin);
		if ($this->isColumnModified(TblsearchlistingPeer::DATEEND)) $criteria->add(TblsearchlistingPeer::DATEEND, $this->dateend);
		if ($this->isColumnModified(TblsearchlistingPeer::MISC1)) $criteria->add(TblsearchlistingPeer::MISC1, $this->misc1);
		if ($this->isColumnModified(TblsearchlistingPeer::MISC2)) $criteria->add(TblsearchlistingPeer::MISC2, $this->misc2);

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
		$criteria = new Criteria(TblsearchlistingPeer::DATABASE_NAME);
		$criteria->add(TblsearchlistingPeer::SEARCHLISTINGID, $this->searchlistingid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getSearchListingID();
	}

	/**
	 * Generic method to set the primary key (searchlistingid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setSearchListingID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getSearchListingID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblsearchlisting (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setListingTitle($this->listingtitle);
		$copyObj->setListingContent($this->listingcontent);
		$copyObj->setListingKeywords($this->listingkeywords);
		$copyObj->setListingDate($this->listingdate);
		$copyObj->setListingURL($this->listingurl);
		$copyObj->setCompanyID($this->companyid);
		$copyObj->setLandingPageID($this->landingpageid);
		$copyObj->setListingDesc($this->listingdesc);
		$copyObj->setIsLandingPage($this->islandingpage);
		$copyObj->setCompanyAddress($this->companyaddress);
		$copyObj->setCompanyCity($this->companycity);
		$copyObj->setCompanyState($this->companystate);
		$copyObj->setCompanyZip($this->companyzip);
		$copyObj->setCompanyURL($this->companyurl);
		$copyObj->setIsArticlePage($this->isarticlepage);
		$copyObj->setArticleTemplate($this->articletemplate);
		$copyObj->setRegionCode($this->regioncode);
		$copyObj->setIsPremium($this->ispremium);
		$copyObj->setIgnoreContent($this->ignorecontent);
		$copyObj->setDomainKey($this->domainkey);
		$copyObj->setStaff($this->staff);
		$copyObj->setClientFocus($this->clientfocus);
		$copyObj->setCompanyImage($this->companyimage);
		$copyObj->setCompanyPhone($this->companyphone);
		$copyObj->setSubTitle($this->subtitle);
		$copyObj->setAvatarImage($this->avatarimage);
		$copyObj->setFBURL($this->fburl);
		$copyObj->setTWURL($this->twurl);
		$copyObj->setYTURL($this->yturl);
		$copyObj->setLIURL($this->liurl);
		$copyObj->setUserID($this->userid);
		$copyObj->setCompanyName($this->companyname);
		$copyObj->setFirstName($this->firstname);
		$copyObj->setMiddleName($this->middlename);
		$copyObj->setLastName($this->lastname);
		$copyObj->setNameTitle($this->nametitle);
		$copyObj->setCredentials($this->credentials);
		$copyObj->setGender($this->gender);
		$copyObj->setUseCompanyName($this->usecompanyname);
		$copyObj->setSkypeName($this->skypename);
		$copyObj->setHideStreet($this->hidestreet);
		$copyObj->setAgeChildren($this->agechildren);
		$copyObj->setAgePreteen($this->agepreteen);
		$copyObj->setAgeTeen($this->ageteen);
		$copyObj->setAgeAdult($this->ageadult);
		$copyObj->setAgeElderly($this->ageelderly);
		$copyObj->setAgeToddler($this->agetoddler);
		$copyObj->setClientGender($this->clientgender);
		$copyObj->setReligion($this->religion);
		$copyObj->setClientEthnicity1($this->clientethnicity1);
		$copyObj->setClientEthnicity2($this->clientethnicity2);
		$copyObj->setLanguage1($this->language1);
		$copyObj->setLanguage2($this->language2);
		$copyObj->setGPURL($this->gpurl);
		$copyObj->setIsSlidingScale($this->isslidingscale);
		$copyObj->setFreeInitial($this->freeinitial);
		$copyObj->setFreePhone($this->freephone);
		$copyObj->setAcceptACH($this->acceptach);
		$copyObj->setAcceptAmex($this->acceptamex);
		$copyObj->setAcceptCash($this->acceptcash);
		$copyObj->setAcceptCheck($this->acceptcheck);
		$copyObj->setAcceptDiscover($this->acceptdiscover);
		$copyObj->setAcceptMastercard($this->acceptmastercard);
		$copyObj->setAcceptVisa($this->acceptvisa);
		$copyObj->setAcceptPaypal($this->acceptpaypal);
		$copyObj->setAcceptWire($this->acceptwire);
		$copyObj->setAcceptInsurance($this->acceptinsurance);
		$copyObj->setAcceptOON($this->acceptoon);
		$copyObj->setHasMalpractice($this->hasmalpractice);
		$copyObj->setFeedImage($this->feedimage);
		$copyObj->setPinterestURL($this->pinteresturl);
		$copyObj->setQuoraURL($this->quoraurl);
		$copyObj->setCompanyPhone2($this->companyphone2);
		$copyObj->setCompanyPhone3($this->companyphone3);
		$copyObj->setCompanyEmail($this->companyemail);
		$copyObj->setCompanyAddress2($this->companyaddress2);
		$copyObj->setCompanyCity2($this->companycity2);
		$copyObj->setCompanyState2($this->companystate2);
		$copyObj->setCompanyZip2($this->companyzip2);
		$copyObj->setIGURL($this->igurl);
		$copyObj->setSummary($this->summary);
		$copyObj->setVideoURL($this->videourl);
		$copyObj->setPrice1($this->price1);
		$copyObj->setPrice2($this->price2);
		$copyObj->setDuration1($this->duration1);
		$copyObj->setDuration2($this->duration2);
		$copyObj->setDateBegin($this->datebegin);
		$copyObj->setDateEnd($this->dateend);
		$copyObj->setMisc1($this->misc1);
		$copyObj->setMisc2($this->misc2);

		$copyObj->setNew(true);
		$copyObj->setSearchListingID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblsearchlisting Clone of current object.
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
	 * @return     TblsearchlistingPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblsearchlistingPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->searchlistingid = null;
		$this->listingtitle = null;
		$this->listingcontent = null;
		$this->listingkeywords = null;
		$this->listingdate = null;
		$this->listingurl = null;
		$this->companyid = null;
		$this->landingpageid = null;
		$this->listingdesc = null;
		$this->islandingpage = null;
		$this->companyaddress = null;
		$this->companycity = null;
		$this->companystate = null;
		$this->companyzip = null;
		$this->companyurl = null;
		$this->isarticlepage = null;
		$this->articletemplate = null;
		$this->regioncode = null;
		$this->ispremium = null;
		$this->ignorecontent = null;
		$this->domainkey = null;
		$this->staff = null;
		$this->clientfocus = null;
		$this->companyimage = null;
		$this->companyphone = null;
		$this->subtitle = null;
		$this->avatarimage = null;
		$this->fburl = null;
		$this->twurl = null;
		$this->yturl = null;
		$this->liurl = null;
		$this->userid = null;
		$this->companyname = null;
		$this->firstname = null;
		$this->middlename = null;
		$this->lastname = null;
		$this->nametitle = null;
		$this->credentials = null;
		$this->gender = null;
		$this->usecompanyname = null;
		$this->skypename = null;
		$this->hidestreet = null;
		$this->agechildren = null;
		$this->agepreteen = null;
		$this->ageteen = null;
		$this->ageadult = null;
		$this->ageelderly = null;
		$this->agetoddler = null;
		$this->clientgender = null;
		$this->religion = null;
		$this->clientethnicity1 = null;
		$this->clientethnicity2 = null;
		$this->language1 = null;
		$this->language2 = null;
		$this->gpurl = null;
		$this->isslidingscale = null;
		$this->freeinitial = null;
		$this->freephone = null;
		$this->acceptach = null;
		$this->acceptamex = null;
		$this->acceptcash = null;
		$this->acceptcheck = null;
		$this->acceptdiscover = null;
		$this->acceptmastercard = null;
		$this->acceptvisa = null;
		$this->acceptpaypal = null;
		$this->acceptwire = null;
		$this->acceptinsurance = null;
		$this->acceptoon = null;
		$this->hasmalpractice = null;
		$this->feedimage = null;
		$this->pinteresturl = null;
		$this->quoraurl = null;
		$this->companyphone2 = null;
		$this->companyphone3 = null;
		$this->companyemail = null;
		$this->companyaddress2 = null;
		$this->companycity2 = null;
		$this->companystate2 = null;
		$this->companyzip2 = null;
		$this->igurl = null;
		$this->summary = null;
		$this->videourl = null;
		$this->price1 = null;
		$this->price2 = null;
		$this->duration1 = null;
		$this->duration2 = null;
		$this->datebegin = null;
		$this->dateend = null;
		$this->misc1 = null;
		$this->misc2 = null;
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

} // BaseTblsearchlisting
