<?php


/**
 * Base class that represents a query for the 'tblSearchTopicGroups' table.
 *
 * 
 *
 * @method     TblsearchtopicgroupsQuery orderByTopicGroupID($order = Criteria::ASC) Order by the TopicGroupID column
 * @method     TblsearchtopicgroupsQuery orderByGroupName($order = Criteria::ASC) Order by the GroupName column
 * @method     TblsearchtopicgroupsQuery orderByGroupDesc($order = Criteria::ASC) Order by the GroupDesc column
 * @method     TblsearchtopicgroupsQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TblsearchtopicgroupsQuery orderByFeedImage($order = Criteria::ASC) Order by the FeedImage column
 * @method     TblsearchtopicgroupsQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 * @method     TblsearchtopicgroupsQuery orderBySection2($order = Criteria::ASC) Order by the Section2 column
 * @method     TblsearchtopicgroupsQuery orderBySection3($order = Criteria::ASC) Order by the Section3 column
 * @method     TblsearchtopicgroupsQuery orderBySection4($order = Criteria::ASC) Order by the Section4 column
 * @method     TblsearchtopicgroupsQuery orderBySection5($order = Criteria::ASC) Order by the Section5 column
 * @method     TblsearchtopicgroupsQuery orderBySearchCategoryID($order = Criteria::ASC) Order by the SearchCategoryID column
 * @method     TblsearchtopicgroupsQuery orderByPostDate($order = Criteria::ASC) Order by the PostDate column
 * @method     TblsearchtopicgroupsQuery orderByModDate($order = Criteria::ASC) Order by the ModDate column
 *
 * @method     TblsearchtopicgroupsQuery groupByTopicGroupID() Group by the TopicGroupID column
 * @method     TblsearchtopicgroupsQuery groupByGroupName() Group by the GroupName column
 * @method     TblsearchtopicgroupsQuery groupByGroupDesc() Group by the GroupDesc column
 * @method     TblsearchtopicgroupsQuery groupByUserID() Group by the UserID column
 * @method     TblsearchtopicgroupsQuery groupByFeedImage() Group by the FeedImage column
 * @method     TblsearchtopicgroupsQuery groupByDomainKey() Group by the DomainKey column
 * @method     TblsearchtopicgroupsQuery groupBySection2() Group by the Section2 column
 * @method     TblsearchtopicgroupsQuery groupBySection3() Group by the Section3 column
 * @method     TblsearchtopicgroupsQuery groupBySection4() Group by the Section4 column
 * @method     TblsearchtopicgroupsQuery groupBySection5() Group by the Section5 column
 * @method     TblsearchtopicgroupsQuery groupBySearchCategoryID() Group by the SearchCategoryID column
 * @method     TblsearchtopicgroupsQuery groupByPostDate() Group by the PostDate column
 * @method     TblsearchtopicgroupsQuery groupByModDate() Group by the ModDate column
 *
 * @method     TblsearchtopicgroupsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchtopicgroupsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchtopicgroupsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchtopicgroups findOne(PropelPDO $con = null) Return the first Tblsearchtopicgroups matching the query
 * @method     Tblsearchtopicgroups findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchtopicgroups matching the query, or a new Tblsearchtopicgroups object populated from the query conditions when no match is found
 *
 * @method     Tblsearchtopicgroups findOneByTopicGroupID(int $TopicGroupID) Return the first Tblsearchtopicgroups filtered by the TopicGroupID column
 * @method     Tblsearchtopicgroups findOneByGroupName(string $GroupName) Return the first Tblsearchtopicgroups filtered by the GroupName column
 * @method     Tblsearchtopicgroups findOneByGroupDesc(string $GroupDesc) Return the first Tblsearchtopicgroups filtered by the GroupDesc column
 * @method     Tblsearchtopicgroups findOneByUserID(int $UserID) Return the first Tblsearchtopicgroups filtered by the UserID column
 * @method     Tblsearchtopicgroups findOneByFeedImage(string $FeedImage) Return the first Tblsearchtopicgroups filtered by the FeedImage column
 * @method     Tblsearchtopicgroups findOneByDomainKey(string $DomainKey) Return the first Tblsearchtopicgroups filtered by the DomainKey column
 * @method     Tblsearchtopicgroups findOneBySection2(string $Section2) Return the first Tblsearchtopicgroups filtered by the Section2 column
 * @method     Tblsearchtopicgroups findOneBySection3(string $Section3) Return the first Tblsearchtopicgroups filtered by the Section3 column
 * @method     Tblsearchtopicgroups findOneBySection4(string $Section4) Return the first Tblsearchtopicgroups filtered by the Section4 column
 * @method     Tblsearchtopicgroups findOneBySection5(string $Section5) Return the first Tblsearchtopicgroups filtered by the Section5 column
 * @method     Tblsearchtopicgroups findOneBySearchCategoryID(int $SearchCategoryID) Return the first Tblsearchtopicgroups filtered by the SearchCategoryID column
 * @method     Tblsearchtopicgroups findOneByPostDate(string $PostDate) Return the first Tblsearchtopicgroups filtered by the PostDate column
 * @method     Tblsearchtopicgroups findOneByModDate(string $ModDate) Return the first Tblsearchtopicgroups filtered by the ModDate column
 *
 * @method     array findByTopicGroupID(int $TopicGroupID) Return Tblsearchtopicgroups objects filtered by the TopicGroupID column
 * @method     array findByGroupName(string $GroupName) Return Tblsearchtopicgroups objects filtered by the GroupName column
 * @method     array findByGroupDesc(string $GroupDesc) Return Tblsearchtopicgroups objects filtered by the GroupDesc column
 * @method     array findByUserID(int $UserID) Return Tblsearchtopicgroups objects filtered by the UserID column
 * @method     array findByFeedImage(string $FeedImage) Return Tblsearchtopicgroups objects filtered by the FeedImage column
 * @method     array findByDomainKey(string $DomainKey) Return Tblsearchtopicgroups objects filtered by the DomainKey column
 * @method     array findBySection2(string $Section2) Return Tblsearchtopicgroups objects filtered by the Section2 column
 * @method     array findBySection3(string $Section3) Return Tblsearchtopicgroups objects filtered by the Section3 column
 * @method     array findBySection4(string $Section4) Return Tblsearchtopicgroups objects filtered by the Section4 column
 * @method     array findBySection5(string $Section5) Return Tblsearchtopicgroups objects filtered by the Section5 column
 * @method     array findBySearchCategoryID(int $SearchCategoryID) Return Tblsearchtopicgroups objects filtered by the SearchCategoryID column
 * @method     array findByPostDate(string $PostDate) Return Tblsearchtopicgroups objects filtered by the PostDate column
 * @method     array findByModDate(string $ModDate) Return Tblsearchtopicgroups objects filtered by the ModDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchtopicgroupsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchtopicgroupsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchtopicgroups', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchtopicgroupsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchtopicgroupsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchtopicgroupsQuery) {
			return $criteria;
		}
		$query = new TblsearchtopicgroupsQuery();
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
	 * @return    Tblsearchtopicgroups|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchtopicgroupsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::TOPICGROUPID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::TOPICGROUPID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the TopicGroupID column
	 * 
	 * @param     int|array $topicGroupID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterByTopicGroupID($topicGroupID = null, $comparison = null)
	{
		if (is_array($topicGroupID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::TOPICGROUPID, $topicGroupID, $comparison);
	}

	/**
	 * Filter the query on the GroupName column
	 * 
	 * @param     string $groupName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterByGroupName($groupName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($groupName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $groupName)) {
				$groupName = str_replace('*', '%', $groupName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::GROUPNAME, $groupName, $comparison);
	}

	/**
	 * Filter the query on the GroupDesc column
	 * 
	 * @param     string $groupDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterByGroupDesc($groupDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($groupDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $groupDesc)) {
				$groupDesc = str_replace('*', '%', $groupDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::GROUPDESC, $groupDesc, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TblsearchtopicgroupsPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TblsearchtopicgroupsPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the FeedImage column
	 * 
	 * @param     string $feedImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::FEEDIMAGE, $feedImage, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Filter the query on the Section2 column
	 * 
	 * @param     string $section2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterBySection2($section2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($section2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $section2)) {
				$section2 = str_replace('*', '%', $section2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::SECTION2, $section2, $comparison);
	}

	/**
	 * Filter the query on the Section3 column
	 * 
	 * @param     string $section3 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterBySection3($section3 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($section3)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $section3)) {
				$section3 = str_replace('*', '%', $section3);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::SECTION3, $section3, $comparison);
	}

	/**
	 * Filter the query on the Section4 column
	 * 
	 * @param     string $section4 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterBySection4($section4 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($section4)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $section4)) {
				$section4 = str_replace('*', '%', $section4);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::SECTION4, $section4, $comparison);
	}

	/**
	 * Filter the query on the Section5 column
	 * 
	 * @param     string $section5 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterBySection5($section5 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($section5)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $section5)) {
				$section5 = str_replace('*', '%', $section5);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::SECTION5, $section5, $comparison);
	}

	/**
	 * Filter the query on the SearchCategoryID column
	 * 
	 * @param     int|array $searchCategoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterBySearchCategoryID($searchCategoryID = null, $comparison = null)
	{
		if (is_array($searchCategoryID)) {
			$useMinMax = false;
			if (isset($searchCategoryID['min'])) {
				$this->addUsingAlias(TblsearchtopicgroupsPeer::SEARCHCATEGORYID, $searchCategoryID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchCategoryID['max'])) {
				$this->addUsingAlias(TblsearchtopicgroupsPeer::SEARCHCATEGORYID, $searchCategoryID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::SEARCHCATEGORYID, $searchCategoryID, $comparison);
	}

	/**
	 * Filter the query on the PostDate column
	 * 
	 * @param     string|array $postDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterByPostDate($postDate = null, $comparison = null)
	{
		if (is_array($postDate)) {
			$useMinMax = false;
			if (isset($postDate['min'])) {
				$this->addUsingAlias(TblsearchtopicgroupsPeer::POSTDATE, $postDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($postDate['max'])) {
				$this->addUsingAlias(TblsearchtopicgroupsPeer::POSTDATE, $postDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::POSTDATE, $postDate, $comparison);
	}

	/**
	 * Filter the query on the ModDate column
	 * 
	 * @param     string|array $modDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function filterByModDate($modDate = null, $comparison = null)
	{
		if (is_array($modDate)) {
			$useMinMax = false;
			if (isset($modDate['min'])) {
				$this->addUsingAlias(TblsearchtopicgroupsPeer::MODDATE, $modDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($modDate['max'])) {
				$this->addUsingAlias(TblsearchtopicgroupsPeer::MODDATE, $modDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchtopicgroupsPeer::MODDATE, $modDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchtopicgroups $tblsearchtopicgroups Object to remove from the list of results
	 *
	 * @return    TblsearchtopicgroupsQuery The current query, for fluid interface
	 */
	public function prune($tblsearchtopicgroups = null)
	{
		if ($tblsearchtopicgroups) {
			$this->addUsingAlias(TblsearchtopicgroupsPeer::TOPICGROUPID, $tblsearchtopicgroups->getTopicGroupID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchtopicgroupsQuery
