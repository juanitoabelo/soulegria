<?php


/**
 * Base class that represents a query for the 'tblCryptData' table.
 *
 * 
 *
 * @method     TblcryptdataQuery orderByCryptDataID($order = Criteria::ASC) Order by the CryptDataID column
 * @method     TblcryptdataQuery orderByCryptKey($order = Criteria::ASC) Order by the CryptKey column
 * @method     TblcryptdataQuery orderByMasterCryptKeyID($order = Criteria::ASC) Order by the MasterCryptKeyID column
 * @method     TblcryptdataQuery orderByCryptKeyStatus($order = Criteria::ASC) Order by the CryptKeyStatus column
 *
 * @method     TblcryptdataQuery groupByCryptDataID() Group by the CryptDataID column
 * @method     TblcryptdataQuery groupByCryptKey() Group by the CryptKey column
 * @method     TblcryptdataQuery groupByMasterCryptKeyID() Group by the MasterCryptKeyID column
 * @method     TblcryptdataQuery groupByCryptKeyStatus() Group by the CryptKeyStatus column
 *
 * @method     TblcryptdataQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblcryptdataQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblcryptdataQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblcryptdata findOne(PropelPDO $con = null) Return the first Tblcryptdata matching the query
 * @method     Tblcryptdata findOneOrCreate(PropelPDO $con = null) Return the first Tblcryptdata matching the query, or a new Tblcryptdata object populated from the query conditions when no match is found
 *
 * @method     Tblcryptdata findOneByCryptDataID(int $CryptDataID) Return the first Tblcryptdata filtered by the CryptDataID column
 * @method     Tblcryptdata findOneByCryptKey(resource $CryptKey) Return the first Tblcryptdata filtered by the CryptKey column
 * @method     Tblcryptdata findOneByMasterCryptKeyID(int $MasterCryptKeyID) Return the first Tblcryptdata filtered by the MasterCryptKeyID column
 * @method     Tblcryptdata findOneByCryptKeyStatus(string $CryptKeyStatus) Return the first Tblcryptdata filtered by the CryptKeyStatus column
 *
 * @method     array findByCryptDataID(int $CryptDataID) Return Tblcryptdata objects filtered by the CryptDataID column
 * @method     array findByCryptKey(resource $CryptKey) Return Tblcryptdata objects filtered by the CryptKey column
 * @method     array findByMasterCryptKeyID(int $MasterCryptKeyID) Return Tblcryptdata objects filtered by the MasterCryptKeyID column
 * @method     array findByCryptKeyStatus(string $CryptKeyStatus) Return Tblcryptdata objects filtered by the CryptKeyStatus column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcryptdataQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblcryptdataQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblcryptdata', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblcryptdataQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblcryptdataQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblcryptdataQuery) {
			return $criteria;
		}
		$query = new TblcryptdataQuery();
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
	 * @return    Tblcryptdata|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblcryptdataPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblcryptdataQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblcryptdataPeer::CRYPTDATAID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblcryptdataQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblcryptdataPeer::CRYPTDATAID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the CryptDataID column
	 * 
	 * @param     int|array $cryptDataID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcryptdataQuery The current query, for fluid interface
	 */
	public function filterByCryptDataID($cryptDataID = null, $comparison = null)
	{
		if (is_array($cryptDataID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblcryptdataPeer::CRYPTDATAID, $cryptDataID, $comparison);
	}

	/**
	 * Filter the query on the CryptKey column
	 * 
	 * @param     mixed $cryptKey The value to use as filter
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcryptdataQuery The current query, for fluid interface
	 */
	public function filterByCryptKey($cryptKey = null, $comparison = null)
	{
		return $this->addUsingAlias(TblcryptdataPeer::CRYPTKEY, $cryptKey, $comparison);
	}

	/**
	 * Filter the query on the MasterCryptKeyID column
	 * 
	 * @param     int|array $masterCryptKeyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcryptdataQuery The current query, for fluid interface
	 */
	public function filterByMasterCryptKeyID($masterCryptKeyID = null, $comparison = null)
	{
		if (is_array($masterCryptKeyID)) {
			$useMinMax = false;
			if (isset($masterCryptKeyID['min'])) {
				$this->addUsingAlias(TblcryptdataPeer::MASTERCRYPTKEYID, $masterCryptKeyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($masterCryptKeyID['max'])) {
				$this->addUsingAlias(TblcryptdataPeer::MASTERCRYPTKEYID, $masterCryptKeyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcryptdataPeer::MASTERCRYPTKEYID, $masterCryptKeyID, $comparison);
	}

	/**
	 * Filter the query on the CryptKeyStatus column
	 * 
	 * @param     string $cryptKeyStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcryptdataQuery The current query, for fluid interface
	 */
	public function filterByCryptKeyStatus($cryptKeyStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($cryptKeyStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $cryptKeyStatus)) {
				$cryptKeyStatus = str_replace('*', '%', $cryptKeyStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcryptdataPeer::CRYPTKEYSTATUS, $cryptKeyStatus, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblcryptdata $tblcryptdata Object to remove from the list of results
	 *
	 * @return    TblcryptdataQuery The current query, for fluid interface
	 */
	public function prune($tblcryptdata = null)
	{
		if ($tblcryptdata) {
			$this->addUsingAlias(TblcryptdataPeer::CRYPTDATAID, $tblcryptdata->getCryptDataID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblcryptdataQuery
