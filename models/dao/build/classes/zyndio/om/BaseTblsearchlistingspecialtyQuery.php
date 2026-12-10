<?php


/**
 * Base class that represents a query for the 'tblSearchListingSpecialty' table.
 *
 * 
 *
 * @method     TblsearchlistingspecialtyQuery orderBySpecialtyID($order = Criteria::ASC) Order by the SpecialtyID column
 * @method     TblsearchlistingspecialtyQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearchlistingspecialtyQuery orderBySpecialtyType($order = Criteria::ASC) Order by the SpecialtyType column
 * @method     TblsearchlistingspecialtyQuery orderBySpecialtyName($order = Criteria::ASC) Order by the SpecialtyName column
 *
 * @method     TblsearchlistingspecialtyQuery groupBySpecialtyID() Group by the SpecialtyID column
 * @method     TblsearchlistingspecialtyQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearchlistingspecialtyQuery groupBySpecialtyType() Group by the SpecialtyType column
 * @method     TblsearchlistingspecialtyQuery groupBySpecialtyName() Group by the SpecialtyName column
 *
 * @method     TblsearchlistingspecialtyQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistingspecialtyQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistingspecialtyQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlistingspecialty findOne(PropelPDO $con = null) Return the first Tblsearchlistingspecialty matching the query
 * @method     Tblsearchlistingspecialty findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlistingspecialty matching the query, or a new Tblsearchlistingspecialty object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlistingspecialty findOneBySpecialtyID(int $SpecialtyID) Return the first Tblsearchlistingspecialty filtered by the SpecialtyID column
 * @method     Tblsearchlistingspecialty findOneBySearchListingID(int $SearchListingID) Return the first Tblsearchlistingspecialty filtered by the SearchListingID column
 * @method     Tblsearchlistingspecialty findOneBySpecialtyType(string $SpecialtyType) Return the first Tblsearchlistingspecialty filtered by the SpecialtyType column
 * @method     Tblsearchlistingspecialty findOneBySpecialtyName(string $SpecialtyName) Return the first Tblsearchlistingspecialty filtered by the SpecialtyName column
 *
 * @method     array findBySpecialtyID(int $SpecialtyID) Return Tblsearchlistingspecialty objects filtered by the SpecialtyID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearchlistingspecialty objects filtered by the SearchListingID column
 * @method     array findBySpecialtyType(string $SpecialtyType) Return Tblsearchlistingspecialty objects filtered by the SpecialtyType column
 * @method     array findBySpecialtyName(string $SpecialtyName) Return Tblsearchlistingspecialty objects filtered by the SpecialtyName column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingspecialtyQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistingspecialtyQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlistingspecialty', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistingspecialtyQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistingspecialtyQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistingspecialtyQuery) {
			return $criteria;
		}
		$query = new TblsearchlistingspecialtyQuery();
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
	 * @return    Tblsearchlistingspecialty|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistingspecialtyPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistingspecialtyQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistingspecialtyPeer::SPECIALTYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistingspecialtyQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistingspecialtyPeer::SPECIALTYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SpecialtyID column
	 * 
	 * @param     int|array $specialtyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingspecialtyQuery The current query, for fluid interface
	 */
	public function filterBySpecialtyID($specialtyID = null, $comparison = null)
	{
		if (is_array($specialtyID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistingspecialtyPeer::SPECIALTYID, $specialtyID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingspecialtyQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblsearchlistingspecialtyPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblsearchlistingspecialtyPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingspecialtyPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the SpecialtyType column
	 * 
	 * @param     string $specialtyType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingspecialtyQuery The current query, for fluid interface
	 */
	public function filterBySpecialtyType($specialtyType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($specialtyType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $specialtyType)) {
				$specialtyType = str_replace('*', '%', $specialtyType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingspecialtyPeer::SPECIALTYTYPE, $specialtyType, $comparison);
	}

	/**
	 * Filter the query on the SpecialtyName column
	 * 
	 * @param     string $specialtyName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingspecialtyQuery The current query, for fluid interface
	 */
	public function filterBySpecialtyName($specialtyName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($specialtyName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $specialtyName)) {
				$specialtyName = str_replace('*', '%', $specialtyName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingspecialtyPeer::SPECIALTYNAME, $specialtyName, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlistingspecialty $tblsearchlistingspecialty Object to remove from the list of results
	 *
	 * @return    TblsearchlistingspecialtyQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlistingspecialty = null)
	{
		if ($tblsearchlistingspecialty) {
			$this->addUsingAlias(TblsearchlistingspecialtyPeer::SPECIALTYID, $tblsearchlistingspecialty->getSpecialtyID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistingspecialtyQuery
