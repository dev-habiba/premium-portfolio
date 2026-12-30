package models

import "time"

type Page struct {
	ID              int64      `db:"id"`
	UserID          string     `db:"userId"`
	Title           string     `db:"title"`
	Slug            string     `db:"slug"`
	Template        *string    `db:"template"`
	Content         *string    `db:"content"`
	MetaTitle       *string    `db:"meta_title"`
	MetaDescription *string    `db:"meta_description"`
	Status          string     `db:"status"`
	SortOrder       uint       `db:"sort_order"`
	PublishedAt     *time.Time `db:"published_at"`
	CreatedAt       time.Time  `db:"created_at"`
	UpdatedAt       time.Time  `db:"updated_at"`
}
