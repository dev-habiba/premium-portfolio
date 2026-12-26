package services

import (
	"context"

	"app/models"
	"app/resources/project"

	"go.laravel.com/db"
)

type ProjectService struct{}

func (s *ProjectService) GetPublishedProjects(ctx context.Context, userID string) ([]project.Project, error) {
	projects, err := db.Table("projects").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		OrderBy("sort_order").
		Get[models.Project](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]project.Project, 0, len(projects))

	for _, item := range projects {
		response = append(response, project.Project{
			ID:               item.ID,
			Title:            item.Title,
			Slug:             item.Slug,
			ShortDescription: item.ShortDescription,
			Description:      item.Description,
			ProjectURL:       item.ProjectURL,
			GithubURL:        item.GithubURL,
			ClientName:       item.ClientName,
			IsFeatured:       item.IsFeatured,
			SortOrder:        item.SortOrder,
		})
	}

	return response, nil
}