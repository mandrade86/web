<?php

declare(strict_types=1);

use App\Controllers\Admin\AdminBlogCategoryController;
use App\Controllers\Admin\AdminBlogController;
use App\Controllers\Admin\AdminBlogTagController;
use App\Controllers\Admin\AdminBrandingController;
use App\Controllers\Admin\AdminContactPageController;
use App\Controllers\Admin\AdminDashboardController;
use App\Controllers\Admin\AdminDevelopmentController;
use App\Controllers\Admin\AdminHomeController;
use App\Controllers\Admin\AdminLoginController;
use App\Controllers\Admin\AdminMediaController;
use App\Controllers\Admin\AdminMessageController;
use App\Controllers\Admin\AdminAboutPageController;
use App\Controllers\Admin\AdminProjectController;
use App\Controllers\Admin\AdminSettingsController;
use App\Controllers\Admin\AdminTeamController;
use App\Controllers\Admin\AdminUserController;
use App\Controllers\Public\BlogController;
use App\Controllers\Public\ContactController;
use App\Controllers\Public\DevelopmentController;
use App\Controllers\Public\HomeController;
use App\Controllers\Public\PageController;
use App\Controllers\Public\ProjectController;
use App\Controllers\Public\SeoController;
use App\Core\Router;

$router = new Router();

$router->get('/robots.txt', [SeoController::class, 'robots']);
$router->get('/sitemap.xml', [SeoController::class, 'sitemap']);

$router->get('/', [HomeController::class, 'index']);
$router->get('/proyectos', [ProjectController::class, 'index']);
$router->get('/proyectos/{slug}', [ProjectController::class, 'show']);
$router->post('/proyectos/{slug}/contacto', [ProjectController::class, 'contact']);

$router->get('/desarrollos', [DevelopmentController::class, 'index']);
$router->get('/desarrollos/{slug}', [DevelopmentController::class, 'show']);

$router->get('/blog', [BlogController::class, 'index']);
$router->get('/blog/{slug}', [BlogController::class, 'show']);

$router->get('/nosotros', [PageController::class, 'about']);
$router->get('/equipo', [PageController::class, 'team']);
$router->get('/contacto', [ContactController::class, 'index']);
$router->post('/contacto', [ContactController::class, 'submit']);

$router->get('/admin/login', [AdminLoginController::class, 'form']);
$router->post('/admin/login', [AdminLoginController::class, 'login']);
$router->get('/admin/logout', [AdminLoginController::class, 'logout']);

$router->get('/admin', [AdminDashboardController::class, 'index']);
$router->get('/admin/dashboard', [AdminDashboardController::class, 'index']);

$router->get('/admin/settings', [AdminSettingsController::class, 'edit']);
$router->post('/admin/settings', [AdminSettingsController::class, 'update']);

$router->get('/admin/branding', [AdminBrandingController::class, 'edit']);
$router->post('/admin/branding', [AdminBrandingController::class, 'update']);

$router->get('/admin/home', [AdminHomeController::class, 'edit']);
$router->post('/admin/home', [AdminHomeController::class, 'update']);

$router->get('/admin/projects', [AdminProjectController::class, 'index']);
$router->get('/admin/projects/create', [AdminProjectController::class, 'create']);
$router->post('/admin/projects', [AdminProjectController::class, 'store']);
$router->get('/admin/projects/{id}/edit', [AdminProjectController::class, 'edit']);
$router->post('/admin/projects/{id}', [AdminProjectController::class, 'update']);
$router->post('/admin/projects/{id}/delete', [AdminProjectController::class, 'destroy']);

$router->get('/admin/developments', [AdminDevelopmentController::class, 'index']);
$router->get('/admin/developments/create', [AdminDevelopmentController::class, 'create']);
$router->post('/admin/developments', [AdminDevelopmentController::class, 'store']);
$router->get('/admin/developments/{id}/edit', [AdminDevelopmentController::class, 'edit']);
$router->post('/admin/developments/{id}', [AdminDevelopmentController::class, 'update']);
$router->post('/admin/developments/{id}/delete', [AdminDevelopmentController::class, 'destroy']);

$router->get('/admin/blog', [AdminBlogController::class, 'index']);
$router->get('/admin/blog/create', [AdminBlogController::class, 'create']);
$router->post('/admin/blog', [AdminBlogController::class, 'store']);
$router->get('/admin/blog/{id}/edit', [AdminBlogController::class, 'edit']);
$router->post('/admin/blog/{id}', [AdminBlogController::class, 'update']);
$router->post('/admin/blog/{id}/delete', [AdminBlogController::class, 'destroy']);

$router->get('/admin/blog/categories', [AdminBlogCategoryController::class, 'index']);
$router->post('/admin/blog/categories', [AdminBlogCategoryController::class, 'store']);
$router->post('/admin/blog/categories/{id}', [AdminBlogCategoryController::class, 'update']);
$router->post('/admin/blog/categories/{id}/delete', [AdminBlogCategoryController::class, 'destroy']);

$router->get('/admin/blog/tags', [AdminBlogTagController::class, 'index']);
$router->post('/admin/blog/tags', [AdminBlogTagController::class, 'store']);
$router->post('/admin/blog/tags/{id}/delete', [AdminBlogTagController::class, 'destroy']);

$router->get('/admin/team', [AdminTeamController::class, 'index']);
$router->get('/admin/team/create', [AdminTeamController::class, 'create']);
$router->post('/admin/team', [AdminTeamController::class, 'store']);
$router->get('/admin/team/{id}/edit', [AdminTeamController::class, 'edit']);
$router->post('/admin/team/{id}', [AdminTeamController::class, 'update']);
$router->post('/admin/team/{id}/delete', [AdminTeamController::class, 'destroy']);

$router->get('/admin/pages/about', [AdminAboutPageController::class, 'edit']);
$router->post('/admin/pages/about', [AdminAboutPageController::class, 'update']);

$router->get('/admin/pages/contact', [AdminContactPageController::class, 'edit']);
$router->post('/admin/pages/contact', [AdminContactPageController::class, 'update']);

$router->get('/admin/messages', [AdminMessageController::class, 'index']);
$router->post('/admin/messages/{id}/delete', [AdminMessageController::class, 'destroy']);

$router->get('/admin/media', [AdminMediaController::class, 'index']);
$router->post('/admin/media/upload', [AdminMediaController::class, 'upload']);
$router->post('/admin/media/{id}/delete', [AdminMediaController::class, 'destroy']);

$router->get('/admin/users', [AdminUserController::class, 'index']);
$router->get('/admin/users/create', [AdminUserController::class, 'create']);
$router->post('/admin/users', [AdminUserController::class, 'store']);
$router->get('/admin/users/{id}/edit', [AdminUserController::class, 'edit']);
$router->post('/admin/users/{id}', [AdminUserController::class, 'update']);
$router->post('/admin/users/{id}/delete', [AdminUserController::class, 'destroy']);

return $router;
