<?php


/**
 * Base class that represents a query for the 'tblAdRegions' table.
 *
 * 
 *
 * @method     TbladregionsQuery orderByAdRegionID($order = Criteria::ASC) Order by the AdRegionID column
 * @method     TbladregionsQuery orderByAdID($order = Criteria::ASC) Order by the AdID column
 * @method     TbladregionsQuery orderByRegionID($order = Criteria::ASC) Order by the RegionID column
 *
 * @method     TbladregionsQuery groupByAdRegionID() Group by the AdRegionID column
 * @method     TbladregionsQuery groupByAdID() Group by the AdID column
 * @method     TbladregionsQuery groupByRegionID() Group by the RegionID column
 *
 * @method     TbladregionsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbladregionsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbladregionsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbladregions findOne(PropelPDO $con = null) Return the first Tbladregions matching the query
 * @method     Tbladregions findOneOrCreate(PropelPDO $con = null) Return the first Tbladregions matching the query, or a new Tbladregions object populated from the query conditions when no match is found
 *
 * @method     Tbladregions findOneByAdRegionID(int $AdRegionID) Return the first Tbladregions filtered by the AdRegionID column
 * @method     Tbladregions findOneByAdID(int $AdID) Return the first Tbladregions filtered by the AdID column
 * @method     Tbladregions findOneByRegionID(int $RegionID) Return the first Tbladregions filtered by the RegionID column
 *
 * @method     array findByAdRegionID(int $AdRegionID) Return Tbladregions objects filtered by the AdRegionID column
 * @method     array findByAdID(int $AdID) Return Tbladregions objects filtered by the AdID column
 * @method     array findByRegionID(int $RegionID) Return Tbladregions objects filtered by the RegionID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbladregionsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbladregionsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbladregions', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbladregionsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbladregionsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbladregionsQuery) {
			return $criteria;
		}
		$query = new TbladregionsQuery();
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
	 * @return    Tbladregions|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbladregionsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TbladregionsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbladregionsPeer::ADREGIONID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbladregionsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbladregionsPeer::ADREGIONID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the AdRegionID column
	 * 
	 * @param     int|array $adRegionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladregionsQuery The current query, for fluid interface
	 */
	public function filterByAdRegionID($adRegionID = null, $comparison = null)
	{
		if (is_array($adRegionID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbladregionsPeer::ADREGIONID, $adRegionID, $comparison);
	}

	/**
	 * Filter the query on the AdID column
	 * 
	 * @param     int|array $adID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladregionsQuery The current query, for fluid interface
	 */
	public function filterByAdID($adID = null, $comparison = null)
	{
		if (is_array($adID)) {
			$useMinMax = false;
			if (isset($adID['min'])) {
				$this->addUsingAlias(TbladregionsPeer::ADID, $adID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($adID['max'])) {
				$this->addUsingAlias(TbladregionsPeer::ADID, $adID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladregionsPeer::ADID, $adID, $comparison);
	}

	/**
	 * Filter the query on the RegionID column
	 * 
	 * @param     int|array $regionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladregionsQuery The current query, for fluid interface
	 */
	public function filterByRegionID($regionID = null, $comparison = null)
	{
		if (is_array($regionID)) {
			$useMinMax = false;
			if (isset($regionID['min'])) {
				$this->addUsingAlias(TbladregionsPeer::REGIONID, $regionID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($regionID['max'])) {
				$this->addUsingAlias(TbladregionsPeer::REGIONID, $regionID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladregionsPeer::REGIONID, $regionID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbladregions $tbladregions Object to remove from the list of results
	 *
	 * @return    TbladregionsQuery The current query, for fluid interface
	 */
	public function prune($tbladregions = null)
	{
		if ($tbladregions) {
			$this->addUsingAlias(TbladregionsPeer::ADREGIONID, $tbladregions->getAdRegionID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbladregionsQuery
