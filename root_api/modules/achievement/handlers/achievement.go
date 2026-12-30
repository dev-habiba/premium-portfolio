package achievement

import (
	"strconv"

	appServices "app/services"

	"go.laravel.com/web"
)

func Index(r *web.Request) *web.Response {
	app := appServices.From(r)

	id := r.URL.Query().Get("id")

	if id != "" {
		achievementID, err := strconv.ParseInt(id, 10, 64)

		if err != nil || achievementID <= 0 {
			return &web.Response{
				Status: 400,
				Body: web.JSON(map[string]string{
					"message": "Invalid achievement ID.",
				}).Body,
			}
		}

		achievement, err := app.Achievement.GetAchievementByID(r, app.PortfolioUserID, achievementID)

		if err != nil {
			return &web.Response{
				Status: 500,
				Body: web.JSON(map[string]string{
					"message": "Unable to load achievement.",
				}).Body,
			}
		}

		if achievement == nil {
			return &web.Response{
				Status: 404,
				Body: web.JSON(map[string]string{
					"message": "Achievement not found.",
				}).Body,
			}
		}

		return web.JSON(map[string]any{
			"data": achievement,
		})
	}

	achievements, err := app.Achievement.GetActiveAchievements(r, app.PortfolioUserID)

	if err != nil {
		return &web.Response{
			Status: 500,
			Body: web.JSON(map[string]string{
				"message": "Unable to load achievements.",
			}).Body,
		}
	}

	return web.JSON(map[string]any{
		"data": achievements,
	})
}
