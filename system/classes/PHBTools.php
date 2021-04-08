<?php

if (!defined("PHB_HK")) die("Arquivo bloqueado.");

class PHBTools
{
    
    public static function GetUsernameById($id)
    {
        global $db;
        $stmt = $db->prepare("SELECT username FROM users WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch()['username'];
    }

}
