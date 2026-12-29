package models

type Skill struct {
	ID          int64   `db:"id"`
	UserID      string  `db:"userId"`
	Name        string  `db:"name"`
	Slug        string  `db:"slug"`
	Category    *string `db:"category"`
	Icon        *string `db:"icon"`
	Proficiency *uint8  `db:"proficiency"`
	SortOrder   uint    `db:"sort_order"`
	IsFeatured  bool    `db:"is_featured"`
	IsActive    bool    `db:"is_active"`
}
