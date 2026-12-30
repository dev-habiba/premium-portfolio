package models

import "time"

type PageSection struct {
	ID         int64     `db:"id"`
	UserID     string    `db:"userId"`
	PageID     int64     `db:"page_id"`
	SectionKey string    `db:"section_key"`
	Title      *string   `db:"title"`
	Content    *string   `db:"content"`
	Settings   *string   `db:"settings"`
	IsActive   bool      `db:"is_active"`
	SortOrder  uint      `db:"sort_order"`
	CreatedAt  time.Time `db:"created_at"`
	UpdatedAt  time.Time `db:"updated_at"`
}
