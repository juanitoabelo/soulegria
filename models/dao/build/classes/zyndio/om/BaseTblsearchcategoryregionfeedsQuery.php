<?php


/**
 * Base class that represents a query for the 'tblSearchCategoryRegionFeeds' table.
 *
 * 
 *
 * @method     TblsearchcategoryregionfeedsQuery orderByCategoryRegionFeedID($order = Criteria::ASC) Order by the CategoryRegionFeedID column
 * @method     TblsearchcategoryregionfeedsQuery orderBySearchCategoryID($order = Criteria::ASC) Order by the SearchCategoryID column
 * @method     TblsearchcategoryregionfeedsQuery orderByRegionState($order = Criteria::ASC) Order by the RegionState column
 * @method     TblsearchcategoryregionfeedsQuery orderByRegionStatePart($order = Criteria::ASC) Order by the RegionStatePart column
 * @method     TblsearchcategoryregionfeedsQuery orderByFeedID($order = Criteria::ASC) Order by the FeedID column
 *
 * @method     TblsearchcategoryregionfeedsQuery groupByCategoryRegionFeedID() Group by the CategoryRegionFeedID column
 * @method     TblsearchcategoryregionfeedsQuery groupBySearchCategoryID() Group by the SearchCategoryID column
 * @method     TblsearchcategoryregionfeedsQuery groupByRegionState() Group by the RegionState column
 * @method     TblsearchcategoryregionfeedsQuery groupByRegionStatePart() Group by the RegionStatePart column
 * @method     TblsearchcategoryregionfeedsQuery groupByFeedID() Group by the FeedID column
 *
 * @method     TblsearchcategoryregionfeedsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchcategoryregionfeedsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchcategoryregionfeedsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchcategoryregionfeeds findOne(PropelPDO $con = null) Return the first Tblsearchcategoryregionfeeds matching the query
 * @method     Tblsearchcategoryregionfeeds findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchcategoryregionfeeds matching the query, or a new Tblsearchcategoryregionfeeds object populated from the query conditions when no match is found
 *
 * @method     Tblsearchcategoryregionfeeds findOneByCategoryRegionFeedID(int $CategoryRegionFeedID) Return the first Tblsearchcategoryregionfeeds filtered by the CategoryRegionFeedID column
 * @method     Tblsearchcategoryregionfeeds findOneBySearchCategoryID(int $SearchCategoryID) Return the first Tblsearchcategoryregionfeeds filtered by the SearchCategoryID column
 * @method     Tblsearchcategoryregionfeeds findOneByRegionState(string $RegionState) Return the first Tblsearchcategoryregionfeeds filtered by the RegionState column
 * @method     Tblsearchcategoryregionfeeds findOneByRegionStatePart(string $RegionStatePart) Return the first Tblsearchcategoryregionfeeds filtered by the RegionStatePart column
 * @method     Tblsearchcategoryregionfeeds findOneByFeedID(int $FeedID) Return the first Tblsearchcategoryregionfeeds filtered by the FeedID column
 *
 * @method     array findByCategoryRegionFeedID(int $CategoryRegionFeedID) Return Tblsearchcategoryregionfeeds objects filtered by the CategoryRegionFeedID column
 * @method     array findBySearchCategoryID(int $SearchCategoryID) Return Tblsearchcategoryregionfeeds objects filtered by the SearchCategoryID column
 * @method     array findByRegionState(string $RegionState) Return Tblsearchcategoryregionfeeds objects filtered by the RegionState column
 * @method     array findByRegionStatePart(string $RegionStatePart) Return Tblsearchcategoryregionfeeds objects filtered by the RegionStatePart column
 * @method     array findByFeedID(int $FeedID) Return Tblsearchcategoryregionfeeds objects filtered by the FeedID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchcategoryregionfeedsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchcategoryregionfeedsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchcategoryregionfeeds', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchcategoryregionfeedsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchcategoryregionfeedsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchcategoryregionfeedsQuery) {
			return $criteria;
		}
		$query = new TblsearchcategoryregionfeedsQuery();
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
	 * @return    Tblsearchcategoryregionfeeds|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchcategoryregionfeedsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchcategoryregionfeedsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchcategoryregionfeedsPeer::CATEGORYREGIONFEEDID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchcategoryregionfeedsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchcategoryregionfeedsPeer::CATEGORYREGIONFEEDID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the CategoryRegionFeedID column
	 * 
	 * @param     int|array $categoryRegionFeedID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregionfeedsQuery The current query, for fluid interface
	 */
	public function filterByCategoryRegionFeedID($categoryRegionFeedID = null, $comparison = null)
	{
		if (is_array($categoryRegionFeedID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchcategoryregionfeedsPeer::CATEGORYREGIONFEEDID, $categoryRegionFeedID, $comparison);
	}

	/**
	 * Filter the query on the SearchCategoryID column
	 * 
	 * @param     int|array $searchCategoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregionfeedsQuery The current query, for fluid interface
	 */
	public function filterBySearchCategoryID($searchCategoryID = null, $comparison = null)
	{
		if (is_array($searchCategoryID)) {
			$useMinMax = false;
			if (isset($searchCategoryID['min'])) {
				$this->addUsingAlias(TblsearchcategoryregionfeedsPeer::SEARCHCATEGORYID, $searchCategoryID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchCategoryID['max'])) {
				$this->addUsingAlias(TblsearchcategoryregionfeedsPeer::SEARCHCATEGORYID, $searchCategoryID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryregionfeedsPeer::SEARCHCATEGORYID, $searchCategoryID, $comparison);
	}

	/**
	 * Filter the query on the RegionState column
	 * 
	 * @param     string $regionState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregionfeedsQuery The current query, for fluid interface
	 */
	public function filterByRegionState($regionState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($regionState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $regionState)) {
				$regionState = str_replace('*', '%', $regionState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryregionfeedsPeer::REGIONSTATE, $regionState, $comparison);
	}

	/**
	 * Filter the query on the RegionStatePart column
	 * 
	 * @param     string $regionStatePart The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregionfeedsQuery The current query, for fluid interface
	 */
	public function filterByRegionStatePart($regionStatePart = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($regionStatePart)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $regionStatePart)) {
				$regionStatePart = str_replace('*', '%', $regionStatePart);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryregionfeedsPeer::REGIONSTATEPART, $regionStatePart, $comparison);
	}

	/**
	 * Filter the query on the FeedID column
	 * 
	 * @param     int|array $feedID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregionfeedsQuery The current query, for fluid interface
	 */
	public function filterByFeedID($feedID = null, $comparison = null)
	{
		if (is_array($feedID)) {
			$useMinMax = false;
			if (isset($feedID['min'])) {
				$this->addUsingAlias(TblsearchcategoryregionfeedsPeer::FEEDID, $feedID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($feedID['max'])) {
				$this->addUsingAlias(TblsearchcategoryregionfeedsPeer::FEEDID, $feedID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryregionfeedsPeer::FEEDID, $feedID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchcategoryregionfeeds $tblsearchcategoryregionfeeds Object to remove from the list of results
	 *
	 * @return    TblsearchcategoryregionfeedsQuery The current query, for fluid interface
	 */
	public function prune($tblsearchcategoryregionfeeds = null)
	{
		if ($tblsearchcategoryregionfeeds) {
			$this->addUsingAlias(TblsearchcategoryregionfeedsPeer::CATEGORYREGIONFEEDID, $tblsearchcategoryregionfeeds->getCategoryRegionFeedID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchcategoryregionfeedsQuery
