package services

import (
	"context"
	"time"

	"app/modules/project/models"
	projectResource "app/modules/project/resources"

	"go.laravel.com/db"
)

type ProjectService struct{}

// GetPublishedProjects returns all published projects.
func (s *ProjectService) GetPublishedProjects(
	ctx context.Context,
	userID string,
) ([]projectResource.Project, error) {

	projects, err := db.Table("projects").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		OrderBy("sort_order").
		Get[models.Project](ctx)

	if err != nil {
		return nil, err
	}

	return s.toResources(projects), nil
}

// GetFeaturedProjects returns published featured projects.
func (s *ProjectService) GetFeaturedProjects(
	ctx context.Context,
	userID string,
) ([]projectResource.Project, error) {

	projects, err := db.Table("projects").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		Where("is_featured", "=", true).
		OrderBy("sort_order").
		Get[models.Project](ctx)

	if err != nil {
		return nil, err
	}

	return s.toResources(projects), nil
}

// GetProjectBySlug returns a single published project.
func (s *ProjectService) GetProjectBySlug(
	ctx context.Context,
	userID string,
	slug string,
) (*projectResource.Project, error) {

	projects, err := db.Table("projects").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		Where("slug", "=", slug).
		Get[models.Project](ctx)

	if err != nil {
		return nil, err
	}

	if len(projects) == 0 {
		return nil, nil
	}

	response := s.toResources(projects)

	return &response[0], nil
}

// GetProjectCategories returns all active project categories.
func (s *ProjectService) GetProjectCategories(
	ctx context.Context,
	userID string,
) ([]projectResource.ProjectCategory, error) {

	categories, err := db.Table("project_categories").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		OrderBy("sort_order").
		Get[models.ProjectCategory](ctx)

	if err != nil {
		return nil, err
	}

	response := make(
		[]projectResource.ProjectCategory,
		0,
		len(categories),
	)

	for _, item := range categories {
		response = append(response, projectResource.ProjectCategory{
			ID:          item.ID,
			Name:        item.Name,
			Slug:        item.Slug,
			Description: item.Description,
			SortOrder:   item.SortOrder,
		})
	}

	return response, nil
}

// Convert database models into API resources.
func (s *ProjectService) toResources(
	projects []models.Project,
) []projectResource.Project {

	response := make([]projectResource.Project, 0, len(projects))

	for _, item := range projects {
		var projectDate *string

		if item.ProjectDate != nil {
			formattedDate := item.ProjectDate.Format(time.DateOnly)
			projectDate = &formattedDate
		}

		response = append(response, projectResource.Project{
			ID:               item.ID,
			Title:            item.Title,
			Slug:             item.Slug,
			ShortDescription: item.ShortDescription,
			Description:      item.Description,
			ProjectURL:       item.ProjectURL,
			GithubURL:        item.GithubURL,
			ClientName:       item.ClientName,
			ProjectDate:      projectDate,
			IsFeatured:       item.IsFeatured,
			SortOrder:        item.SortOrder,
		})
	}

	return response
}
