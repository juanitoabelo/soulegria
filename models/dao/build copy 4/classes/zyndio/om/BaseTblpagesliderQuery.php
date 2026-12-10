<?php


/**
 * Base class that represents a query for the 'tblPageSlider' table.
 *
 * 
 *
 * @method     TblpagesliderQuery orderByPageSliderID($order = Criteria::ASC) Order by the PageSliderID column
 * @method     TblpagesliderQuery orderByPageID($order = Criteria::ASC) Order by the PageID column
 * @method     TblpagesliderQuery orderBySliderType($order = Criteria::ASC) Order by the SliderType column
 * @method     TblpagesliderQuery orderByImageSrc($order = Criteria::ASC) Order by the ImageSrc column
 * @method     TblpagesliderQuery orderByImageTitle($order = Criteria::ASC) Order by the ImageTitle column
 * @method     TblpagesliderQuery orderByImageSub($order = Criteria::ASC) Order by the ImageSub column
 * @method     TblpagesliderQuery orderByImageLink($order = Criteria::ASC) Order by the ImageLink column
 * @method     TblpagesliderQuery orderByImageSort($order = Criteria::ASC) Order by the ImageSort column
 *
 * @method     TblpagesliderQuery groupByPageSliderID() Group by the PageSliderID column
 * @method     TblpagesliderQuery groupByPageID() Group by the PageID column
 * @method     TblpagesliderQuery groupBySliderType() Group by the SliderType column
 * @method     TblpagesliderQuery groupByImageSrc() Group by the ImageSrc column
 * @method     TblpagesliderQuery groupByImageTitle() Group by the ImageTitle column
 * @method     TblpagesliderQuery groupByImageSub() Group by the ImageSub column
 * @method     TblpagesliderQuery groupByImageLink() Group by the ImageLink column
 * @method     TblpagesliderQuery groupByImageSort() Group by the ImageSort column
 *
 * @method     TblpagesliderQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblpagesliderQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblpagesliderQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblpageslider findOne(PropelPDO $con = null) Return the first Tblpageslider matching the query
 * @method     Tblpageslider findOneOrCreate(PropelPDO $con = null) Return the first Tblpageslider matching the query, or a new Tblpageslider object populated from the query conditions when no match is found
 *
 * @method     Tblpageslider findOneByPageSliderID(int $PageSliderID) Return the first Tblpageslider filtered by the PageSliderID column
 * @method     Tblpageslider findOneByPageID(int $PageID) Return the first Tblpageslider filtered by the PageID column
 * @method     Tblpageslider findOneBySliderType(string $SliderType) Return the first Tblpageslider filtered by the SliderType column
 * @method     Tblpageslider findOneByImageSrc(string $ImageSrc) Return the first Tblpageslider filtered by the ImageSrc column
 * @method     Tblpageslider findOneByImageTitle(string $ImageTitle) Return the first Tblpageslider filtered by the ImageTitle column
 * @method     Tblpageslider findOneByImageSub(string $ImageSub) Return the first Tblpageslider filtered by the ImageSub column
 * @method     Tblpageslider findOneByImageLink(string $ImageLink) Return the first Tblpageslider filtered by the ImageLink column
 * @method     Tblpageslider findOneByImageSort(int $ImageSort) Return the first Tblpageslider filtered by the ImageSort column
 *
 * @method     array findByPageSliderID(int $PageSliderID) Return Tblpageslider objects filtered by the PageSliderID column
 * @method     array findByPageID(int $PageID) Return Tblpageslider objects filtered by the PageID column
 * @method     array findBySliderType(string $SliderType) Return Tblpageslider objects filtered by the SliderType column
 * @method     array findByImageSrc(string $ImageSrc) Return Tblpageslider objects filtered by the ImageSrc column
 * @method     array findByImageTitle(string $ImageTitle) Return Tblpageslider objects filtered by the ImageTitle column
 * @method     array findByImageSub(string $ImageSub) Return Tblpageslider objects filtered by the ImageSub column
 * @method     array findByImageLink(string $ImageLink) Return Tblpageslider objects filtered by the ImageLink column
 * @method     array findByImageSort(int $ImageSort) Return Tblpageslider objects filtered by the ImageSort column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblpagesliderQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblpagesliderQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblpageslider', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblpagesliderQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblpagesliderQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblpagesliderQuery) {
			return $criteria;
		}
		$query = new TblpagesliderQuery();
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
	 * @return    Tblpageslider|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblpagesliderPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblpagesliderPeer::PAGESLIDERID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblpagesliderPeer::PAGESLIDERID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the PageSliderID column
	 * 
	 * @param     int|array $pageSliderID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByPageSliderID($pageSliderID = null, $comparison = null)
	{
		if (is_array($pageSliderID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblpagesliderPeer::PAGESLIDERID, $pageSliderID, $comparison);
	}

	/**
	 * Filter the query on the PageID column
	 * 
	 * @param     int|array $pageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByPageID($pageID = null, $comparison = null)
	{
		if (is_array($pageID)) {
			$useMinMax = false;
			if (isset($pageID['min'])) {
				$this->addUsingAlias(TblpagesliderPeer::PAGEID, $pageID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($pageID['max'])) {
				$this->addUsingAlias(TblpagesliderPeer::PAGEID, $pageID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpagesliderPeer::PAGEID, $pageID, $comparison);
	}

	/**
	 * Filter the query on the SliderType column
	 * 
	 * @param     string $sliderType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterBySliderType($sliderType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($sliderType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $sliderType)) {
				$sliderType = str_replace('*', '%', $sliderType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesliderPeer::SLIDERTYPE, $sliderType, $comparison);
	}

	/**
	 * Filter the query on the ImageSrc column
	 * 
	 * @param     string $imageSrc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByImageSrc($imageSrc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($imageSrc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $imageSrc)) {
				$imageSrc = str_replace('*', '%', $imageSrc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesliderPeer::IMAGESRC, $imageSrc, $comparison);
	}

	/**
	 * Filter the query on the ImageTitle column
	 * 
	 * @param     string $imageTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByImageTitle($imageTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($imageTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $imageTitle)) {
				$imageTitle = str_replace('*', '%', $imageTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesliderPeer::IMAGETITLE, $imageTitle, $comparison);
	}

	/**
	 * Filter the query on the ImageSub column
	 * 
	 * @param     string $imageSub The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByImageSub($imageSub = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($imageSub)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $imageSub)) {
				$imageSub = str_replace('*', '%', $imageSub);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesliderPeer::IMAGESUB, $imageSub, $comparison);
	}

	/**
	 * Filter the query on the ImageLink column
	 * 
	 * @param     string $imageLink The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByImageLink($imageLink = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($imageLink)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $imageLink)) {
				$imageLink = str_replace('*', '%', $imageLink);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpagesliderPeer::IMAGELINK, $imageLink, $comparison);
	}

	/**
	 * Filter the query on the ImageSort column
	 * 
	 * @param     int|array $imageSort The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function filterByImageSort($imageSort = null, $comparison = null)
	{
		if (is_array($imageSort)) {
			$useMinMax = false;
			if (isset($imageSort['min'])) {
				$this->addUsingAlias(TblpagesliderPeer::IMAGESORT, $imageSort['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($imageSort['max'])) {
				$this->addUsingAlias(TblpagesliderPeer::IMAGESORT, $imageSort['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblpagesliderPeer::IMAGESORT, $imageSort, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblpageslider $tblpageslider Object to remove from the list of results
	 *
	 * @return    TblpagesliderQuery The current query, for fluid interface
	 */
	public function prune($tblpageslider = null)
	{
		if ($tblpageslider) {
			$this->addUsingAlias(TblpagesliderPeer::PAGESLIDERID, $tblpageslider->getPageSliderID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblpagesliderQuery
