
// Base scalar property type
type ScalarPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
    Type *string `json:"type,omitempty"`
}

