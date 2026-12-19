
import (
	"encoding/json"
)

// Represents an array which contains a dynamic list of values of the same type
type ArrayPropertyType struct {
    Schema *PropertyType `json:"schema,omitempty"`
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
}

func (v ArrayPropertyType) MarshalJSON() ([]byte, error) {
	type alias ArrayPropertyType
	return json.Marshal(struct {
		Discriminator string `json:"type"`
		alias
	}{"array", alias(v)})
}

