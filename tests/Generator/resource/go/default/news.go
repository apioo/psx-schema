
// An general news entry
type News struct {
    Config *Meta `json:"config,omitempty"`
    InlineConfig map[string]string `json:"inlineConfig,omitempty"`
    MapTags map[string]string `json:"mapTags,omitempty"`
    MapReceiver map[string]Author `json:"mapReceiver,omitempty"`
    Tags []string `json:"tags,omitempty"`
    Receiver []Author `json:"receiver,omitempty"`
    Data [][]float64 `json:"data,omitempty"`
    Read *bool `json:"read,omitempty"`
    Author *Author `json:"author"`
    Meta *Meta `json:"meta,omitempty"`
    SendDate *string `json:"sendDate,omitempty"`
    ReadDate *string `json:"readDate,omitempty"`
    Price *float64 `json:"price,omitempty"`
    Rating *int `json:"rating,omitempty"`
    Content string `json:"content"`
    Question *string `json:"question,omitempty"`
    Version *string `json:"version,omitempty"`
    CoffeeTime *string `json:"coffeeTime,omitempty"`
    Captcha *string `json:"g-recaptcha-response,omitempty"`
    MediaFields *string `json:"media.fields,omitempty"`
    Payload any `json:"payload,omitempty"`
}

