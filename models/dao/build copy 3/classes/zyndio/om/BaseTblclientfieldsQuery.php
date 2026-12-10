<?php


/**
 * Base class that represents a query for the 'tblClientFields' table.
 *
 * 
 *
 * @method     TblclientfieldsQuery orderByClientFieldID($order = Criteria::ASC) Order by the ClientFieldID column
 * @method     TblclientfieldsQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     TblclientfieldsQuery orderByFieldID($order = Criteria::ASC) Order by the FieidID column
 * @method     TblclientfieldsQuery orderByFieldValue($order = Criteria::ASC) Order by the FieldValue column
 *
 * @method     TblclientfieldsQuery groupByClientFieldID() Group by the ClientFieldID column
 * @method     TblclientfieldsQuery groupByClientID() Group by the ClientID column
 * @method     TblclientfieldsQuery groupByFieldID() Group by the FieidID column
 * @method     TblclientfieldsQuery groupByFieldValue() Group by the FieldValue column
 *
 * @method     TblclientfieldsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblclientfieldsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblclientfieldsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblclientfields findOne(PropelPDO $con = null) Return the first Tblclientfields matching the query
 * @method     Tblclientfields findOneOrCreate(PropelPDO $con = null) Return the first Tblclientfields matching the query, or a new Tblclientfields object populated from the query conditions when no match is found
 *
 * @method     Tblclientfields findOneByClientFieldID(int $ClientFieldID) Return the first Tblclientfields filtered by the ClientFieldID column
 * @method     Tblclientfields findOneByClientID(int $ClientID) Return the first Tblclientfields filtered by the ClientID column
 * @method     Tblclientfields findOneByFieldID(int $FieidID) Return the first Tblclientfields filtered by the FieidID column
 * @method     Tblclientfields findOneByFieldValue(string $FieldValue) Return the first Tblclientfields filtered by the FieldValue column
 *
 * @method     array findByClientFieldID(int $ClientFieldID) Return Tblclientfields objects filtered by the ClientFieldID column
 * @method     array findByClientID(int $ClientID) Return Tblclientfields objects filtered by the ClientID column
 * @method     array findByFieldID(int $FieidID) Return Tblclientfields objects filtered by the FieidID column
 * @method     array findByFieldValue(string $FieldValue) Return Tblclientfields objects filtered by the FieldValue column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientfieldsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblclientfieldsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblclientfields', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblclientfieldsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblclientfieldsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblclientfieldsQuery) {
			return $criteria;
		}
		$query = new TblclientfieldsQuery();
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
	 * @return    Tblclientfields|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblclientfieldsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblclientfieldsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblclientfieldsPeer::CLIENTFIELDID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblclientfieldsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblclientfieldsPeer::CLIENTFIELDID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ClientFieldID column
	 * 
	 * @param     int|array $clientFieldID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientfieldsQuery The current query, for fluid interface
	 */
	public function filterByClientFieldID($clientFieldID = null, $comparison = null)
	{
		if (is_array($clientFieldID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblclientfieldsPeer::CLIENTFIELDID, $clientFieldID, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientfieldsQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(TblclientfieldsPeer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(TblclientfieldsPeer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientfieldsPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the FieidID column
	 * 
	 * @param     int|array $fieldID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientfieldsQuery The current query, for fluid interface
	 */
	public function filterByFieldID($fieldID = null, $comparison = null)
	{
		if (is_array($fieldID)) {
			$useMinMax = false;
			if (isset($fieldID['min'])) {
				$this->addUsingAlias(TblclientfieldsPeer::FIEIDID, $fieldID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($fieldID['max'])) {
				$this->addUsingAlias(TblclientfieldsPeer::FIEIDID, $fieldID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientfieldsPeer::FIEIDID, $fieldID, $comparison);
	}

	/**
	 * Filter the query on the FieldValue column
	 * 
	 * @param     string $fieldValue The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientfieldsQuery The current query, for fluid interface
	 */
	public function filterByFieldValue($fieldValue = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($fieldValue)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $fieldValue)) {
				$fieldValue = str_replace('*', '%', $fieldValue);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientfieldsPeer::FIELDVALUE, $fieldValue, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblclientfields $tblclientfields Object to remove from the list of results
	 *
	 * @return    TblclientfieldsQuery The current query, for fluid interface
	 */
	public function prune($tblclientfields = null)
	{
		if ($tblclientfields) {
			$this->addUsingAlias(TblclientfieldsPeer::CLIENTFIELDID, $tblclientfields->getClientFieldID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblclientfieldsQuery
