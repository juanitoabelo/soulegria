<?php


/**
 * Base class that represents a query for the 'tblTopicListings' table.
 *
 * 
 *
 * @method     TbltopiclistingsQuery orderByTopicListingID($order = Criteria::ASC) Order by the TopicListingID column
 * @method     TbltopiclistingsQuery orderByTopicID($order = Criteria::ASC) Order by the TopicID column
 * @method     TbltopiclistingsQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TbltopiclistingsQuery orderBySearchArticleID($order = Criteria::ASC) Order by the SearchArticleID column
 * @method     TbltopiclistingsQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TbltopiclistingsQuery orderByTestimonialID($order = Criteria::ASC) Order by the TestimonialID column
 * @method     TbltopiclistingsQuery orderBySearchTopicID($order = Criteria::ASC) Order by the SearchTopicID column
 * @method     TbltopiclistingsQuery orderByListingType($order = Criteria::ASC) Order by the ListingType column
 * @method     TbltopiclistingsQuery orderByTopicGroupID($order = Criteria::ASC) Order by the TopicGroupID column
 *
 * @method     TbltopiclistingsQuery groupByTopicListingID() Group by the TopicListingID column
 * @method     TbltopiclistingsQuery groupByTopicID() Group by the TopicID column
 * @method     TbltopiclistingsQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TbltopiclistingsQuery groupBySearchArticleID() Group by the SearchArticleID column
 * @method     TbltopiclistingsQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TbltopiclistingsQuery groupByTestimonialID() Group by the TestimonialID column
 * @method     TbltopiclistingsQuery groupBySearchTopicID() Group by the SearchTopicID column
 * @method     TbltopiclistingsQuery groupByListingType() Group by the ListingType column
 * @method     TbltopiclistingsQuery groupByTopicGroupID() Group by the TopicGroupID column
 *
 * @method     TbltopiclistingsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbltopiclistingsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbltopiclistingsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbltopiclistings findOne(PropelPDO $con = null) Return the first Tbltopiclistings matching the query
 * @method     Tbltopiclistings findOneOrCreate(PropelPDO $con = null) Return the first Tbltopiclistings matching the query, or a new Tbltopiclistings object populated from the query conditions when no match is found
 *
 * @method     Tbltopiclistings findOneByTopicListingID(int $TopicListingID) Return the first Tbltopiclistings filtered by the TopicListingID column
 * @method     Tbltopiclistings findOneByTopicID(int $TopicID) Return the first Tbltopiclistings filtered by the TopicID column
 * @method     Tbltopiclistings findOneByCreatedDate(string $CreatedDate) Return the first Tbltopiclistings filtered by the CreatedDate column
 * @method     Tbltopiclistings findOneBySearchArticleID(int $SearchArticleID) Return the first Tbltopiclistings filtered by the SearchArticleID column
 * @method     Tbltopiclistings findOneBySearchListingID(int $SearchListingID) Return the first Tbltopiclistings filtered by the SearchListingID column
 * @method     Tbltopiclistings findOneByTestimonialID(int $TestimonialID) Return the first Tbltopiclistings filtered by the TestimonialID column
 * @method     Tbltopiclistings findOneBySearchTopicID(int $SearchTopicID) Return the first Tbltopiclistings filtered by the SearchTopicID column
 * @method     Tbltopiclistings findOneByListingType(string $ListingType) Return the first Tbltopiclistings filtered by the ListingType column
 * @method     Tbltopiclistings findOneByTopicGroupID(int $TopicGroupID) Return the first Tbltopiclistings filtered by the TopicGroupID column
 *
 * @method     array findByTopicListingID(int $TopicListingID) Return Tbltopiclistings objects filtered by the TopicListingID column
 * @method     array findByTopicID(int $TopicID) Return Tbltopiclistings objects filtered by the TopicID column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tbltopiclistings objects filtered by the CreatedDate column
 * @method     array findBySearchArticleID(int $SearchArticleID) Return Tbltopiclistings objects filtered by the SearchArticleID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tbltopiclistings objects filtered by the SearchListingID column
 * @method     array findByTestimonialID(int $TestimonialID) Return Tbltopiclistings objects filtered by the TestimonialID column
 * @method     array findBySearchTopicID(int $SearchTopicID) Return Tbltopiclistings objects filtered by the SearchTopicID column
 * @method     array findByListingType(string $ListingType) Return Tbltopiclistings objects filtered by the ListingType column
 * @method     array findByTopicGroupID(int $TopicGroupID) Return Tbltopiclistings objects filtered by the TopicGroupID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbltopiclistingsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbltopiclistingsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbltopiclistings', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbltopiclistingsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbltopiclistingsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbltopiclistingsQuery) {
			return $criteria;
		}
		$query = new TbltopiclistingsQuery();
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
	 * @return    Tbltopiclistings|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbltopiclistingsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbltopiclistingsPeer::TOPICLISTINGID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbltopiclistingsPeer::TOPICLISTINGID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the TopicListingID column
	 * 
	 * @param     int|array $topicListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterByTopicListingID($topicListingID = null, $comparison = null)
	{
		if (is_array($topicListingID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbltopiclistingsPeer::TOPICLISTINGID, $topicListingID, $comparison);
	}

	/**
	 * Filter the query on the TopicID column
	 * 
	 * @param     int|array $topicID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterByTopicID($topicID = null, $comparison = null)
	{
		if (is_array($topicID)) {
			$useMinMax = false;
			if (isset($topicID['min'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::TOPICID, $topicID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($topicID['max'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::TOPICID, $topicID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltopiclistingsPeer::TOPICID, $topicID, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltopiclistingsPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the SearchArticleID column
	 * 
	 * @param     int|array $searchArticleID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterBySearchArticleID($searchArticleID = null, $comparison = null)
	{
		if (is_array($searchArticleID)) {
			$useMinMax = false;
			if (isset($searchArticleID['min'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::SEARCHARTICLEID, $searchArticleID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchArticleID['max'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::SEARCHARTICLEID, $searchArticleID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltopiclistingsPeer::SEARCHARTICLEID, $searchArticleID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltopiclistingsPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the TestimonialID column
	 * 
	 * @param     int|array $testimonialID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterByTestimonialID($testimonialID = null, $comparison = null)
	{
		if (is_array($testimonialID)) {
			$useMinMax = false;
			if (isset($testimonialID['min'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::TESTIMONIALID, $testimonialID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($testimonialID['max'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::TESTIMONIALID, $testimonialID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltopiclistingsPeer::TESTIMONIALID, $testimonialID, $comparison);
	}

	/**
	 * Filter the query on the SearchTopicID column
	 * 
	 * @param     int|array $searchTopicID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterBySearchTopicID($searchTopicID = null, $comparison = null)
	{
		if (is_array($searchTopicID)) {
			$useMinMax = false;
			if (isset($searchTopicID['min'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::SEARCHTOPICID, $searchTopicID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchTopicID['max'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::SEARCHTOPICID, $searchTopicID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltopiclistingsPeer::SEARCHTOPICID, $searchTopicID, $comparison);
	}

	/**
	 * Filter the query on the ListingType column
	 * 
	 * @param     string $listingType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TbltopiclistingsPeer::LISTINGTYPE, $listingType, $comparison);
	}

	/**
	 * Filter the query on the TopicGroupID column
	 * 
	 * @param     int|array $topicGroupID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function filterByTopicGroupID($topicGroupID = null, $comparison = null)
	{
		if (is_array($topicGroupID)) {
			$useMinMax = false;
			if (isset($topicGroupID['min'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::TOPICGROUPID, $topicGroupID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($topicGroupID['max'])) {
				$this->addUsingAlias(TbltopiclistingsPeer::TOPICGROUPID, $topicGroupID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltopiclistingsPeer::TOPICGROUPID, $topicGroupID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbltopiclistings $tbltopiclistings Object to remove from the list of results
	 *
	 * @return    TbltopiclistingsQuery The current query, for fluid interface
	 */
	public function prune($tbltopiclistings = null)
	{
		if ($tbltopiclistings) {
			$this->addUsingAlias(TbltopiclistingsPeer::TOPICLISTINGID, $tbltopiclistings->getTopicListingID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbltopiclistingsQuery
