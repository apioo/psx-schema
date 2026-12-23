
import com.fasterxml.jackson.annotation.*

/**
 * Base definition type
 */
@JsonTypeInfo(use = JsonTypeInfo.Id.NAME, property = "type")
@JsonSubTypes(
    JsonSubTypes.Type(value = ArrayDefinitionType::class, name = "array"),
    JsonSubTypes.Type(value = MapDefinitionType::class, name = "map"),
    JsonSubTypes.Type(value = StructDefinitionType::class, name = "struct")
)
open abstract class DefinitionType (
    @JsonProperty("deprecated")
    var deprecated: Boolean? = null,

    @JsonProperty("description")
    var description: String? = null,

)

