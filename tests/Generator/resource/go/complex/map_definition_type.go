
// Represents a map which contains a dynamic set of key value entries of the same type
type MapDefinitionType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Type *string `json:"type,omitempty"`
    Schema *PropertyType `json:"schema,omitempty"`
}

