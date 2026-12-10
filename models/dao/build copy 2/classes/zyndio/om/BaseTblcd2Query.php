<?php


/**
 * Base class that represents a query for the 'tblCD2' table.
 *
 * 
 *
 * @method     Tblcd2Query orderByCD2ID($order = Criteria::ASC) Order by the CD2ID column
 * @method     Tblcd2Query orderByCD1ID($order = Criteria::ASC) Order by the CD1ID column
 * @method     Tblcd2Query orderByCD2Data($order = Criteria::ASC) Order by the CD2Data column
 * @method     Tblcd2Query orderByCryptDataID($order = Criteria::ASC) Order by the CryptDataID column
 *
 * @method     Tblcd2Query groupByCD2ID() Group by the CD2ID column
 * @method     Tblcd2Query groupByCD1ID() Group by the CD1ID column
 * @method     Tblcd2Query groupByCD2Data() Group by the CD2Data column
 * @method     Tblcd2Query groupByCryptDataID() Group by the CryptDataID column
 *
 * @method     Tblcd2Query leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     Tblcd2Query rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     Tblcd2Query innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblcd2 findOne(PropelPDO $con = null) Return the first Tblcd2 matching the query
 * @method     Tblcd2 findOneOrCreate(PropelPDO $con = null) Return the first Tblcd2 matching the query, or a new Tblcd2 object populated from the query conditions when no match is found
 *
 * @method     Tblcd2 findOneByCD2ID(int $CD2ID) Return the first Tblcd2 filtered by the CD2ID column
 * @method     Tblcd2 findOneByCD1ID(int $CD1ID) Return the first Tblcd2 filtered by the CD1ID column
 * @method     Tblcd2 findOneByCD2Data(resource $CD2Data) Return the first Tblcd2 filtered by the CD2Data column
 * @method     Tblcd2 findOneByCryptDataID(int $CryptDataID) Return the first Tblcd2 filtered by the CryptDataID column
 *
 * @method     array findByCD2ID(int $CD2ID) Return Tblcd2 objects filtered by the CD2ID column
 * @method     array findByCD1ID(int $CD1ID) Return Tblcd2 objects filtered by the CD1ID column
 * @method     array findByCD2Data(resource $CD2Data) Return Tblcd2 objects filtered by the CD2Data column
 * @method     array findByCryptDataID(int $CryptDataID) Return Tblcd2 objects filtered by the CryptDataID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcd2Query extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblcd2Query object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblcd2', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new Tblcd2Query object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    Tblcd2Query
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof Tblcd2Query) {
			return $criteria;
		}
		$query = new Tblcd2Query();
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
	 * @return    Tblcd2|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = Tblcd2Peer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    Tblcd2Query The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(Tblcd2Peer::CD2ID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    Tblcd2Query The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(Tblcd2Peer::CD2ID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the CD2ID column
	 * 
	 * @param     int|array $cD2ID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd2Query The current query, for fluid interface
	 */
	public function filterByCD2ID($cD2ID = null, $comparison = null)
	{
		if (is_array($cD2ID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(Tblcd2Peer::CD2ID, $cD2ID, $comparison);
	}

	/**
	 * Filter the query on the CD1ID column
	 * 
	 * @param     int|array $cD1ID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd2Query The current query, for fluid interface
	 */
	public function filterByCD1ID($cD1ID = null, $comparison = null)
	{
		if (is_array($cD1ID)) {
			$useMinMax = false;
			if (isset($cD1ID['min'])) {
				$this->addUsingAlias(Tblcd2Peer::CD1ID, $cD1ID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($cD1ID['max'])) {
				$this->addUsingAlias(Tblcd2Peer::CD1ID, $cD1ID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(Tblcd2Peer::CD1ID, $cD1ID, $comparison);
	}

	/**
	 * Filter the query on the CD2Data column
	 * 
	 * @param     mixed $cD2Data The value to use as filter
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd2Query The current query, for fluid interface
	 */
	public function filterByCD2Data($cD2Data = null, $comparison = null)
	{
		return $this->addUsingAlias(Tblcd2Peer::CD2DATA, $cD2Data, $comparison);
	}

	/**
	 * Filter the query on the CryptDataID column
	 * 
	 * @param     int|array $cryptDataID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd2Query The current query, for fluid interface
	 */
	public function filterByCryptDataID($cryptDataID = null, $comparison = null)
	{
		if (is_array($cryptDataID)) {
			$useMinMax = false;
			if (isset($cryptDataID['min'])) {
				$this->addUsingAlias(Tblcd2Peer::CRYPTDATAID, $cryptDataID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($cryptDataID['max'])) {
				$this->addUsingAlias(Tblcd2Peer::CRYPTDATAID, $cryptDataID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(Tblcd2Peer::CRYPTDATAID, $cryptDataID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblcd2 $tblcd2 Object to remove from the list of results
	 *
	 * @return    Tblcd2Query The current query, for fluid interface
	 */
	public function prune($tblcd2 = null)
	{
		if ($tblcd2) {
			$this->addUsingAlias(Tblcd2Peer::CD2ID, $tblcd2->getCD2ID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblcd2Query
