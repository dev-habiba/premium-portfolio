package models

import "time"

type Education struct {
	ID           int64      `db:"id"`
	UserID       string     `db:"userId"`
	Institution  string     `db:"institution"`
	Degree       *string    `db:"degree"`
	FieldOfStudy *string    `db:"field_of_study"`
	Location     *string    `db:"location"`
	StartDate    *time.Time `db:"start_date"`
	EndDate      *time.Time `db:"end_date"`
	IsCurrent    bool       `db:"is_current"`
	Description  *string    `db:"description"`
	SortOrder    uint       `db:"sort_order"`
	IsActive     bool       `db:"is_active"`
}
