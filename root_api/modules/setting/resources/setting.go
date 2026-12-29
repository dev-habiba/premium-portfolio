package setting

type Setting struct {
	GroupName   string  `json:"group_name"`
	Key         string  `json:"key"`
	Value       *string `json:"value"`
	Type        string  `json:"type"`
	Label       *string `json:"label"`
	Description *string `json:"description"`
}
