<?php


/**
 * Base class that represents a query for the 'tblGlossary' table.
 *
 * 
 *
 * @method     TblglossaryQuery orderByGlossaryID($order = Criteria::ASC) Order by the GlossaryID column
 * @method     TblglossaryQuery orderByGlossaryWord($order = Criteria::ASC) Order by the GlossaryWord column
 * @method     TblglossaryQuery orderByGlossaryDef($order = Criteria::ASC) Order by the GlossaryDef column
 * @method     TblglossaryQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 *
 * @method     TblglossaryQuery groupByGlossaryID() Group by the GlossaryID column
 * @method     TblglossaryQuery groupByGlossaryWord() Group by the GlossaryWord column
 * @method     TblglossaryQuery groupByGlossaryDef() Group by the GlossaryDef column
 * @method     TblglossaryQuery groupByDomainKey() Group by the DomainKey column
 *
 * @method     TblglossaryQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblglossaryQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblglossaryQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblglossary findOne(PropelPDO $con = null) Return the first Tblglossary matching the query
 * @method     Tblglossary findOneOrCreate(PropelPDO $con = null) Return the first Tblglossary matching the query, or a new Tblglossary object populated from the query conditions when no match is found
 *
 * @method     Tblglossary findOneByGlossaryID(int $GlossaryID) Return the first Tblglossary filtered by the GlossaryID column
 * @method     Tblglossary findOneByGlossaryWord(string $GlossaryWord) Return the first Tblglossary filtered by the GlossaryWord column
 * @method     Tblglossary findOneByGlossaryDef(string $GlossaryDef) Return the first Tblglossary filtered by the GlossaryDef column
 * @method     Tblglossary findOneByDomainKey(string $DomainKey) Return the first Tblglossary filtered by the DomainKey column
 *
 * @method     array findByGlossaryID(int $GlossaryID) Return Tblglossary objects filtered by the GlossaryID column
 * @method     array findByGlossaryWord(string $GlossaryWord) Return Tblglossary objects filtered by the GlossaryWord column
 * @method     array findByGlossaryDef(string $GlossaryDef) Return Tblglossary objects filtered by the GlossaryDef column
 * @method     array findByDomainKey(string $DomainKey) Return Tblglossary objects filtered by the DomainKey column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblglossaryQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblglossaryQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblglossary', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblglossaryQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblglossaryQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblglossaryQuery) {
			return $criteria;
		}
		$query = new TblglossaryQuery();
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
	 * @return    Tblglossary|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblglossaryPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblglossaryQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblglossaryPeer::GLOSSARYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblglossaryQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblglossaryPeer::GLOSSARYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the GlossaryID column
	 * 
	 * @param     int|array $glossaryID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblglossaryQuery The current query, for fluid interface
	 */
	public function filterByGlossaryID($glossaryID = null, $comparison = null)
	{
		if (is_array($glossaryID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblglossaryPeer::GLOSSARYID, $glossaryID, $comparison);
	}

	/**
	 * Filter the query on the GlossaryWord column
	 * 
	 * @param     string $glossaryWord The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblglossaryQuery The current query, for fluid interface
	 */
	public function filterByGlossaryWord($glossaryWord = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($glossaryWord)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $glossaryWord)) {
				$glossaryWord = str_replace('*', '%', $glossaryWord);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblglossaryPeer::GLOSSARYWORD, $glossaryWord, $comparison);
	}

	/**
	 * Filter the query on the GlossaryDef column
	 * 
	 * @param     string $glossaryDef The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblglossaryQuery The current query, for fluid interface
	 */
	public function filterByGlossaryDef($glossaryDef = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($glossaryDef)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $glossaryDef)) {
				$glossaryDef = str_replace('*', '%', $glossaryDef);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblglossaryPeer::GLOSSARYDEF, $glossaryDef, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblglossaryQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblglossaryPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblglossary $tblglossary Object to remove from the list of results
	 *
	 * @return    TblglossaryQuery The current query, for fluid interface
	 */
	public function prune($tblglossary = null)
	{
		if ($tblglossary) {
			$this->addUsingAlias(TblglossaryPeer::GLOSSARYID, $tblglossary->getGlossaryID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblglossaryQuery
