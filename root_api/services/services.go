package services

import (
	"context"

	laravel "go.laravel.com"
	"go.laravel.com/config"

	achievementServices "app/modules/achievement/services"
	blogServices "app/modules/blog/services"
	educationServices "app/modules/education/services"
	experienceServices "app/modules/experience/services"
	mediaServices "app/modules/media/services"
	menuServices "app/modules/menu/services"
	pageServices "app/modules/page/services"
	projectServices "app/modules/project/services"
	serviceServices "app/modules/service/services"
	settingServices "app/modules/setting/services"
	skillServices "app/modules/skill/services"
	testimonialServices "app/modules/testimonial/services"
)

type Services struct {
	PortfolioUserID string
	LaravelAppURL   string

	Menu        *menuServices.MenuService
	Media       *mediaServices.MediaService
	Page        *pageServices.PageService
	Blog        *blogServices.BlogService
	Project     *projectServices.ProjectService
	Service     *serviceServices.ServiceService
	Setting     *settingServices.SettingService
	Skill       *skillServices.SkillService
	Experience  *experienceServices.ExperienceService
	Education   *educationServices.EducationService
	Testimonial *testimonialServices.TestimonialService
	Achievement *achievementServices.AchievementService
}

func New(env *config.Env, app *laravel.App) Services {
	return Services{
		PortfolioUserID: env.String("PORTFOLIO_USER_ID"),
		LaravelAppURL:   env.String("LARAVEL_APP_URL"),

		Menu:        &menuServices.MenuService{},
		Media:       &mediaServices.MediaService{},
		Page:        &pageServices.PageService{},
		Blog:        &blogServices.BlogService{},
		Project:     &projectServices.ProjectService{},
		Service:     &serviceServices.ServiceService{},
		Setting:     &settingServices.SettingService{},
		Skill:       &skillServices.SkillService{},
		Experience:  &experienceServices.ExperienceService{},
		Education:   &educationServices.EducationService{},
		Testimonial: &testimonialServices.TestimonialService{},
		Achievement: &achievementServices.AchievementService{},
	}
}

func From(ctx context.Context) *Services {
	return laravel.ServicesOf[*Services](ctx)
}
