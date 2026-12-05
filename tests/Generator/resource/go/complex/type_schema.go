
// TypeSchema specification
type TypeSchema struct {
    Definitions map[string]DefinitionType `json:"definitions,omitempty"`
    Import map[string]string `json:"import,omitempty"`
    Root *string `json:"root,omitempty"`
}

