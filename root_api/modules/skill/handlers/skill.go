package skill

import (
	appServices "app/services"

	"go.laravel.com/web"
)

func Index(r *web.Request) *web.Response {
	app := appServices.From(r)

	skills, err := app.Skill.GetActiveSkills(
		r,
		app.PortfolioUserID,
	)

	if err != nil {
		return &web.Response{
			Status: 500,
			Body: web.JSON(map[string]string{
				"message": "Unable to load skills.",
			}).Body,
		}
	}

	return web.JSON(map[string]any{
		"data": skills,
	})
}
