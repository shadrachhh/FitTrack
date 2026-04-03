<?php

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);




/**
 * This is the central route handler of the application.
 * It uses FastRoute to map URLs to controller methods.
 * 
 * See the documentation for FastRoute for more information: https://github.com/nikic/FastRoute
 */

require __DIR__ . '/../vendor/autoload.php';


use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

/**
 * Define the routes for the application.
 */
$dispatcher = simpleDispatcher(function (RouteCollector $r) {
    $r->addRoute('GET', '/', ['App\Controllers\HomeController', 'home']);
    $r->addRoute('GET', '/hello/{name}', ['App\Controllers\HelloController', 'greet']);

    $r->addRoute('GET', '/register', ['App\Controllers\AuthController', 'showRegister']);
    $r->addRoute('POST', '/register', ['App\Controllers\AuthController', 'register']);

    $r->addRoute('GET', '/login', ['App\Controllers\AuthController', 'showLogin']);
    $r->addRoute('POST', '/login', ['App\Controllers\AuthController', 'login']);

    $r->addRoute('GET', '/logout', ['App\Controllers\AuthController', 'logout']);

    $r->addRoute('GET', '/dashboard', ['App\Controllers\DashboardController', 'index']);

    $r->addRoute('GET', '/admin', ['App\Controllers\AdminController', 'index']);

    
    $r->addRoute('GET', '/admin/exercises', ['App\Controllers\ExerciseController', 'index']);
    $r->addRoute('GET', '/admin/exercises/create', ['App\Controllers\ExerciseController', 'createForm']);
    $r->addRoute('POST', '/admin/exercises/create', ['App\Controllers\ExerciseController', 'store']);
    $r->addRoute('GET', '/admin/exercises/delete/{id:\d+}', ['App\Controllers\ExerciseController', 'delete']);

    $r->addRoute('GET', '/admin/exercises/edit/{id}', ['App\Controllers\ExerciseController', 'editForm']);
    $r->addRoute('POST', '/admin/exercises/edit/{id}', ['App\Controllers\ExerciseController', 'update']);

    $r->addRoute('GET', '/admin/plans', ['App\Controllers\WorkoutPlanController', 'index']);
    $r->addRoute('GET', '/admin/plans/create', ['App\Controllers\WorkoutPlanController', 'createForm']);
    $r->addRoute('POST', '/admin/plans/create', ['App\Controllers\WorkoutPlanController', 'store']);
    $r->addRoute('GET', '/admin/plans/edit/{id:\d+}', ['App\Controllers\WorkoutPlanController', 'editForm']);
    $r->addRoute('POST', '/admin/plans/edit/{id:\d+}', ['App\Controllers\WorkoutPlanController', 'update']);
    $r->addRoute('GET', '/admin/plans/show/{id}', ['App\Controllers\WorkoutPlanController', 'show']);
    $r->addRoute('POST', '/admin/plans/show/{id}', ['App\Controllers\WorkoutPlanController', 'addExercise']);
    $r->addRoute('GET', '/admin/plans/delete/{id}', ['App\Controllers\WorkoutPlanController', 'delete']);


    $r->addRoute('GET', '/my-workouts', ['App\Controllers\UserWorkoutController', 'index']);
    $r->addRoute('GET', '/my-workouts/assign/{id:\d+}', ['App\Controllers\UserWorkoutController', 'assign']);
    $r->addRoute('GET', '/my-workouts/current', ['App\Controllers\UserWorkoutController', 'current']);

    $r->addRoute('GET', '/api/plans', ['App\Controllers\ApiController', 'plans']);
    $r->addRoute('GET', '/api/dashboard-stats', ['App\Controllers\ApiController', 'dashboardStats']);

    $r->addRoute('GET', '/workouts', ['App\Controllers\WorkoutController', 'index']);
    $r->addRoute('GET', '/workouts/create', ['App\Controllers\WorkoutController', 'create']);
    $r->addRoute('POST', '/workouts/create', ['App\Controllers\WorkoutController', 'store']);


});


/**
 * Get the request method and URI from the server variables and invoke the dispatcher.
 */
$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = strtok($_SERVER['REQUEST_URI'], '?');
$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

/**
 * Switch on the dispatcher result and call the appropriate controller method if found.
 */
switch ($routeInfo[0]) {

    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo '404 - Page Not Found';
        break;

    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo '405 - Method Not Allowed';
        break;

    case FastRoute\Dispatcher::FOUND:

        [$controllerClass, $method] = $routeInfo[1];
        $vars = $routeInfo[2];

        $controller = new $controllerClass();
        $controller->$method($vars);

        break;
}
      
