<?php


/**
 * Base class that represents a row from the 'tblSearchArticles' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearcharticles extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblsearcharticlesPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblsearcharticlesPeer
	 */
	protected static $peer;

	/**
	 * The value for the searcharticleid field.
	 * @var        int
	 */
	protected $searcharticleid;

	/**
	 * The value for the searchlistingid field.
	 * @var        int
	 */
	protected $searchlistingid;

	/**
	 * The value for the userid field.
	 * @var        int
	 */
	protected $userid;

	/**
	 * The value for the isapproved field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isapproved;

	/**
	 * The value for the isrejected field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isrejected;

	/**
	 * The value for the reviewedby field.
	 * @var        int
	 */
	protected $reviewedby;

	/**
	 * The value for the revieweddate field.
	 * @var        string
	 */
	protected $revieweddate;

	/**
	 * The value for the postdate field.
	 * @var        string
	 */
	protected $postdate;

	/**
	 * The value for the articletitle field.
	 * @var        string
	 */
	protected $articletitle;

	/**
	 * The value for the articletext field.
	 * @var        string
	 */
	protected $articletext;

	/**
	 * The value for the domainkey field.
	 * @var        string
	 */
	protected $domainkey;

	/**
	 * The value for the tags field.
	 * @var        string
	 */
	protected $tags;

	/**
	 * The value for the feedimage field.
	 * @var        string
	 */
	protected $feedimage;

	/**
	 * The value for the feedquote field.
	 * @var        string
	 */
	protected $feedquote;

	/**
	 * The value for the articlefeedback field.
	 * @var        string
	 */
	protected $articlefeedback;

	/**
	 * The value for the metadesc field.
	 * @var        string
	 */
	protected $metadesc;

	/**
	 * The value for the page2 field.
	 * @var        string
	 */
	protected $page2;

	/**
	 * The value for the canon field.
	 * @var        string
	 */
	protected $canon;

	/**
	 * The value for the guid field.
	 * @var        string
	 */
	protected $guid;

	/**
	 * The value for the isapplied field.
	 * Note: this column has a database default value of: 0
	 * @var        int
	 */
	protected $isapplied;

	/**
	 * The value for the moddate field.
	 * @var        string
	 */
	protected $moddate;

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
		$this->isapproved = 0;
		$this->isrejected = 0;
		$this->isapplied = 0;
	}

	/**
	 * Initializes internal state of BaseTblsearcharticles object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [searcharticleid] column value.
	 * 
	 * @return     int
	 */
	public function getSearchArticleID()
	{
		return $this->searcharticleid;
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
	 * Get the [userid] column value.
	 * 
	 * @return     int
	 */
	public function getUserID()
	{
		return $this->userid;
	}

	/**
	 * Get the [isapproved] column value.
	 * 
	 * @return     int
	 */
	public function getIsApproved()
	{
		return $this->isapproved;
	}

	/**
	 * Get the [isrejected] column value.
	 * 
	 * @return     int
	 */
	public function getIsRejected()
	{
		return $this->isrejected;
	}

	/**
	 * Get the [reviewedby] column value.
	 * 
	 * @return     int
	 */
	public function getReviewedBy()
	{
		return $this->reviewedby;
	}

	/**
	 * Get the [optionally formatted] temporal [revieweddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getReviewedDate($format = 'Y-m-d H:i:s')
	{
		if ($this->revieweddate === null) {
			return null;
		}


		if ($this->revieweddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->revieweddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->revieweddate, true), $x);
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
	 * Get the [optionally formatted] temporal [postdate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getPostDate($format = 'Y-m-d H:i:s')
	{
		if ($this->postdate === null) {
			return null;
		}


		if ($this->postdate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->postdate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->postdate, true), $x);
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
	 * Get the [articletitle] column value.
	 * 
	 * @return     string
	 */
	public function getArticleTitle()
	{
		return $this->articletitle;
	}

	/**
	 * Get the [articletext] column value.
	 * 
	 * @return     string
	 */
	public function getArticleText()
	{
		return $this->articletext;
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
	 * Get the [tags] column value.
	 * 
	 * @return     string
	 */
	public function getTags()
	{
		return $this->tags;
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
	 * Get the [feedquote] column value.
	 * 
	 * @return     string
	 */
	public function getFeedQuote()
	{
		return $this->feedquote;
	}

	/**
	 * Get the [articlefeedback] column value.
	 * 
	 * @return     string
	 */
	public function getArticleFeedback()
	{
		return $this->articlefeedback;
	}

	/**
	 * Get the [metadesc] column value.
	 * 
	 * @return     string
	 */
	public function getMetaDesc()
	{
		return $this->metadesc;
	}

	/**
	 * Get the [page2] column value.
	 * 
	 * @return     string
	 */
	public function getPage2()
	{
		return $this->page2;
	}

	/**
	 * Get the [canon] column value.
	 * 
	 * @return     string
	 */
	public function getCanon()
	{
		return $this->canon;
	}

	/**
	 * Get the [guid] column value.
	 * 
	 * @return     string
	 */
	public function getGUID()
	{
		return $this->guid;
	}

	/**
	 * Get the [isapplied] column value.
	 * 
	 * @return     int
	 */
	public function getIsApplied()
	{
		return $this->isapplied;
	}

	/**
	 * Get the [optionally formatted] temporal [moddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getModDate($format = 'Y-m-d H:i:s')
	{
		if ($this->moddate === null) {
			return null;
		}


		if ($this->moddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->moddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->moddate, true), $x);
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
	 * Set the value of [searcharticleid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setSearchArticleID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->searcharticleid !== $v) {
			$this->searcharticleid = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::SEARCHARTICLEID;
		}

		return $this;
	} // setSearchArticleID()

	/**
	 * Set the value of [searchlistingid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setSearchListingID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->searchlistingid !== $v) {
			$this->searchlistingid = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::SEARCHLISTINGID;
		}

		return $this;
	} // setSearchListingID()

	/**
	 * Set the value of [userid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setUserID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->userid !== $v) {
			$this->userid = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::USERID;
		}

		return $this;
	} // setUserID()

	/**
	 * Set the value of [isapproved] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setIsApproved($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isapproved !== $v || $this->isNew()) {
			$this->isapproved = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::ISAPPROVED;
		}

		return $this;
	} // setIsApproved()

	/**
	 * Set the value of [isrejected] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setIsRejected($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isrejected !== $v || $this->isNew()) {
			$this->isrejected = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::ISREJECTED;
		}

		return $this;
	} // setIsRejected()

	/**
	 * Set the value of [reviewedby] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setReviewedBy($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->reviewedby !== $v) {
			$this->reviewedby = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::REVIEWEDBY;
		}

		return $this;
	} // setReviewedBy()

	/**
	 * Sets the value of [revieweddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setReviewedDate($v)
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

		if ( $this->revieweddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->revieweddate !== null && $tmpDt = new DateTime($this->revieweddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->revieweddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblsearcharticlesPeer::REVIEWEDDATE;
			}
		} // if either are not null

		return $this;
	} // setReviewedDate()

	/**
	 * Sets the value of [postdate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setPostDate($v)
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

		if ( $this->postdate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->postdate !== null && $tmpDt = new DateTime($this->postdate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->postdate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblsearcharticlesPeer::POSTDATE;
			}
		} // if either are not null

		return $this;
	} // setPostDate()

	/**
	 * Set the value of [articletitle] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setArticleTitle($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->articletitle !== $v) {
			$this->articletitle = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::ARTICLETITLE;
		}

		return $this;
	} // setArticleTitle()

	/**
	 * Set the value of [articletext] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setArticleText($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->articletext !== $v) {
			$this->articletext = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::ARTICLETEXT;
		}

		return $this;
	} // setArticleText()

	/**
	 * Set the value of [domainkey] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setDomainKey($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->domainkey !== $v) {
			$this->domainkey = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::DOMAINKEY;
		}

		return $this;
	} // setDomainKey()

	/**
	 * Set the value of [tags] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setTags($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->tags !== $v) {
			$this->tags = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::TAGS;
		}

		return $this;
	} // setTags()

	/**
	 * Set the value of [feedimage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setFeedImage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->feedimage !== $v) {
			$this->feedimage = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::FEEDIMAGE;
		}

		return $this;
	} // setFeedImage()

	/**
	 * Set the value of [feedquote] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setFeedQuote($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->feedquote !== $v) {
			$this->feedquote = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::FEEDQUOTE;
		}

		return $this;
	} // setFeedQuote()

	/**
	 * Set the value of [articlefeedback] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setArticleFeedback($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->articlefeedback !== $v) {
			$this->articlefeedback = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::ARTICLEFEEDBACK;
		}

		return $this;
	} // setArticleFeedback()

	/**
	 * Set the value of [metadesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setMetaDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->metadesc !== $v) {
			$this->metadesc = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::METADESC;
		}

		return $this;
	} // setMetaDesc()

	/**
	 * Set the value of [page2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setPage2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->page2 !== $v) {
			$this->page2 = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::PAGE2;
		}

		return $this;
	} // setPage2()

	/**
	 * Set the value of [canon] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setCanon($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->canon !== $v) {
			$this->canon = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::CANON;
		}

		return $this;
	} // setCanon()

	/**
	 * Set the value of [guid] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setGUID($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->guid !== $v) {
			$this->guid = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::GUID;
		}

		return $this;
	} // setGUID()

	/**
	 * Set the value of [isapplied] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setIsApplied($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->isapplied !== $v || $this->isNew()) {
			$this->isapplied = $v;
			$this->modifiedColumns[] = TblsearcharticlesPeer::ISAPPLIED;
		}

		return $this;
	} // setIsApplied()

	/**
	 * Sets the value of [moddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblsearcharticles The current object (for fluent API support)
	 */
	public function setModDate($v)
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

		if ( $this->moddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->moddate !== null && $tmpDt = new DateTime($this->moddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->moddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblsearcharticlesPeer::MODDATE;
			}
		} // if either are not null

		return $this;
	} // setModDate()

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
			if ($this->isapproved !== 0) {
				return false;
			}

			if ($this->isrejected !== 0) {
				return false;
			}

			if ($this->isapplied !== 0) {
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

			$this->searcharticleid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->searchlistingid = ($row[$startcol + 1] !== null) ? (int) $row[$startcol + 1] : null;
			$this->userid = ($row[$startcol + 2] !== null) ? (int) $row[$startcol + 2] : null;
			$this->isapproved = ($row[$startcol + 3] !== null) ? (int) $row[$startcol + 3] : null;
			$this->isrejected = ($row[$startcol + 4] !== null) ? (int) $row[$startcol + 4] : null;
			$this->reviewedby = ($row[$startcol + 5] !== null) ? (int) $row[$startcol + 5] : null;
			$this->revieweddate = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->postdate = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->articletitle = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->articletext = ($row[$startcol + 9] !== null) ? (string) $row[$startcol + 9] : null;
			$this->domainkey = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->tags = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->feedimage = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->feedquote = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->articlefeedback = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->metadesc = ($row[$startcol + 15] !== null) ? (string) $row[$startcol + 15] : null;
			$this->page2 = ($row[$startcol + 16] !== null) ? (string) $row[$startcol + 16] : null;
			$this->canon = ($row[$startcol + 17] !== null) ? (string) $row[$startcol + 17] : null;
			$this->guid = ($row[$startcol + 18] !== null) ? (string) $row[$startcol + 18] : null;
			$this->isapplied = ($row[$startcol + 19] !== null) ? (int) $row[$startcol + 19] : null;
			$this->moddate = ($row[$startcol + 20] !== null) ? (string) $row[$startcol + 20] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 21; // 21 = TblsearcharticlesPeer::NUM_COLUMNS - TblsearcharticlesPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblsearcharticles object", $e);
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
			$con = Propel::getConnection(TblsearcharticlesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblsearcharticlesPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblsearcharticlesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblsearcharticlesQuery::create()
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
			$con = Propel::getConnection(TblsearcharticlesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblsearcharticlesPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblsearcharticlesPeer::SEARCHARTICLEID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblsearcharticlesPeer::SEARCHARTICLEID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblsearcharticlesPeer::SEARCHARTICLEID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setSearchArticleID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblsearcharticlesPeer::doUpdate($this, $con);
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


			if (($retval = TblsearcharticlesPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblsearcharticlesPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getSearchArticleID();
				break;
			case 1:
				return $this->getSearchListingID();
				break;
			case 2:
				return $this->getUserID();
				break;
			case 3:
				return $this->getIsApproved();
				break;
			case 4:
				return $this->getIsRejected();
				break;
			case 5:
				return $this->getReviewedBy();
				break;
			case 6:
				return $this->getReviewedDate();
				break;
			case 7:
				return $this->getPostDate();
				break;
			case 8:
				return $this->getArticleTitle();
				break;
			case 9:
				return $this->getArticleText();
				break;
			case 10:
				return $this->getDomainKey();
				break;
			case 11:
				return $this->getTags();
				break;
			case 12:
				return $this->getFeedImage();
				break;
			case 13:
				return $this->getFeedQuote();
				break;
			case 14:
				return $this->getArticleFeedback();
				break;
			case 15:
				return $this->getMetaDesc();
				break;
			case 16:
				return $this->getPage2();
				break;
			case 17:
				return $this->getCanon();
				break;
			case 18:
				return $this->getGUID();
				break;
			case 19:
				return $this->getIsApplied();
				break;
			case 20:
				return $this->getModDate();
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
		$keys = TblsearcharticlesPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getSearchArticleID(),
			$keys[1] => $this->getSearchListingID(),
			$keys[2] => $this->getUserID(),
			$keys[3] => $this->getIsApproved(),
			$keys[4] => $this->getIsRejected(),
			$keys[5] => $this->getReviewedBy(),
			$keys[6] => $this->getReviewedDate(),
			$keys[7] => $this->getPostDate(),
			$keys[8] => $this->getArticleTitle(),
			$keys[9] => $this->getArticleText(),
			$keys[10] => $this->getDomainKey(),
			$keys[11] => $this->getTags(),
			$keys[12] => $this->getFeedImage(),
			$keys[13] => $this->getFeedQuote(),
			$keys[14] => $this->getArticleFeedback(),
			$keys[15] => $this->getMetaDesc(),
			$keys[16] => $this->getPage2(),
			$keys[17] => $this->getCanon(),
			$keys[18] => $this->getGUID(),
			$keys[19] => $this->getIsApplied(),
			$keys[20] => $this->getModDate(),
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
		$pos = TblsearcharticlesPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setSearchArticleID($value);
				break;
			case 1:
				$this->setSearchListingID($value);
				break;
			case 2:
				$this->setUserID($value);
				break;
			case 3:
				$this->setIsApproved($value);
				break;
			case 4:
				$this->setIsRejected($value);
				break;
			case 5:
				$this->setReviewedBy($value);
				break;
			case 6:
				$this->setReviewedDate($value);
				break;
			case 7:
				$this->setPostDate($value);
				break;
			case 8:
				$this->setArticleTitle($value);
				break;
			case 9:
				$this->setArticleText($value);
				break;
			case 10:
				$this->setDomainKey($value);
				break;
			case 11:
				$this->setTags($value);
				break;
			case 12:
				$this->setFeedImage($value);
				break;
			case 13:
				$this->setFeedQuote($value);
				break;
			case 14:
				$this->setArticleFeedback($value);
				break;
			case 15:
				$this->setMetaDesc($value);
				break;
			case 16:
				$this->setPage2($value);
				break;
			case 17:
				$this->setCanon($value);
				break;
			case 18:
				$this->setGUID($value);
				break;
			case 19:
				$this->setIsApplied($value);
				break;
			case 20:
				$this->setModDate($value);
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
		$keys = TblsearcharticlesPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setSearchArticleID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setSearchListingID($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setUserID($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setIsApproved($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setIsRejected($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setReviewedBy($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setReviewedDate($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setPostDate($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setArticleTitle($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setArticleText($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setDomainKey($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setTags($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setFeedImage($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setFeedQuote($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setArticleFeedback($arr[$keys[14]]);
		if (array_key_exists($keys[15], $arr)) $this->setMetaDesc($arr[$keys[15]]);
		if (array_key_exists($keys[16], $arr)) $this->setPage2($arr[$keys[16]]);
		if (array_key_exists($keys[17], $arr)) $this->setCanon($arr[$keys[17]]);
		if (array_key_exists($keys[18], $arr)) $this->setGUID($arr[$keys[18]]);
		if (array_key_exists($keys[19], $arr)) $this->setIsApplied($arr[$keys[19]]);
		if (array_key_exists($keys[20], $arr)) $this->setModDate($arr[$keys[20]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblsearcharticlesPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblsearcharticlesPeer::SEARCHARTICLEID)) $criteria->add(TblsearcharticlesPeer::SEARCHARTICLEID, $this->searcharticleid);
		if ($this->isColumnModified(TblsearcharticlesPeer::SEARCHLISTINGID)) $criteria->add(TblsearcharticlesPeer::SEARCHLISTINGID, $this->searchlistingid);
		if ($this->isColumnModified(TblsearcharticlesPeer::USERID)) $criteria->add(TblsearcharticlesPeer::USERID, $this->userid);
		if ($this->isColumnModified(TblsearcharticlesPeer::ISAPPROVED)) $criteria->add(TblsearcharticlesPeer::ISAPPROVED, $this->isapproved);
		if ($this->isColumnModified(TblsearcharticlesPeer::ISREJECTED)) $criteria->add(TblsearcharticlesPeer::ISREJECTED, $this->isrejected);
		if ($this->isColumnModified(TblsearcharticlesPeer::REVIEWEDBY)) $criteria->add(TblsearcharticlesPeer::REVIEWEDBY, $this->reviewedby);
		if ($this->isColumnModified(TblsearcharticlesPeer::REVIEWEDDATE)) $criteria->add(TblsearcharticlesPeer::REVIEWEDDATE, $this->revieweddate);
		if ($this->isColumnModified(TblsearcharticlesPeer::POSTDATE)) $criteria->add(TblsearcharticlesPeer::POSTDATE, $this->postdate);
		if ($this->isColumnModified(TblsearcharticlesPeer::ARTICLETITLE)) $criteria->add(TblsearcharticlesPeer::ARTICLETITLE, $this->articletitle);
		if ($this->isColumnModified(TblsearcharticlesPeer::ARTICLETEXT)) $criteria->add(TblsearcharticlesPeer::ARTICLETEXT, $this->articletext);
		if ($this->isColumnModified(TblsearcharticlesPeer::DOMAINKEY)) $criteria->add(TblsearcharticlesPeer::DOMAINKEY, $this->domainkey);
		if ($this->isColumnModified(TblsearcharticlesPeer::TAGS)) $criteria->add(TblsearcharticlesPeer::TAGS, $this->tags);
		if ($this->isColumnModified(TblsearcharticlesPeer::FEEDIMAGE)) $criteria->add(TblsearcharticlesPeer::FEEDIMAGE, $this->feedimage);
		if ($this->isColumnModified(TblsearcharticlesPeer::FEEDQUOTE)) $criteria->add(TblsearcharticlesPeer::FEEDQUOTE, $this->feedquote);
		if ($this->isColumnModified(TblsearcharticlesPeer::ARTICLEFEEDBACK)) $criteria->add(TblsearcharticlesPeer::ARTICLEFEEDBACK, $this->articlefeedback);
		if ($this->isColumnModified(TblsearcharticlesPeer::METADESC)) $criteria->add(TblsearcharticlesPeer::METADESC, $this->metadesc);
		if ($this->isColumnModified(TblsearcharticlesPeer::PAGE2)) $criteria->add(TblsearcharticlesPeer::PAGE2, $this->page2);
		if ($this->isColumnModified(TblsearcharticlesPeer::CANON)) $criteria->add(TblsearcharticlesPeer::CANON, $this->canon);
		if ($this->isColumnModified(TblsearcharticlesPeer::GUID)) $criteria->add(TblsearcharticlesPeer::GUID, $this->guid);
		if ($this->isColumnModified(TblsearcharticlesPeer::ISAPPLIED)) $criteria->add(TblsearcharticlesPeer::ISAPPLIED, $this->isapplied);
		if ($this->isColumnModified(TblsearcharticlesPeer::MODDATE)) $criteria->add(TblsearcharticlesPeer::MODDATE, $this->moddate);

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
		$criteria = new Criteria(TblsearcharticlesPeer::DATABASE_NAME);
		$criteria->add(TblsearcharticlesPeer::SEARCHARTICLEID, $this->searcharticleid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getSearchArticleID();
	}

	/**
	 * Generic method to set the primary key (searcharticleid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setSearchArticleID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getSearchArticleID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblsearcharticles (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setSearchListingID($this->searchlistingid);
		$copyObj->setUserID($this->userid);
		$copyObj->setIsApproved($this->isapproved);
		$copyObj->setIsRejected($this->isrejected);
		$copyObj->setReviewedBy($this->reviewedby);
		$copyObj->setReviewedDate($this->revieweddate);
		$copyObj->setPostDate($this->postdate);
		$copyObj->setArticleTitle($this->articletitle);
		$copyObj->setArticleText($this->articletext);
		$copyObj->setDomainKey($this->domainkey);
		$copyObj->setTags($this->tags);
		$copyObj->setFeedImage($this->feedimage);
		$copyObj->setFeedQuote($this->feedquote);
		$copyObj->setArticleFeedback($this->articlefeedback);
		$copyObj->setMetaDesc($this->metadesc);
		$copyObj->setPage2($this->page2);
		$copyObj->setCanon($this->canon);
		$copyObj->setGUID($this->guid);
		$copyObj->setIsApplied($this->isapplied);
		$copyObj->setModDate($this->moddate);

		$copyObj->setNew(true);
		$copyObj->setSearchArticleID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblsearcharticles Clone of current object.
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
	 * @return     TblsearcharticlesPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblsearcharticlesPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->searcharticleid = null;
		$this->searchlistingid = null;
		$this->userid = null;
		$this->isapproved = null;
		$this->isrejected = null;
		$this->reviewedby = null;
		$this->revieweddate = null;
		$this->postdate = null;
		$this->articletitle = null;
		$this->articletext = null;
		$this->domainkey = null;
		$this->tags = null;
		$this->feedimage = null;
		$this->feedquote = null;
		$this->articlefeedback = null;
		$this->metadesc = null;
		$this->page2 = null;
		$this->canon = null;
		$this->guid = null;
		$this->isapplied = null;
		$this->moddate = null;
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

} // BaseTblsearcharticles
