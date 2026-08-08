<?php
require_once dirname(__DIR__) ."/models/approModel.php";
require_once dirname(__DIR__) ."/models/articleModel.php";

function listerAppro(){
    $appros = getAllAppro();
    $articles=getArticleRupture();

require_once dirname(__DIR__) ."/views/Appro.html.php";
}