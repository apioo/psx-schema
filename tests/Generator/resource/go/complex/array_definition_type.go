
import (
	"encoding/json"
)

// Represents an array which contains a dynamic list of values of the same type
type ArrayDefinitionType struct {
    Schema *PropertyType `json:"schema,omitempty"`
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
}

func (v ArrayDefinitionType) MarshalJSON() ([]byte, error) {
	type alias ArrayDefinitionType
	return json.Marshal(struct {
		Discriminator string `json:"type"`
		alias
	}{"array", alias(v)})
}

