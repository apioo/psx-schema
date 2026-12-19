
import (
	"encoding/json"
)

// Represents a reference to a definition type
type ReferencePropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
    Target *string `json:"target,omitempty"`
    Template map[string]string `json:"template,omitempty"`
}

func (v ReferencePropertyType) MarshalJSON() ([]byte, error) {
	type alias ReferencePropertyType
	return json.Marshal(struct {
		Discriminator string `json:"type"`
		alias
	}{"reference", alias(v)})
}

