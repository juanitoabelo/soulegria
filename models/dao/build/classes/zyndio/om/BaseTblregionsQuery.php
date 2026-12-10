<?php


/**
 * Base class that represents a query for the 'tblRegions' table.
 *
 * 
 *
 * @method     TblregionsQuery orderByRegionID($order = Criteria::ASC) Order by the RegionID column
 * @method     TblregionsQuery orderByRegionState($order = Criteria::ASC) Order by the RegionState column
 * @method     TblregionsQuery orderByRegionCity($order = Criteria::ASC) Order by the RegionCity column
 * @method     TblregionsQuery orderByRegionCode($order = Criteria::ASC) Order by the RegionCode column
 * @method     TblregionsQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 * @method     TblregionsQuery orderByCustom1($order = Criteria::ASC) Order by the Custom1 column
 * @method     TblregionsQuery orderByCustom2($order = Criteria::ASC) Order by the Custom2 column
 * @method     TblregionsQuery orderByPriority($order = Criteria::ASC) Order by the Priority column
 * @method     TblregionsQuery orderByRegionStatePart($order = Criteria::ASC) Order by the RegionStatePart column
 * @method     TblregionsQuery orderByZipCode($order = Criteria::ASC) Order by the ZipCode column
 *
 * @method     TblregionsQuery groupByRegionID() Group by the RegionID column
 * @method     TblregionsQuery groupByRegionState() Group by the RegionState column
 * @method     TblregionsQuery groupByRegionCity() Group by the RegionCity column
 * @method     TblregionsQuery groupByRegionCode() Group by the RegionCode column
 * @method     TblregionsQuery groupByDomainKey() Group by the DomainKey column
 * @method     TblregionsQuery groupByCustom1() Group by the Custom1 column
 * @method     TblregionsQuery groupByCustom2() Group by the Custom2 column
 * @method     TblregionsQuery groupByPriority() Group by the Priority column
 * @method     TblregionsQuery groupByRegionStatePart() Group by the RegionStatePart column
 * @method     TblregionsQuery groupByZipCode() Group by the ZipCode column
 *
 * @method     TblregionsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblregionsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblregionsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblregions findOne(PropelPDO $con = null) Return the first Tblregions matching the query
 * @method     Tblregions findOneOrCreate(PropelPDO $con = null) Return the first Tblregions matching the query, or a new Tblregions object populated from the query conditions when no match is found
 *
 * @method     Tblregions findOneByRegionID(int $RegionID) Return the first Tblregions filtered by the RegionID column
 * @method     Tblregions findOneByRegionState(string $RegionState) Return the first Tblregions filtered by the RegionState column
 * @method     Tblregions findOneByRegionCity(string $RegionCity) Return the first Tblregions filtered by the RegionCity column
 * @method     Tblregions findOneByRegionCode(string $RegionCode) Return the first Tblregions filtered by the RegionCode column
 * @method     Tblregions findOneByDomainKey(string $DomainKey) Return the first Tblregions filtered by the DomainKey column
 * @method     Tblregions findOneByCustom1(string $Custom1) Return the first Tblregions filtered by the Custom1 column
 * @method     Tblregions findOneByCustom2(string $Custom2) Return the first Tblregions filtered by the Custom2 column
 * @method     Tblregions findOneByPriority(int $Priority) Return the first Tblregions filtered by the Priority column
 * @method     Tblregions findOneByRegionStatePart(string $RegionStatePart) Return the first Tblregions filtered by the RegionStatePart column
 * @method     Tblregions findOneByZipCode(string $ZipCode) Return the first Tblregions filtered by the ZipCode column
 *
 * @method     array findByRegionID(int $RegionID) Return Tblregions objects filtered by the RegionID column
 * @method     array findByRegionState(string $RegionState) Return Tblregions objects filtered by the RegionState column
 * @method     array findByRegionCity(string $RegionCity) Return Tblregions objects filtered by the RegionCity column
 * @method     array findByRegionCode(string $RegionCode) Return Tblregions objects filtered by the RegionCode column
 * @method     array findByDomainKey(string $DomainKey) Return Tblregions objects filtered by the DomainKey column
 * @method     array findByCustom1(string $Custom1) Return Tblregions objects filtered by the Custom1 column
 * @method     array findByCustom2(string $Custom2) Return Tblregions objects filtered by the Custom2 column
 * @method     array findByPriority(int $Priority) Return Tblregions objects filtered by the Priority column
 * @method     array findByRegionStatePart(string $RegionStatePart) Return Tblregions objects filtered by the RegionStatePart column
 * @method     array findByZipCode(string $ZipCode) Return Tblregions objects filtered by the ZipCode column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblregionsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblregionsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblregions', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblregionsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblregionsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblregionsQuery) {
			return $criteria;
		}
		$query = new TblregionsQuery();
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
	 * @return    Tblregions|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblregionsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblregionsPeer::REGIONID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblregionsPeer::REGIONID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the RegionID column
	 * 
	 * @param     int|array $regionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByRegionID($regionID = null, $comparison = null)
	{
		if (is_array($regionID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblregionsPeer::REGIONID, $regionID, $comparison);
	}

	/**
	 * Filter the query on the RegionState column
	 * 
	 * @param     string $regionState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblregionsPeer::REGIONSTATE, $regionState, $comparison);
	}

	/**
	 * Filter the query on the RegionCity column
	 * 
	 * @param     string $regionCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByRegionCity($regionCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($regionCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $regionCity)) {
				$regionCity = str_replace('*', '%', $regionCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblregionsPeer::REGIONCITY, $regionCity, $comparison);
	}

	/**
	 * Filter the query on the RegionCode column
	 * 
	 * @param     string $regionCode The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByRegionCode($regionCode = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($regionCode)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $regionCode)) {
				$regionCode = str_replace('*', '%', $regionCode);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblregionsPeer::REGIONCODE, $regionCode, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByDomainKey($domainKey = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($domainKey)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $domainKey)) {
				$domainKey = str_replace('*', '%', $domainKey);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblregionsPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Filter the query on the Custom1 column
	 * 
	 * @param     string $custom1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByCustom1($custom1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($custom1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $custom1)) {
				$custom1 = str_replace('*', '%', $custom1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblregionsPeer::CUSTOM1, $custom1, $comparison);
	}

	/**
	 * Filter the query on the Custom2 column
	 * 
	 * @param     string $custom2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByCustom2($custom2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($custom2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $custom2)) {
				$custom2 = str_replace('*', '%', $custom2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblregionsPeer::CUSTOM2, $custom2, $comparison);
	}

	/**
	 * Filter the query on the Priority column
	 * 
	 * @param     int|array $priority The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByPriority($priority = null, $comparison = null)
	{
		if (is_array($priority)) {
			$useMinMax = false;
			if (isset($priority['min'])) {
				$this->addUsingAlias(TblregionsPeer::PRIORITY, $priority['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($priority['max'])) {
				$this->addUsingAlias(TblregionsPeer::PRIORITY, $priority['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblregionsPeer::PRIORITY, $priority, $comparison);
	}

	/**
	 * Filter the query on the RegionStatePart column
	 * 
	 * @param     string $regionStatePart The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblregionsPeer::REGIONSTATEPART, $regionStatePart, $comparison);
	}

	/**
	 * Filter the query on the ZipCode column
	 * 
	 * @param     string $zipCode The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function filterByZipCode($zipCode = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($zipCode)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $zipCode)) {
				$zipCode = str_replace('*', '%', $zipCode);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblregionsPeer::ZIPCODE, $zipCode, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblregions $tblregions Object to remove from the list of results
	 *
	 * @return    TblregionsQuery The current query, for fluid interface
	 */
	public function prune($tblregions = null)
	{
		if ($tblregions) {
			$this->addUsingAlias(TblregionsPeer::REGIONID, $tblregions->getRegionID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblregionsQuery
