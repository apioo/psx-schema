
import (
	"encoding/json"
	"fmt"
)

// Base definition type
// DefinitionTypeVariant is implemented by ArrayDefinitionType, MapDefinitionType, StructDefinitionType
type DefinitionTypeVariant interface {
	isDefinitionType()
}

func (ArrayDefinitionType) isDefinitionType() {}
func (MapDefinitionType) isDefinitionType() {}
func (StructDefinitionType) isDefinitionType() {}

// DefinitionType is a discriminated union, use a type switch on the value to access the variant
type DefinitionType struct {
	Value DefinitionTypeVariant
}

func (u DefinitionType) MarshalJSON() ([]byte, error) {
	return json.Marshal(u.Value)
}

func (u *DefinitionType) UnmarshalJSON(data []byte) error {
	var head struct {
		Discriminator string `json:"type"`
	}
	if err := json.Unmarshal(data, &head); err != nil {
		return err
	}

	switch head.Discriminator {
	case "array":
		var value ArrayDefinitionType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "map":
		var value MapDefinitionType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "struct":
		var value StructDefinitionType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	}

	return fmt.Errorf("unknown type of DefinitionType: %q", head.Discriminator)
}

