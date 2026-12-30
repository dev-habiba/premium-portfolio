package education

import "time"

type Education struct {
	ID           int64      `json:"id"`
	Institution  string     `json:"institution"`
	Degree       *string    `json:"degree"`
	FieldOfStudy *string    `json:"field_of_study"`
	Location     *string    `json:"location"`
	StartDate    *time.Time `json:"start_date"`
	EndDate      *time.Time `json:"end_date"`
	IsCurrent    bool       `json:"is_current"`
	Description  *string    `json:"description"`
	SortOrder    uint       `json:"sort_order"`
}
