package models

import "time"

type PostTag struct {
	ID        int64     `db:"id"`
	UserID    string    `db:"userId"`
	PostID    int64     `db:"post_id"`
	TagID     int64     `db:"tag_id"`
	CreatedAt time.Time `db:"created_at"`
	UpdatedAt time.Time `db:"updated_at"`
}
