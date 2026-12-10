<?php


/**
 * Base class that represents a query for the 'tblSearchListingTestimonial' table.
 *
 * 
 *
 * @method     TblsearchlistingtestimonialQuery orderByTestimonialID($order = Criteria::ASC) Order by the TestimonialID column
 * @method     TblsearchlistingtestimonialQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearchlistingtestimonialQuery orderByTestimonialSubject($order = Criteria::ASC) Order by the TestimonialSubject column
 * @method     TblsearchlistingtestimonialQuery orderByTestimonialText($order = Criteria::ASC) Order by the TestimonialText column
 * @method     TblsearchlistingtestimonialQuery orderByIsApproved($order = Criteria::ASC) Order by the IsApproved column
 * @method     TblsearchlistingtestimonialQuery orderByIsRejected($order = Criteria::ASC) Order by the IsRejected column
 * @method     TblsearchlistingtestimonialQuery orderByTestimonialDate($order = Criteria::ASC) Order by the TestimonialDate column
 * @method     TblsearchlistingtestimonialQuery orderByStars($order = Criteria::ASC) Order by the Stars column
 * @method     TblsearchlistingtestimonialQuery orderByFeedImage($order = Criteria::ASC) Order by the FeedImage column
 *
 * @method     TblsearchlistingtestimonialQuery groupByTestimonialID() Group by the TestimonialID column
 * @method     TblsearchlistingtestimonialQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearchlistingtestimonialQuery groupByTestimonialSubject() Group by the TestimonialSubject column
 * @method     TblsearchlistingtestimonialQuery groupByTestimonialText() Group by the TestimonialText column
 * @method     TblsearchlistingtestimonialQuery groupByIsApproved() Group by the IsApproved column
 * @method     TblsearchlistingtestimonialQuery groupByIsRejected() Group by the IsRejected column
 * @method     TblsearchlistingtestimonialQuery groupByTestimonialDate() Group by the TestimonialDate column
 * @method     TblsearchlistingtestimonialQuery groupByStars() Group by the Stars column
 * @method     TblsearchlistingtestimonialQuery groupByFeedImage() Group by the FeedImage column
 *
 * @method     TblsearchlistingtestimonialQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistingtestimonialQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistingtestimonialQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlistingtestimonial findOne(PropelPDO $con = null) Return the first Tblsearchlistingtestimonial matching the query
 * @method     Tblsearchlistingtestimonial findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlistingtestimonial matching the query, or a new Tblsearchlistingtestimonial object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlistingtestimonial findOneByTestimonialID(int $TestimonialID) Return the first Tblsearchlistingtestimonial filtered by the TestimonialID column
 * @method     Tblsearchlistingtestimonial findOneBySearchListingID(int $SearchListingID) Return the first Tblsearchlistingtestimonial filtered by the SearchListingID column
 * @method     Tblsearchlistingtestimonial findOneByTestimonialSubject(string $TestimonialSubject) Return the first Tblsearchlistingtestimonial filtered by the TestimonialSubject column
 * @method     Tblsearchlistingtestimonial findOneByTestimonialText(string $TestimonialText) Return the first Tblsearchlistingtestimonial filtered by the TestimonialText column
 * @method     Tblsearchlistingtestimonial findOneByIsApproved(int $IsApproved) Return the first Tblsearchlistingtestimonial filtered by the IsApproved column
 * @method     Tblsearchlistingtestimonial findOneByIsRejected(int $IsRejected) Return the first Tblsearchlistingtestimonial filtered by the IsRejected column
 * @method     Tblsearchlistingtestimonial findOneByTestimonialDate(string $TestimonialDate) Return the first Tblsearchlistingtestimonial filtered by the TestimonialDate column
 * @method     Tblsearchlistingtestimonial findOneByStars(string $Stars) Return the first Tblsearchlistingtestimonial filtered by the Stars column
 * @method     Tblsearchlistingtestimonial findOneByFeedImage(string $FeedImage) Return the first Tblsearchlistingtestimonial filtered by the FeedImage column
 *
 * @method     array findByTestimonialID(int $TestimonialID) Return Tblsearchlistingtestimonial objects filtered by the TestimonialID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearchlistingtestimonial objects filtered by the SearchListingID column
 * @method     array findByTestimonialSubject(string $TestimonialSubject) Return Tblsearchlistingtestimonial objects filtered by the TestimonialSubject column
 * @method     array findByTestimonialText(string $TestimonialText) Return Tblsearchlistingtestimonial objects filtered by the TestimonialText column
 * @method     array findByIsApproved(int $IsApproved) Return Tblsearchlistingtestimonial objects filtered by the IsApproved column
 * @method     array findByIsRejected(int $IsRejected) Return Tblsearchlistingtestimonial objects filtered by the IsRejected column
 * @method     array findByTestimonialDate(string $TestimonialDate) Return Tblsearchlistingtestimonial objects filtered by the TestimonialDate column
 * @method     array findByStars(string $Stars) Return Tblsearchlistingtestimonial objects filtered by the Stars column
 * @method     array findByFeedImage(string $FeedImage) Return Tblsearchlistingtestimonial objects filtered by the FeedImage column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingtestimonialQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistingtestimonialQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlistingtestimonial', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistingtestimonialQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistingtestimonialQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistingtestimonialQuery) {
			return $criteria;
		}
		$query = new TblsearchlistingtestimonialQuery();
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
	 * @return    Tblsearchlistingtestimonial|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistingtestimonialPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the TestimonialID column
	 * 
	 * @param     int|array $testimonialID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByTestimonialID($testimonialID = null, $comparison = null)
	{
		if (is_array($testimonialID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALID, $testimonialID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the TestimonialSubject column
	 * 
	 * @param     string $testimonialSubject The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByTestimonialSubject($testimonialSubject = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($testimonialSubject)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $testimonialSubject)) {
				$testimonialSubject = str_replace('*', '%', $testimonialSubject);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALSUBJECT, $testimonialSubject, $comparison);
	}

	/**
	 * Filter the query on the TestimonialText column
	 * 
	 * @param     string $testimonialText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByTestimonialText($testimonialText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($testimonialText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $testimonialText)) {
				$testimonialText = str_replace('*', '%', $testimonialText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALTEXT, $testimonialText, $comparison);
	}

	/**
	 * Filter the query on the IsApproved column
	 * 
	 * @param     int|array $isApproved The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByIsApproved($isApproved = null, $comparison = null)
	{
		if (is_array($isApproved)) {
			$useMinMax = false;
			if (isset($isApproved['min'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::ISAPPROVED, $isApproved['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isApproved['max'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::ISAPPROVED, $isApproved['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::ISAPPROVED, $isApproved, $comparison);
	}

	/**
	 * Filter the query on the IsRejected column
	 * 
	 * @param     int|array $isRejected The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByIsRejected($isRejected = null, $comparison = null)
	{
		if (is_array($isRejected)) {
			$useMinMax = false;
			if (isset($isRejected['min'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::ISREJECTED, $isRejected['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isRejected['max'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::ISREJECTED, $isRejected['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::ISREJECTED, $isRejected, $comparison);
	}

	/**
	 * Filter the query on the TestimonialDate column
	 * 
	 * @param     string|array $testimonialDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByTestimonialDate($testimonialDate = null, $comparison = null)
	{
		if (is_array($testimonialDate)) {
			$useMinMax = false;
			if (isset($testimonialDate['min'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALDATE, $testimonialDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($testimonialDate['max'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALDATE, $testimonialDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALDATE, $testimonialDate, $comparison);
	}

	/**
	 * Filter the query on the Stars column
	 * 
	 * @param     string|array $stars The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByStars($stars = null, $comparison = null)
	{
		if (is_array($stars)) {
			$useMinMax = false;
			if (isset($stars['min'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::STARS, $stars['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($stars['max'])) {
				$this->addUsingAlias(TblsearchlistingtestimonialPeer::STARS, $stars['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::STARS, $stars, $comparison);
	}

	/**
	 * Filter the query on the FeedImage column
	 * 
	 * @param     string $feedImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function filterByFeedImage($feedImage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($feedImage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $feedImage)) {
				$feedImage = str_replace('*', '%', $feedImage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingtestimonialPeer::FEEDIMAGE, $feedImage, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlistingtestimonial $tblsearchlistingtestimonial Object to remove from the list of results
	 *
	 * @return    TblsearchlistingtestimonialQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlistingtestimonial = null)
	{
		if ($tblsearchlistingtestimonial) {
			$this->addUsingAlias(TblsearchlistingtestimonialPeer::TESTIMONIALID, $tblsearchlistingtestimonial->getTestimonialID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistingtestimonialQuery
