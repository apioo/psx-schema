type Student struct {
    FirstName *string `json:"firstName,omitempty"`
    Parent *HumanType `json:"parent,omitempty"`
    MatricleNumber *string `json:"matricleNumber,omitempty"`
}

