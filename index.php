<?php

use App\Core\Session\Session;

require_once 'Configuration.php';
require_once 'vendor/autoload.php';



$databaseConfiguration = new App\Core\DatabaseConfiguration(
  Configuration::DATABASE_HOST,
  Configuration::DATABASE_USER,
  Configuration::DATABASE_PASS,
  Configuration::DATABASE_NAME
);
$databaseConnection = new App\Core\DatabaseConnection($databaseConfiguration);

$url = strval (filter_input(INPUT_GET, 'URL')); 

 $httpMethod = filter_input(INPUT_SERVER,'REQUEST_METHOD');  
 $router = new App\Core\Router(); 
 $routes = require_once 'Routes.php'; 
 foreach ($routes as $route) { 
        $router->add($route);

 } 
 $route = $router->find($httpMethod, $url); 
 $arguments = $route->extractArguments($url);

$fullControllerName = '\\App\\Controllers\\' . $route->getControllerName() . 'Controller';

$controller = new $fullControllerName($databaseConnection);
$methodName = $route->getMethodName();


call_user_func_array([$controller, $methodName], $arguments);

$data = $controller->getData(); 

$sessionStorageClassName = Configuration::SESSION_STORAGE_CLASS; 
$sessionStorage = new $sessionStorageClassName(...Configuration::SESSION_STORAGE_ARGUMENTS); 
$session = new Session($sessionStorage); 

$fingerprintProviderClassName = Configuration::FINGERPRINT_PROVIDER_CLASS; 
$fingerprintProvider = new $fingerprintProviderClassName(); 
$session->setFingerprintProvider($fingerprintProvider); 

$session->reload();

$loader = new Twig\Loader\FilesystemLoader('./Views');
$twig = new Twig\Environment($loader, [
    'cache' => './twig-cache',
    'auto_reload' => true
]); 

$html = $twig->render($route->getControllerName(). '/'. $route->getMethodName(). '.html',
$data); 
echo $html;


