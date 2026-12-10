<?php


/**
 * Base class that represents a query for the 'tblSearchTopics' table.
 *
 * 
 *
 * @method     TblsearchtopicsQuery orderBySearchTopicID($order = Criteria::ASC) Order by the SearchTopicID column
 * @method     TblsearchtopicsQuery orderByTopicName($order = Criteria::ASC) Order by the TopicName column
 * @method     TblsearchtopicsQuery orderByTopicDesc($order = Criteria::ASC) Order by the TopicDesc column
 * @method     TblsearchtopicsQuery orderByTopicGroup($order = Criteria::ASC) Order by the TopicGroup column
 * @method     TblsearchtopicsQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TblsearchtopicsQuery orderByFeedImage($order = Criteria::ASC) Order by the FeedImage column
 * @method     TblsearchtopicsQuery orderByIsSection1($order = Criteria::ASC) Order by the IsSection1 column
 * @method     TblsearchtopicsQuery orderByIsSection2($order = Criteria::ASC) Order by the IsSection2 column
 * @method     TblsearchtopicsQuery orderByIsSection3($order = Criteria::ASC) Order by the IsSection3 column
 * @method     TblsearchtopicsQuery orderByIsSection4($order = Criteria::ASC) Order by the IsSection4 column
 * @method     TblsearchtopicsQuery orderByIsSection5($order = Criteria::ASC) Order by the IsSection5 column
 * @method     TblsearchtopicsQuery orderByPostDate($order = Criteria::ASC) Order by the PostDate column
 * @method     TblsearchtopicsQuery orderByModDate($order = Criteria::ASC) Order by the ModDate column
 *
 * @method     TblsearchtopicsQuery groupBySearchTopicID() Group by the SearchTopicID column
 * @method     TblsearchtopicsQuery groupByTopicName() Group by the TopicName column
 * @method     TblsearchtopicsQuery groupByTopicDesc() Group by the TopicDesc column
 * @method     TblsearchtopicsQuery groupByTopicGroup() Group by the TopicGroup column
 * @method     TblsearchtopicsQuery groupByUserID() Group by the UserID column
 * @method     TblsearchtopicsQuery groupByFeedImage() Group by the FeedImage column
 * @method     TblsearchtopicsQuery groupByIsSection1() Group by the IsSection1 column
 * @method     TblsearchtopicsQuery groupByIsSection2() Group by the IsSection2 column
 * @method     TblsearchtopicsQuery groupByIsSection3() Group by the IsSection3 column
 * @method     TblsearchtopicsQuery groupByIsSection4() Group by the IsSection4 column
 * @method     TblsearchtopicsQuery groupByIsSection5() Group by the IsSection5 column
 * @method     TblsearchtopicsQuery groupByPostDate() Group by the PostDate column
 * @method     TblsearchtopicsQuery groupByModDate() Group by the ModDate column
 *
 * @method     TblsearchtopicsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchtopicsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchtopicsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchtopics findOne(PropelPDO $con = null) Return the first Tblsearchtopics matching the query
 * @method     Tblsearchtopics findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchtopics matching the query, or a new Tblsearchtopics object populated from the query conditions when no match is found
 *
 * @method     Tblsearchtopics findOneBySearchTopicID(int $SearchTopicID) Return the first Tblsearchtopics filtered by the SearchTopicID column
 * @method     Tblsearchtopics findOneByTopicName(string $TopicName) Return the first Tblsearchtopics filtered by the TopicName column
 * @method     Tblsearchtopics findOneByTopicDesc(string $TopicDesc) Return the first Tblsearchtopics filtered by the TopicDesc column
 * @method     Tblsearchtopics findOneByTopicGroup(int $TopicGroup) Return the first Tblsearchtopics filtered by the TopicGroup column
 * @method     Tblsearchtopics findOneByUserID(int $UserID) Return the first Tblsearchtopics filtered by the UserID column
 * @method     Tblsearchtopics findOneByFeedImage(string $FeedImage) Return the first Tblsearchtopics filtered by the FeedImage column
 * @method     Tblsearchtopics findOneByIsSection1(int $IsSection1) Return the first Tblsearchtopics filtered by the IsSection1 column
 * @method     Tblsearchtopics findOneByIsSection2(int $IsSection2) Return the first Tblsearchtopics filtered by the IsSection2 column
 * @method     Tblsearchtopics findOneByIsSection3(int $IsSection3) Return the first Tblsearchtopics filtered by the IsSection3 column
 * @method     Tblsearchtopics findOneByIsSection4(int $IsSection4) Return the first Tblsearchtopics filtered by the IsSection4 column
 * @method     Tblsearchtopics findOneByIsSection5(int $IsSection5) Return the first Tblsearchtopics filtered by the IsSection5 column
 * @method     Tblsearchtopics findOneByPostDate(string $PostDate) Return the first Tblsearchtopics filtered by the PostDate column
 * @method     Tblsearchtopics findOneByModDate(string $ModDate) Return the first Tblsearchtopics filtered by the ModDate column
 *
 * @method     array findBySearchTopicID(int $SearchTopicID) Return Tblsearchtopics objects filtered by the SearchTopicID column
 * @method     array findByTopicName(string $TopicName) Return Tblsearchtopics objects filtered by the TopicName column
 * @method     array findByTopicDesc(string $TopicDesc) Return Tblsearchtopics objects filtered by the TopicDesc column
 * @method     array findByTopicGroup(int $TopicGroup) Return Tblsearchtopics objects filtered by the TopicGroup column
 * @method     array findByUserID(int $UserID) Return Tblsearchtopics objects filtered by the UserID column
 * @method     array findByFeedImage(string $FeedImage) Return Tblsearchtopics objects filtered by the FeedImage column
 * @method     array findByIsSection1(int $IsSection1) Return Tblsearchtopics objects filtered by the IsSection1 column
 * @method     array findByIsSection2(int $IsSection2) Return Tblsearchtopics objects filtered by the IsSection2 column
 * @method     array findByIsSection3(int $IsSection3) Return Tblsearchtopics objects filtered by the IsSection3 column
 * @method     array findByIsSection4(int $IsSection4) Return Tblsearchtopics objects filtered by the IsSection4 column
 * @method     array findByIsSection5(int $IsSection5) Return Tblsearchtopics objects filtered by the IsSection5 column
 * @method     array findByPostDate(string $PostDate) Return Tblsearchtopics objects filtered by the PostDate column
 * @method     array findByModDate(string $ModDate) Return Tblsearchtopics objects filtered by the ModDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchtopicsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchtopicsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchtopics', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchtopicsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchtopicsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchtopicsQuery) {
			return $criteria;
		}
		$query = new TblsearchtopicsQuery();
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
	 * @return    Tblsearchtopics|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchtopicsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchtopicsPeer::SEARCHTOPICID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchtopicsPeer::SEARCHTOPICID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SearchTopicID column
	 * 
	 * @param     int|array $searchTopicID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterBySearchTopicID($searchTopicID = null, $comparison = null)
	{
		if (is_array($searchTopicID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::SEARCHTOPICID, $searchTopicID, $comparison);
	}

	/**
	 * Filter the query on the TopicName column
	 * 
	 * @param     string $topicName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByTopicName($topicName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($topicName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $topicName)) {
				$topicName = str_replace('*', '%', $topicName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::TOPICNAME, $topicName, $comparison);
	}

	/**
	 * Filter the query on the TopicDesc column
	 * 
	 * @param     string $topicDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByTopicDesc($topicDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($topicDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $topicDesc)) {
				$topicDesc = str_replace('*', '%', $topicDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::TOPICDESC, $topicDesc, $comparison);
	}

	/**
	 * Filter the query on the TopicGroup column
	 * 
	 * @param     int|array $topicGroup The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByTopicGroup($topicGroup = null, $comparison = null)
	{
		if (is_array($topicGroup)) {
			$useMinMax = false;
			if (isset($topicGroup['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::TOPICGROUP, $topicGroup['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($topicGroup['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::TOPICGROUP, $topicGroup['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::TOPICGROUP, $topicGroup, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the FeedImage column
	 * 
	 * @param     string $feedImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchtopicsPeer::FEEDIMAGE, $feedImage, $comparison);
	}

	/**
	 * Filter the query on the IsSection1 column
	 * 
	 * @param     int|array $isSection1 The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByIsSection1($isSection1 = null, $comparison = null)
	{
		if (is_array($isSection1)) {
			$useMinMax = false;
			if (isset($isSection1['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION1, $isSection1['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isSection1['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION1, $isSection1['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::ISSECTION1, $isSection1, $comparison);
	}

	/**
	 * Filter the query on the IsSection2 column
	 * 
	 * @param     int|array $isSection2 The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByIsSection2($isSection2 = null, $comparison = null)
	{
		if (is_array($isSection2)) {
			$useMinMax = false;
			if (isset($isSection2['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION2, $isSection2['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isSection2['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION2, $isSection2['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::ISSECTION2, $isSection2, $comparison);
	}

	/**
	 * Filter the query on the IsSection3 column
	 * 
	 * @param     int|array $isSection3 The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByIsSection3($isSection3 = null, $comparison = null)
	{
		if (is_array($isSection3)) {
			$useMinMax = false;
			if (isset($isSection3['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION3, $isSection3['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isSection3['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION3, $isSection3['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::ISSECTION3, $isSection3, $comparison);
	}

	/**
	 * Filter the query on the IsSection4 column
	 * 
	 * @param     int|array $isSection4 The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByIsSection4($isSection4 = null, $comparison = null)
	{
		if (is_array($isSection4)) {
			$useMinMax = false;
			if (isset($isSection4['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION4, $isSection4['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isSection4['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION4, $isSection4['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::ISSECTION4, $isSection4, $comparison);
	}

	/**
	 * Filter the query on the IsSection5 column
	 * 
	 * @param     int|array $isSection5 The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByIsSection5($isSection5 = null, $comparison = null)
	{
		if (is_array($isSection5)) {
			$useMinMax = false;
			if (isset($isSection5['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION5, $isSection5['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isSection5['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::ISSECTION5, $isSection5['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::ISSECTION5, $isSection5, $comparison);
	}

	/**
	 * Filter the query on the PostDate column
	 * 
	 * @param     string|array $postDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByPostDate($postDate = null, $comparison = null)
	{
		if (is_array($postDate)) {
			$useMinMax = false;
			if (isset($postDate['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::POSTDATE, $postDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($postDate['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::POSTDATE, $postDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::POSTDATE, $postDate, $comparison);
	}

	/**
	 * Filter the query on the ModDate column
	 * 
	 * @param     string|array $modDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function filterByModDate($modDate = null, $comparison = null)
	{
		if (is_array($modDate)) {
			$useMinMax = false;
			if (isset($modDate['min'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::MODDATE, $modDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($modDate['max'])) {
				$this->addUsingAlias(TblsearchtopicsPeer::MODDATE, $modDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicsPeer::MODDATE, $modDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchtopics $tblsearchtopics Object to remove from the list of results
	 *
	 * @return    TblsearchtopicsQuery The current query, for fluid interface
	 */
	public function prune($tblsearchtopics = null)
	{
		if ($tblsearchtopics) {
			$this->addUsingAlias(TblsearchtopicsPeer::SEARCHTOPICID, $tblsearchtopics->getSearchTopicID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchtopicsQuery
