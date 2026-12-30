package models

import "time"

type BlogCategory struct {
	ID          int64     `db:"id"`
	UserID      string    `db:"userId"`
	Name        string    `db:"name"`
	Slug        string    `db:"slug"`
	Description *string   `db:"description"`
	SortOrder   uint      `db:"sort_order"`
	IsActive    bool      `db:"is_active"`
	CreatedAt   time.Time `db:"created_at"`
	UpdatedAt   time.Time `db:"updated_at"`
}
