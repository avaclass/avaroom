<?php
declare(strict_types=1);
use AVClass\Controllers\AuthController; use AVClass\Controllers\DashboardController; use AVClass\Controllers\CourseController; use AVClass\Controllers\ClassController;
$auth=new AuthController($db,$view); $dashboard=new DashboardController($db,$view); $courses=new CourseController($db,$view); $classes=new ClassController($db,$view);
$router->get('/', fn()=>header('Location: /dashboard'));
$router->get('/login', fn()=>$auth->loginForm()); $router->post('/login', fn()=>$auth->login()); $router->post('/logout', fn()=>$auth->logout());
$router->get('/dashboard', fn()=>$dashboard->index());
$router->get('/courses', fn()=>$courses->index()); $router->get('/courses/create', fn()=>$courses->create()); $router->post('/courses', fn()=>$courses->store());
$router->get('/classes', fn()=>$classes->index()); $router->get('/classes/create', fn()=>$classes->create()); $router->post('/classes', fn()=>$classes->store());
