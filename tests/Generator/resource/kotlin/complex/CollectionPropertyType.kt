
import com.fasterxml.jackson.annotation.*

/**
 * Base collection property type
 */
@JsonTypeInfo(use = JsonTypeInfo.Id.NAME, property = "type")
@JsonSubTypes(
    JsonSubTypes.Type(value = ArrayPropertyType::class, name = "array"),
    JsonSubTypes.Type(value = MapPropertyType::class, name = "map")
)
open abstract class CollectionPropertyType : PropertyType() {
    @JsonProperty("schema")
    var schema: PropertyType? = null

}

