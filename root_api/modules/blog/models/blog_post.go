package models

import "time"

type BlogPost struct {
	ID              int64      `db:"id"`
	UserID          string     `db:"userId"`
	CategoryID      *int64     `db:"category_id"`
	ThumbnailID     *int64     `db:"thumbnail_id"`
	Title           string     `db:"title"`
	Slug            string     `db:"slug"`
	Excerpt         *string    `db:"excerpt"`
	Content         string     `db:"content"`
	MetaTitle       *string    `db:"meta_title"`
	MetaDescription *string    `db:"meta_description"`
	Status          string     `db:"status"`
	IsFeatured      bool       `db:"is_featured"`
	SortOrder       uint       `db:"sort_order"`
	PublishedAt     *time.Time `db:"published_at"`
	CreatedAt       time.Time  `db:"created_at"`
	UpdatedAt       time.Time  `db:"updated_at"`
}
