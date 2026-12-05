
// Represents an array which contains a dynamic list of values of the same type
type ArrayDefinitionType struct {
    Schema *PropertyType `json:"schema,omitempty"`
    Type *string `json:"type,omitempty"`
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
}

