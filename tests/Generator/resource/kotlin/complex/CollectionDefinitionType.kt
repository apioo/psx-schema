
import com.fasterxml.jackson.annotation.*

/**
 * Base collection type
 */
@JsonTypeInfo(use = JsonTypeInfo.Id.NAME, property = "type")
@JsonSubTypes(
    JsonSubTypes.Type(value = ArrayDefinitionType::class, name = "array"),
    JsonSubTypes.Type(value = MapDefinitionType::class, name = "map")
)
open abstract class CollectionDefinitionType : DefinitionType() {
    @JsonProperty("schema")
    var schema: PropertyType? = null

}

