<?php


/**
 * Base class that represents a query for the 'tblClickTracking' table.
 *
 * 
 *
 * @method     TblclicktrackingQuery orderByClickID($order = Criteria::ASC) Order by the ClickID column
 * @method     TblclicktrackingQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TblclicktrackingQuery orderByPublisherID($order = Criteria::ASC) Order by the PublisherID column
 * @method     TblclicktrackingQuery orderBySubID($order = Criteria::ASC) Order by the SubID column
 * @method     TblclicktrackingQuery orderByLandingPageID($order = Criteria::ASC) Order by the LandingPageID column
 * @method     TblclicktrackingQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblclicktrackingQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblclicktrackingQuery orderByClickDate($order = Criteria::ASC) Order by the ClickDate column
 * @method     TblclicktrackingQuery orderByIPAddress($order = Criteria::ASC) Order by the IPAddress column
 *
 * @method     TblclicktrackingQuery groupByClickID() Group by the ClickID column
 * @method     TblclicktrackingQuery groupByCampaignID() Group by the CampaignID column
 * @method     TblclicktrackingQuery groupByPublisherID() Group by the PublisherID column
 * @method     TblclicktrackingQuery groupBySubID() Group by the SubID column
 * @method     TblclicktrackingQuery groupByLandingPageID() Group by the LandingPageID column
 * @method     TblclicktrackingQuery groupByProductID() Group by the ProductID column
 * @method     TblclicktrackingQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblclicktrackingQuery groupByClickDate() Group by the ClickDate column
 * @method     TblclicktrackingQuery groupByIPAddress() Group by the IPAddress column
 *
 * @method     TblclicktrackingQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblclicktrackingQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblclicktrackingQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblclicktracking findOne(PropelPDO $con = null) Return the first Tblclicktracking matching the query
 * @method     Tblclicktracking findOneOrCreate(PropelPDO $con = null) Return the first Tblclicktracking matching the query, or a new Tblclicktracking object populated from the query conditions when no match is found
 *
 * @method     Tblclicktracking findOneByClickID(int $ClickID) Return the first Tblclicktracking filtered by the ClickID column
 * @method     Tblclicktracking findOneByCampaignID(int $CampaignID) Return the first Tblclicktracking filtered by the CampaignID column
 * @method     Tblclicktracking findOneByPublisherID(int $PublisherID) Return the first Tblclicktracking filtered by the PublisherID column
 * @method     Tblclicktracking findOneBySubID(string $SubID) Return the first Tblclicktracking filtered by the SubID column
 * @method     Tblclicktracking findOneByLandingPageID(int $LandingPageID) Return the first Tblclicktracking filtered by the LandingPageID column
 * @method     Tblclicktracking findOneByProductID(int $ProductID) Return the first Tblclicktracking filtered by the ProductID column
 * @method     Tblclicktracking findOneByCompanyID(int $CompanyID) Return the first Tblclicktracking filtered by the CompanyID column
 * @method     Tblclicktracking findOneByClickDate(string $ClickDate) Return the first Tblclicktracking filtered by the ClickDate column
 * @method     Tblclicktracking findOneByIPAddress(string $IPAddress) Return the first Tblclicktracking filtered by the IPAddress column
 *
 * @method     array findByClickID(int $ClickID) Return Tblclicktracking objects filtered by the ClickID column
 * @method     array findByCampaignID(int $CampaignID) Return Tblclicktracking objects filtered by the CampaignID column
 * @method     array findByPublisherID(int $PublisherID) Return Tblclicktracking objects filtered by the PublisherID column
 * @method     array findBySubID(string $SubID) Return Tblclicktracking objects filtered by the SubID column
 * @method     array findByLandingPageID(int $LandingPageID) Return Tblclicktracking objects filtered by the LandingPageID column
 * @method     array findByProductID(int $ProductID) Return Tblclicktracking objects filtered by the ProductID column
 * @method     array findByCompanyID(int $CompanyID) Return Tblclicktracking objects filtered by the CompanyID column
 * @method     array findByClickDate(string $ClickDate) Return Tblclicktracking objects filtered by the ClickDate column
 * @method     array findByIPAddress(string $IPAddress) Return Tblclicktracking objects filtered by the IPAddress column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclicktrackingQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblclicktrackingQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblclicktracking', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblclicktrackingQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblclicktrackingQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblclicktrackingQuery) {
			return $criteria;
		}
		$query = new TblclicktrackingQuery();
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
	 * @return    Tblclicktracking|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblclicktrackingPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblclicktrackingPeer::CLICKID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblclicktrackingPeer::CLICKID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ClickID column
	 * 
	 * @param     int|array $clickID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByClickID($clickID = null, $comparison = null)
	{
		if (is_array($clickID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblclicktrackingPeer::CLICKID, $clickID, $comparison);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID)) {
			$useMinMax = false;
			if (isset($campaignID['min'])) {
				$this->addUsingAlias(TblclicktrackingPeer::CAMPAIGNID, $campaignID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignID['max'])) {
				$this->addUsingAlias(TblclicktrackingPeer::CAMPAIGNID, $campaignID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclicktrackingPeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the PublisherID column
	 * 
	 * @param     int|array $publisherID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByPublisherID($publisherID = null, $comparison = null)
	{
		if (is_array($publisherID)) {
			$useMinMax = false;
			if (isset($publisherID['min'])) {
				$this->addUsingAlias(TblclicktrackingPeer::PUBLISHERID, $publisherID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($publisherID['max'])) {
				$this->addUsingAlias(TblclicktrackingPeer::PUBLISHERID, $publisherID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclicktrackingPeer::PUBLISHERID, $publisherID, $comparison);
	}

	/**
	 * Filter the query on the SubID column
	 * 
	 * @param     string $subID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterBySubID($subID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($subID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $subID)) {
				$subID = str_replace('*', '%', $subID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclicktrackingPeer::SUBID, $subID, $comparison);
	}

	/**
	 * Filter the query on the LandingPageID column
	 * 
	 * @param     int|array $landingPageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByLandingPageID($landingPageID = null, $comparison = null)
	{
		if (is_array($landingPageID)) {
			$useMinMax = false;
			if (isset($landingPageID['min'])) {
				$this->addUsingAlias(TblclicktrackingPeer::LANDINGPAGEID, $landingPageID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($landingPageID['max'])) {
				$this->addUsingAlias(TblclicktrackingPeer::LANDINGPAGEID, $landingPageID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclicktrackingPeer::LANDINGPAGEID, $landingPageID, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblclicktrackingPeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblclicktrackingPeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclicktrackingPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblclicktrackingPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblclicktrackingPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclicktrackingPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the ClickDate column
	 * 
	 * @param     string|array $clickDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByClickDate($clickDate = null, $comparison = null)
	{
		if (is_array($clickDate)) {
			$useMinMax = false;
			if (isset($clickDate['min'])) {
				$this->addUsingAlias(TblclicktrackingPeer::CLICKDATE, $clickDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clickDate['max'])) {
				$this->addUsingAlias(TblclicktrackingPeer::CLICKDATE, $clickDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclicktrackingPeer::CLICKDATE, $clickDate, $comparison);
	}

	/**
	 * Filter the query on the IPAddress column
	 * 
	 * @param     string $iPAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function filterByIPAddress($iPAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($iPAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $iPAddress)) {
				$iPAddress = str_replace('*', '%', $iPAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclicktrackingPeer::IPADDRESS, $iPAddress, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblclicktracking $tblclicktracking Object to remove from the list of results
	 *
	 * @return    TblclicktrackingQuery The current query, for fluid interface
	 */
	public function prune($tblclicktracking = null)
	{
		if ($tblclicktracking) {
			$this->addUsingAlias(TblclicktrackingPeer::CLICKID, $tblclicktracking->getClickID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblclicktrackingQuery
