package models

import "time"

type Experience struct {
	ID             int64      `db:"id"`
	UserID         string     `db:"userId"`
	CompanyName    string     `db:"company_name"`
	Position       string     `db:"position"`
	EmploymentType *string    `db:"employment_type"`
	Location       *string    `db:"location"`
	StartDate      *time.Time `db:"start_date"`
	EndDate        *time.Time `db:"end_date"`
	IsCurrent      bool       `db:"is_current"`
	Description    *string    `db:"description"`
	SortOrder      uint       `db:"sort_order"`
	IsActive       bool       `db:"is_active"`
}
