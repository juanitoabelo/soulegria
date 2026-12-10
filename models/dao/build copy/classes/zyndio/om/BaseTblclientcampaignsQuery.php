<?php


/**
 * Base class that represents a query for the 'tblClientCampaigns' table.
 *
 * 
 *
 * @method     TblclientcampaignsQuery orderByClientCampaignID($order = Criteria::ASC) Order by the ClientCampaignID column
 * @method     TblclientcampaignsQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     TblclientcampaignsQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TblclientcampaignsQuery orderByFulfillmentID($order = Criteria::ASC) Order by the FulfillmentID column
 * @method     TblclientcampaignsQuery orderByTrackingNumber($order = Criteria::ASC) Order by the TrackingNumber column
 * @method     TblclientcampaignsQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblclientcampaignsQuery orderByStatus($order = Criteria::ASC) Order by the Status column
 * @method     TblclientcampaignsQuery orderByStatusDate($order = Criteria::ASC) Order by the StatusDate column
 * @method     TblclientcampaignsQuery orderByIsUpgrade($order = Criteria::ASC) Order by the IsUpgrade column
 * @method     TblclientcampaignsQuery orderByPublisherID($order = Criteria::ASC) Order by the PublisherID column
 * @method     TblclientcampaignsQuery orderBySubID($order = Criteria::ASC) Order by the SubID column
 * @method     TblclientcampaignsQuery orderByClickID($order = Criteria::ASC) Order by the ClickID column
 * @method     TblclientcampaignsQuery orderByLandingPageID($order = Criteria::ASC) Order by the LandingPageID column
 * @method     TblclientcampaignsQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 *
 * @method     TblclientcampaignsQuery groupByClientCampaignID() Group by the ClientCampaignID column
 * @method     TblclientcampaignsQuery groupByClientID() Group by the ClientID column
 * @method     TblclientcampaignsQuery groupByCampaignID() Group by the CampaignID column
 * @method     TblclientcampaignsQuery groupByFulfillmentID() Group by the FulfillmentID column
 * @method     TblclientcampaignsQuery groupByTrackingNumber() Group by the TrackingNumber column
 * @method     TblclientcampaignsQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblclientcampaignsQuery groupByStatus() Group by the Status column
 * @method     TblclientcampaignsQuery groupByStatusDate() Group by the StatusDate column
 * @method     TblclientcampaignsQuery groupByIsUpgrade() Group by the IsUpgrade column
 * @method     TblclientcampaignsQuery groupByPublisherID() Group by the PublisherID column
 * @method     TblclientcampaignsQuery groupBySubID() Group by the SubID column
 * @method     TblclientcampaignsQuery groupByClickID() Group by the ClickID column
 * @method     TblclientcampaignsQuery groupByLandingPageID() Group by the LandingPageID column
 * @method     TblclientcampaignsQuery groupByProductID() Group by the ProductID column
 *
 * @method     TblclientcampaignsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblclientcampaignsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblclientcampaignsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblclientcampaigns findOne(PropelPDO $con = null) Return the first Tblclientcampaigns matching the query
 * @method     Tblclientcampaigns findOneOrCreate(PropelPDO $con = null) Return the first Tblclientcampaigns matching the query, or a new Tblclientcampaigns object populated from the query conditions when no match is found
 *
 * @method     Tblclientcampaigns findOneByClientCampaignID(int $ClientCampaignID) Return the first Tblclientcampaigns filtered by the ClientCampaignID column
 * @method     Tblclientcampaigns findOneByClientID(int $ClientID) Return the first Tblclientcampaigns filtered by the ClientID column
 * @method     Tblclientcampaigns findOneByCampaignID(int $CampaignID) Return the first Tblclientcampaigns filtered by the CampaignID column
 * @method     Tblclientcampaigns findOneByFulfillmentID(int $FulfillmentID) Return the first Tblclientcampaigns filtered by the FulfillmentID column
 * @method     Tblclientcampaigns findOneByTrackingNumber(string $TrackingNumber) Return the first Tblclientcampaigns filtered by the TrackingNumber column
 * @method     Tblclientcampaigns findOneByCreatedDate(string $CreatedDate) Return the first Tblclientcampaigns filtered by the CreatedDate column
 * @method     Tblclientcampaigns findOneByStatus(string $Status) Return the first Tblclientcampaigns filtered by the Status column
 * @method     Tblclientcampaigns findOneByStatusDate(string $StatusDate) Return the first Tblclientcampaigns filtered by the StatusDate column
 * @method     Tblclientcampaigns findOneByIsUpgrade(int $IsUpgrade) Return the first Tblclientcampaigns filtered by the IsUpgrade column
 * @method     Tblclientcampaigns findOneByPublisherID(int $PublisherID) Return the first Tblclientcampaigns filtered by the PublisherID column
 * @method     Tblclientcampaigns findOneBySubID(int $SubID) Return the first Tblclientcampaigns filtered by the SubID column
 * @method     Tblclientcampaigns findOneByClickID(int $ClickID) Return the first Tblclientcampaigns filtered by the ClickID column
 * @method     Tblclientcampaigns findOneByLandingPageID(int $LandingPageID) Return the first Tblclientcampaigns filtered by the LandingPageID column
 * @method     Tblclientcampaigns findOneByProductID(int $ProductID) Return the first Tblclientcampaigns filtered by the ProductID column
 *
 * @method     array findByClientCampaignID(int $ClientCampaignID) Return Tblclientcampaigns objects filtered by the ClientCampaignID column
 * @method     array findByClientID(int $ClientID) Return Tblclientcampaigns objects filtered by the ClientID column
 * @method     array findByCampaignID(int $CampaignID) Return Tblclientcampaigns objects filtered by the CampaignID column
 * @method     array findByFulfillmentID(int $FulfillmentID) Return Tblclientcampaigns objects filtered by the FulfillmentID column
 * @method     array findByTrackingNumber(string $TrackingNumber) Return Tblclientcampaigns objects filtered by the TrackingNumber column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblclientcampaigns objects filtered by the CreatedDate column
 * @method     array findByStatus(string $Status) Return Tblclientcampaigns objects filtered by the Status column
 * @method     array findByStatusDate(string $StatusDate) Return Tblclientcampaigns objects filtered by the StatusDate column
 * @method     array findByIsUpgrade(int $IsUpgrade) Return Tblclientcampaigns objects filtered by the IsUpgrade column
 * @method     array findByPublisherID(int $PublisherID) Return Tblclientcampaigns objects filtered by the PublisherID column
 * @method     array findBySubID(int $SubID) Return Tblclientcampaigns objects filtered by the SubID column
 * @method     array findByClickID(int $ClickID) Return Tblclientcampaigns objects filtered by the ClickID column
 * @method     array findByLandingPageID(int $LandingPageID) Return Tblclientcampaigns objects filtered by the LandingPageID column
 * @method     array findByProductID(int $ProductID) Return Tblclientcampaigns objects filtered by the ProductID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientcampaignsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblclientcampaignsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblclientcampaigns', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblclientcampaignsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblclientcampaignsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblclientcampaignsQuery) {
			return $criteria;
		}
		$query = new TblclientcampaignsQuery();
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
	 * @return    Tblclientcampaigns|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblclientcampaignsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblclientcampaignsPeer::CLIENTCAMPAIGNID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblclientcampaignsPeer::CLIENTCAMPAIGNID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ClientCampaignID column
	 * 
	 * @param     int|array $clientCampaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByClientCampaignID($clientCampaignID = null, $comparison = null)
	{
		if (is_array($clientCampaignID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::CLIENTCAMPAIGNID, $clientCampaignID, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID)) {
			$useMinMax = false;
			if (isset($campaignID['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::CAMPAIGNID, $campaignID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignID['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::CAMPAIGNID, $campaignID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the FulfillmentID column
	 * 
	 * @param     int|array $fulfillmentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByFulfillmentID($fulfillmentID = null, $comparison = null)
	{
		if (is_array($fulfillmentID)) {
			$useMinMax = false;
			if (isset($fulfillmentID['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::FULFILLMENTID, $fulfillmentID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($fulfillmentID['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::FULFILLMENTID, $fulfillmentID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::FULFILLMENTID, $fulfillmentID, $comparison);
	}

	/**
	 * Filter the query on the TrackingNumber column
	 * 
	 * @param     string $trackingNumber The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByTrackingNumber($trackingNumber = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($trackingNumber)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $trackingNumber)) {
				$trackingNumber = str_replace('*', '%', $trackingNumber);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::TRACKINGNUMBER, $trackingNumber, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the Status column
	 * 
	 * @param     string $status The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByStatus($status = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($status)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $status)) {
				$status = str_replace('*', '%', $status);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::STATUS, $status, $comparison);
	}

	/**
	 * Filter the query on the StatusDate column
	 * 
	 * @param     string|array $statusDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByStatusDate($statusDate = null, $comparison = null)
	{
		if (is_array($statusDate)) {
			$useMinMax = false;
			if (isset($statusDate['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::STATUSDATE, $statusDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($statusDate['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::STATUSDATE, $statusDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::STATUSDATE, $statusDate, $comparison);
	}

	/**
	 * Filter the query on the IsUpgrade column
	 * 
	 * @param     int|array $isUpgrade The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByIsUpgrade($isUpgrade = null, $comparison = null)
	{
		if (is_array($isUpgrade)) {
			$useMinMax = false;
			if (isset($isUpgrade['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::ISUPGRADE, $isUpgrade['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isUpgrade['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::ISUPGRADE, $isUpgrade['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::ISUPGRADE, $isUpgrade, $comparison);
	}

	/**
	 * Filter the query on the PublisherID column
	 * 
	 * @param     int|array $publisherID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByPublisherID($publisherID = null, $comparison = null)
	{
		if (is_array($publisherID)) {
			$useMinMax = false;
			if (isset($publisherID['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::PUBLISHERID, $publisherID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($publisherID['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::PUBLISHERID, $publisherID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::PUBLISHERID, $publisherID, $comparison);
	}

	/**
	 * Filter the query on the SubID column
	 * 
	 * @param     int|array $subID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterBySubID($subID = null, $comparison = null)
	{
		if (is_array($subID)) {
			$useMinMax = false;
			if (isset($subID['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::SUBID, $subID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($subID['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::SUBID, $subID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::SUBID, $subID, $comparison);
	}

	/**
	 * Filter the query on the ClickID column
	 * 
	 * @param     int|array $clickID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByClickID($clickID = null, $comparison = null)
	{
		if (is_array($clickID)) {
			$useMinMax = false;
			if (isset($clickID['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::CLICKID, $clickID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clickID['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::CLICKID, $clickID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::CLICKID, $clickID, $comparison);
	}

	/**
	 * Filter the query on the LandingPageID column
	 * 
	 * @param     int|array $landingPageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByLandingPageID($landingPageID = null, $comparison = null)
	{
		if (is_array($landingPageID)) {
			$useMinMax = false;
			if (isset($landingPageID['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::LANDINGPAGEID, $landingPageID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($landingPageID['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::LANDINGPAGEID, $landingPageID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::LANDINGPAGEID, $landingPageID, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblclientcampaignsPeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientcampaignsPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblclientcampaigns $tblclientcampaigns Object to remove from the list of results
	 *
	 * @return    TblclientcampaignsQuery The current query, for fluid interface
	 */
	public function prune($tblclientcampaigns = null)
	{
		if ($tblclientcampaigns) {
			$this->addUsingAlias(TblclientcampaignsPeer::CLIENTCAMPAIGNID, $tblclientcampaigns->getClientCampaignID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblclientcampaignsQuery
