<?php


/**
 * Base class that represents a query for the 'tblAdCategories' table.
 *
 * 
 *
 * @method     TbladcategoriesQuery orderByAdCategoryID($order = Criteria::ASC) Order by the AdCategoryID column
 * @method     TbladcategoriesQuery orderByAdID($order = Criteria::ASC) Order by the AdID column
 * @method     TbladcategoriesQuery orderByCategoryID($order = Criteria::ASC) Order by the CategoryID column
 *
 * @method     TbladcategoriesQuery groupByAdCategoryID() Group by the AdCategoryID column
 * @method     TbladcategoriesQuery groupByAdID() Group by the AdID column
 * @method     TbladcategoriesQuery groupByCategoryID() Group by the CategoryID column
 *
 * @method     TbladcategoriesQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbladcategoriesQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbladcategoriesQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbladcategories findOne(PropelPDO $con = null) Return the first Tbladcategories matching the query
 * @method     Tbladcategories findOneOrCreate(PropelPDO $con = null) Return the first Tbladcategories matching the query, or a new Tbladcategories object populated from the query conditions when no match is found
 *
 * @method     Tbladcategories findOneByAdCategoryID(int $AdCategoryID) Return the first Tbladcategories filtered by the AdCategoryID column
 * @method     Tbladcategories findOneByAdID(int $AdID) Return the first Tbladcategories filtered by the AdID column
 * @method     Tbladcategories findOneByCategoryID(int $CategoryID) Return the first Tbladcategories filtered by the CategoryID column
 *
 * @method     array findByAdCategoryID(int $AdCategoryID) Return Tbladcategories objects filtered by the AdCategoryID column
 * @method     array findByAdID(int $AdID) Return Tbladcategories objects filtered by the AdID column
 * @method     array findByCategoryID(int $CategoryID) Return Tbladcategories objects filtered by the CategoryID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbladcategoriesQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbladcategoriesQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbladcategories', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbladcategoriesQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbladcategoriesQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbladcategoriesQuery) {
			return $criteria;
		}
		$query = new TbladcategoriesQuery();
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
	 * @return    Tbladcategories|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbladcategoriesPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TbladcategoriesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbladcategoriesPeer::ADCATEGORYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbladcategoriesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbladcategoriesPeer::ADCATEGORYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the AdCategoryID column
	 * 
	 * @param     int|array $adCategoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladcategoriesQuery The current query, for fluid interface
	 */
	public function filterByAdCategoryID($adCategoryID = null, $comparison = null)
	{
		if (is_array($adCategoryID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbladcategoriesPeer::ADCATEGORYID, $adCategoryID, $comparison);
	}

	/**
	 * Filter the query on the AdID column
	 * 
	 * @param     int|array $adID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladcategoriesQuery The current query, for fluid interface
	 */
	public function filterByAdID($adID = null, $comparison = null)
	{
		if (is_array($adID)) {
			$useMinMax = false;
			if (isset($adID['min'])) {
				$this->addUsingAlias(TbladcategoriesPeer::ADID, $adID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($adID['max'])) {
				$this->addUsingAlias(TbladcategoriesPeer::ADID, $adID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladcategoriesPeer::ADID, $adID, $comparison);
	}

	/**
	 * Filter the query on the CategoryID column
	 * 
	 * @param     int|array $categoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladcategoriesQuery The current query, for fluid interface
	 */
	public function filterByCategoryID($categoryID = null, $comparison = null)
	{
		if (is_array($categoryID)) {
			$useMinMax = false;
			if (isset($categoryID['min'])) {
				$this->addUsingAlias(TbladcategoriesPeer::CATEGORYID, $categoryID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($categoryID['max'])) {
				$this->addUsingAlias(TbladcategoriesPeer::CATEGORYID, $categoryID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladcategoriesPeer::CATEGORYID, $categoryID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbladcategories $tbladcategories Object to remove from the list of results
	 *
	 * @return    TbladcategoriesQuery The current query, for fluid interface
	 */
	public function prune($tbladcategories = null)
	{
		if ($tbladcategories) {
			$this->addUsingAlias(TbladcategoriesPeer::ADCATEGORYID, $tbladcategories->getAdCategoryID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbladcategoriesQuery
