<?php


/**
 * Base class that represents a row from the 'tblPages' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblpages extends BaseObject  implements Persistent
{

	/**
	 * Peer class name
	 */
	const PEER = 'TblpagesPeer';

	/**
	 * The Peer class.
	 * Instance provides a convenient way of calling static methods on a class
	 * that calling code may not be able to identify.
	 * @var        TblpagesPeer
	 */
	protected static $peer;

	/**
	 * The value for the pageid field.
	 * @var        int
	 */
	protected $pageid;

	/**
	 * The value for the domainkey field.
	 * @var        string
	 */
	protected $domainkey;

	/**
	 * The value for the pagetitle field.
	 * @var        string
	 */
	protected $pagetitle;

	/**
	 * The value for the metadesc field.
	 * @var        string
	 */
	protected $metadesc;

	/**
	 * The value for the othertags field.
	 * @var        string
	 */
	protected $othertags;

	/**
	 * The value for the pagehtml field.
	 * @var        string
	 */
	protected $pagehtml;

	/**
	 * The value for the pagestatus field.
	 * Note: this column has a database default value of: '\'Active\''
	 * @var        string
	 */
	protected $pagestatus;

	/**
	 * The value for the createddate field.
	 * @var        string
	 */
	protected $createddate;

	/**
	 * The value for the modifieddate field.
	 * @var        string
	 */
	protected $modifieddate;

	/**
	 * The value for the createdby field.
	 * @var        int
	 */
	protected $createdby;

	/**
	 * The value for the layout field.
	 * @var        string
	 */
	protected $layout;

	/**
	 * The value for the headtext1 field.
	 * @var        string
	 */
	protected $headtext1;

	/**
	 * The value for the headtext2 field.
	 * @var        string
	 */
	protected $headtext2;

	/**
	 * The value for the headimage field.
	 * @var        string
	 */
	protected $headimage;

	/**
	 * The value for the rightcontent field.
	 * @var        string
	 */
	protected $rightcontent;

	/**
	 * The value for the block1 field.
	 * @var        string
	 */
	protected $block1;

	/**
	 * The value for the block2 field.
	 * @var        string
	 */
	protected $block2;

	/**
	 * The value for the block3 field.
	 * @var        string
	 */
	protected $block3;

	/**
	 * The value for the block4 field.
	 * @var        string
	 */
	protected $block4;

	/**
	 * The value for the block5 field.
	 * @var        string
	 */
	protected $block5;

	/**
	 * The value for the block6 field.
	 * @var        string
	 */
	protected $block6;

	/**
	 * The value for the block7 field.
	 * @var        string
	 */
	protected $block7;

	/**
	 * The value for the block8 field.
	 * @var        string
	 */
	protected $block8;

	/**
	 * The value for the block9 field.
	 * @var        string
	 */
	protected $block9;

	/**
	 * The value for the block10 field.
	 * @var        string
	 */
	protected $block10;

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
		$this->pagestatus = '\'Active\'';
	}

	/**
	 * Initializes internal state of BaseTblpages object.
	 * @see        applyDefaults()
	 */
	public function __construct()
	{
		parent::__construct();
		$this->applyDefaultValues();
	}

	/**
	 * Get the [pageid] column value.
	 * 
	 * @return     int
	 */
	public function getPageID()
	{
		return $this->pageid;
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
	 * Get the [pagetitle] column value.
	 * 
	 * @return     string
	 */
	public function getPageTitle()
	{
		return $this->pagetitle;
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
	 * Get the [othertags] column value.
	 * 
	 * @return     string
	 */
	public function getOtherTags()
	{
		return $this->othertags;
	}

	/**
	 * Get the [pagehtml] column value.
	 * 
	 * @return     string
	 */
	public function getPageHTML()
	{
		return $this->pagehtml;
	}

	/**
	 * Get the [pagestatus] column value.
	 * 
	 * @return     string
	 */
	public function getPageStatus()
	{
		return $this->pagestatus;
	}

	/**
	 * Get the [optionally formatted] temporal [createddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getCreatedDate($format = 'Y-m-d H:i:s')
	{
		if ($this->createddate === null) {
			return null;
		}


		if ($this->createddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->createddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->createddate, true), $x);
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
	 * Get the [optionally formatted] temporal [modifieddate] column value.
	 * 
	 *
	 * @param      string $format The date/time format string (either date()-style or strftime()-style).
	 *							If format is NULL, then the raw DateTime object will be returned.
	 * @return     mixed Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00
	 * @throws     PropelException - if unable to parse/validate the date/time value.
	 */
	public function getModifiedDate($format = 'Y-m-d H:i:s')
	{
		if ($this->modifieddate === null) {
			return null;
		}


		if ($this->modifieddate === '0000-00-00 00:00:00') {
			// while technically this is not a default value of NULL,
			// this seems to be closest in meaning.
			return null;
		} else {
			try {
				$dt = new DateTime($this->modifieddate);
			} catch (Exception $x) {
				throw new PropelException("Internally stored date/time/timestamp value could not be converted to DateTime: " . var_export($this->modifieddate, true), $x);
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
	 * Get the [createdby] column value.
	 * 
	 * @return     int
	 */
	public function getCreatedBy()
	{
		return $this->createdby;
	}

	/**
	 * Get the [layout] column value.
	 * 
	 * @return     string
	 */
	public function getLayout()
	{
		return $this->layout;
	}

	/**
	 * Get the [headtext1] column value.
	 * 
	 * @return     string
	 */
	public function getHeadText1()
	{
		return $this->headtext1;
	}

	/**
	 * Get the [headtext2] column value.
	 * 
	 * @return     string
	 */
	public function getHeadText2()
	{
		return $this->headtext2;
	}

	/**
	 * Get the [headimage] column value.
	 * 
	 * @return     string
	 */
	public function getHeadImage()
	{
		return $this->headimage;
	}

	/**
	 * Get the [rightcontent] column value.
	 * 
	 * @return     string
	 */
	public function getRightContent()
	{
		return $this->rightcontent;
	}

	/**
	 * Get the [block1] column value.
	 * 
	 * @return     string
	 */
	public function getBlock1()
	{
		return $this->block1;
	}

	/**
	 * Get the [block2] column value.
	 * 
	 * @return     string
	 */
	public function getBlock2()
	{
		return $this->block2;
	}

	/**
	 * Get the [block3] column value.
	 * 
	 * @return     string
	 */
	public function getBlock3()
	{
		return $this->block3;
	}

	/**
	 * Get the [block4] column value.
	 * 
	 * @return     string
	 */
	public function getBlock4()
	{
		return $this->block4;
	}

	/**
	 * Get the [block5] column value.
	 * 
	 * @return     string
	 */
	public function getBlock5()
	{
		return $this->block5;
	}

	/**
	 * Get the [block6] column value.
	 * 
	 * @return     string
	 */
	public function getBlock6()
	{
		return $this->block6;
	}

	/**
	 * Get the [block7] column value.
	 * 
	 * @return     string
	 */
	public function getBlock7()
	{
		return $this->block7;
	}

	/**
	 * Get the [block8] column value.
	 * 
	 * @return     string
	 */
	public function getBlock8()
	{
		return $this->block8;
	}

	/**
	 * Get the [block9] column value.
	 * 
	 * @return     string
	 */
	public function getBlock9()
	{
		return $this->block9;
	}

	/**
	 * Get the [block10] column value.
	 * 
	 * @return     string
	 */
	public function getBlock10()
	{
		return $this->block10;
	}

	/**
	 * Set the value of [pageid] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setPageID($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->pageid !== $v) {
			$this->pageid = $v;
			$this->modifiedColumns[] = TblpagesPeer::PAGEID;
		}

		return $this;
	} // setPageID()

	/**
	 * Set the value of [domainkey] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setDomainKey($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->domainkey !== $v) {
			$this->domainkey = $v;
			$this->modifiedColumns[] = TblpagesPeer::DOMAINKEY;
		}

		return $this;
	} // setDomainKey()

	/**
	 * Set the value of [pagetitle] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setPageTitle($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pagetitle !== $v) {
			$this->pagetitle = $v;
			$this->modifiedColumns[] = TblpagesPeer::PAGETITLE;
		}

		return $this;
	} // setPageTitle()

	/**
	 * Set the value of [metadesc] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setMetaDesc($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->metadesc !== $v) {
			$this->metadesc = $v;
			$this->modifiedColumns[] = TblpagesPeer::METADESC;
		}

		return $this;
	} // setMetaDesc()

	/**
	 * Set the value of [othertags] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setOtherTags($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->othertags !== $v) {
			$this->othertags = $v;
			$this->modifiedColumns[] = TblpagesPeer::OTHERTAGS;
		}

		return $this;
	} // setOtherTags()

	/**
	 * Set the value of [pagehtml] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setPageHTML($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pagehtml !== $v) {
			$this->pagehtml = $v;
			$this->modifiedColumns[] = TblpagesPeer::PAGEHTML;
		}

		return $this;
	} // setPageHTML()

	/**
	 * Set the value of [pagestatus] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setPageStatus($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->pagestatus !== $v || $this->isNew()) {
			$this->pagestatus = $v;
			$this->modifiedColumns[] = TblpagesPeer::PAGESTATUS;
		}

		return $this;
	} // setPageStatus()

	/**
	 * Sets the value of [createddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setCreatedDate($v)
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

		if ( $this->createddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->createddate !== null && $tmpDt = new DateTime($this->createddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->createddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblpagesPeer::CREATEDDATE;
			}
		} // if either are not null

		return $this;
	} // setCreatedDate()

	/**
	 * Sets the value of [modifieddate] column to a normalized version of the date/time value specified.
	 * 
	 * @param      mixed $v string, integer (timestamp), or DateTime value.  Empty string will
	 *						be treated as NULL for temporal objects.
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setModifiedDate($v)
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

		if ( $this->modifieddate !== null || $dt !== null ) {
			// (nested ifs are a little easier to read in this case)

			$currNorm = ($this->modifieddate !== null && $tmpDt = new DateTime($this->modifieddate)) ? $tmpDt->format('Y-m-d H:i:s') : null;
			$newNorm = ($dt !== null) ? $dt->format('Y-m-d H:i:s') : null;

			if ( ($currNorm !== $newNorm) // normalized values don't match 
					)
			{
				$this->modifieddate = ($dt ? $dt->format('Y-m-d H:i:s') : null);
				$this->modifiedColumns[] = TblpagesPeer::MODIFIEDDATE;
			}
		} // if either are not null

		return $this;
	} // setModifiedDate()

	/**
	 * Set the value of [createdby] column.
	 * 
	 * @param      int $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setCreatedBy($v)
	{
		if ($v !== null) {
			$v = (int) $v;
		}

		if ($this->createdby !== $v) {
			$this->createdby = $v;
			$this->modifiedColumns[] = TblpagesPeer::CREATEDBY;
		}

		return $this;
	} // setCreatedBy()

	/**
	 * Set the value of [layout] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setLayout($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->layout !== $v) {
			$this->layout = $v;
			$this->modifiedColumns[] = TblpagesPeer::LAYOUT;
		}

		return $this;
	} // setLayout()

	/**
	 * Set the value of [headtext1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setHeadText1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->headtext1 !== $v) {
			$this->headtext1 = $v;
			$this->modifiedColumns[] = TblpagesPeer::HEADTEXT1;
		}

		return $this;
	} // setHeadText1()

	/**
	 * Set the value of [headtext2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setHeadText2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->headtext2 !== $v) {
			$this->headtext2 = $v;
			$this->modifiedColumns[] = TblpagesPeer::HEADTEXT2;
		}

		return $this;
	} // setHeadText2()

	/**
	 * Set the value of [headimage] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setHeadImage($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->headimage !== $v) {
			$this->headimage = $v;
			$this->modifiedColumns[] = TblpagesPeer::HEADIMAGE;
		}

		return $this;
	} // setHeadImage()

	/**
	 * Set the value of [rightcontent] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setRightContent($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->rightcontent !== $v) {
			$this->rightcontent = $v;
			$this->modifiedColumns[] = TblpagesPeer::RIGHTCONTENT;
		}

		return $this;
	} // setRightContent()

	/**
	 * Set the value of [block1] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock1($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block1 !== $v) {
			$this->block1 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK1;
		}

		return $this;
	} // setBlock1()

	/**
	 * Set the value of [block2] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock2($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block2 !== $v) {
			$this->block2 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK2;
		}

		return $this;
	} // setBlock2()

	/**
	 * Set the value of [block3] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock3($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block3 !== $v) {
			$this->block3 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK3;
		}

		return $this;
	} // setBlock3()

	/**
	 * Set the value of [block4] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock4($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block4 !== $v) {
			$this->block4 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK4;
		}

		return $this;
	} // setBlock4()

	/**
	 * Set the value of [block5] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock5($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block5 !== $v) {
			$this->block5 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK5;
		}

		return $this;
	} // setBlock5()

	/**
	 * Set the value of [block6] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock6($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block6 !== $v) {
			$this->block6 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK6;
		}

		return $this;
	} // setBlock6()

	/**
	 * Set the value of [block7] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock7($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block7 !== $v) {
			$this->block7 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK7;
		}

		return $this;
	} // setBlock7()

	/**
	 * Set the value of [block8] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock8($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block8 !== $v) {
			$this->block8 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK8;
		}

		return $this;
	} // setBlock8()

	/**
	 * Set the value of [block9] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock9($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block9 !== $v) {
			$this->block9 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK9;
		}

		return $this;
	} // setBlock9()

	/**
	 * Set the value of [block10] column.
	 * 
	 * @param      string $v new value
	 * @return     Tblpages The current object (for fluent API support)
	 */
	public function setBlock10($v)
	{
		if ($v !== null) {
			$v = (string) $v;
		}

		if ($this->block10 !== $v) {
			$this->block10 = $v;
			$this->modifiedColumns[] = TblpagesPeer::BLOCK10;
		}

		return $this;
	} // setBlock10()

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
			if ($this->pagestatus !== '\'Active\'') {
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

			$this->pageid = ($row[$startcol + 0] !== null) ? (int) $row[$startcol + 0] : null;
			$this->domainkey = ($row[$startcol + 1] !== null) ? (string) $row[$startcol + 1] : null;
			$this->pagetitle = ($row[$startcol + 2] !== null) ? (string) $row[$startcol + 2] : null;
			$this->metadesc = ($row[$startcol + 3] !== null) ? (string) $row[$startcol + 3] : null;
			$this->othertags = ($row[$startcol + 4] !== null) ? (string) $row[$startcol + 4] : null;
			$this->pagehtml = ($row[$startcol + 5] !== null) ? (string) $row[$startcol + 5] : null;
			$this->pagestatus = ($row[$startcol + 6] !== null) ? (string) $row[$startcol + 6] : null;
			$this->createddate = ($row[$startcol + 7] !== null) ? (string) $row[$startcol + 7] : null;
			$this->modifieddate = ($row[$startcol + 8] !== null) ? (string) $row[$startcol + 8] : null;
			$this->createdby = ($row[$startcol + 9] !== null) ? (int) $row[$startcol + 9] : null;
			$this->layout = ($row[$startcol + 10] !== null) ? (string) $row[$startcol + 10] : null;
			$this->headtext1 = ($row[$startcol + 11] !== null) ? (string) $row[$startcol + 11] : null;
			$this->headtext2 = ($row[$startcol + 12] !== null) ? (string) $row[$startcol + 12] : null;
			$this->headimage = ($row[$startcol + 13] !== null) ? (string) $row[$startcol + 13] : null;
			$this->rightcontent = ($row[$startcol + 14] !== null) ? (string) $row[$startcol + 14] : null;
			$this->block1 = ($row[$startcol + 15] !== null) ? (string) $row[$startcol + 15] : null;
			$this->block2 = ($row[$startcol + 16] !== null) ? (string) $row[$startcol + 16] : null;
			$this->block3 = ($row[$startcol + 17] !== null) ? (string) $row[$startcol + 17] : null;
			$this->block4 = ($row[$startcol + 18] !== null) ? (string) $row[$startcol + 18] : null;
			$this->block5 = ($row[$startcol + 19] !== null) ? (string) $row[$startcol + 19] : null;
			$this->block6 = ($row[$startcol + 20] !== null) ? (string) $row[$startcol + 20] : null;
			$this->block7 = ($row[$startcol + 21] !== null) ? (string) $row[$startcol + 21] : null;
			$this->block8 = ($row[$startcol + 22] !== null) ? (string) $row[$startcol + 22] : null;
			$this->block9 = ($row[$startcol + 23] !== null) ? (string) $row[$startcol + 23] : null;
			$this->block10 = ($row[$startcol + 24] !== null) ? (string) $row[$startcol + 24] : null;
			$this->resetModified();

			$this->setNew(false);

			if ($rehydrate) {
				$this->ensureConsistency();
			}

			return $startcol + 25; // 25 = TblpagesPeer::NUM_COLUMNS - TblpagesPeer::NUM_LAZY_LOAD_COLUMNS).

		} catch (Exception $e) {
			throw new PropelException("Error populating Tblpages object", $e);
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
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		// We don't need to alter the object instance pool; we're just modifying this instance
		// already in the pool.

		$stmt = TblpagesPeer::doSelectStmt($this->buildPkeyCriteria(), $con);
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
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$con->beginTransaction();
		try {
			$ret = $this->preDelete($con);
			if ($ret) {
				TblpagesQuery::create()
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
			$con = Propel::getConnection(TblpagesPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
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
				TblpagesPeer::addInstanceToPool($this);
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
				$this->modifiedColumns[] = TblpagesPeer::PAGEID;
			}

			// If this object has been modified, then save it to the database.
			if ($this->isModified()) {
				if ($this->isNew()) {
					$criteria = $this->buildCriteria();
					if ($criteria->keyContainsValue(TblpagesPeer::PAGEID) ) {
						throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblpagesPeer::PAGEID.')');
					}

					$pk = BasePeer::doInsert($criteria, $con);
					$affectedRows = 1;
					$this->setPageID($pk);  //[IMV] update autoincrement primary key
					$this->setNew(false);
				} else {
					$affectedRows = TblpagesPeer::doUpdate($this, $con);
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


			if (($retval = TblpagesPeer::doValidate($this, $columns)) !== true) {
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
		$pos = TblpagesPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				return $this->getPageID();
				break;
			case 1:
				return $this->getDomainKey();
				break;
			case 2:
				return $this->getPageTitle();
				break;
			case 3:
				return $this->getMetaDesc();
				break;
			case 4:
				return $this->getOtherTags();
				break;
			case 5:
				return $this->getPageHTML();
				break;
			case 6:
				return $this->getPageStatus();
				break;
			case 7:
				return $this->getCreatedDate();
				break;
			case 8:
				return $this->getModifiedDate();
				break;
			case 9:
				return $this->getCreatedBy();
				break;
			case 10:
				return $this->getLayout();
				break;
			case 11:
				return $this->getHeadText1();
				break;
			case 12:
				return $this->getHeadText2();
				break;
			case 13:
				return $this->getHeadImage();
				break;
			case 14:
				return $this->getRightContent();
				break;
			case 15:
				return $this->getBlock1();
				break;
			case 16:
				return $this->getBlock2();
				break;
			case 17:
				return $this->getBlock3();
				break;
			case 18:
				return $this->getBlock4();
				break;
			case 19:
				return $this->getBlock5();
				break;
			case 20:
				return $this->getBlock6();
				break;
			case 21:
				return $this->getBlock7();
				break;
			case 22:
				return $this->getBlock8();
				break;
			case 23:
				return $this->getBlock9();
				break;
			case 24:
				return $this->getBlock10();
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
		$keys = TblpagesPeer::getFieldNames($keyType);
		$result = array(
			$keys[0] => $this->getPageID(),
			$keys[1] => $this->getDomainKey(),
			$keys[2] => $this->getPageTitle(),
			$keys[3] => $this->getMetaDesc(),
			$keys[4] => $this->getOtherTags(),
			$keys[5] => $this->getPageHTML(),
			$keys[6] => $this->getPageStatus(),
			$keys[7] => $this->getCreatedDate(),
			$keys[8] => $this->getModifiedDate(),
			$keys[9] => $this->getCreatedBy(),
			$keys[10] => $this->getLayout(),
			$keys[11] => $this->getHeadText1(),
			$keys[12] => $this->getHeadText2(),
			$keys[13] => $this->getHeadImage(),
			$keys[14] => $this->getRightContent(),
			$keys[15] => $this->getBlock1(),
			$keys[16] => $this->getBlock2(),
			$keys[17] => $this->getBlock3(),
			$keys[18] => $this->getBlock4(),
			$keys[19] => $this->getBlock5(),
			$keys[20] => $this->getBlock6(),
			$keys[21] => $this->getBlock7(),
			$keys[22] => $this->getBlock8(),
			$keys[23] => $this->getBlock9(),
			$keys[24] => $this->getBlock10(),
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
		$pos = TblpagesPeer::translateFieldName($name, $type, BasePeer::TYPE_NUM);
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
				$this->setPageID($value);
				break;
			case 1:
				$this->setDomainKey($value);
				break;
			case 2:
				$this->setPageTitle($value);
				break;
			case 3:
				$this->setMetaDesc($value);
				break;
			case 4:
				$this->setOtherTags($value);
				break;
			case 5:
				$this->setPageHTML($value);
				break;
			case 6:
				$this->setPageStatus($value);
				break;
			case 7:
				$this->setCreatedDate($value);
				break;
			case 8:
				$this->setModifiedDate($value);
				break;
			case 9:
				$this->setCreatedBy($value);
				break;
			case 10:
				$this->setLayout($value);
				break;
			case 11:
				$this->setHeadText1($value);
				break;
			case 12:
				$this->setHeadText2($value);
				break;
			case 13:
				$this->setHeadImage($value);
				break;
			case 14:
				$this->setRightContent($value);
				break;
			case 15:
				$this->setBlock1($value);
				break;
			case 16:
				$this->setBlock2($value);
				break;
			case 17:
				$this->setBlock3($value);
				break;
			case 18:
				$this->setBlock4($value);
				break;
			case 19:
				$this->setBlock5($value);
				break;
			case 20:
				$this->setBlock6($value);
				break;
			case 21:
				$this->setBlock7($value);
				break;
			case 22:
				$this->setBlock8($value);
				break;
			case 23:
				$this->setBlock9($value);
				break;
			case 24:
				$this->setBlock10($value);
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
		$keys = TblpagesPeer::getFieldNames($keyType);

		if (array_key_exists($keys[0], $arr)) $this->setPageID($arr[$keys[0]]);
		if (array_key_exists($keys[1], $arr)) $this->setDomainKey($arr[$keys[1]]);
		if (array_key_exists($keys[2], $arr)) $this->setPageTitle($arr[$keys[2]]);
		if (array_key_exists($keys[3], $arr)) $this->setMetaDesc($arr[$keys[3]]);
		if (array_key_exists($keys[4], $arr)) $this->setOtherTags($arr[$keys[4]]);
		if (array_key_exists($keys[5], $arr)) $this->setPageHTML($arr[$keys[5]]);
		if (array_key_exists($keys[6], $arr)) $this->setPageStatus($arr[$keys[6]]);
		if (array_key_exists($keys[7], $arr)) $this->setCreatedDate($arr[$keys[7]]);
		if (array_key_exists($keys[8], $arr)) $this->setModifiedDate($arr[$keys[8]]);
		if (array_key_exists($keys[9], $arr)) $this->setCreatedBy($arr[$keys[9]]);
		if (array_key_exists($keys[10], $arr)) $this->setLayout($arr[$keys[10]]);
		if (array_key_exists($keys[11], $arr)) $this->setHeadText1($arr[$keys[11]]);
		if (array_key_exists($keys[12], $arr)) $this->setHeadText2($arr[$keys[12]]);
		if (array_key_exists($keys[13], $arr)) $this->setHeadImage($arr[$keys[13]]);
		if (array_key_exists($keys[14], $arr)) $this->setRightContent($arr[$keys[14]]);
		if (array_key_exists($keys[15], $arr)) $this->setBlock1($arr[$keys[15]]);
		if (array_key_exists($keys[16], $arr)) $this->setBlock2($arr[$keys[16]]);
		if (array_key_exists($keys[17], $arr)) $this->setBlock3($arr[$keys[17]]);
		if (array_key_exists($keys[18], $arr)) $this->setBlock4($arr[$keys[18]]);
		if (array_key_exists($keys[19], $arr)) $this->setBlock5($arr[$keys[19]]);
		if (array_key_exists($keys[20], $arr)) $this->setBlock6($arr[$keys[20]]);
		if (array_key_exists($keys[21], $arr)) $this->setBlock7($arr[$keys[21]]);
		if (array_key_exists($keys[22], $arr)) $this->setBlock8($arr[$keys[22]]);
		if (array_key_exists($keys[23], $arr)) $this->setBlock9($arr[$keys[23]]);
		if (array_key_exists($keys[24], $arr)) $this->setBlock10($arr[$keys[24]]);
	}

	/**
	 * Build a Criteria object containing the values of all modified columns in this object.
	 *
	 * @return     Criteria The Criteria object containing all modified values.
	 */
	public function buildCriteria()
	{
		$criteria = new Criteria(TblpagesPeer::DATABASE_NAME);

		if ($this->isColumnModified(TblpagesPeer::PAGEID)) $criteria->add(TblpagesPeer::PAGEID, $this->pageid);
		if ($this->isColumnModified(TblpagesPeer::DOMAINKEY)) $criteria->add(TblpagesPeer::DOMAINKEY, $this->domainkey);
		if ($this->isColumnModified(TblpagesPeer::PAGETITLE)) $criteria->add(TblpagesPeer::PAGETITLE, $this->pagetitle);
		if ($this->isColumnModified(TblpagesPeer::METADESC)) $criteria->add(TblpagesPeer::METADESC, $this->metadesc);
		if ($this->isColumnModified(TblpagesPeer::OTHERTAGS)) $criteria->add(TblpagesPeer::OTHERTAGS, $this->othertags);
		if ($this->isColumnModified(TblpagesPeer::PAGEHTML)) $criteria->add(TblpagesPeer::PAGEHTML, $this->pagehtml);
		if ($this->isColumnModified(TblpagesPeer::PAGESTATUS)) $criteria->add(TblpagesPeer::PAGESTATUS, $this->pagestatus);
		if ($this->isColumnModified(TblpagesPeer::CREATEDDATE)) $criteria->add(TblpagesPeer::CREATEDDATE, $this->createddate);
		if ($this->isColumnModified(TblpagesPeer::MODIFIEDDATE)) $criteria->add(TblpagesPeer::MODIFIEDDATE, $this->modifieddate);
		if ($this->isColumnModified(TblpagesPeer::CREATEDBY)) $criteria->add(TblpagesPeer::CREATEDBY, $this->createdby);
		if ($this->isColumnModified(TblpagesPeer::LAYOUT)) $criteria->add(TblpagesPeer::LAYOUT, $this->layout);
		if ($this->isColumnModified(TblpagesPeer::HEADTEXT1)) $criteria->add(TblpagesPeer::HEADTEXT1, $this->headtext1);
		if ($this->isColumnModified(TblpagesPeer::HEADTEXT2)) $criteria->add(TblpagesPeer::HEADTEXT2, $this->headtext2);
		if ($this->isColumnModified(TblpagesPeer::HEADIMAGE)) $criteria->add(TblpagesPeer::HEADIMAGE, $this->headimage);
		if ($this->isColumnModified(TblpagesPeer::RIGHTCONTENT)) $criteria->add(TblpagesPeer::RIGHTCONTENT, $this->rightcontent);
		if ($this->isColumnModified(TblpagesPeer::BLOCK1)) $criteria->add(TblpagesPeer::BLOCK1, $this->block1);
		if ($this->isColumnModified(TblpagesPeer::BLOCK2)) $criteria->add(TblpagesPeer::BLOCK2, $this->block2);
		if ($this->isColumnModified(TblpagesPeer::BLOCK3)) $criteria->add(TblpagesPeer::BLOCK3, $this->block3);
		if ($this->isColumnModified(TblpagesPeer::BLOCK4)) $criteria->add(TblpagesPeer::BLOCK4, $this->block4);
		if ($this->isColumnModified(TblpagesPeer::BLOCK5)) $criteria->add(TblpagesPeer::BLOCK5, $this->block5);
		if ($this->isColumnModified(TblpagesPeer::BLOCK6)) $criteria->add(TblpagesPeer::BLOCK6, $this->block6);
		if ($this->isColumnModified(TblpagesPeer::BLOCK7)) $criteria->add(TblpagesPeer::BLOCK7, $this->block7);
		if ($this->isColumnModified(TblpagesPeer::BLOCK8)) $criteria->add(TblpagesPeer::BLOCK8, $this->block8);
		if ($this->isColumnModified(TblpagesPeer::BLOCK9)) $criteria->add(TblpagesPeer::BLOCK9, $this->block9);
		if ($this->isColumnModified(TblpagesPeer::BLOCK10)) $criteria->add(TblpagesPeer::BLOCK10, $this->block10);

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
		$criteria = new Criteria(TblpagesPeer::DATABASE_NAME);
		$criteria->add(TblpagesPeer::PAGEID, $this->pageid);

		return $criteria;
	}

	/**
	 * Returns the primary key for this object (row).
	 * @return     int
	 */
	public function getPrimaryKey()
	{
		return $this->getPageID();
	}

	/**
	 * Generic method to set the primary key (pageid column).
	 *
	 * @param      int $key Primary key.
	 * @return     void
	 */
	public function setPrimaryKey($key)
	{
		$this->setPageID($key);
	}

	/**
	 * Returns true if the primary key for this object is null.
	 * @return     boolean
	 */
	public function isPrimaryKeyNull()
	{
		return null === $this->getPageID();
	}

	/**
	 * Sets contents of passed object to values from current object.
	 *
	 * If desired, this method can also make copies of all associated (fkey referrers)
	 * objects.
	 *
	 * @param      object $copyObj An object of Tblpages (or compatible) type.
	 * @param      boolean $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
	 * @throws     PropelException
	 */
	public function copyInto($copyObj, $deepCopy = false)
	{
		$copyObj->setDomainKey($this->domainkey);
		$copyObj->setPageTitle($this->pagetitle);
		$copyObj->setMetaDesc($this->metadesc);
		$copyObj->setOtherTags($this->othertags);
		$copyObj->setPageHTML($this->pagehtml);
		$copyObj->setPageStatus($this->pagestatus);
		$copyObj->setCreatedDate($this->createddate);
		$copyObj->setModifiedDate($this->modifieddate);
		$copyObj->setCreatedBy($this->createdby);
		$copyObj->setLayout($this->layout);
		$copyObj->setHeadText1($this->headtext1);
		$copyObj->setHeadText2($this->headtext2);
		$copyObj->setHeadImage($this->headimage);
		$copyObj->setRightContent($this->rightcontent);
		$copyObj->setBlock1($this->block1);
		$copyObj->setBlock2($this->block2);
		$copyObj->setBlock3($this->block3);
		$copyObj->setBlock4($this->block4);
		$copyObj->setBlock5($this->block5);
		$copyObj->setBlock6($this->block6);
		$copyObj->setBlock7($this->block7);
		$copyObj->setBlock8($this->block8);
		$copyObj->setBlock9($this->block9);
		$copyObj->setBlock10($this->block10);

		$copyObj->setNew(true);
		$copyObj->setPageID(NULL); // this is a auto-increment column, so set to default value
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
	 * @return     Tblpages Clone of current object.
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
	 * @return     TblpagesPeer
	 */
	public function getPeer()
	{
		if (self::$peer === null) {
			self::$peer = new TblpagesPeer();
		}
		return self::$peer;
	}

	/**
	 * Clears the current object and sets all attributes to their default values
	 */
	public function clear()
	{
		$this->pageid = null;
		$this->domainkey = null;
		$this->pagetitle = null;
		$this->metadesc = null;
		$this->othertags = null;
		$this->pagehtml = null;
		$this->pagestatus = null;
		$this->createddate = null;
		$this->modifieddate = null;
		$this->createdby = null;
		$this->layout = null;
		$this->headtext1 = null;
		$this->headtext2 = null;
		$this->headimage = null;
		$this->rightcontent = null;
		$this->block1 = null;
		$this->block2 = null;
		$this->block3 = null;
		$this->block4 = null;
		$this->block5 = null;
		$this->block6 = null;
		$this->block7 = null;
		$this->block8 = null;
		$this->block9 = null;
		$this->block10 = null;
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

} // BaseTblpages
