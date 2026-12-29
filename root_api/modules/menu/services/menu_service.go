package services

import (
	"context"

	"app/modules/menu/models"
	menuResource "app/modules/menu/resources"

	"go.laravel.com/db"
)

type MenuService struct{}

func (s *MenuService) GetMenus(ctx context.Context, userID string) ([]menuResource.Menu, error) {
	menus, err := db.Table("menus").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		Where("is_hidden", "=", false).
		OrderBy("sort_order").
		Get[models.Menu](ctx)

	if err != nil {
		return nil, err
	}

	return s.buildMenuTree(menus, nil), nil
}

func (s *MenuService) buildMenuTree(
	menus []models.Menu,
	parentID *int64,
) []menuResource.Menu {
	result := make([]menuResource.Menu, 0)

	for _, item := range menus {
		if !sameParent(item.ParentID, parentID) {
			continue
		}

		menu := menuResource.Menu{
			ID:          item.ID,
			Title:       item.Title,
			Icon:        item.Icon,
			URL:         item.URL,
			Route:       item.Route,
			Params:      item.Params,
			ParentID:    item.ParentID,
			SortOrder:   item.SortOrder,
			IsActive:    item.IsActive,
			IsHidden:    item.IsHidden,
			HasChildren: item.HasChildren,
			Module:      item.Module,
			Target:      item.Target,
			Children:    []menuResource.Menu{},
		}

		id := item.ID
		menu.Children = s.buildMenuTree(menus, &id)

		result = append(result, menu)
	}

	return result
}

func sameParent(a, b *int64) bool {
	if a == nil || b == nil {
		return a == nil && b == nil
	}

	return *a == *b
}
