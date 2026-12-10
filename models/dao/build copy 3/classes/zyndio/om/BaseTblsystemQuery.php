<?php


/**
 * Base class that represents a query for the 'tblSystem' table.
 *
 * 
 *
 * @method     TblsystemQuery orderBySystemID($order = Criteria::ASC) Order by the SystemID column
 * @method     TblsystemQuery orderByParameterName($order = Criteria::ASC) Order by the ParameterName column
 * @method     TblsystemQuery orderByParameterValue($order = Criteria::ASC) Order by the ParameterValue column
 *
 * @method     TblsystemQuery groupBySystemID() Group by the SystemID column
 * @method     TblsystemQuery groupByParameterName() Group by the ParameterName column
 * @method     TblsystemQuery groupByParameterValue() Group by the ParameterValue column
 *
 * @method     TblsystemQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsystemQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsystemQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsystem findOne(PropelPDO $con = null) Return the first Tblsystem matching the query
 * @method     Tblsystem findOneOrCreate(PropelPDO $con = null) Return the first Tblsystem matching the query, or a new Tblsystem object populated from the query conditions when no match is found
 *
 * @method     Tblsystem findOneBySystemID(int $SystemID) Return the first Tblsystem filtered by the SystemID column
 * @method     Tblsystem findOneByParameterName(string $ParameterName) Return the first Tblsystem filtered by the ParameterName column
 * @method     Tblsystem findOneByParameterValue(string $ParameterValue) Return the first Tblsystem filtered by the ParameterValue column
 *
 * @method     array findBySystemID(int $SystemID) Return Tblsystem objects filtered by the SystemID column
 * @method     array findByParameterName(string $ParameterName) Return Tblsystem objects filtered by the ParameterName column
 * @method     array findByParameterValue(string $ParameterValue) Return Tblsystem objects filtered by the ParameterValue column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsystemQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsystemQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsystem', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsystemQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsystemQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsystemQuery) {
			return $criteria;
		}
		$query = new TblsystemQuery();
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
	 * @return    Tblsystem|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsystemPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsystemQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsystemPeer::SYSTEMID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsystemQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsystemPeer::SYSTEMID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the SystemID column
	 * 
	 * @param     int|array $systemID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsystemQuery The current query, for fluid interface
	 */
	public function filterBySystemID($systemID = null, $comparison = null)
	{
		if (is_array($systemID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsystemPeer::SYSTEMID, $systemID, $comparison);
	}

	/**
	 * Filter the query on the ParameterName column
	 * 
	 * @param     string $parameterName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsystemQuery The current query, for fluid interface
	 */
	public function filterByParameterName($parameterName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($parameterName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $parameterName)) {
				$parameterName = str_replace('*', '%', $parameterName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsystemPeer::PARAMETERNAME, $parameterName, $comparison);
	}

	/**
	 * Filter the query on the ParameterValue column
	 * 
	 * @param     string $parameterValue The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsystemQuery The current query, for fluid interface
	 */
	public function filterByParameterValue($parameterValue = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($parameterValue)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $parameterValue)) {
				$parameterValue = str_replace('*', '%', $parameterValue);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsystemPeer::PARAMETERVALUE, $parameterValue, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsystem $tblsystem Object to remove from the list of results
	 *
	 * @return    TblsystemQuery The current query, for fluid interface
	 */
	public function prune($tblsystem = null)
	{
		if ($tblsystem) {
			$this->addUsingAlias(TblsystemPeer::SYSTEMID, $tblsystem->getSystemID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsystemQuery
