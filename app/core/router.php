<?php

$route = [
    "/" =>[ "controller" => "controller",
            "action" => "listerAppro"]
];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


$controller = $route[$uri]['controller'];
$action = $route[$uri]['action'];
//dd(function_exists($action));
if(file_exists(dirname(__DIR__)."/controller/".$controller.".php") ){
    require_once(dirname(__DIR__)."/controller/controller.php");
    require_once(dirname(__DIR__)."/controller/".$controller.".php");
if (function_exists($action)) {
    $action();   
}

}
else{
    http_response_code(404);
    echo "File not found";
}
