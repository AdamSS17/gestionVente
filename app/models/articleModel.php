<?php
require_once(dirname(__DIR__) ."/config/database.php");

function getArticleRupture():array{
    $pdo = connexionDB();
    $sql ="SELECT a.qteStock,a.libelle,
    case when a.qteStock = 0 THEN 'Rupture total: '||' '|| a.qteStock || ' '  ||' en stock'
    WHEN a.qteStock<=5 and a.qteStock>0
    THEN 'Alerte: '||' ' || a.qteStock ||' '||'en stock' 
    ELSE a.qteStock|| ' '|| 'en stock'
    END AS statut
    FROM articles a WHERE a.qteStock<=a.qteSeuil;";
    $datas = query($pdo,$sql, false);
    $pdo = null;
    return $datas;
}