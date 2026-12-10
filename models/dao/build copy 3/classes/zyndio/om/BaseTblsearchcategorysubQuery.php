<?php


/**
 * Base class that represents a query for the 'tblSearchCategorySub' table.
 *
 * 
 *
 * @method     TblsearchcategorysubQuery orderBySearchCategorySubID($order = Criteria::ASC) Order by the SearchCategorySubID column
 * @method     TblsearchcategorysubQuery orderBySearchCategoryID($order = Criteria::ASC) Order by the SearchCategoryID column
 * @method     TblsearchcategorysubQuery orderBySubID($order = Criteria::ASC) Order by the SubID column
 *
 * @method     TblsearchcategorysubQuery groupBySearchCategorySubID() Group by the SearchCategorySubID column
 * @method     TblsearchcategorysubQuery groupBySearchCategoryID() Group by the SearchCategoryID column
 * @method     TblsearchcategorysubQuery groupBySubID() Group by the SubID column
 *
 * @method     TblsearchcategorysubQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchcategorysubQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchcategorysubQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchcategorysub findOne(PropelPDO $con = null) Return the first Tblsearchcategorysub matching the query
 * @method     Tblsearchcategorysub findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchcategorysub matching the query, or a new Tblsearchcategorysub object populated from the query conditions when no match is found
 *
 * @method     Tblsearchcategorysub findOneBySearchCategorySubID(int $SearchCategorySubID) Return the first Tblsearchcategorysub filtered by the SearchCategorySubID column
 * @method     Tblsearchcategorysub findOneBySearchCategoryID(int $SearchCategoryID) Return the first Tblsearchcategorysub filtered by the SearchCategoryID column
 * @method     Tblsearchcategorysub findOneBySubID(int $SubID) Return the first Tblsearchcategorysub filtered by the SubID column
 *
 * @method     array findBySearchCategorySubID(int $SearchCategorySubID) Return Tblsearchcategorysub objects filtered by the SearchCategorySubID column
 * @method     array findBySearchCategoryID(int $SearchCategoryID) Return Tblsearchcategorysub objects filtered by the SearchCategoryID column
 * @method     array findBySubID(int $SubID) Return Tblsearchcategorysub objects filtered by the SubID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchcategorysubQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchcategorysubQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchcategorysub', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchcategorysubQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchcategorysubQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchcategorysubQuery) {
			return $criteria;
		}
		$query = new TblsearchcategorysubQuery();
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
	 * @return    Tblsearchcategorysub|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchcategorysubPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchcategorysubQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchcategorysubPeer::SEARCHCATEGORYSUBID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchcategorysubQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchcategorysubPeer::SEARCHCATEGORYSUBID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SearchCategorySubID column
	 * 
	 * @param     int|array $searchCategorySubID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategorysubQuery The current query, for fluid interface
	 */
	public function filterBySearchCategorySubID($searchCategorySubID = null, $comparison = null)
	{
		if (is_array($searchCategorySubID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchcategorysubPeer::SEARCHCATEGORYSUBID, $searchCategorySubID, $comparison);
	}

	/**
	 * Filter the query on the SearchCategoryID column
	 * 
	 * @param     int|array $searchCategoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategorysubQuery The current query, for fluid interface
	 */
	public function filterBySearchCategoryID($searchCategoryID = null, $comparison = null)
	{
		if (is_array($searchCategoryID)) {
			$useMinMax = false;
			if (isset($searchCategoryID['min'])) {
				$this->addUsingAlias(TblsearchcategorysubPeer::SEARCHCATEGORYID, $searchCategoryID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchCategoryID['max'])) {
				$this->addUsingAlias(TblsearchcategorysubPeer::SEARCHCATEGORYID, $searchCategoryID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchcategorysubPeer::SEARCHCATEGORYID, $searchCategoryID, $comparison);
	}

	/**
	 * Filter the query on the SubID column
	 * 
	 * @param     int|array $subID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategorysubQuery The current query, for fluid interface
	 */
	public function filterBySubID($subID = null, $comparison = null)
	{
		if (is_array($subID)) {
			$useMinMax = false;
			if (isset($subID['min'])) {
				$this->addUsingAlias(TblsearchcategorysubPeer::SUBID, $subID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($subID['max'])) {
				$this->addUsingAlias(TblsearchcategorysubPeer::SUBID, $subID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchcategorysubPeer::SUBID, $subID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchcategorysub $tblsearchcategorysub Object to remove from the list of results
	 *
	 * @return    TblsearchcategorysubQuery The current query, for fluid interface
	 */
	public function prune($tblsearchcategorysub = null)
	{
		if ($tblsearchcategorysub) {
			$this->addUsingAlias(TblsearchcategorysubPeer::SEARCHCATEGORYSUBID, $tblsearchcategorysub->getSearchCategorySubID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchcategorysubQuery
