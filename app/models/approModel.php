<?php

require_once(dirname(__DIR__) ."/config/database.php");

function getAllAppro():array{
    $pdo = connexionDB();
    $sql ="SELECT a.refBL,f.nom,COALESCE(SUM(l.prixAchatReel*l.qteAppro),0) as valeurFacturee,COALESCE(SUM(l.prixAchatReel*l.qteRecue),0) as valeurReceptionnee,
    CASE WHEN COALESCE(SUM(l.prixAchatReel*l.qteAppro),0)=COALESCE(SUM(l.prixAchatReel*l.qteRecue),0)
    THEN 'concorde'
    ELSE 'ECART:'||' '|| COALESCE(SUM(l.prixAchatReel*l.qteRecue),0)-COALESCE(SUM(l.prixAchatReel*l.qteAppro),0)
    END as DIAGNOSTIC
    FROM fournisseurs f  
    INNER JOIN approvisionnements a ON a.fournisseur_id = f.id 
    INNER JOIN ligneAppros l ON l.approvisionnement_id = a.id
    GROUP BY a.refBL,f.nom;";
    $datas = query($pdo,$sql, false);
    $pdo = null;
    return $datas;
}