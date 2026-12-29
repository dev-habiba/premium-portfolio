package services

import (
	"context"

	laravel "go.laravel.com"
	"go.laravel.com/config"

	menuServices "app/modules/menu/services"
	projectServices "app/modules/project/services"
	settingServices "app/modules/setting/services"
	skillServices "app/modules/skill/services"
	experienceServices "app/modules/experience/services"
)

type Services struct {
	PortfolioUserID string
	LaravelAppURL   string

	Menu       *menuServices.MenuService
	Project    *projectServices.ProjectService
	Setting    *settingServices.SettingService
	Skill      *skillServices.SkillService
	Experience *experienceServices.ExperienceService
}

func New(env *config.Env, app *laravel.App) Services {
	return Services{
		PortfolioUserID: env.String("PORTFOLIO_USER_ID"),
		LaravelAppURL:   env.String("LARAVEL_APP_URL"),

		Project:    &projectServices.ProjectService{},
		Menu:       &menuServices.MenuService{},
		Setting:    &settingServices.SettingService{},
		Skill:      &skillServices.SkillService{},
		Experience: &experienceServices.ExperienceService{},
	}
}

func From(ctx context.Context) *Services {
	return laravel.ServicesOf[*Services](ctx)
}
