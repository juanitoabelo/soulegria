<?php


/**
 * Base class that represents a query for the 'tblSearchListingRegion' table.
 *
 * 
 *
 * @method     TblsearchlistingregionQuery orderBySearchListingRegionID($order = Criteria::ASC) Order by the SearchListingRegionID column
 * @method     TblsearchlistingregionQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearchlistingregionQuery orderByRegionID($order = Criteria::ASC) Order by the RegionID column
 *
 * @method     TblsearchlistingregionQuery groupBySearchListingRegionID() Group by the SearchListingRegionID column
 * @method     TblsearchlistingregionQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearchlistingregionQuery groupByRegionID() Group by the RegionID column
 *
 * @method     TblsearchlistingregionQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistingregionQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistingregionQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlistingregion findOne(PropelPDO $con = null) Return the first Tblsearchlistingregion matching the query
 * @method     Tblsearchlistingregion findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlistingregion matching the query, or a new Tblsearchlistingregion object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlistingregion findOneBySearchListingRegionID(int $SearchListingRegionID) Return the first Tblsearchlistingregion filtered by the SearchListingRegionID column
 * @method     Tblsearchlistingregion findOneBySearchListingID(int $SearchListingID) Return the first Tblsearchlistingregion filtered by the SearchListingID column
 * @method     Tblsearchlistingregion findOneByRegionID(int $RegionID) Return the first Tblsearchlistingregion filtered by the RegionID column
 *
 * @method     array findBySearchListingRegionID(int $SearchListingRegionID) Return Tblsearchlistingregion objects filtered by the SearchListingRegionID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearchlistingregion objects filtered by the SearchListingID column
 * @method     array findByRegionID(int $RegionID) Return Tblsearchlistingregion objects filtered by the RegionID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingregionQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistingregionQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlistingregion', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistingregionQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistingregionQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistingregionQuery) {
			return $criteria;
		}
		$query = new TblsearchlistingregionQuery();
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
	 * @return    Tblsearchlistingregion|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistingregionPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistingregionQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistingregionPeer::SEARCHLISTINGREGIONID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistingregionQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistingregionPeer::SEARCHLISTINGREGIONID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SearchListingRegionID column
	 * 
	 * @param     int|array $searchListingRegionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingregionQuery The current query, for fluid interface
	 */
	public function filterBySearchListingRegionID($searchListingRegionID = null, $comparison = null)
	{
		if (is_array($searchListingRegionID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistingregionPeer::SEARCHLISTINGREGIONID, $searchListingRegionID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingregionQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblsearchlistingregionPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblsearchlistingregionPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingregionPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the RegionID column
	 * 
	 * @param     int|array $regionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingregionQuery The current query, for fluid interface
	 */
	public function filterByRegionID($regionID = null, $comparison = null)
	{
		if (is_array($regionID)) {
			$useMinMax = false;
			if (isset($regionID['min'])) {
				$this->addUsingAlias(TblsearchlistingregionPeer::REGIONID, $regionID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($regionID['max'])) {
				$this->addUsingAlias(TblsearchlistingregionPeer::REGIONID, $regionID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingregionPeer::REGIONID, $regionID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlistingregion $tblsearchlistingregion Object to remove from the list of results
	 *
	 * @return    TblsearchlistingregionQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlistingregion = null)
	{
		if ($tblsearchlistingregion) {
			$this->addUsingAlias(TblsearchlistingregionPeer::SEARCHLISTINGREGIONID, $tblsearchlistingregion->getSearchListingRegionID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistingregionQuery
