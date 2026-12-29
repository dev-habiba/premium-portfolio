package services

import (
	"context"

	"app/modules/skill/models"
	skillResource "app/modules/skill/resources"

	"go.laravel.com/db"
)

type SkillService struct{}

func (s *SkillService) GetActiveSkills(
	ctx context.Context,
	userID string,
) ([]skillResource.Skill, error) {

	skills, err := db.Table("skills").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		OrderBy("sort_order").
		Get[models.Skill](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]skillResource.Skill, 0, len(skills))

	for _, item := range skills {
		response = append(response, skillResource.Skill{
			ID:          item.ID,
			Name:        item.Name,
			Slug:        item.Slug,
			Category:    item.Category,
			Icon:        item.Icon,
			Proficiency: item.Proficiency,
			SortOrder:   item.SortOrder,
			IsFeatured:  item.IsFeatured,
		})
	}

	return response, nil
}
