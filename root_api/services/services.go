package services

import (
	"context"

	laravel "go.laravel.com"
	"go.laravel.com/config"

	projectServices "app/modules/project/services"
)

type Services struct {
	PortfolioUserID string
	LaravelAppURL   string
	Project         *projectServices.ProjectService
}

func New(env *config.Env, app *laravel.App) Services {
	return Services{
		PortfolioUserID: env.String("PORTFOLIO_USER_ID"),
		LaravelAppURL:   env.String("LARAVEL_APP_URL"),
		Project:         &projectServices.ProjectService{},
	}
}

func From(ctx context.Context) *Services {
	return laravel.ServicesOf[*Services](ctx)
}
