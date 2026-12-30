package services

import (
	"context"

	"app/modules/education/models"
	educationResource "app/modules/education/resources"

	"go.laravel.com/db"
)

type EducationService struct{}

func (s *EducationService) GetActiveEducations(ctx context.Context, userID string) ([]educationResource.Education, error) {
	educations, err := db.Table("educations").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		OrderBy("sort_order").
		Get[models.Education](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]educationResource.Education, 0, len(educations))

	for _, item := range educations {
		response = append(response, educationResource.Education{
			ID:           item.ID,
			Institution:  item.Institution,
			Degree:       item.Degree,
			FieldOfStudy: item.FieldOfStudy,
			Location:     item.Location,
			StartDate:    item.StartDate,
			EndDate:      item.EndDate,
			IsCurrent:    item.IsCurrent,
			Description:  item.Description,
			SortOrder:    item.SortOrder,
		})
	}

	return response, nil
}
