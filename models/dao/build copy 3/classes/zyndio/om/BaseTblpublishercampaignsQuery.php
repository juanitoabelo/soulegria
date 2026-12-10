<?php


/**
 * Base class that represents a query for the 'tblPublisherCampaigns' table.
 *
 * 
 *
 * @method     TblpublishercampaignsQuery orderByPublisherCampaignID($order = Criteria::ASC) Order by the PublisherCampaignID column
 * @method     TblpublishercampaignsQuery orderByPublisherID($order = Criteria::ASC) Order by the PublisherID column
 * @method     TblpublishercampaignsQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TblpublishercampaignsQuery orderByLandingPageID($order = Criteria::ASC) Order by the LandingPageID column
 * @method     TblpublishercampaignsQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 *
 * @method     TblpublishercampaignsQuery groupByPublisherCampaignID() Group by the PublisherCampaignID column
 * @method     TblpublishercampaignsQuery groupByPublisherID() Group by the PublisherID column
 * @method     TblpublishercampaignsQuery groupByCampaignID() Group by the CampaignID column
 * @method     TblpublishercampaignsQuery groupByLandingPageID() Group by the LandingPageID column
 * @method     TblpublishercampaignsQuery groupByCreatedDate() Group by the CreatedDate column
 *
 * @method     TblpublishercampaignsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblpublishercampaignsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblpublishercampaignsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblpublishercampaigns findOne(PropelPDO $con = null) Return the first Tblpublishercampaigns matching the query
 * @method     Tblpublishercampaigns findOneOrCreate(PropelPDO $con = null) Return the first Tblpublishercampaigns matching the query, or a new Tblpublishercampaigns object populated from the query conditions when no match is found
 *
 * @method     Tblpublishercampaigns findOneByPublisherCampaignID(int $PublisherCampaignID) Return the first Tblpublishercampaigns filtered by the PublisherCampaignID column
 * @method     Tblpublishercampaigns findOneByPublisherID(int $PublisherID) Return the first Tblpublishercampaigns filtered by the PublisherID column
 * @method     Tblpublishercampaigns findOneByCampaignID(int $CampaignID) Return the first Tblpublishercampaigns filtered by the CampaignID column
 * @method     Tblpublishercampaigns findOneByLandingPageID(int $LandingPageID) Return the first Tblpublishercampaigns filtered by the LandingPageID column
 * @method     Tblpublishercampaigns findOneByCreatedDate(string $CreatedDate) Return the first Tblpublishercampaigns filtered by the CreatedDate column
 *
 * @method     array findByPublisherCampaignID(int $PublisherCampaignID) Return Tblpublishercampaigns objects filtered by the PublisherCampaignID column
 * @method     array findByPublisherID(int $PublisherID) Return Tblpublishercampaigns objects filtered by the PublisherID column
 * @method     array findByCampaignID(int $CampaignID) Return Tblpublishercampaigns objects filtered by the CampaignID column
 * @method     array findByLandingPageID(int $LandingPageID) Return Tblpublishercampaigns objects filtered by the LandingPageID column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblpublishercampaigns objects filtered by the CreatedDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblpublishercampaignsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblpublishercampaignsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblpublishercampaigns', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblpublishercampaignsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblpublishercampaignsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblpublishercampaignsQuery) {
			return $criteria;
		}
		$query = new TblpublishercampaignsQuery();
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
	 * @return    Tblpublishercampaigns|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblpublishercampaignsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblpublishercampaignsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblpublishercampaignsPeer::PUBLISHERCAMPAIGNID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblpublishercampaignsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblpublishercampaignsPeer::PUBLISHERCAMPAIGNID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the PublisherCampaignID column
	 * 
	 * @param     int|array $publisherCampaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishercampaignsQuery The current query, for fluid interface
	 */
	public function filterByPublisherCampaignID($publisherCampaignID = null, $comparison = null)
	{
		if (is_array($publisherCampaignID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblpublishercampaignsPeer::PUBLISHERCAMPAIGNID, $publisherCampaignID, $comparison);
	}

	/**
	 * Filter the query on the PublisherID column
	 * 
	 * @param     int|array $publisherID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishercampaignsQuery The current query, for fluid interface
	 */
	public function filterByPublisherID($publisherID = null, $comparison = null)
	{
		if (is_array($publisherID)) {
			$useMinMax = false;
			if (isset($publisherID['min'])) {
				$this->addUsingAlias(TblpublishercampaignsPeer::PUBLISHERID, $publisherID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($publisherID['max'])) {
				$this->addUsingAlias(TblpublishercampaignsPeer::PUBLISHERID, $publisherID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpublishercampaignsPeer::PUBLISHERID, $publisherID, $comparison);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishercampaignsQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID)) {
			$useMinMax = false;
			if (isset($campaignID['min'])) {
				$this->addUsingAlias(TblpublishercampaignsPeer::CAMPAIGNID, $campaignID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignID['max'])) {
				$this->addUsingAlias(TblpublishercampaignsPeer::CAMPAIGNID, $campaignID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpublishercampaignsPeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the LandingPageID column
	 * 
	 * @param     int|array $landingPageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishercampaignsQuery The current query, for fluid interface
	 */
	public function filterByLandingPageID($landingPageID = null, $comparison = null)
	{
		if (is_array($landingPageID)) {
			$useMinMax = false;
			if (isset($landingPageID['min'])) {
				$this->addUsingAlias(TblpublishercampaignsPeer::LANDINGPAGEID, $landingPageID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($landingPageID['max'])) {
				$this->addUsingAlias(TblpublishercampaignsPeer::LANDINGPAGEID, $landingPageID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpublishercampaignsPeer::LANDINGPAGEID, $landingPageID, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpublishercampaignsQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblpublishercampaignsPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblpublishercampaignsPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpublishercampaignsPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblpublishercampaigns $tblpublishercampaigns Object to remove from the list of results
	 *
	 * @return    TblpublishercampaignsQuery The current query, for fluid interface
	 */
	public function prune($tblpublishercampaigns = null)
	{
		if ($tblpublishercampaigns) {
			$this->addUsingAlias(TblpublishercampaignsPeer::PUBLISHERCAMPAIGNID, $tblpublishercampaigns->getPublisherCampaignID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblpublishercampaignsQuery
