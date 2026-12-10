<?php


/**
 * Base class that represents a query for the 'tblClientNotes' table.
 *
 * 
 *
 * @method     TblclientnotesQuery orderByClientNoteID($order = Criteria::ASC) Order by the ClientNoteID column
 * @method     TblclientnotesQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     TblclientnotesQuery orderByEnteredBy($order = Criteria::ASC) Order by the EnteredBy column
 * @method     TblclientnotesQuery orderByEnteredDate($order = Criteria::ASC) Order by the EnteredDate column
 * @method     TblclientnotesQuery orderByNoteText($order = Criteria::ASC) Order by the NoteText column
 * @method     TblclientnotesQuery orderByNoteType($order = Criteria::ASC) Order by the NoteType column
 * @method     TblclientnotesQuery orderByNoteStatus($order = Criteria::ASC) Order by the NoteStatus column
 * @method     TblclientnotesQuery orderByStatusDate($order = Criteria::ASC) Order by the StatusDate column
 *
 * @method     TblclientnotesQuery groupByClientNoteID() Group by the ClientNoteID column
 * @method     TblclientnotesQuery groupByClientID() Group by the ClientID column
 * @method     TblclientnotesQuery groupByEnteredBy() Group by the EnteredBy column
 * @method     TblclientnotesQuery groupByEnteredDate() Group by the EnteredDate column
 * @method     TblclientnotesQuery groupByNoteText() Group by the NoteText column
 * @method     TblclientnotesQuery groupByNoteType() Group by the NoteType column
 * @method     TblclientnotesQuery groupByNoteStatus() Group by the NoteStatus column
 * @method     TblclientnotesQuery groupByStatusDate() Group by the StatusDate column
 *
 * @method     TblclientnotesQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblclientnotesQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblclientnotesQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblclientnotes findOne(PropelPDO $con = null) Return the first Tblclientnotes matching the query
 * @method     Tblclientnotes findOneOrCreate(PropelPDO $con = null) Return the first Tblclientnotes matching the query, or a new Tblclientnotes object populated from the query conditions when no match is found
 *
 * @method     Tblclientnotes findOneByClientNoteID(int $ClientNoteID) Return the first Tblclientnotes filtered by the ClientNoteID column
 * @method     Tblclientnotes findOneByClientID(int $ClientID) Return the first Tblclientnotes filtered by the ClientID column
 * @method     Tblclientnotes findOneByEnteredBy(int $EnteredBy) Return the first Tblclientnotes filtered by the EnteredBy column
 * @method     Tblclientnotes findOneByEnteredDate(string $EnteredDate) Return the first Tblclientnotes filtered by the EnteredDate column
 * @method     Tblclientnotes findOneByNoteText(string $NoteText) Return the first Tblclientnotes filtered by the NoteText column
 * @method     Tblclientnotes findOneByNoteType(int $NoteType) Return the first Tblclientnotes filtered by the NoteType column
 * @method     Tblclientnotes findOneByNoteStatus(string $NoteStatus) Return the first Tblclientnotes filtered by the NoteStatus column
 * @method     Tblclientnotes findOneByStatusDate(string $StatusDate) Return the first Tblclientnotes filtered by the StatusDate column
 *
 * @method     array findByClientNoteID(int $ClientNoteID) Return Tblclientnotes objects filtered by the ClientNoteID column
 * @method     array findByClientID(int $ClientID) Return Tblclientnotes objects filtered by the ClientID column
 * @method     array findByEnteredBy(int $EnteredBy) Return Tblclientnotes objects filtered by the EnteredBy column
 * @method     array findByEnteredDate(string $EnteredDate) Return Tblclientnotes objects filtered by the EnteredDate column
 * @method     array findByNoteText(string $NoteText) Return Tblclientnotes objects filtered by the NoteText column
 * @method     array findByNoteType(int $NoteType) Return Tblclientnotes objects filtered by the NoteType column
 * @method     array findByNoteStatus(string $NoteStatus) Return Tblclientnotes objects filtered by the NoteStatus column
 * @method     array findByStatusDate(string $StatusDate) Return Tblclientnotes objects filtered by the StatusDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientnotesQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblclientnotesQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblclientnotes', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblclientnotesQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblclientnotesQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblclientnotesQuery) {
			return $criteria;
		}
		$query = new TblclientnotesQuery();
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
	 * @return    Tblclientnotes|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblclientnotesPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblclientnotesPeer::CLIENTNOTEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblclientnotesPeer::CLIENTNOTEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ClientNoteID column
	 * 
	 * @param     int|array $clientNoteID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByClientNoteID($clientNoteID = null, $comparison = null)
	{
		if (is_array($clientNoteID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblclientnotesPeer::CLIENTNOTEID, $clientNoteID, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(TblclientnotesPeer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(TblclientnotesPeer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientnotesPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the EnteredBy column
	 * 
	 * @param     int|array $enteredBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByEnteredBy($enteredBy = null, $comparison = null)
	{
		if (is_array($enteredBy)) {
			$useMinMax = false;
			if (isset($enteredBy['min'])) {
				$this->addUsingAlias(TblclientnotesPeer::ENTEREDBY, $enteredBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($enteredBy['max'])) {
				$this->addUsingAlias(TblclientnotesPeer::ENTEREDBY, $enteredBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientnotesPeer::ENTEREDBY, $enteredBy, $comparison);
	}

	/**
	 * Filter the query on the EnteredDate column
	 * 
	 * @param     string|array $enteredDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByEnteredDate($enteredDate = null, $comparison = null)
	{
		if (is_array($enteredDate)) {
			$useMinMax = false;
			if (isset($enteredDate['min'])) {
				$this->addUsingAlias(TblclientnotesPeer::ENTEREDDATE, $enteredDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($enteredDate['max'])) {
				$this->addUsingAlias(TblclientnotesPeer::ENTEREDDATE, $enteredDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientnotesPeer::ENTEREDDATE, $enteredDate, $comparison);
	}

	/**
	 * Filter the query on the NoteText column
	 * 
	 * @param     string $noteText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByNoteText($noteText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($noteText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $noteText)) {
				$noteText = str_replace('*', '%', $noteText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientnotesPeer::NOTETEXT, $noteText, $comparison);
	}

	/**
	 * Filter the query on the NoteType column
	 * 
	 * @param     int|array $noteType The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByNoteType($noteType = null, $comparison = null)
	{
		if (is_array($noteType)) {
			$useMinMax = false;
			if (isset($noteType['min'])) {
				$this->addUsingAlias(TblclientnotesPeer::NOTETYPE, $noteType['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($noteType['max'])) {
				$this->addUsingAlias(TblclientnotesPeer::NOTETYPE, $noteType['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientnotesPeer::NOTETYPE, $noteType, $comparison);
	}

	/**
	 * Filter the query on the NoteStatus column
	 * 
	 * @param     string $noteStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByNoteStatus($noteStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($noteStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $noteStatus)) {
				$noteStatus = str_replace('*', '%', $noteStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientnotesPeer::NOTESTATUS, $noteStatus, $comparison);
	}

	/**
	 * Filter the query on the StatusDate column
	 * 
	 * @param     string|array $statusDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function filterByStatusDate($statusDate = null, $comparison = null)
	{
		if (is_array($statusDate)) {
			$useMinMax = false;
			if (isset($statusDate['min'])) {
				$this->addUsingAlias(TblclientnotesPeer::STATUSDATE, $statusDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($statusDate['max'])) {
				$this->addUsingAlias(TblclientnotesPeer::STATUSDATE, $statusDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientnotesPeer::STATUSDATE, $statusDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblclientnotes $tblclientnotes Object to remove from the list of results
	 *
	 * @return    TblclientnotesQuery The current query, for fluid interface
	 */
	public function prune($tblclientnotes = null)
	{
		if ($tblclientnotes) {
			$this->addUsingAlias(TblclientnotesPeer::CLIENTNOTEID, $tblclientnotes->getClientNoteID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblclientnotesQuery
