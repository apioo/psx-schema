
import (
	"encoding/json"
	"fmt"
)

// Base collection type
// CollectionDefinitionTypeVariant is implemented by ArrayDefinitionType, MapDefinitionType
type CollectionDefinitionTypeVariant interface {
	isCollectionDefinitionType()
}

func (ArrayDefinitionType) isCollectionDefinitionType() {}
func (MapDefinitionType) isCollectionDefinitionType() {}

// CollectionDefinitionType is a discriminated union, use a type switch on the value to access the variant
type CollectionDefinitionType struct {
	Value CollectionDefinitionTypeVariant
}

func (u CollectionDefinitionType) MarshalJSON() ([]byte, error) {
	return json.Marshal(u.Value)
}

func (u *CollectionDefinitionType) UnmarshalJSON(data []byte) error {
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
	}

	return fmt.Errorf("unknown type of CollectionDefinitionType: %q", head.Discriminator)
}

