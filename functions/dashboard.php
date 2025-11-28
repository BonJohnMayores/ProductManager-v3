<?php

include 'connectdb.php';

function getTotalProducts(){
    $conn = Connect();

    $query = 'SELECT count(*) as total FROM product';
    $result = $conn->query($query); 
    $data=$result->fetch_assoc();
        
    $conn->close();
    return $data;
}
function getTotalCustomers(){
    $conn = Connect();

    $query = 'SELECT count(*) as total FROM customer';
    $result = $conn->query($query); 
    $data=$result->fetch_assoc();
        
    $conn->close();
    return $data;
}