<?php
function db_connect(){
    static $connection;
    if(!isset($connection)){
        $config = parse_ini_file("./config.ini");

        $connection = mysqli_connect($config['host'],$config['username'],$config['password'],$config['database'],$config['port']);
    }

    if(! $connection){
        dd(mysqli_connect_error());
    }
    return $connection;
}

function db_query($query) {
    $connection = db_connect();

    $result = mysqli_query($connection, $query);

    return $result;
}

function db_select($select_query){
    $result = db_query($select_query);
    if(! $result){
        return false;
    }

    $rows = array();
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function db_error(){
    $connection = db_connect();

    return mysqli_error($connection);
}

function dd($mixed_data){
    die(var_dump($mixed_data));
}

function get_last_insert_id(){
    $connection = db_connect();
    return mysqli_insert_id($connection);
}

function sanitize($value) { 
    $connection = db_connect();         
    return trim(mysqli_real_escape_string($connection, $value));
}

function old($collection, $key, $defaultValue="") {
    return trim(isset($collection[$key]) ? $collection[$key] : $defaultValue);
}

function prepare_insert_query($table_name, $data) {
    $values = array_values($data);
    for($i=0; $i<count($values); $i++) {
        $values[$i] = "'". $values[$i] . "'";
    }

    $columns = implode(", ", array_keys($data));
    $values = implode(", ", $values);
    $query = "INSERT INTO $table_name($columns) VALUES( $values)";
    return $query;
}

function get_image_name($image_name, $id){
    return strpos($image_name, ".") ? $image_name : "$id.$image_name";
} 

function prepare_update_query($table_name, $data, $where){
    // $values = array_values($data);
    // $columns = array_keys($data);
    // $tmp = "";
    // for($i=0; $i<count($values); $i++) {
    //     $values[$i] = "'". $values[$i] . "'";
    // }

    // // for($i=0; $i<count($values); $i++) {
    // //     $tmp = $tmp.$columns[$i]."=".$values[$i].",";
    // // }

    // $columns = implode(", ", array_keys($data));
    // // $values = implode(", ", $values);
    // $tmp= rtrim($tmp,",");
    // // $query = "UPDATE $table_name SET $tmp WHERE id= $id";
    // $query = "UPDATE $table_name SET first_name=$values[0], last_name=$values[1], email=$values[2], birthdate=$values[3], telephone=$values[4], address=$values[5] WHERE id=$id";
    // // dd($values);
    // return $query;  

    $params="";
    foreach($data as $key=>$value){
        $params .= "$key = '$value', ";
    }
    $params = rtrim($params, ", ");
    $query = "UPDATE $table_name SET $params WHERE $where";
    return $query;
}