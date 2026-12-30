package services

import (
	"context"

	"app/modules/achievement/models"
	achievementResource "app/modules/achievement/resources"

	"go.laravel.com/db"
)

type AchievementService struct{}

func (s *AchievementService) GetActiveAchievements(ctx context.Context, userID string) ([]achievementResource.Achievement, error) {
	achievements, err := db.Table("achievements").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		OrderBy("sort_order").
		Get[models.Achievement](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]achievementResource.Achievement, 0, len(achievements))

	for _, item := range achievements {
		response = append(response, achievementResource.Achievement{
			ID:              item.ID,
			Title:           item.Title,
			Issuer:          item.Issuer,
			Description:     item.Description,
			AchievementDate: item.AchievementDate,
			CredentialURL:   item.CredentialURL,
			MediaID:         item.MediaID,
			SortOrder:       item.SortOrder,
		})
	}

	return response, nil
}

func (s *AchievementService) GetAchievementByID(ctx context.Context, userID string, id int64) (*achievementResource.Achievement, error) {
	achievements, err := db.Table("achievements").
		Where("userId", "=", userID).
		Where("id", "=", id).
		Where("is_active", "=", true).
		Limit(1).
		Get[models.Achievement](ctx)

	if err != nil {
		return nil, err
	}

	if len(achievements) == 0 {
		return nil, nil
	}

	item := achievements[0]

	response := &achievementResource.Achievement{
		ID:              item.ID,
		Title:           item.Title,
		Issuer:          item.Issuer,
		Description:     item.Description,
		AchievementDate: item.AchievementDate,
		CredentialURL:   item.CredentialURL,
		MediaID:         item.MediaID,
		SortOrder:       item.SortOrder,
	}

	return response, nil
}
