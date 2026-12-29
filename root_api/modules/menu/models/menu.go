package models

type Menu struct {
	ID          int64   `db:"id"`
	UserID      string  `db:"userId"`
	Title       string  `db:"title"`
	Icon        *string `db:"icon"`
	URL         *string `db:"url"`
	Route       *string `db:"route"`
	Params      *string `db:"params"`
	ParentID    *int64  `db:"parent_id"`
	SortOrder   uint    `db:"sort_order"`
	Permission  *string `db:"permission"`
	Roles       *string `db:"roles"`
	IsActive    bool    `db:"is_active"`
	IsHidden    bool    `db:"is_hidden"`
	HasChildren bool    `db:"has_children"`
	Module      *string `db:"module"`
	Target      string  `db:"target"`
}
