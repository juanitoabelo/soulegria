<?php


/**
 * Base class that represents a query for the 'tblFeedListings' table.
 *
 * 
 *
 * @method     TblfeedlistingsQuery orderByFeedListingID($order = Criteria::ASC) Order by the FeedListingID column
 * @method     TblfeedlistingsQuery orderByFeedID($order = Criteria::ASC) Order by the FeedID column
 * @method     TblfeedlistingsQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblfeedlistingsQuery orderBySearchArticleID($order = Criteria::ASC) Order by the SearchArticleID column
 * @method     TblfeedlistingsQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblfeedlistingsQuery orderByTestimonialID($order = Criteria::ASC) Order by the TestimonialID column
 * @method     TblfeedlistingsQuery orderBySearchTopicID($order = Criteria::ASC) Order by the SearchTopicID column
 * @method     TblfeedlistingsQuery orderByListingType($order = Criteria::ASC) Order by the ListingType column
 *
 * @method     TblfeedlistingsQuery groupByFeedListingID() Group by the FeedListingID column
 * @method     TblfeedlistingsQuery groupByFeedID() Group by the FeedID column
 * @method     TblfeedlistingsQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblfeedlistingsQuery groupBySearchArticleID() Group by the SearchArticleID column
 * @method     TblfeedlistingsQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblfeedlistingsQuery groupByTestimonialID() Group by the TestimonialID column
 * @method     TblfeedlistingsQuery groupBySearchTopicID() Group by the SearchTopicID column
 * @method     TblfeedlistingsQuery groupByListingType() Group by the ListingType column
 *
 * @method     TblfeedlistingsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblfeedlistingsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblfeedlistingsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblfeedlistings findOne(PropelPDO $con = null) Return the first Tblfeedlistings matching the query
 * @method     Tblfeedlistings findOneOrCreate(PropelPDO $con = null) Return the first Tblfeedlistings matching the query, or a new Tblfeedlistings object populated from the query conditions when no match is found
 *
 * @method     Tblfeedlistings findOneByFeedListingID(int $FeedListingID) Return the first Tblfeedlistings filtered by the FeedListingID column
 * @method     Tblfeedlistings findOneByFeedID(int $FeedID) Return the first Tblfeedlistings filtered by the FeedID column
 * @method     Tblfeedlistings findOneByCreatedDate(string $CreatedDate) Return the first Tblfeedlistings filtered by the CreatedDate column
 * @method     Tblfeedlistings findOneBySearchArticleID(int $SearchArticleID) Return the first Tblfeedlistings filtered by the SearchArticleID column
 * @method     Tblfeedlistings findOneBySearchListingID(int $SearchListingID) Return the first Tblfeedlistings filtered by the SearchListingID column
 * @method     Tblfeedlistings findOneByTestimonialID(int $TestimonialID) Return the first Tblfeedlistings filtered by the TestimonialID column
 * @method     Tblfeedlistings findOneBySearchTopicID(int $SearchTopicID) Return the first Tblfeedlistings filtered by the SearchTopicID column
 * @method     Tblfeedlistings findOneByListingType(string $ListingType) Return the first Tblfeedlistings filtered by the ListingType column
 *
 * @method     array findByFeedListingID(int $FeedListingID) Return Tblfeedlistings objects filtered by the FeedListingID column
 * @method     array findByFeedID(int $FeedID) Return Tblfeedlistings objects filtered by the FeedID column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblfeedlistings objects filtered by the CreatedDate column
 * @method     array findBySearchArticleID(int $SearchArticleID) Return Tblfeedlistings objects filtered by the SearchArticleID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblfeedlistings objects filtered by the SearchListingID column
 * @method     array findByTestimonialID(int $TestimonialID) Return Tblfeedlistings objects filtered by the TestimonialID column
 * @method     array findBySearchTopicID(int $SearchTopicID) Return Tblfeedlistings objects filtered by the SearchTopicID column
 * @method     array findByListingType(string $ListingType) Return Tblfeedlistings objects filtered by the ListingType column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblfeedlistingsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblfeedlistingsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblfeedlistings', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblfeedlistingsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblfeedlistingsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblfeedlistingsQuery) {
			return $criteria;
		}
		$query = new TblfeedlistingsQuery();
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
	 * @return    Tblfeedlistings|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblfeedlistingsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblfeedlistingsPeer::FEEDLISTINGID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblfeedlistingsPeer::FEEDLISTINGID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the FeedListingID column
	 * 
	 * @param     int|array $feedListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterByFeedListingID($feedListingID = null, $comparison = null)
	{
		if (is_array($feedListingID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblfeedlistingsPeer::FEEDLISTINGID, $feedListingID, $comparison);
	}

	/**
	 * Filter the query on the FeedID column
	 * 
	 * @param     int|array $feedID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterByFeedID($feedID = null, $comparison = null)
	{
		if (is_array($feedID)) {
			$useMinMax = false;
			if (isset($feedID['min'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::FEEDID, $feedID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($feedID['max'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::FEEDID, $feedID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblfeedlistingsPeer::FEEDID, $feedID, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblfeedlistingsPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the SearchArticleID column
	 * 
	 * @param     int|array $searchArticleID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterBySearchArticleID($searchArticleID = null, $comparison = null)
	{
		if (is_array($searchArticleID)) {
			$useMinMax = false;
			if (isset($searchArticleID['min'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::SEARCHARTICLEID, $searchArticleID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchArticleID['max'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::SEARCHARTICLEID, $searchArticleID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblfeedlistingsPeer::SEARCHARTICLEID, $searchArticleID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblfeedlistingsPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the TestimonialID column
	 * 
	 * @param     int|array $testimonialID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterByTestimonialID($testimonialID = null, $comparison = null)
	{
		if (is_array($testimonialID)) {
			$useMinMax = false;
			if (isset($testimonialID['min'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::TESTIMONIALID, $testimonialID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($testimonialID['max'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::TESTIMONIALID, $testimonialID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblfeedlistingsPeer::TESTIMONIALID, $testimonialID, $comparison);
	}

	/**
	 * Filter the query on the SearchTopicID column
	 * 
	 * @param     int|array $searchTopicID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterBySearchTopicID($searchTopicID = null, $comparison = null)
	{
		if (is_array($searchTopicID)) {
			$useMinMax = false;
			if (isset($searchTopicID['min'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::SEARCHTOPICID, $searchTopicID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchTopicID['max'])) {
				$this->addUsingAlias(TblfeedlistingsPeer::SEARCHTOPICID, $searchTopicID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblfeedlistingsPeer::SEARCHTOPICID, $searchTopicID, $comparison);
	}

	/**
	 * Filter the query on the ListingType column
	 * 
	 * @param     string $listingType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function filterByListingType($listingType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($listingType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $listingType)) {
				$listingType = str_replace('*', '%', $listingType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblfeedlistingsPeer::LISTINGTYPE, $listingType, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblfeedlistings $tblfeedlistings Object to remove from the list of results
	 *
	 * @return    TblfeedlistingsQuery The current query, for fluid interface
	 */
	public function prune($tblfeedlistings = null)
	{
		if ($tblfeedlistings) {
			$this->addUsingAlias(TblfeedlistingsPeer::FEEDLISTINGID, $tblfeedlistings->getFeedListingID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblfeedlistingsQuery
