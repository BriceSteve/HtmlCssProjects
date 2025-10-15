 <?php 
 $routes = require ('routes.php');

 $uri = parse_url($_SERVER['REQUEST_URI'])['path'];

function routeToController($uri, $routes)
{  //Si la cle existe dans le router on renvoie la vue corespondante
    //sinon on abort() 
    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
    } else {
        abort();
    }
}
function abort($code = 404)
{
    http_response_code($code);
    require "view/{$code}.php";
    die(); //Equivalent to exit 
}
routeToController($uri, $routes);