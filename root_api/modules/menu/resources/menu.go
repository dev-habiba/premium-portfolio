package menu

type Menu struct {
	ID          int64   `json:"id"`
	Title       string  `json:"title"`
	Icon        *string `json:"icon"`
	URL         *string `json:"url"`
	Route       *string `json:"route"`
	Params      *string `json:"params"`
	ParentID    *int64  `json:"parent_id"`
	SortOrder   uint    `json:"sort_order"`
	IsActive    bool    `json:"is_active"`
	IsHidden    bool    `json:"is_hidden"`
	HasChildren bool    `json:"has_children"`
	Module      *string `json:"module"`
	Target      string  `json:"target"`
	Children    []Menu  `json:"children"`
}
