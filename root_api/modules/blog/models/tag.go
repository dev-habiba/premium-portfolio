package models

import "time"

type Tag struct {
	ID        int64     `db:"id"`
	UserID    string    `db:"userId"`
	Name      string    `db:"name"`
	Slug      string    `db:"slug"`
	CreatedAt time.Time `db:"created_at"`
	UpdatedAt time.Time `db:"updated_at"`
}
