<?php


/**
 * Base class that represents a query for the 'tblSearchCategory' table.
 *
 * 
 *
 * @method     TblsearchcategoryQuery orderBySearchCategoryID($order = Criteria::ASC) Order by the SearchCategoryID column
 * @method     TblsearchcategoryQuery orderByCategoryName($order = Criteria::ASC) Order by the CategoryName column
 * @method     TblsearchcategoryQuery orderByCategoryDesc($order = Criteria::ASC) Order by the CategoryDesc column
 * @method     TblsearchcategoryQuery orderByCategoryImage($order = Criteria::ASC) Order by the CategoryImage column
 * @method     TblsearchcategoryQuery orderByCategoryLevel($order = Criteria::ASC) Order by the CategoryLevel column
 * @method     TblsearchcategoryQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 * @method     TblsearchcategoryQuery orderByStateDesc($order = Criteria::ASC) Order by the StateDesc column
 * @method     TblsearchcategoryQuery orderByCityDesc($order = Criteria::ASC) Order by the CityDesc column
 * @method     TblsearchcategoryQuery orderByStateInit($order = Criteria::ASC) Order by the StateInit column
 * @method     TblsearchcategoryQuery orderByCityInit($order = Criteria::ASC) Order by the CityInit column
 * @method     TblsearchcategoryQuery orderBySubCatInit($order = Criteria::ASC) Order by the SubCatInit column
 * @method     TblsearchcategoryQuery orderByFeedImageParent($order = Criteria::ASC) Order by the FeedImageParent column
 * @method     TblsearchcategoryQuery orderByFeedImageState($order = Criteria::ASC) Order by the FeedImageState column
 * @method     TblsearchcategoryQuery orderByFeedImageCity($order = Criteria::ASC) Order by the FeedImageCity column
 *
 * @method     TblsearchcategoryQuery groupBySearchCategoryID() Group by the SearchCategoryID column
 * @method     TblsearchcategoryQuery groupByCategoryName() Group by the CategoryName column
 * @method     TblsearchcategoryQuery groupByCategoryDesc() Group by the CategoryDesc column
 * @method     TblsearchcategoryQuery groupByCategoryImage() Group by the CategoryImage column
 * @method     TblsearchcategoryQuery groupByCategoryLevel() Group by the CategoryLevel column
 * @method     TblsearchcategoryQuery groupByDomainKey() Group by the DomainKey column
 * @method     TblsearchcategoryQuery groupByStateDesc() Group by the StateDesc column
 * @method     TblsearchcategoryQuery groupByCityDesc() Group by the CityDesc column
 * @method     TblsearchcategoryQuery groupByStateInit() Group by the StateInit column
 * @method     TblsearchcategoryQuery groupByCityInit() Group by the CityInit column
 * @method     TblsearchcategoryQuery groupBySubCatInit() Group by the SubCatInit column
 * @method     TblsearchcategoryQuery groupByFeedImageParent() Group by the FeedImageParent column
 * @method     TblsearchcategoryQuery groupByFeedImageState() Group by the FeedImageState column
 * @method     TblsearchcategoryQuery groupByFeedImageCity() Group by the FeedImageCity column
 *
 * @method     TblsearchcategoryQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchcategoryQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchcategoryQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchcategory findOne(PropelPDO $con = null) Return the first Tblsearchcategory matching the query
 * @method     Tblsearchcategory findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchcategory matching the query, or a new Tblsearchcategory object populated from the query conditions when no match is found
 *
 * @method     Tblsearchcategory findOneBySearchCategoryID(int $SearchCategoryID) Return the first Tblsearchcategory filtered by the SearchCategoryID column
 * @method     Tblsearchcategory findOneByCategoryName(string $CategoryName) Return the first Tblsearchcategory filtered by the CategoryName column
 * @method     Tblsearchcategory findOneByCategoryDesc(string $CategoryDesc) Return the first Tblsearchcategory filtered by the CategoryDesc column
 * @method     Tblsearchcategory findOneByCategoryImage(string $CategoryImage) Return the first Tblsearchcategory filtered by the CategoryImage column
 * @method     Tblsearchcategory findOneByCategoryLevel(int $CategoryLevel) Return the first Tblsearchcategory filtered by the CategoryLevel column
 * @method     Tblsearchcategory findOneByDomainKey(string $DomainKey) Return the first Tblsearchcategory filtered by the DomainKey column
 * @method     Tblsearchcategory findOneByStateDesc(string $StateDesc) Return the first Tblsearchcategory filtered by the StateDesc column
 * @method     Tblsearchcategory findOneByCityDesc(string $CityDesc) Return the first Tblsearchcategory filtered by the CityDesc column
 * @method     Tblsearchcategory findOneByStateInit(string $StateInit) Return the first Tblsearchcategory filtered by the StateInit column
 * @method     Tblsearchcategory findOneByCityInit(string $CityInit) Return the first Tblsearchcategory filtered by the CityInit column
 * @method     Tblsearchcategory findOneBySubCatInit(string $SubCatInit) Return the first Tblsearchcategory filtered by the SubCatInit column
 * @method     Tblsearchcategory findOneByFeedImageParent(string $FeedImageParent) Return the first Tblsearchcategory filtered by the FeedImageParent column
 * @method     Tblsearchcategory findOneByFeedImageState(string $FeedImageState) Return the first Tblsearchcategory filtered by the FeedImageState column
 * @method     Tblsearchcategory findOneByFeedImageCity(string $FeedImageCity) Return the first Tblsearchcategory filtered by the FeedImageCity column
 *
 * @method     array findBySearchCategoryID(int $SearchCategoryID) Return Tblsearchcategory objects filtered by the SearchCategoryID column
 * @method     array findByCategoryName(string $CategoryName) Return Tblsearchcategory objects filtered by the CategoryName column
 * @method     array findByCategoryDesc(string $CategoryDesc) Return Tblsearchcategory objects filtered by the CategoryDesc column
 * @method     array findByCategoryImage(string $CategoryImage) Return Tblsearchcategory objects filtered by the CategoryImage column
 * @method     array findByCategoryLevel(int $CategoryLevel) Return Tblsearchcategory objects filtered by the CategoryLevel column
 * @method     array findByDomainKey(string $DomainKey) Return Tblsearchcategory objects filtered by the DomainKey column
 * @method     array findByStateDesc(string $StateDesc) Return Tblsearchcategory objects filtered by the StateDesc column
 * @method     array findByCityDesc(string $CityDesc) Return Tblsearchcategory objects filtered by the CityDesc column
 * @method     array findByStateInit(string $StateInit) Return Tblsearchcategory objects filtered by the StateInit column
 * @method     array findByCityInit(string $CityInit) Return Tblsearchcategory objects filtered by the CityInit column
 * @method     array findBySubCatInit(string $SubCatInit) Return Tblsearchcategory objects filtered by the SubCatInit column
 * @method     array findByFeedImageParent(string $FeedImageParent) Return Tblsearchcategory objects filtered by the FeedImageParent column
 * @method     array findByFeedImageState(string $FeedImageState) Return Tblsearchcategory objects filtered by the FeedImageState column
 * @method     array findByFeedImageCity(string $FeedImageCity) Return Tblsearchcategory objects filtered by the FeedImageCity column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchcategoryQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchcategoryQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchcategory', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchcategoryQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchcategoryQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchcategoryQuery) {
			return $criteria;
		}
		$query = new TblsearchcategoryQuery();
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
	 * @return    Tblsearchcategory|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchcategoryPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchcategoryPeer::SEARCHCATEGORYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchcategoryPeer::SEARCHCATEGORYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SearchCategoryID column
	 * 
	 * @param     int|array $searchCategoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterBySearchCategoryID($searchCategoryID = null, $comparison = null)
	{
		if (is_array($searchCategoryID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::SEARCHCATEGORYID, $searchCategoryID, $comparison);
	}

	/**
	 * Filter the query on the CategoryName column
	 * 
	 * @param     string $categoryName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByCategoryName($categoryName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($categoryName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $categoryName)) {
				$categoryName = str_replace('*', '%', $categoryName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::CATEGORYNAME, $categoryName, $comparison);
	}

	/**
	 * Filter the query on the CategoryDesc column
	 * 
	 * @param     string $categoryDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByCategoryDesc($categoryDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($categoryDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $categoryDesc)) {
				$categoryDesc = str_replace('*', '%', $categoryDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::CATEGORYDESC, $categoryDesc, $comparison);
	}

	/**
	 * Filter the query on the CategoryImage column
	 * 
	 * @param     string $categoryImage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByCategoryImage($categoryImage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($categoryImage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $categoryImage)) {
				$categoryImage = str_replace('*', '%', $categoryImage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::CATEGORYIMAGE, $categoryImage, $comparison);
	}

	/**
	 * Filter the query on the CategoryLevel column
	 * 
	 * @param     int|array $categoryLevel The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByCategoryLevel($categoryLevel = null, $comparison = null)
	{
		if (is_array($categoryLevel)) {
			$useMinMax = false;
			if (isset($categoryLevel['min'])) {
				$this->addUsingAlias(TblsearchcategoryPeer::CATEGORYLEVEL, $categoryLevel['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($categoryLevel['max'])) {
				$this->addUsingAlias(TblsearchcategoryPeer::CATEGORYLEVEL, $categoryLevel['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::CATEGORYLEVEL, $categoryLevel, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblsearchcategoryPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Filter the query on the StateDesc column
	 * 
	 * @param     string $stateDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByStateDesc($stateDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($stateDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $stateDesc)) {
				$stateDesc = str_replace('*', '%', $stateDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::STATEDESC, $stateDesc, $comparison);
	}

	/**
	 * Filter the query on the CityDesc column
	 * 
	 * @param     string $cityDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByCityDesc($cityDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($cityDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $cityDesc)) {
				$cityDesc = str_replace('*', '%', $cityDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::CITYDESC, $cityDesc, $comparison);
	}

	/**
	 * Filter the query on the StateInit column
	 * 
	 * @param     string $stateInit The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByStateInit($stateInit = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($stateInit)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $stateInit)) {
				$stateInit = str_replace('*', '%', $stateInit);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::STATEINIT, $stateInit, $comparison);
	}

	/**
	 * Filter the query on the CityInit column
	 * 
	 * @param     string $cityInit The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByCityInit($cityInit = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($cityInit)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $cityInit)) {
				$cityInit = str_replace('*', '%', $cityInit);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::CITYINIT, $cityInit, $comparison);
	}

	/**
	 * Filter the query on the SubCatInit column
	 * 
	 * @param     string $subCatInit The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterBySubCatInit($subCatInit = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($subCatInit)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $subCatInit)) {
				$subCatInit = str_replace('*', '%', $subCatInit);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::SUBCATINIT, $subCatInit, $comparison);
	}

	/**
	 * Filter the query on the FeedImageParent column
	 * 
	 * @param     string $feedImageParent The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByFeedImageParent($feedImageParent = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($feedImageParent)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $feedImageParent)) {
				$feedImageParent = str_replace('*', '%', $feedImageParent);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::FEEDIMAGEPARENT, $feedImageParent, $comparison);
	}

	/**
	 * Filter the query on the FeedImageState column
	 * 
	 * @param     string $feedImageState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByFeedImageState($feedImageState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($feedImageState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $feedImageState)) {
				$feedImageState = str_replace('*', '%', $feedImageState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::FEEDIMAGESTATE, $feedImageState, $comparison);
	}

	/**
	 * Filter the query on the FeedImageCity column
	 * 
	 * @param     string $feedImageCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function filterByFeedImageCity($feedImageCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($feedImageCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $feedImageCity)) {
				$feedImageCity = str_replace('*', '%', $feedImageCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryPeer::FEEDIMAGECITY, $feedImageCity, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchcategory $tblsearchcategory Object to remove from the list of results
	 *
	 * @return    TblsearchcategoryQuery The current query, for fluid interface
	 */
	public function prune($tblsearchcategory = null)
	{
		if ($tblsearchcategory) {
			$this->addUsingAlias(TblsearchcategoryPeer::SEARCHCATEGORYID, $tblsearchcategory->getSearchCategoryID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchcategoryQuery
