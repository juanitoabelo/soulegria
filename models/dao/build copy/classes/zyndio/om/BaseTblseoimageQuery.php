<?php


/**
 * Base class that represents a query for the 'tblSEOImage' table.
 *
 * 
 *
 * @method     TblseoimageQuery orderBySEOImageID($order = Criteria::ASC) Order by the SEOImageID column
 * @method     TblseoimageQuery orderByCategoryID($order = Criteria::ASC) Order by the CategoryID column
 * @method     TblseoimageQuery orderByRegionID($order = Criteria::ASC) Order by the RegionID column
 * @method     TblseoimageQuery orderByImageHTML($order = Criteria::ASC) Order by the ImageHTML column
 *
 * @method     TblseoimageQuery groupBySEOImageID() Group by the SEOImageID column
 * @method     TblseoimageQuery groupByCategoryID() Group by the CategoryID column
 * @method     TblseoimageQuery groupByRegionID() Group by the RegionID column
 * @method     TblseoimageQuery groupByImageHTML() Group by the ImageHTML column
 *
 * @method     TblseoimageQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblseoimageQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblseoimageQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblseoimage findOne(PropelPDO $con = null) Return the first Tblseoimage matching the query
 * @method     Tblseoimage findOneOrCreate(PropelPDO $con = null) Return the first Tblseoimage matching the query, or a new Tblseoimage object populated from the query conditions when no match is found
 *
 * @method     Tblseoimage findOneBySEOImageID(int $SEOImageID) Return the first Tblseoimage filtered by the SEOImageID column
 * @method     Tblseoimage findOneByCategoryID(int $CategoryID) Return the first Tblseoimage filtered by the CategoryID column
 * @method     Tblseoimage findOneByRegionID(int $RegionID) Return the first Tblseoimage filtered by the RegionID column
 * @method     Tblseoimage findOneByImageHTML(string $ImageHTML) Return the first Tblseoimage filtered by the ImageHTML column
 *
 * @method     array findBySEOImageID(int $SEOImageID) Return Tblseoimage objects filtered by the SEOImageID column
 * @method     array findByCategoryID(int $CategoryID) Return Tblseoimage objects filtered by the CategoryID column
 * @method     array findByRegionID(int $RegionID) Return Tblseoimage objects filtered by the RegionID column
 * @method     array findByImageHTML(string $ImageHTML) Return Tblseoimage objects filtered by the ImageHTML column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblseoimageQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblseoimageQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblseoimage', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblseoimageQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblseoimageQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblseoimageQuery) {
			return $criteria;
		}
		$query = new TblseoimageQuery();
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
	 * @return    Tblseoimage|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblseoimagePeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblseoimageQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblseoimagePeer::SEOIMAGEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblseoimageQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblseoimagePeer::SEOIMAGEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SEOImageID column
	 * 
	 * @param     int|array $sEOImageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblseoimageQuery The current query, for fluid interface
	 */
	public function filterBySEOImageID($sEOImageID = null, $comparison = null)
	{
		if (is_array($sEOImageID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblseoimagePeer::SEOIMAGEID, $sEOImageID, $comparison);
	}

	/**
	 * Filter the query on the CategoryID column
	 * 
	 * @param     int|array $categoryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblseoimageQuery The current query, for fluid interface
	 */
	public function filterByCategoryID($categoryID = null, $comparison = null)
	{
		if (is_array($categoryID)) {
			$useMinMax = false;
			if (isset($categoryID['min'])) {
				$this->addUsingAlias(TblseoimagePeer::CATEGORYID, $categoryID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($categoryID['max'])) {
				$this->addUsingAlias(TblseoimagePeer::CATEGORYID, $categoryID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblseoimagePeer::CATEGORYID, $categoryID, $comparison);
	}

	/**
	 * Filter the query on the RegionID column
	 * 
	 * @param     int|array $regionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblseoimageQuery The current query, for fluid interface
	 */
	public function filterByRegionID($regionID = null, $comparison = null)
	{
		if (is_array($regionID)) {
			$useMinMax = false;
			if (isset($regionID['min'])) {
				$this->addUsingAlias(TblseoimagePeer::REGIONID, $regionID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($regionID['max'])) {
				$this->addUsingAlias(TblseoimagePeer::REGIONID, $regionID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblseoimagePeer::REGIONID, $regionID, $comparison);
	}

	/**
	 * Filter the query on the ImageHTML column
	 * 
	 * @param     string $imageHTML The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblseoimageQuery The current query, for fluid interface
	 */
	public function filterByImageHTML($imageHTML = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($imageHTML)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $imageHTML)) {
				$imageHTML = str_replace('*', '%', $imageHTML);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblseoimagePeer::IMAGEHTML, $imageHTML, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblseoimage $tblseoimage Object to remove from the list of results
	 *
	 * @return    TblseoimageQuery The current query, for fluid interface
	 */
	public function prune($tblseoimage = null)
	{
		if ($tblseoimage) {
			$this->addUsingAlias(TblseoimagePeer::SEOIMAGEID, $tblseoimage->getSEOImageID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblseoimageQuery
