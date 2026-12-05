type HumanType struct {
    FirstName *string `json:"firstName,omitempty"`
    Parent *HumanType `json:"parent,omitempty"`
}

