
// Base collection type
type CollectionDefinitionType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Type *string `json:"type,omitempty"`
    Schema *PropertyType `json:"schema,omitempty"`
}

