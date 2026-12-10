<?php


/**
 * Base class that represents a query for the 'tblSearchCategoryRegionContent' table.
 *
 * 
 *
 * @method     TblsearchcategoryregioncontentQuery orderByContentID($order = Criteria::ASC) Order by the ContentID column
 * @method     TblsearchcategoryregioncontentQuery orderBySearchCategoryID($order = Criteria::ASC) Order by the SearchCategoryID column
 * @method     TblsearchcategoryregioncontentQuery orderByRegionState($order = Criteria::ASC) Order by the RegionState column
 * @method     TblsearchcategoryregioncontentQuery orderByRegionStatePart($order = Criteria::ASC) Order by the RegionStatePart column
 * @method     TblsearchcategoryregioncontentQuery orderByCustomText($order = Criteria::ASC) Order by the CustomText column
 *
 * @method     TblsearchcategoryregioncontentQuery groupByContentID() Group by the ContentID column
 * @method     TblsearchcategoryregioncontentQuery groupBySearchCategoryID() Group by the SearchCategoryID column
 * @method     TblsearchcategoryregioncontentQuery groupByRegionState() Group by the RegionState column
 * @method     TblsearchcategoryregioncontentQuery groupByRegionStatePart() Group by the RegionStatePart column
 * @method     TblsearchcategoryregioncontentQuery groupByCustomText() Group by the CustomText column
 *
 * @method     TblsearchcategoryregioncontentQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchcategoryregioncontentQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchcategoryregioncontentQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchcategoryregioncontent findOne(PropelPDO $con = null) Return the first Tblsearchcategoryregioncontent matching the query
 * @method     Tblsearchcategoryregioncontent findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchcategoryregioncontent matching the query, or a new Tblsearchcategoryregioncontent object populated from the query conditions when no match is found
 *
 * @method     Tblsearchcategoryregioncontent findOneByContentID(int $ContentID) Return the first Tblsearchcategoryregioncontent filtered by the ContentID column
 * @method     Tblsearchcategoryregioncontent findOneBySearchCategoryID(int $SearchCategoryID) Return the first Tblsearchcategoryregioncontent filtered by the SearchCategoryID column
 * @method     Tblsearchcategoryregioncontent findOneByRegionState(string $RegionState) Return the first Tblsearchcategoryregioncontent filtered by the RegionState column
 * @method     Tblsearchcategoryregioncontent findOneByRegionStatePart(string $RegionStatePart) Return the first Tblsearchcategoryregioncontent filtered by the RegionStatePart column
 * @method     Tblsearchcategoryregioncontent findOneByCustomText(string $CustomText) Return the first Tblsearchcategoryregioncontent filtered by the CustomText column
 *
 * @method     array findByContentID(int $ContentID) Return Tblsearchcategoryregioncontent objects filtered by the ContentID column
 * @method     array findBySearchCategoryID(int $SearchCategoryID) Return Tblsearchcategoryregioncontent objects filtered by the SearchCategoryID column
 * @method     array findByRegionState(string $RegionState) Return Tblsearchcategoryregioncontent objects filtered by the RegionState column
 * @method     array findByRegionStatePart(string $RegionStatePart) Return Tblsearchcategoryregioncontent objects filtered by the RegionStatePart column
 * @method     array findByCustomText(string $CustomText) Return Tblsearchcategoryregioncontent objects filtered by the CustomText column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchcategoryregioncontentQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchcategoryregioncontentQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchcategoryregioncontent', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchcategoryregioncontentQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchcategoryregioncontentQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchcategoryregioncontentQuery) {
			return $criteria;
		}
		$query = new TblsearchcategoryregioncontentQuery();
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
	 * @return    Tblsearchcategoryregioncontent|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchcategoryregioncontentPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchcategoryregioncontentQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchcategoryregioncontentPeer::CONTENTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchcategoryregioncontentQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchcategoryregioncontentPeer::CONTENTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ContentID column
	 * 
	 * @param     int|array $contentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregioncontentQuery The current query, for fluid interface
	 */
	public function filterByContentID($contentID = null, $comparison = null)
	{
		if (is_array($contentID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchcategoryregioncontentPeer::CONTENTID, $contentID, $comparison);
	}

	/**
	 * Filter the query on the SearchCategoryID column
	 * 
	 * @param     int|array $searchCategoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregioncontentQuery The current query, for fluid interface
	 */
	public function filterBySearchCategoryID($searchCategoryID = null, $comparison = null)
	{
		if (is_array($searchCategoryID)) {
			$useMinMax = false;
			if (isset($searchCategoryID['min'])) {
				$this->addUsingAlias(TblsearchcategoryregioncontentPeer::SEARCHCATEGORYID, $searchCategoryID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchCategoryID['max'])) {
				$this->addUsingAlias(TblsearchcategoryregioncontentPeer::SEARCHCATEGORYID, $searchCategoryID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryregioncontentPeer::SEARCHCATEGORYID, $searchCategoryID, $comparison);
	}

	/**
	 * Filter the query on the RegionState column
	 * 
	 * @param     string $regionState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregioncontentQuery The current query, for fluid interface
	 */
	public function filterByRegionState($regionState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($regionState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $regionState)) {
				$regionState = str_replace('*', '%', $regionState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryregioncontentPeer::REGIONSTATE, $regionState, $comparison);
	}

	/**
	 * Filter the query on the RegionStatePart column
	 * 
	 * @param     string $regionStatePart The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregioncontentQuery The current query, for fluid interface
	 */
	public function filterByRegionStatePart($regionStatePart = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($regionStatePart)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $regionStatePart)) {
				$regionStatePart = str_replace('*', '%', $regionStatePart);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryregioncontentPeer::REGIONSTATEPART, $regionStatePart, $comparison);
	}

	/**
	 * Filter the query on the CustomText column
	 * 
	 * @param     string $customText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchcategoryregioncontentQuery The current query, for fluid interface
	 */
	public function filterByCustomText($customText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($customText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $customText)) {
				$customText = str_replace('*', '%', $customText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchcategoryregioncontentPeer::CUSTOMTEXT, $customText, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchcategoryregioncontent $tblsearchcategoryregioncontent Object to remove from the list of results
	 *
	 * @return    TblsearchcategoryregioncontentQuery The current query, for fluid interface
	 */
	public function prune($tblsearchcategoryregioncontent = null)
	{
		if ($tblsearchcategoryregioncontent) {
			$this->addUsingAlias(TblsearchcategoryregioncontentPeer::CONTENTID, $tblsearchcategoryregioncontent->getContentID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchcategoryregioncontentQuery
