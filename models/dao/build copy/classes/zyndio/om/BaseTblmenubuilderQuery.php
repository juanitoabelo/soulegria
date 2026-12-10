<?php


/**
 * Base class that represents a query for the 'tblMenuBuilder' table.
 *
 * 
 *
 * @method     TblmenubuilderQuery orderByMenuBuilderID($order = Criteria::ASC) Order by the MenuBuilderID column
 * @method     TblmenubuilderQuery orderByParentID($order = Criteria::ASC) Order by the ParentID column
 * @method     TblmenubuilderQuery orderByDisplayText($order = Criteria::ASC) Order by the DisplayText column
 * @method     TblmenubuilderQuery orderByLink($order = Criteria::ASC) Order by the Link column
 * @method     TblmenubuilderQuery orderBySort($order = Criteria::ASC) Order by the Sort column
 * @method     TblmenubuilderQuery orderByMenuType($order = Criteria::ASC) Order by the MenuType column
 * @method     TblmenubuilderQuery orderByFeedID($order = Criteria::ASC) Order by the FeedID column
 * @method     TblmenubuilderQuery orderByFeedCount($order = Criteria::ASC) Order by the FeedCount column
 *
 * @method     TblmenubuilderQuery groupByMenuBuilderID() Group by the MenuBuilderID column
 * @method     TblmenubuilderQuery groupByParentID() Group by the ParentID column
 * @method     TblmenubuilderQuery groupByDisplayText() Group by the DisplayText column
 * @method     TblmenubuilderQuery groupByLink() Group by the Link column
 * @method     TblmenubuilderQuery groupBySort() Group by the Sort column
 * @method     TblmenubuilderQuery groupByMenuType() Group by the MenuType column
 * @method     TblmenubuilderQuery groupByFeedID() Group by the FeedID column
 * @method     TblmenubuilderQuery groupByFeedCount() Group by the FeedCount column
 *
 * @method     TblmenubuilderQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblmenubuilderQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblmenubuilderQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblmenubuilder findOne(PropelPDO $con = null) Return the first Tblmenubuilder matching the query
 * @method     Tblmenubuilder findOneOrCreate(PropelPDO $con = null) Return the first Tblmenubuilder matching the query, or a new Tblmenubuilder object populated from the query conditions when no match is found
 *
 * @method     Tblmenubuilder findOneByMenuBuilderID(int $MenuBuilderID) Return the first Tblmenubuilder filtered by the MenuBuilderID column
 * @method     Tblmenubuilder findOneByParentID(int $ParentID) Return the first Tblmenubuilder filtered by the ParentID column
 * @method     Tblmenubuilder findOneByDisplayText(string $DisplayText) Return the first Tblmenubuilder filtered by the DisplayText column
 * @method     Tblmenubuilder findOneByLink(string $Link) Return the first Tblmenubuilder filtered by the Link column
 * @method     Tblmenubuilder findOneBySort(int $Sort) Return the first Tblmenubuilder filtered by the Sort column
 * @method     Tblmenubuilder findOneByMenuType(string $MenuType) Return the first Tblmenubuilder filtered by the MenuType column
 * @method     Tblmenubuilder findOneByFeedID(int $FeedID) Return the first Tblmenubuilder filtered by the FeedID column
 * @method     Tblmenubuilder findOneByFeedCount(int $FeedCount) Return the first Tblmenubuilder filtered by the FeedCount column
 *
 * @method     array findByMenuBuilderID(int $MenuBuilderID) Return Tblmenubuilder objects filtered by the MenuBuilderID column
 * @method     array findByParentID(int $ParentID) Return Tblmenubuilder objects filtered by the ParentID column
 * @method     array findByDisplayText(string $DisplayText) Return Tblmenubuilder objects filtered by the DisplayText column
 * @method     array findByLink(string $Link) Return Tblmenubuilder objects filtered by the Link column
 * @method     array findBySort(int $Sort) Return Tblmenubuilder objects filtered by the Sort column
 * @method     array findByMenuType(string $MenuType) Return Tblmenubuilder objects filtered by the MenuType column
 * @method     array findByFeedID(int $FeedID) Return Tblmenubuilder objects filtered by the FeedID column
 * @method     array findByFeedCount(int $FeedCount) Return Tblmenubuilder objects filtered by the FeedCount column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblmenubuilderQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblmenubuilderQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblmenubuilder', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblmenubuilderQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblmenubuilderQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblmenubuilderQuery) {
			return $criteria;
		}
		$query = new TblmenubuilderQuery();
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
	 * @return    Tblmenubuilder|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblmenubuilderPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblmenubuilderPeer::MENUBUILDERID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblmenubuilderPeer::MENUBUILDERID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the MenuBuilderID column
	 * 
	 * @param     int|array $menuBuilderID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByMenuBuilderID($menuBuilderID = null, $comparison = null)
	{
		if (is_array($menuBuilderID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblmenubuilderPeer::MENUBUILDERID, $menuBuilderID, $comparison);
	}

	/**
	 * Filter the query on the ParentID column
	 * 
	 * @param     int|array $parentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByParentID($parentID = null, $comparison = null)
	{
		if (is_array($parentID)) {
			$useMinMax = false;
			if (isset($parentID['min'])) {
				$this->addUsingAlias(TblmenubuilderPeer::PARENTID, $parentID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($parentID['max'])) {
				$this->addUsingAlias(TblmenubuilderPeer::PARENTID, $parentID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmenubuilderPeer::PARENTID, $parentID, $comparison);
	}

	/**
	 * Filter the query on the DisplayText column
	 * 
	 * @param     string $displayText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByDisplayText($displayText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($displayText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $displayText)) {
				$displayText = str_replace('*', '%', $displayText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmenubuilderPeer::DISPLAYTEXT, $displayText, $comparison);
	}

	/**
	 * Filter the query on the Link column
	 * 
	 * @param     string $link The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByLink($link = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($link)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $link)) {
				$link = str_replace('*', '%', $link);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmenubuilderPeer::LINK, $link, $comparison);
	}

	/**
	 * Filter the query on the Sort column
	 * 
	 * @param     int|array $sort The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterBySort($sort = null, $comparison = null)
	{
		if (is_array($sort)) {
			$useMinMax = false;
			if (isset($sort['min'])) {
				$this->addUsingAlias(TblmenubuilderPeer::SORT, $sort['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($sort['max'])) {
				$this->addUsingAlias(TblmenubuilderPeer::SORT, $sort['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmenubuilderPeer::SORT, $sort, $comparison);
	}

	/**
	 * Filter the query on the MenuType column
	 * 
	 * @param     string $menuType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByMenuType($menuType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($menuType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $menuType)) {
				$menuType = str_replace('*', '%', $menuType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmenubuilderPeer::MENUTYPE, $menuType, $comparison);
	}

	/**
	 * Filter the query on the FeedID column
	 * 
	 * @param     int|array $feedID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByFeedID($feedID = null, $comparison = null)
	{
		if (is_array($feedID)) {
			$useMinMax = false;
			if (isset($feedID['min'])) {
				$this->addUsingAlias(TblmenubuilderPeer::FEEDID, $feedID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($feedID['max'])) {
				$this->addUsingAlias(TblmenubuilderPeer::FEEDID, $feedID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmenubuilderPeer::FEEDID, $feedID, $comparison);
	}

	/**
	 * Filter the query on the FeedCount column
	 * 
	 * @param     int|array $feedCount The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function filterByFeedCount($feedCount = null, $comparison = null)
	{
		if (is_array($feedCount)) {
			$useMinMax = false;
			if (isset($feedCount['min'])) {
				$this->addUsingAlias(TblmenubuilderPeer::FEEDCOUNT, $feedCount['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($feedCount['max'])) {
				$this->addUsingAlias(TblmenubuilderPeer::FEEDCOUNT, $feedCount['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmenubuilderPeer::FEEDCOUNT, $feedCount, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblmenubuilder $tblmenubuilder Object to remove from the list of results
	 *
	 * @return    TblmenubuilderQuery The current query, for fluid interface
	 */
	public function prune($tblmenubuilder = null)
	{
		if ($tblmenubuilder) {
			$this->addUsingAlias(TblmenubuilderPeer::MENUBUILDERID, $tblmenubuilder->getMenuBuilderID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblmenubuilderQuery
