type HumanMap struct {
    TotalResults *int `json:"totalResults,omitempty"`
    Parent *HumanType `json:"parent,omitempty"`
    Entries []HumanType `json:"entries,omitempty"`
}

