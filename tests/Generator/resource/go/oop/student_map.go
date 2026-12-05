type StudentMap struct {
    TotalResults *int `json:"totalResults,omitempty"`
    Parent *HumanType `json:"parent,omitempty"`
    Entries []Student `json:"entries,omitempty"`
}

