<?php
class db{
function connection()
{
$db_host = "localhost";
$db_user= "root";
$db_password="";
$db_name="webtech";

$connection=  new mysqli($db_host, $db_user,$db_password,$db_name);
if($connection->connect_error)
    {
        die ("Could not Connect Database".$connection->connect_error);
    }
return $connection;
}

// function signup($connection, $tablename, $username, $password, $filepath)
// {
//     $sql= "INSERT INTO " .$tablename. "(username, password, filepath) VALUES ('".$username."', '".$password."','".$filepath."')";
//     $result = $connection->query($sql);
//     return $result;
// }

function signin($connection, $tablename, $email)
{
    $sql = "SELECT * FROM ".$tablename." WHERE email='".$email."'";
    $result = $connection->query($sql);
    return $result;
}

function getUserById($connection, $id)
{
    $sql = "SELECT * FROM members WHERE id = '".$id."'";
    $result = $connection->query($sql);
    return $result;

}

function updateProfile($connection, $id, $name, $email, $phone)
{
    $sql = "UPDATE members SET name='".$name."', email='".$email."', phone='".$phone."' WHERE id='".$id."'";

    $result = $connection->query($sql);
    return $result;
}

function CheckUser($connection, $tablename, $email)
{
    $sql = "SELECT * FROM ".$tablename." WHERE email='".$email."'";
    $result = $connection->query($sql);
    return $result;
}

function updatePassword($connection, $id, $newPassword)
{

    $sql = "UPDATE members SET password_hash='".$newPassword."' WHERE id='".$id."'";
    $result = $connection->query($sql);
    return $result;
}


function WithSQLInjection($connection, $tablename, $name,$email,$phone, $password, $role, $date)
{
    $sql= "INSERT INTO " .$tablename. "(name,email,phone, password_hash, role, created_at) VALUES (?,?,?,?,?,?)";
    $statement=$connection->prepare($sql);
    $statement->bind_param("ssssss",$name,$email,$phone, $password, $role, $date);
    $result = $statement->execute();
    return $result;
}
function getDashboardCounts($connection, $member_id)
{
    $counts = [
        "active_loans"      => 0,
        "upcoming_dues"     => 0,
        "outstanding_fines" => 0,
    ];
 
    $r = $connection->query("SELECT COUNT(*) AS cnt FROM loans WHERE member_id='$member_id' AND status='active'");
    if($r) $counts["active_loans"] = (int)$r->fetch_assoc()["cnt"];
 
    $r = $connection->query("SELECT COUNT(*) AS cnt FROM loans WHERE member_id='$member_id' AND status='active' AND due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)");
    if($r) $counts["upcoming_dues"] = (int)$r->fetch_assoc()["cnt"];
 
    $r = $connection->query("SELECT COALESCE(SUM(amount),0) AS total FROM fines WHERE member_id='$member_id' AND paid=0");
    if($r) $counts["outstanding_fines"] = (float)$r->fetch_assoc()["total"];
 
    return $counts;
}





}

?>