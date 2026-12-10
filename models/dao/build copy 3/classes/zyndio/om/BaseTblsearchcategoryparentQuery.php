<?php


/**
 * Base class that represents a query for the 'tblSearchCategoryParent' table.
 *
 * 
 *
 * @method     TblsearchcategoryparentQuery orderByCategoryParentID($order = Criteria::ASC) Order by the SearchCategoryParentID column
 * @method     TblsearchcategoryparentQuery orderByCategoryID($order = Criteria::ASC) Order by the CategoryID column
 * @method     TblsearchcategoryparentQuery orderByParentID($order = Criteria::ASC) Order by the ParentID column
 *
 * @method     TblsearchcategoryparentQuery groupByCategoryParentID() Group by the SearchCategoryParentID column
 * @method     TblsearchcategoryparentQuery groupByCategoryID() Group by the CategoryID column
 * @method     TblsearchcategoryparentQuery groupByParentID() Group by the ParentID column
 *
 * @method     TblsearchcategoryparentQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchcategoryparentQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchcategoryparentQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchcategoryparent findOne(PropelPDO $con = null) Return the first Tblsearchcategoryparent matching the query
 * @method     Tblsearchcategoryparent findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchcategoryparent matching the query, or a new Tblsearchcategoryparent object populated from the query conditions when no match is found
 *
 * @method     Tblsearchcategoryparent findOneByCategoryParentID(int $SearchCategoryParentID) Return the first Tblsearchcategoryparent filtered by the SearchCategoryParentID column
 * @method     Tblsearchcategoryparent findOneByCategoryID(int $CategoryID) Return the first Tblsearchcategoryparent filtered by the CategoryID column
 * @method     Tblsearchcategoryparent findOneByParentID(int $ParentID) Return the first Tblsearchcategoryparent filtered by the ParentID column
 *
 * @method     array findByCategoryParentID(int $SearchCategoryParentID) Return Tblsearchcategoryparent objects filtered by the SearchCategoryParentID column
 * @method     array findByCategoryID(int $CategoryID) Return Tblsearchcategoryparent objects filtered by the CategoryID column
 * @method     array findByParentID(int $ParentID) Return Tblsearchcategoryparent objects filtered by the ParentID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchcategoryparentQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchcategoryparentQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchcategoryparent', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchcategoryparentQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchcategoryparentQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchcategoryparentQuery) {
			return $criteria;
		}
		$query = new TblsearchcategoryparentQuery();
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
	 * @return    Tblsearchcategoryparent|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchcategoryparentPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchcategoryparentQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchcategoryparentPeer::SEARCHCATEGORYPARENTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchcategoryparentQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchcategoryparentPeer::SEARCHCATEGORYPARENTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SearchCategoryParentID column
	 * 
	 * @param     int|array $categoryParentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryparentQuery The current query, for fluid interface
	 */
	public function filterByCategoryParentID($categoryParentID = null, $comparison = null)
	{
		if (is_array($categoryParentID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchcategoryparentPeer::SEARCHCATEGORYPARENTID, $categoryParentID, $comparison);
	}

	/**
	 * Filter the query on the CategoryID column
	 * 
	 * @param     int|array $categoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryparentQuery The current query, for fluid interface
	 */
	public function filterByCategoryID($categoryID = null, $comparison = null)
	{
		if (is_array($categoryID)) {
			$useMinMax = false;
			if (isset($categoryID['min'])) {
				$this->addUsingAlias(TblsearchcategoryparentPeer::CATEGORYID, $categoryID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($categoryID['max'])) {
				$this->addUsingAlias(TblsearchcategoryparentPeer::CATEGORYID, $categoryID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryparentPeer::CATEGORYID, $categoryID, $comparison);
	}

	/**
	 * Filter the query on the ParentID column
	 * 
	 * @param     int|array $parentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryparentQuery The current query, for fluid interface
	 */
	public function filterByParentID($parentID = null, $comparison = null)
	{
		if (is_array($parentID)) {
			$useMinMax = false;
			if (isset($parentID['min'])) {
				$this->addUsingAlias(TblsearchcategoryparentPeer::PARENTID, $parentID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($parentID['max'])) {
				$this->addUsingAlias(TblsearchcategoryparentPeer::PARENTID, $parentID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryparentPeer::PARENTID, $parentID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchcategoryparent $tblsearchcategoryparent Object to remove from the list of results
	 *
	 * @return    TblsearchcategoryparentQuery The current query, for fluid interface
	 */
	public function prune($tblsearchcategoryparent = null)
	{
		if ($tblsearchcategoryparent) {
			$this->addUsingAlias(TblsearchcategoryparentPeer::SEARCHCATEGORYPARENTID, $tblsearchcategoryparent->getCategoryParentID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchcategoryparentQuery
