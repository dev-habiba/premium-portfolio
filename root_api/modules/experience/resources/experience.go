package experience

import "time"

type Experience struct {
	ID             int64      `json:"id"`
	CompanyName    string     `json:"company_name"`
	Position       string     `json:"position"`
	EmploymentType *string    `json:"employment_type"`
	Location       *string    `json:"location"`
	StartDate      *time.Time `json:"start_date"`
	EndDate        *time.Time `json:"end_date"`
	IsCurrent      bool       `json:"is_current"`
	Description    *string    `json:"description"`
	SortOrder      uint       `json:"sort_order"`
}
