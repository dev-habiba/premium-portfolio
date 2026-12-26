
package models

import "time"

type Project struct {
	ID               int64      `db:"id" json:"id"`
	UserID           string     `db:"userId" json:"-"`
	CategoryID       *int64     `db:"category_id" json:"category_id"`
	ThumbnailID      *int64     `db:"thumbnail_id" json:"thumbnail_id"`
	Title            string     `db:"title" json:"title"`
	Slug             string     `db:"slug" json:"slug"`
	ShortDescription *string    `db:"short_description" json:"short_description"`
	Description      *string    `db:"description" json:"description"`
	ProjectURL       *string    `db:"project_url" json:"project_url"`
	GithubURL        *string    `db:"github_url" json:"github_url"`
	ClientName       *string    `db:"client_name" json:"client_name"`
	ProjectDate      *time.Time `db:"project_date" json:"project_date"`
	IsFeatured       bool       `db:"is_featured" json:"is_featured"`
	Status           string     `db:"status" json:"-"`
	SortOrder        int        `db:"sort_order" json:"sort_order"`
	CreatedAt        time.Time  `db:"created_at" json:"created_at"`
	UpdatedAt        time.Time  `db:"updated_at" json:"updated_at"`
}
