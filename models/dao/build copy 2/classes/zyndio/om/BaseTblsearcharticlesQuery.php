<?php


/**
 * Base class that represents a query for the 'tblSearchArticles' table.
 *
 * 
 *
 * @method     TblsearcharticlesQuery orderBySearchArticleID($order = Criteria::ASC) Order by the SearchArticleID column
 * @method     TblsearcharticlesQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearcharticlesQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TblsearcharticlesQuery orderByIsApproved($order = Criteria::ASC) Order by the IsApproved column
 * @method     TblsearcharticlesQuery orderByIsRejected($order = Criteria::ASC) Order by the IsRejected column
 * @method     TblsearcharticlesQuery orderByReviewedBy($order = Criteria::ASC) Order by the ReviewedBy column
 * @method     TblsearcharticlesQuery orderByReviewedDate($order = Criteria::ASC) Order by the ReviewedDate column
 * @method     TblsearcharticlesQuery orderByPostDate($order = Criteria::ASC) Order by the PostDate column
 * @method     TblsearcharticlesQuery orderByArticleTitle($order = Criteria::ASC) Order by the ArticleTitle column
 * @method     TblsearcharticlesQuery orderByArticleText($order = Criteria::ASC) Order by the ArticleText column
 * @method     TblsearcharticlesQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 * @method     TblsearcharticlesQuery orderByTags($order = Criteria::ASC) Order by the Tags column
 * @method     TblsearcharticlesQuery orderByFeedImage($order = Criteria::ASC) Order by the FeedImage column
 * @method     TblsearcharticlesQuery orderByFeedQuote($order = Criteria::ASC) Order by the FeedQuote column
 * @method     TblsearcharticlesQuery orderByArticleFeedback($order = Criteria::ASC) Order by the ArticleFeedback column
 * @method     TblsearcharticlesQuery orderByMetaDesc($order = Criteria::ASC) Order by the MetaDesc column
 * @method     TblsearcharticlesQuery orderByPage2($order = Criteria::ASC) Order by the Page2 column
 * @method     TblsearcharticlesQuery orderByCanon($order = Criteria::ASC) Order by the Canon column
 * @method     TblsearcharticlesQuery orderByGUID($order = Criteria::ASC) Order by the GUID column
 * @method     TblsearcharticlesQuery orderByIsApplied($order = Criteria::ASC) Order by the IsApplied column
 * @method     TblsearcharticlesQuery orderByModDate($order = Criteria::ASC) Order by the ModDate column
 *
 * @method     TblsearcharticlesQuery groupBySearchArticleID() Group by the SearchArticleID column
 * @method     TblsearcharticlesQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearcharticlesQuery groupByUserID() Group by the UserID column
 * @method     TblsearcharticlesQuery groupByIsApproved() Group by the IsApproved column
 * @method     TblsearcharticlesQuery groupByIsRejected() Group by the IsRejected column
 * @method     TblsearcharticlesQuery groupByReviewedBy() Group by the ReviewedBy column
 * @method     TblsearcharticlesQuery groupByReviewedDate() Group by the ReviewedDate column
 * @method     TblsearcharticlesQuery groupByPostDate() Group by the PostDate column
 * @method     TblsearcharticlesQuery groupByArticleTitle() Group by the ArticleTitle column
 * @method     TblsearcharticlesQuery groupByArticleText() Group by the ArticleText column
 * @method     TblsearcharticlesQuery groupByDomainKey() Group by the DomainKey column
 * @method     TblsearcharticlesQuery groupByTags() Group by the Tags column
 * @method     TblsearcharticlesQuery groupByFeedImage() Group by the FeedImage column
 * @method     TblsearcharticlesQuery groupByFeedQuote() Group by the FeedQuote column
 * @method     TblsearcharticlesQuery groupByArticleFeedback() Group by the ArticleFeedback column
 * @method     TblsearcharticlesQuery groupByMetaDesc() Group by the MetaDesc column
 * @method     TblsearcharticlesQuery groupByPage2() Group by the Page2 column
 * @method     TblsearcharticlesQuery groupByCanon() Group by the Canon column
 * @method     TblsearcharticlesQuery groupByGUID() Group by the GUID column
 * @method     TblsearcharticlesQuery groupByIsApplied() Group by the IsApplied column
 * @method     TblsearcharticlesQuery groupByModDate() Group by the ModDate column
 *
 * @method     TblsearcharticlesQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearcharticlesQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearcharticlesQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearcharticles findOne(PropelPDO $con = null) Return the first Tblsearcharticles matching the query
 * @method     Tblsearcharticles findOneOrCreate(PropelPDO $con = null) Return the first Tblsearcharticles matching the query, or a new Tblsearcharticles object populated from the query conditions when no match is found
 *
 * @method     Tblsearcharticles findOneBySearchArticleID(int $SearchArticleID) Return the first Tblsearcharticles filtered by the SearchArticleID column
 * @method     Tblsearcharticles findOneBySearchListingID(int $SearchListingID) Return the first Tblsearcharticles filtered by the SearchListingID column
 * @method     Tblsearcharticles findOneByUserID(int $UserID) Return the first Tblsearcharticles filtered by the UserID column
 * @method     Tblsearcharticles findOneByIsApproved(int $IsApproved) Return the first Tblsearcharticles filtered by the IsApproved column
 * @method     Tblsearcharticles findOneByIsRejected(int $IsRejected) Return the first Tblsearcharticles filtered by the IsRejected column
 * @method     Tblsearcharticles findOneByReviewedBy(int $ReviewedBy) Return the first Tblsearcharticles filtered by the ReviewedBy column
 * @method     Tblsearcharticles findOneByReviewedDate(string $ReviewedDate) Return the first Tblsearcharticles filtered by the ReviewedDate column
 * @method     Tblsearcharticles findOneByPostDate(string $PostDate) Return the first Tblsearcharticles filtered by the PostDate column
 * @method     Tblsearcharticles findOneByArticleTitle(string $ArticleTitle) Return the first Tblsearcharticles filtered by the ArticleTitle column
 * @method     Tblsearcharticles findOneByArticleText(string $ArticleText) Return the first Tblsearcharticles filtered by the ArticleText column
 * @method     Tblsearcharticles findOneByDomainKey(string $DomainKey) Return the first Tblsearcharticles filtered by the DomainKey column
 * @method     Tblsearcharticles findOneByTags(string $Tags) Return the first Tblsearcharticles filtered by the Tags column
 * @method     Tblsearcharticles findOneByFeedImage(string $FeedImage) Return the first Tblsearcharticles filtered by the FeedImage column
 * @method     Tblsearcharticles findOneByFeedQuote(string $FeedQuote) Return the first Tblsearcharticles filtered by the FeedQuote column
 * @method     Tblsearcharticles findOneByArticleFeedback(string $ArticleFeedback) Return the first Tblsearcharticles filtered by the ArticleFeedback column
 * @method     Tblsearcharticles findOneByMetaDesc(string $MetaDesc) Return the first Tblsearcharticles filtered by the MetaDesc column
 * @method     Tblsearcharticles findOneByPage2(string $Page2) Return the first Tblsearcharticles filtered by the Page2 column
 * @method     Tblsearcharticles findOneByCanon(string $Canon) Return the first Tblsearcharticles filtered by the Canon column
 * @method     Tblsearcharticles findOneByGUID(string $GUID) Return the first Tblsearcharticles filtered by the GUID column
 * @method     Tblsearcharticles findOneByIsApplied(int $IsApplied) Return the first Tblsearcharticles filtered by the IsApplied column
 * @method     Tblsearcharticles findOneByModDate(string $ModDate) Return the first Tblsearcharticles filtered by the ModDate column
 *
 * @method     array findBySearchArticleID(int $SearchArticleID) Return Tblsearcharticles objects filtered by the SearchArticleID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearcharticles objects filtered by the SearchListingID column
 * @method     array findByUserID(int $UserID) Return Tblsearcharticles objects filtered by the UserID column
 * @method     array findByIsApproved(int $IsApproved) Return Tblsearcharticles objects filtered by the IsApproved column
 * @method     array findByIsRejected(int $IsRejected) Return Tblsearcharticles objects filtered by the IsRejected column
 * @method     array findByReviewedBy(int $ReviewedBy) Return Tblsearcharticles objects filtered by the ReviewedBy column
 * @method     array findByReviewedDate(string $ReviewedDate) Return Tblsearcharticles objects filtered by the ReviewedDate column
 * @method     array findByPostDate(string $PostDate) Return Tblsearcharticles objects filtered by the PostDate column
 * @method     array findByArticleTitle(string $ArticleTitle) Return Tblsearcharticles objects filtered by the ArticleTitle column
 * @method     array findByArticleText(string $ArticleText) Return Tblsearcharticles objects filtered by the ArticleText column
 * @method     array findByDomainKey(string $DomainKey) Return Tblsearcharticles objects filtered by the DomainKey column
 * @method     array findByTags(string $Tags) Return Tblsearcharticles objects filtered by the Tags column
 * @method     array findByFeedImage(string $FeedImage) Return Tblsearcharticles objects filtered by the FeedImage column
 * @method     array findByFeedQuote(string $FeedQuote) Return Tblsearcharticles objects filtered by the FeedQuote column
 * @method     array findByArticleFeedback(string $ArticleFeedback) Return Tblsearcharticles objects filtered by the ArticleFeedback column
 * @method     array findByMetaDesc(string $MetaDesc) Return Tblsearcharticles objects filtered by the MetaDesc column
 * @method     array findByPage2(string $Page2) Return Tblsearcharticles objects filtered by the Page2 column
 * @method     array findByCanon(string $Canon) Return Tblsearcharticles objects filtered by the Canon column
 * @method     array findByGUID(string $GUID) Return Tblsearcharticles objects filtered by the GUID column
 * @method     array findByIsApplied(int $IsApplied) Return Tblsearcharticles objects filtered by the IsApplied column
 * @method     array findByModDate(string $ModDate) Return Tblsearcharticles objects filtered by the ModDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearcharticlesQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearcharticlesQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearcharticles', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearcharticlesQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearcharticlesQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearcharticlesQuery) {
			return $criteria;
		}
		$query = new TblsearcharticlesQuery();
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
	 * @return    Tblsearcharticles|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearcharticlesPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearcharticlesPeer::SEARCHARTICLEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearcharticlesPeer::SEARCHARTICLEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SearchArticleID column
	 * 
	 * @param     int|array $searchArticleID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterBySearchArticleID($searchArticleID = null, $comparison = null)
	{
		if (is_array($searchArticleID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::SEARCHARTICLEID, $searchArticleID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the IsApproved column
	 * 
	 * @param     int|array $isApproved The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByIsApproved($isApproved = null, $comparison = null)
	{
		if (is_array($isApproved)) {
			$useMinMax = false;
			if (isset($isApproved['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::ISAPPROVED, $isApproved['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isApproved['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::ISAPPROVED, $isApproved['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::ISAPPROVED, $isApproved, $comparison);
	}

	/**
	 * Filter the query on the IsRejected column
	 * 
	 * @param     int|array $isRejected The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByIsRejected($isRejected = null, $comparison = null)
	{
		if (is_array($isRejected)) {
			$useMinMax = false;
			if (isset($isRejected['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::ISREJECTED, $isRejected['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isRejected['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::ISREJECTED, $isRejected['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::ISREJECTED, $isRejected, $comparison);
	}

	/**
	 * Filter the query on the ReviewedBy column
	 * 
	 * @param     int|array $reviewedBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByReviewedBy($reviewedBy = null, $comparison = null)
	{
		if (is_array($reviewedBy)) {
			$useMinMax = false;
			if (isset($reviewedBy['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::REVIEWEDBY, $reviewedBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($reviewedBy['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::REVIEWEDBY, $reviewedBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::REVIEWEDBY, $reviewedBy, $comparison);
	}

	/**
	 * Filter the query on the ReviewedDate column
	 * 
	 * @param     string|array $reviewedDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByReviewedDate($reviewedDate = null, $comparison = null)
	{
		if (is_array($reviewedDate)) {
			$useMinMax = false;
			if (isset($reviewedDate['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::REVIEWEDDATE, $reviewedDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($reviewedDate['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::REVIEWEDDATE, $reviewedDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::REVIEWEDDATE, $reviewedDate, $comparison);
	}

	/**
	 * Filter the query on the PostDate column
	 * 
	 * @param     string|array $postDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByPostDate($postDate = null, $comparison = null)
	{
		if (is_array($postDate)) {
			$useMinMax = false;
			if (isset($postDate['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::POSTDATE, $postDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($postDate['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::POSTDATE, $postDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::POSTDATE, $postDate, $comparison);
	}

	/**
	 * Filter the query on the ArticleTitle column
	 * 
	 * @param     string $articleTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByArticleTitle($articleTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($articleTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $articleTitle)) {
				$articleTitle = str_replace('*', '%', $articleTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::ARTICLETITLE, $articleTitle, $comparison);
	}

	/**
	 * Filter the query on the ArticleText column
	 * 
	 * @param     string $articleText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByArticleText($articleText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($articleText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $articleText)) {
				$articleText = str_replace('*', '%', $articleText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::ARTICLETEXT, $articleText, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearcharticlesPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Filter the query on the Tags column
	 * 
	 * @param     string $tags The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByTags($tags = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($tags)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $tags)) {
				$tags = str_replace('*', '%', $tags);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::TAGS, $tags, $comparison);
	}

	/**
	 * Filter the query on the FeedImage column
	 * 
	 * @param     string $feedImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearcharticlesPeer::FEEDIMAGE, $feedImage, $comparison);
	}

	/**
	 * Filter the query on the FeedQuote column
	 * 
	 * @param     string $feedQuote The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByFeedQuote($feedQuote = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($feedQuote)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $feedQuote)) {
				$feedQuote = str_replace('*', '%', $feedQuote);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::FEEDQUOTE, $feedQuote, $comparison);
	}

	/**
	 * Filter the query on the ArticleFeedback column
	 * 
	 * @param     string $articleFeedback The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByArticleFeedback($articleFeedback = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($articleFeedback)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $articleFeedback)) {
				$articleFeedback = str_replace('*', '%', $articleFeedback);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::ARTICLEFEEDBACK, $articleFeedback, $comparison);
	}

	/**
	 * Filter the query on the MetaDesc column
	 * 
	 * @param     string $metaDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByMetaDesc($metaDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($metaDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $metaDesc)) {
				$metaDesc = str_replace('*', '%', $metaDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::METADESC, $metaDesc, $comparison);
	}

	/**
	 * Filter the query on the Page2 column
	 * 
	 * @param     string $page2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByPage2($page2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($page2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $page2)) {
				$page2 = str_replace('*', '%', $page2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::PAGE2, $page2, $comparison);
	}

	/**
	 * Filter the query on the Canon column
	 * 
	 * @param     string $canon The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByCanon($canon = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($canon)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $canon)) {
				$canon = str_replace('*', '%', $canon);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::CANON, $canon, $comparison);
	}

	/**
	 * Filter the query on the GUID column
	 * 
	 * @param     string $gUID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByGUID($gUID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($gUID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $gUID)) {
				$gUID = str_replace('*', '%', $gUID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::GUID, $gUID, $comparison);
	}

	/**
	 * Filter the query on the IsApplied column
	 * 
	 * @param     int|array $isApplied The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByIsApplied($isApplied = null, $comparison = null)
	{
		if (is_array($isApplied)) {
			$useMinMax = false;
			if (isset($isApplied['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::ISAPPLIED, $isApplied['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isApplied['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::ISAPPLIED, $isApplied['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::ISAPPLIED, $isApplied, $comparison);
	}

	/**
	 * Filter the query on the ModDate column
	 * 
	 * @param     string|array $modDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function filterByModDate($modDate = null, $comparison = null)
	{
		if (is_array($modDate)) {
			$useMinMax = false;
			if (isset($modDate['min'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::MODDATE, $modDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($modDate['max'])) {
				$this->addUsingAlias(TblsearcharticlesPeer::MODDATE, $modDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearcharticlesPeer::MODDATE, $modDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearcharticles $tblsearcharticles Object to remove from the list of results
	 *
	 * @return    TblsearcharticlesQuery The current query, for fluid interface
	 */
	public function prune($tblsearcharticles = null)
	{
		if ($tblsearcharticles) {
			$this->addUsingAlias(TblsearcharticlesPeer::SEARCHARTICLEID, $tblsearcharticles->getSearchArticleID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearcharticlesQuery
