<?php


/**
 * Base class that represents a query for the 'tblSearchCategoryGroups' table.
 *
 * 
 *
 * @method     TblsearchcategorygroupsQuery orderByGroupID($order = Criteria::ASC) Order by the GroupID column
 * @method     TblsearchcategorygroupsQuery orderByGroupName($order = Criteria::ASC) Order by the GroupName column
 * @method     TblsearchcategorygroupsQuery orderByGroupCatList($order = Criteria::ASC) Order by the GroupCatList column
 *
 * @method     TblsearchcategorygroupsQuery groupByGroupID() Group by the GroupID column
 * @method     TblsearchcategorygroupsQuery groupByGroupName() Group by the GroupName column
 * @method     TblsearchcategorygroupsQuery groupByGroupCatList() Group by the GroupCatList column
 *
 * @method     TblsearchcategorygroupsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchcategorygroupsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchcategorygroupsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchcategorygroups findOne(PropelPDO $con = null) Return the first Tblsearchcategorygroups matching the query
 * @method     Tblsearchcategorygroups findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchcategorygroups matching the query, or a new Tblsearchcategorygroups object populated from the query conditions when no match is found
 *
 * @method     Tblsearchcategorygroups findOneByGroupID(int $GroupID) Return the first Tblsearchcategorygroups filtered by the GroupID column
 * @method     Tblsearchcategorygroups findOneByGroupName(string $GroupName) Return the first Tblsearchcategorygroups filtered by the GroupName column
 * @method     Tblsearchcategorygroups findOneByGroupCatList(string $GroupCatList) Return the first Tblsearchcategorygroups filtered by the GroupCatList column
 *
 * @method     array findByGroupID(int $GroupID) Return Tblsearchcategorygroups objects filtered by the GroupID column
 * @method     array findByGroupName(string $GroupName) Return Tblsearchcategorygroups objects filtered by the GroupName column
 * @method     array findByGroupCatList(string $GroupCatList) Return Tblsearchcategorygroups objects filtered by the GroupCatList column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchcategorygroupsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchcategorygroupsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchcategorygroups', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchcategorygroupsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchcategorygroupsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchcategorygroupsQuery) {
			return $criteria;
		}
		$query = new TblsearchcategorygroupsQuery();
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
	 * @return    Tblsearchcategorygroups|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchcategorygroupsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchcategorygroupsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchcategorygroupsPeer::GROUPID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchcategorygroupsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchcategorygroupsPeer::GROUPID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the GroupID column
	 * 
	 * @param     int|array $groupID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategorygroupsQuery The current query, for fluid interface
	 */
	public function filterByGroupID($groupID = null, $comparison = null)
	{
		if (is_array($groupID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchcategorygroupsPeer::GROUPID, $groupID, $comparison);
	}

	/**
	 * Filter the query on the GroupName column
	 * 
	 * @param     string $groupName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategorygroupsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchcategorygroupsPeer::GROUPNAME, $groupName, $comparison);
	}

	/**
	 * Filter the query on the GroupCatList column
	 * 
	 * @param     string $groupCatList The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategorygroupsQuery The current query, for fluid interface
	 */
	public function filterByGroupCatList($groupCatList = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($groupCatList)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $groupCatList)) {
				$groupCatList = str_replace('*', '%', $groupCatList);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategorygroupsPeer::GROUPCATLIST, $groupCatList, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchcategorygroups $tblsearchcategorygroups Object to remove from the list of results
	 *
	 * @return    TblsearchcategorygroupsQuery The current query, for fluid interface
	 */
	public function prune($tblsearchcategorygroups = null)
	{
		if ($tblsearchcategorygroups) {
			$this->addUsingAlias(TblsearchcategorygroupsPeer::GROUPID, $tblsearchcategorygroups->getGroupID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchcategorygroupsQuery
