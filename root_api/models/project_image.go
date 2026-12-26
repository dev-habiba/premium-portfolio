
package models

import "time"

type ProjectImage struct {
	ID        int64     `db:"id" json:"id"`
	UserID    string    `db:"userId" json:"-"`
	ProjectID int64     `db:"project_id" json:"project_id"`
	MediaID   int64     `db:"media_id" json:"media_id"`
	Caption   *string   `db:"caption" json:"caption"`
	SortOrder int       `db:"sort_order" json:"sort_order"`
	CreatedAt time.Time `db:"created_at" json:"created_at"`
	UpdatedAt time.Time `db:"updated_at" json:"updated_at"`
}
