
// A struct represents a class/structure with a fix set of defined properties
type StructDefinitionType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Type *string `json:"type,omitempty"`
    Base *bool `json:"base,omitempty"`
    Discriminator *string `json:"discriminator,omitempty"`
    Mapping map[string]string `json:"mapping,omitempty"`
    Parent *ReferencePropertyType `json:"parent,omitempty"`
    Properties map[string]PropertyType `json:"properties,omitempty"`
}

