<?php
class dbecom {
	private $ecom_hostname;
	private $ecom_username;
	private $ecom_password;
	private $ecom_database;
	private $connectecom;
	private $select_ecom;
		// This function is to store the databsae variables
	public function __construct() {
		$this->ecom_hostname = ECOM_HOSTNAME;
		$this->ecom_username = ECOM_USERNAME;
		$this->ecom_password = ECOM_USERPASS;
		$this->ecom_database = ECOM_NAME;
	}
		// This function is for open connection
	public function open_connectionlms() {
		try	{
			$this->connectecom 	= mysqli_connect($this->ecom_hostname, $this->ecom_username, $this->ecom_password, $this->ecom_database) or die (print "Class Database: Error while connecting to DB (link)");
		} catch(exception $e)	{
			return $e;
		}
	}
		// This function is for make connection
	public function close_connectionlms() {
		try	{
			mysqli_close($this->connectecom);
		}
		catch(exception $e)	{
			return $e;
		}
	}
		// This fucntion is for run direct query 
	public function querylms($sqlecom) {
		try	{
			$this->open_connectionlms();
			$sqlecom = mysqli_query($this->connectecom, $sqlecom);
		} catch(exception $e)	{
			return $e;
		}
		return $sqlecom;
		$this->close_connectionlms();
	}
	public function lastestid() {
		$lastid = mysqli_insert_id($this->connectecom);
		return $lastid;
		$this->close_connectionlms();
	}

	// FUNTION SELECT
	public function getRows($table, $conditions = array(), &$strSql=""){ 
		$sql = 'SELECT '; 
		$sql .= array_key_exists("select",$conditions)?$conditions['select']:'*'; 
		$sql .= ' FROM '.$table.' '; 

		if(array_key_exists("join",$conditions)){ 
			$sql .= ' '.$conditions['join']; 			
			//	echo $conditions['join'];
		}
		if((array_key_exists("where",$conditions))){ 
			$sql .= ' WHERE '; 
			$i = 0; 
			foreach($conditions['where'] as $key => $value){ 
				$pre = ($i > 0)?' AND ':''; 
				$sql .= $pre.$key.' = "'.$value.'" '; 
				$i++; 
			} 
			//echo $sql;
		} 

		if(array_key_exists("not_equal",$conditions)){ 
			if(empty(array_key_exists("where",$conditions))){ 
				$sql .= ' WHERE '; 
			} else {
				$sql .= ' AND '; 
			}
		
			$iq = 0; 
			foreach($conditions['not_equal'] as $key => $value){ 
				
				$preq = ($iq > 0)?' AND ':''; 
				$sql .= $preq.$key.' != "'.$value.'" '; 
				$iq++; 
			} 
			//echo $sql;
		} 

		if(array_key_exists("search_by",$conditions)){ 			
			$sql .= $conditions['search_by']; 			
			//	echo $conditions['join'];
		} 

		if(array_key_exists("not_in",$conditions)){ 			
			$sql .= ' '.$conditions['not_in']; 			
			//	echo $conditions['join'];
		} 

		if(array_key_exists("group_by",$conditions)){ 
			$sql .= ' GROUP BY '.$conditions['group_by']; 			
			//	echo $conditions['join'];
		}
		if(array_key_exists("order_by",$conditions)){ 
			$sql .= ' ORDER BY '.$conditions['order_by'];  
		} 
	 
		if(array_key_exists("start",$conditions) && array_key_exists("limit",$conditions)){ 
			$sql .= ' LIMIT '.$conditions['start'].','.$conditions['limit'];  
		}elseif(!array_key_exists("start",$conditions) && array_key_exists("limit",$conditions)){ 
			$sql .= ' LIMIT '.$conditions['limit'];  
		} 

		// echo $sql.'<br>';
		$strSql = $sql;
	 
		$result = $this->querylms($sql);
	 
		if(array_key_exists("return_type",$conditions) && $conditions['return_type'] != 'all'){ 
			switch($conditions['return_type']){ 
				case 'count': 
					$data = mysqli_num_rows($result); 
					break; 
				case 'single': 
					$data = mysqli_fetch_array($result); 
					break; 
				default: 
					$data = ''; 
			} 
		}else{ 
			if(mysqli_num_rows($result) > 0){ 
				while($row = mysqli_fetch_array($result)){ 
					$data[] = $row; 
				} 
			} 
		} 
		return !empty($data)?$data:false; 
	}
		
	// FUNTON INSERT
	public function Insert($table, $data){
		$fields = array_keys( $data );  
		$values = array_map('cleanvars', array_values( $data ) );
		$sqlQuery = "INSERT INTO $table(".implode(",",$fields).") VALUES ('".implode("','", $values )."');";

		$result =  $this->querylms($sqlQuery);
		return $result;
	}
	// FUNTION UPDATE
	public function Update($table_name, $form_data, $where_clause='') {   
		// check for optional where clause
		$whereSQL = '';
		if(!empty($where_clause))
		{
			// check to see if the 'where' keyword exists
			if(substr(strtoupper(trim($where_clause)), 0, 5) != 'WHERE')
			{
				// not found, add key word
				$whereSQL = " WHERE ".$where_clause;
			} else
			{
				$whereSQL = " ".trim($where_clause);
			}
		}
		// start the actual SQL statement
		$sql = "UPDATE ".$table_name." SET ";

		// loop and build the column /
		$sets = array();
		
		foreach($form_data as $column => $value){
			$sets[] = "`".$column."` = '".$value."'";
		}

		$sql .= implode(', ', $sets);

		// append the where statement
		$sql .= $whereSQL;

		// echo $sql;
		// exit;
			
		// run and return the query result
		$result =  $this->querylms($sql);
		return $result;
	}
}
