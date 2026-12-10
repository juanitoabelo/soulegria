<?php


/**
 * Base class that represents a query for the 'tblAdSlots' table.
 *
 * 
 *
 * @method     TbladslotsQuery orderByAdSlotID($order = Criteria::ASC) Order by the AdSlotID column
 * @method     TbladslotsQuery orderBySlotName($order = Criteria::ASC) Order by the SlotName column
 * @method     TbladslotsQuery orderBySlotWidth($order = Criteria::ASC) Order by the SlotWidth column
 * @method     TbladslotsQuery orderBySlotHeight($order = Criteria::ASC) Order by the SlotHeight column
 * @method     TbladslotsQuery orderByIsPremiumListing($order = Criteria::ASC) Order by the IsPremiumListing column
 *
 * @method     TbladslotsQuery groupByAdSlotID() Group by the AdSlotID column
 * @method     TbladslotsQuery groupBySlotName() Group by the SlotName column
 * @method     TbladslotsQuery groupBySlotWidth() Group by the SlotWidth column
 * @method     TbladslotsQuery groupBySlotHeight() Group by the SlotHeight column
 * @method     TbladslotsQuery groupByIsPremiumListing() Group by the IsPremiumListing column
 *
 * @method     TbladslotsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbladslotsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbladslotsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbladslots findOne(PropelPDO $con = null) Return the first Tbladslots matching the query
 * @method     Tbladslots findOneOrCreate(PropelPDO $con = null) Return the first Tbladslots matching the query, or a new Tbladslots object populated from the query conditions when no match is found
 *
 * @method     Tbladslots findOneByAdSlotID(int $AdSlotID) Return the first Tbladslots filtered by the AdSlotID column
 * @method     Tbladslots findOneBySlotName(string $SlotName) Return the first Tbladslots filtered by the SlotName column
 * @method     Tbladslots findOneBySlotWidth(int $SlotWidth) Return the first Tbladslots filtered by the SlotWidth column
 * @method     Tbladslots findOneBySlotHeight(int $SlotHeight) Return the first Tbladslots filtered by the SlotHeight column
 * @method     Tbladslots findOneByIsPremiumListing(int $IsPremiumListing) Return the first Tbladslots filtered by the IsPremiumListing column
 *
 * @method     array findByAdSlotID(int $AdSlotID) Return Tbladslots objects filtered by the AdSlotID column
 * @method     array findBySlotName(string $SlotName) Return Tbladslots objects filtered by the SlotName column
 * @method     array findBySlotWidth(int $SlotWidth) Return Tbladslots objects filtered by the SlotWidth column
 * @method     array findBySlotHeight(int $SlotHeight) Return Tbladslots objects filtered by the SlotHeight column
 * @method     array findByIsPremiumListing(int $IsPremiumListing) Return Tbladslots objects filtered by the IsPremiumListing column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbladslotsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbladslotsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbladslots', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbladslotsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbladslotsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbladslotsQuery) {
			return $criteria;
		}
		$query = new TbladslotsQuery();
		if (null !== $modelAlias) {
			$query->setModelAlias($modelAlias);
		}
		if ($criteria instanceof Criteria) {
			$query->mergeWith($criteria);
		}
		return $query;
	}

	/**
	 * Find object by primary key
	 * Use instance pooling to avoid a database query if the object exists
	 * <code>
	 * $obj  = $c->findPk(12, $con);
	 * </code>
	 * @param     mixed $key Primary key to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    Tbladslots|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbladslotsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
			// the object is alredy in the instance pool
			return $obj;
		} else {
			// the object has not been requested yet, or the formatter is not an object formatter
			$criteria = $this->isKeepQuery() ? clone $this : $this;
			$stmt = $criteria
				->filterByPrimaryKey($key)
				->getSelectStatement($con);
			return $criteria->getFormatter()->init($criteria)->formatOne($stmt);
		}
	}

	/**
	 * Find objects by primary key
	 * <code>
	 * $objs = $c->findPks(array(12, 56, 832), $con);
	 * </code>
	 * @param     array $keys Primary keys to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    PropelObjectCollection|array|mixed the list of results, formatted by the current formatter
	 */
	public function findPks($keys, $con = null)
	{	
		$criteria = $this->isKeepQuery() ? clone $this : $this;
		return $this
			->filterByPrimaryKeys($keys)
			->find($con);
	}

	/**
	 * Filter the query by primary key
	 *
	 * @param     mixed $key Primary key to use for the query
	 *
	 * @return    TbladslotsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbladslotsPeer::ADSLOTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbladslotsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbladslotsPeer::ADSLOTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the AdSlotID column
	 * 
	 * @param     int|array $adSlotID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladslotsQuery The current query, for fluid interface
	 */
	public function filterByAdSlotID($adSlotID = null, $comparison = null)
	{
		if (is_array($adSlotID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbladslotsPeer::ADSLOTID, $adSlotID, $comparison);
	}

	/**
	 * Filter the query on the SlotName column
	 * 
	 * @param     string $slotName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladslotsQuery The current query, for fluid interface
	 */
	public function filterBySlotName($slotName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($slotName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $slotName)) {
				$slotName = str_replace('*', '%', $slotName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbladslotsPeer::SLOTNAME, $slotName, $comparison);
	}

	/**
	 * Filter the query on the SlotWidth column
	 * 
	 * @param     int|array $slotWidth The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladslotsQuery The current query, for fluid interface
	 */
	public function filterBySlotWidth($slotWidth = null, $comparison = null)
	{
		if (is_array($slotWidth)) {
			$useMinMax = false;
			if (isset($slotWidth['min'])) {
				$this->addUsingAlias(TbladslotsPeer::SLOTWIDTH, $slotWidth['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($slotWidth['max'])) {
				$this->addUsingAlias(TbladslotsPeer::SLOTWIDTH, $slotWidth['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladslotsPeer::SLOTWIDTH, $slotWidth, $comparison);
	}

	/**
	 * Filter the query on the SlotHeight column
	 * 
	 * @param     int|array $slotHeight The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladslotsQuery The current query, for fluid interface
	 */
	public function filterBySlotHeight($slotHeight = null, $comparison = null)
	{
		if (is_array($slotHeight)) {
			$useMinMax = false;
			if (isset($slotHeight['min'])) {
				$this->addUsingAlias(TbladslotsPeer::SLOTHEIGHT, $slotHeight['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($slotHeight['max'])) {
				$this->addUsingAlias(TbladslotsPeer::SLOTHEIGHT, $slotHeight['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladslotsPeer::SLOTHEIGHT, $slotHeight, $comparison);
	}

	/**
	 * Filter the query on the IsPremiumListing column
	 * 
	 * @param     int|array $isPremiumListing The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladslotsQuery The current query, for fluid interface
	 */
	public function filterByIsPremiumListing($isPremiumListing = null, $comparison = null)
	{
		if (is_array($isPremiumListing)) {
			$useMinMax = false;
			if (isset($isPremiumListing['min'])) {
				$this->addUsingAlias(TbladslotsPeer::ISPREMIUMLISTING, $isPremiumListing['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isPremiumListing['max'])) {
				$this->addUsingAlias(TbladslotsPeer::ISPREMIUMLISTING, $isPremiumListing['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladslotsPeer::ISPREMIUMLISTING, $isPremiumListing, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbladslots $tbladslots Object to remove from the list of results
	 *
	 * @return    TbladslotsQuery The current query, for fluid interface
	 */
	public function prune($tbladslots = null)
	{
		if ($tbladslots) {
			$this->addUsingAlias(TbladslotsPeer::ADSLOTID, $tbladslots->getAdSlotID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbladslotsQuery
