<?php

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        // $Log_ID = $_POST['Log ID'];
        $Name = $_POST['Name'];
        $Email = $_POST['Email'];
        $Password = $_POST['Password'];
        $Confirm_Password = $_POST['Confirm Password'];
        $UserType = $_POST['User Type'];
        $Status = $_POST['Status'];

        if(empty($Name) || empty($Email) || empty($Password) || empty($Confirm_Password) || empty($UserType) || empty($Status)){
            echo 'Please fill out all fields!!';
        }
        elseif($Password != $Confirm_Password){
            echo 'Password does not match!';
        }
        else{
            $db = new mysqli('localhost', 'root', '', 'jmp_db');

            if($db->connect_error){
                die("Connection failed: " . $db->connect_error);
            }

            $query = "INSERT INTO signup(Name, Email, Password, Confirm Password, User Type, Status) VALUES (?, ?, ?, ?, ?, ?;)";
            $stmt = $db->prepare($query);
            $stmt->bind_param('sss', $Name, $Email, $Password, $Confirm_Password $UserType, $Status);
            $stmt->execute();

            if($stmt->error){
                echo $stmt->error;
            }
            else{
                echo 'Account Created Successfully';
            }

            $db->close();
        }
    }

?>