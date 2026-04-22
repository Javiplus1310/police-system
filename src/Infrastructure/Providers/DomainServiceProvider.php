<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces de Dominio
use Domain\User\Repositories\UserRepositoryInterface;
use Domain\Officer\Repositories\OfficerRepositoryInterface;
use Domain\Report\Repositories\ReportRepositoryInterface;

// Implementaciones de Infraestructura (MySQL/Eloquent)
use Infrastructure\Persistence\Eloquent\Repositories\EloquentUserRepository;
use Infrastructure\Persistence\Eloquent\Repositories\EloquentOfficerRepository;
use Infrastructure\Persistence\Eloquent\Repositories\EloquentReportRepository;

// Servicios
use Infrastructure\Services\AuthServiceInterface;
use Infrastructure\Services\SanctumAuthService;

// Handlers de Aplicación
use Application\User\Handlers\CreateUserHandler;
use Application\User\Handlers\UpdateUserHandler;
use Application\User\Handlers\DeactivateUserHandler;
use Application\User\Handlers\GetUserByIdHandler;
use Application\User\Handlers\GetAllUsersHandler;
use Application\Auth\Handlers\LoginHandler;
use Application\Report\Handlers\CreateReportHandler;
use Application\Report\Handlers\ApproveReportHandler;
use Application\Report\Handlers\CloseReportHandler;
use Application\Report\Handlers\GetDashboardStatsHandler;

/**
 * SERVICE PROVIDER: DomainServiceProvider
 *
 * Este es el "pegamento" de DDD en Laravel.
 * Registra en el contenedor IoC qué implementación concreta
 * se usará cuando el sistema pida una interfaz de Dominio.
 *
 * Ejemplo:
 *   El LoginHandler necesita un UserRepositoryInterface.
 *   Laravel sabrá que debe inyectar EloquentUserRepository (MySQL).
 *   Si mañana migramos a PostgreSQL, solo cambiamos aquí.
 */
class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->bindRepositories();
        $this->bindServices();
        $this->bindHandlers();
    }

    // =========================================================
    // REPOSITORIOS: Interfaz → Implementación MySQL/Eloquent
    // =========================================================

    private function bindRepositories(): void
    {
        $this->app->bind(
            UserRepositoryInterface::class,
            EloquentUserRepository::class
        );

        $this->app->bind(
            OfficerRepositoryInterface::class,
            EloquentOfficerRepository::class
        );

        $this->app->bind(
            ReportRepositoryInterface::class,
            EloquentReportRepository::class
        );
    }

    // =========================================================
    // SERVICIOS DE INFRAESTRUCTURA
    // =========================================================

    private function bindServices(): void
    {
        $this->app->bind(
            AuthServiceInterface::class,
            SanctumAuthService::class
        );
    }

    // =========================================================
    // HANDLERS DE APLICACIÓN (casos de uso)
    // Laravel resuelve automáticamente las dependencias del constructor
    // =========================================================

    private function bindHandlers(): void
    {
        // User handlers
        $this->app->bind(CreateUserHandler::class, fn($app) =>
            new CreateUserHandler($app->make(UserRepositoryInterface::class))
        );

        $this->app->bind(UpdateUserHandler::class, fn($app) =>
            new UpdateUserHandler($app->make(UserRepositoryInterface::class))
        );

        $this->app->bind(DeactivateUserHandler::class, fn($app) =>
            new DeactivateUserHandler($app->make(UserRepositoryInterface::class))
        );

        $this->app->bind(GetUserByIdHandler::class, fn($app) =>
            new GetUserByIdHandler($app->make(UserRepositoryInterface::class))
        );

        $this->app->bind(GetAllUsersHandler::class, fn($app) =>
            new GetAllUsersHandler($app->make(UserRepositoryInterface::class))
        );

        // Auth handlers
        $this->app->bind(LoginHandler::class, fn($app) =>
            new LoginHandler(
                $app->make(UserRepositoryInterface::class),
                $app->make(AuthServiceInterface::class),
            )
        );

        // Report handlers
        $this->app->bind(CreateReportHandler::class, fn($app) =>
            new CreateReportHandler($app->make(ReportRepositoryInterface::class))
        );

        $this->app->bind(ApproveReportHandler::class, fn($app) =>
            new ApproveReportHandler($app->make(ReportRepositoryInterface::class))
        );

        $this->app->bind(CloseReportHandler::class, fn($app) =>
            new CloseReportHandler($app->make(ReportRepositoryInterface::class))
        );

        $this->app->bind(GetDashboardStatsHandler::class, fn($app) =>
            new GetDashboardStatsHandler(
                $app->make(UserRepositoryInterface::class),
                $app->make(OfficerRepositoryInterface::class),
                $app->make(ReportRepositoryInterface::class),
            )
        );
    }

    public function boot(): void {}
}
