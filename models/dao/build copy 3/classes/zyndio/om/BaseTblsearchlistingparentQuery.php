<?php


/**
 * Base class that represents a query for the 'tblSearchListingParent' table.
 *
 * 
 *
 * @method     TblsearchlistingparentQuery orderBySearchListingParentID($order = Criteria::ASC) Order by the SearchListingParentID column
 * @method     TblsearchlistingparentQuery orderByListingID($order = Criteria::ASC) Order by the ListingID column
 * @method     TblsearchlistingparentQuery orderByParentID($order = Criteria::ASC) Order by the ParentID column
 *
 * @method     TblsearchlistingparentQuery groupBySearchListingParentID() Group by the SearchListingParentID column
 * @method     TblsearchlistingparentQuery groupByListingID() Group by the ListingID column
 * @method     TblsearchlistingparentQuery groupByParentID() Group by the ParentID column
 *
 * @method     TblsearchlistingparentQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistingparentQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistingparentQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlistingparent findOne(PropelPDO $con = null) Return the first Tblsearchlistingparent matching the query
 * @method     Tblsearchlistingparent findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlistingparent matching the query, or a new Tblsearchlistingparent object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlistingparent findOneBySearchListingParentID(int $SearchListingParentID) Return the first Tblsearchlistingparent filtered by the SearchListingParentID column
 * @method     Tblsearchlistingparent findOneByListingID(int $ListingID) Return the first Tblsearchlistingparent filtered by the ListingID column
 * @method     Tblsearchlistingparent findOneByParentID(int $ParentID) Return the first Tblsearchlistingparent filtered by the ParentID column
 *
 * @method     array findBySearchListingParentID(int $SearchListingParentID) Return Tblsearchlistingparent objects filtered by the SearchListingParentID column
 * @method     array findByListingID(int $ListingID) Return Tblsearchlistingparent objects filtered by the ListingID column
 * @method     array findByParentID(int $ParentID) Return Tblsearchlistingparent objects filtered by the ParentID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingparentQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistingparentQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlistingparent', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistingparentQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistingparentQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistingparentQuery) {
			return $criteria;
		}
		$query = new TblsearchlistingparentQuery();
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
	 * @return    Tblsearchlistingparent|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistingparentPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistingparentQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistingparentPeer::SEARCHLISTINGPARENTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistingparentQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistingparentPeer::SEARCHLISTINGPARENTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SearchListingParentID column
	 * 
	 * @param     int|array $searchListingParentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingparentQuery The current query, for fluid interface
	 */
	public function filterBySearchListingParentID($searchListingParentID = null, $comparison = null)
	{
		if (is_array($searchListingParentID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistingparentPeer::SEARCHLISTINGPARENTID, $searchListingParentID, $comparison);
	}

	/**
	 * Filter the query on the ListingID column
	 * 
	 * @param     int|array $listingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingparentQuery The current query, for fluid interface
	 */
	public function filterByListingID($listingID = null, $comparison = null)
	{
		if (is_array($listingID)) {
			$useMinMax = false;
			if (isset($listingID['min'])) {
				$this->addUsingAlias(TblsearchlistingparentPeer::LISTINGID, $listingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($listingID['max'])) {
				$this->addUsingAlias(TblsearchlistingparentPeer::LISTINGID, $listingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingparentPeer::LISTINGID, $listingID, $comparison);
	}

	/**
	 * Filter the query on the ParentID column
	 * 
	 * @param     int|array $parentID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingparentQuery The current query, for fluid interface
	 */
	public function filterByParentID($parentID = null, $comparison = null)
	{
		if (is_array($parentID)) {
			$useMinMax = false;
			if (isset($parentID['min'])) {
				$this->addUsingAlias(TblsearchlistingparentPeer::PARENTID, $parentID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($parentID['max'])) {
				$this->addUsingAlias(TblsearchlistingparentPeer::PARENTID, $parentID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingparentPeer::PARENTID, $parentID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlistingparent $tblsearchlistingparent Object to remove from the list of results
	 *
	 * @return    TblsearchlistingparentQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlistingparent = null)
	{
		if ($tblsearchlistingparent) {
			$this->addUsingAlias(TblsearchlistingparentPeer::SEARCHLISTINGPARENTID, $tblsearchlistingparent->getSearchListingParentID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistingparentQuery
