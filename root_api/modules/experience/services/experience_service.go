package services

import (
	"context"

	"app/modules/experience/models"
	experienceResource "app/modules/experience/resources"

	"go.laravel.com/db"
)

type ExperienceService struct{}

func (s *ExperienceService) GetActiveExperiences(ctx context.Context, userID string) ([]experienceResource.Experience, error) {
	experiences, err := db.Table("experiences").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		OrderBy("sort_order").
		Get[models.Experience](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]experienceResource.Experience, 0, len(experiences))

	for _, item := range experiences {
		response = append(response, experienceResource.Experience{
			ID:             item.ID,
			CompanyName:    item.CompanyName,
			Position:       item.Position,
			EmploymentType: item.EmploymentType,
			Location:       item.Location,
			StartDate:      item.StartDate,
			EndDate:        item.EndDate,
			IsCurrent:      item.IsCurrent,
			Description:    item.Description,
			SortOrder:      item.SortOrder,
		})
	}

	return response, nil
}
