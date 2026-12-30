package services

import (
	"context"
	"time"

	"app/modules/project/models"
	projectResource "app/modules/project/resources"
	skillModels "app/modules/skill/models"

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

// GetProjectBySlug returns a single published project with relationships.
func (s *ProjectService) GetProjectBySlug(
	ctx context.Context,
	userID string,
	slug string,
) (*projectResource.Project, error) {

	projects, err := db.Table("projects").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		Where("slug", "=", slug).
		Limit(1).
		Get[models.Project](ctx)

	if err != nil {
		return nil, err
	}

	if len(projects) == 0 {
		return nil, nil
	}

	response := s.toResources(projects)
	project := &response[0]

	if err := s.loadProjectRelations(
		ctx,
		userID,
		projects[0],
		project,
	); err != nil {
		return nil, err
	}

	return project, nil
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

// Load all relationships for a single project.
func (s *ProjectService) loadProjectRelations(
	ctx context.Context,
	userID string,
	project models.Project,
	response *projectResource.Project,
) error {

	// Initialize empty relationship collections.
	response.Skills = make([]projectResource.ProjectSkill, 0)
	response.Images = make([]projectResource.ProjectImage, 0)

	// Project Category.
	if project.CategoryID != nil {
		categories, err := db.Table("project_categories").
			Where("userId", "=", userID).
			Where("id", "=", *project.CategoryID).
			Where("is_active", "=", true).
			Limit(1).
			Get[models.ProjectCategory](ctx)

		if err != nil {
			return err
		}

		if len(categories) > 0 {
			item := categories[0]

			response.Category = &projectResource.ProjectCategory{
				ID:          item.ID,
				Name:        item.Name,
				Slug:        item.Slug,
				Description: item.Description,
				SortOrder:   item.SortOrder,
			}
		}
	}

	// Project Thumbnail.
	if project.ThumbnailID != nil {
		media, err := db.Table("media").
			Where("userId", "=", userID).
			Where("id", "=", *project.ThumbnailID).
			Where("is_public", "=", true).
			Limit(1).
			Get[models.Media](ctx)

		if err != nil {
			return err
		}

		if len(media) > 0 {
			response.Thumbnail = toMediaResource(media[0])
		}
	}

	// Project Skills.
	projectSkills, err := db.Table("project_skill").
		Where("userId", "=", userID).
		Where("project_id", "=", project.ID).
		Get[models.ProjectSkill](ctx)

	if err != nil {
		return err
	}

	if len(projectSkills) > 0 {
		skillIDs := make([]int64, 0, len(projectSkills))

		for _, item := range projectSkills {
			skillIDs = append(skillIDs, item.SkillID)
		}

		skills, err := db.Table("skills").
			Where("userId", "=", userID).
			Where("is_active", "=", true).
			WhereIn("id", skillIDs).
			OrderBy("sort_order").
			Get[skillModels.Skill](ctx)

		if err != nil {
			return err
		}

		for _, item := range skills {
			response.Skills = append(
				response.Skills,
				projectResource.ProjectSkill{
					ID:          item.ID,
					Name:        item.Name,
					Slug:        item.Slug,
					Category:    item.Category,
					Icon:        item.Icon,
					Proficiency: item.Proficiency,
				},
			)
		}
	}

	// Project Images.
	projectImages, err := db.Table("project_images").
		Where("userId", "=", userID).
		Where("project_id", "=", project.ID).
		OrderBy("sort_order").
		Get[models.ProjectImage](ctx)

	if err != nil {
		return err
	}

	if len(projectImages) > 0 {
		mediaIDs := make([]int64, 0, len(projectImages))

		for _, item := range projectImages {
			mediaIDs = append(mediaIDs, item.MediaID)
		}

		mediaItems, err := db.Table("media").
			Where("userId", "=", userID).
			Where("is_public", "=", true).
			WhereIn("id", mediaIDs).
			Get[models.Media](ctx)

		if err != nil {
			return err
		}

		mediaMap := make(map[int64]models.Media, len(mediaItems))

		for _, item := range mediaItems {
			mediaMap[item.ID] = item
		}

		for _, item := range projectImages {
			media, exists := mediaMap[item.MediaID]

			if !exists {
				continue
			}

			response.Images = append(
				response.Images,
				projectResource.ProjectImage{
					ID:        item.ID,
					MediaID:   item.MediaID,
					Caption:   item.Caption,
					SortOrder: item.SortOrder,
					Media:     toMediaResource(media),
				},
			)
		}
	}

	return nil
}

// Convert media model into API resource.
func toMediaResource(item models.Media) *projectResource.Media {
	return &projectResource.Media{
		ID:           item.ID,
		OriginalName: item.OriginalName,
		FileName:     item.FileName,
		Disk:         item.Disk,
		FilePath:     item.FilePath,
		MimeType:     item.MimeType,
		Extension:    item.Extension,
		FileSize:     item.FileSize,
		AltText:      item.AltText,
		Caption:      item.Caption,
	}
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
