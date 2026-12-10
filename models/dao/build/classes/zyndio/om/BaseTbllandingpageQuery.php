<?php


/**
 * Base class that represents a query for the 'tblLandingPage' table.
 *
 * 
 *
 * @method     TbllandingpageQuery orderByLandingPageID($order = Criteria::ASC) Order by the LandingPageID column
 * @method     TbllandingpageQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TbllandingpageQuery orderByPageURL($order = Criteria::ASC) Order by the PageURL column
 *
 * @method     TbllandingpageQuery groupByLandingPageID() Group by the LandingPageID column
 * @method     TbllandingpageQuery groupByCampaignID() Group by the CampaignID column
 * @method     TbllandingpageQuery groupByPageURL() Group by the PageURL column
 *
 * @method     TbllandingpageQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbllandingpageQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbllandingpageQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbllandingpage findOne(PropelPDO $con = null) Return the first Tbllandingpage matching the query
 * @method     Tbllandingpage findOneOrCreate(PropelPDO $con = null) Return the first Tbllandingpage matching the query, or a new Tbllandingpage object populated from the query conditions when no match is found
 *
 * @method     Tbllandingpage findOneByLandingPageID(int $LandingPageID) Return the first Tbllandingpage filtered by the LandingPageID column
 * @method     Tbllandingpage findOneByCampaignID(int $CampaignID) Return the first Tbllandingpage filtered by the CampaignID column
 * @method     Tbllandingpage findOneByPageURL(string $PageURL) Return the first Tbllandingpage filtered by the PageURL column
 *
 * @method     array findByLandingPageID(int $LandingPageID) Return Tbllandingpage objects filtered by the LandingPageID column
 * @method     array findByCampaignID(int $CampaignID) Return Tbllandingpage objects filtered by the CampaignID column
 * @method     array findByPageURL(string $PageURL) Return Tbllandingpage objects filtered by the PageURL column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbllandingpageQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbllandingpageQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbllandingpage', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbllandingpageQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbllandingpageQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbllandingpageQuery) {
			return $criteria;
		}
		$query = new TbllandingpageQuery();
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
	 * @return    Tbllandingpage|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbllandingpagePeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TbllandingpageQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbllandingpagePeer::LANDINGPAGEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbllandingpageQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbllandingpagePeer::LANDINGPAGEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the LandingPageID column
	 * 
	 * @param     int|array $landingPageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbllandingpageQuery The current query, for fluid interface
	 */
	public function filterByLandingPageID($landingPageID = null, $comparison = null)
	{
		if (is_array($landingPageID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbllandingpagePeer::LANDINGPAGEID, $landingPageID, $comparison);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbllandingpageQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID)) {
			$useMinMax = false;
			if (isset($campaignID['min'])) {
				$this->addUsingAlias(TbllandingpagePeer::CAMPAIGNID, $campaignID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignID['max'])) {
				$this->addUsingAlias(TbllandingpagePeer::CAMPAIGNID, $campaignID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbllandingpagePeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the PageURL column
	 * 
	 * @param     string $pageURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbllandingpageQuery The current query, for fluid interface
	 */
	public function filterByPageURL($pageURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pageURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pageURL)) {
				$pageURL = str_replace('*', '%', $pageURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbllandingpagePeer::PAGEURL, $pageURL, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbllandingpage $tbllandingpage Object to remove from the list of results
	 *
	 * @return    TbllandingpageQuery The current query, for fluid interface
	 */
	public function prune($tbllandingpage = null)
	{
		if ($tbllandingpage) {
			$this->addUsingAlias(TbllandingpagePeer::LANDINGPAGEID, $tbllandingpage->getLandingPageID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbllandingpageQuery
