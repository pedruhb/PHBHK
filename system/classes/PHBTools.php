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

    public static function mover_arquivo_upado($arquivo, $path){
        global $config;
        
        if($config['MetodoTransferenciaArquivos'] == "ftp"){
            $conexao_ftp = ftp_connect($config['FTP_IP']);
            ftp_login($conexao_ftp, $config['FTP_USER'], $config['FTP_PASS']);
            return ftp_put($conexao_ftp, $path, $arquivo);

        } else {
           return move_uploaded_file($arquivo, $path);
        }
        
    }

    public static function removerArquivo($path){
        global $config;
        
        if($config['MetodoTransferenciaArquivos'] == "ftp"){
            $conexao_ftp = ftp_connect($config['FTP_IP']);
            ftp_login($conexao_ftp, $config['FTP_USER'], $config['FTP_PASS']);
            return ftp_delete($conexao_ftp, $path);

        } else {
           return unlink($path);
        }

    }



}
