use crate::author::Author;
use crate::meta::Meta;
use serde::{Deserialize, Serialize};

/// An general news entry
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct News {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub config: Option<Meta>,

    #[serde(rename = "inlineConfig", skip_serializing_if = "Option::is_none")]
    pub inline_config: Option<std::collections::HashMap<String, String>>,

    #[serde(rename = "mapTags", skip_serializing_if = "Option::is_none")]
    pub map_tags: Option<std::collections::HashMap<String, String>>,

    #[serde(rename = "mapReceiver", skip_serializing_if = "Option::is_none")]
    pub map_receiver: Option<std::collections::HashMap<String, Author>>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub tags: Option<Vec<String>>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub receiver: Option<Vec<Author>>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub data: Option<Vec<Vec<f64>>>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub read: Option<bool>,

    pub author: Author,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub meta: Option<Meta>,

    #[serde(rename = "sendDate", skip_serializing_if = "Option::is_none")]
    pub send_date: Option<chrono::NaiveDate>,

    #[serde(rename = "readDate", skip_serializing_if = "Option::is_none")]
    pub read_date: Option<chrono::DateTime<chrono::FixedOffset>>,

    #[deprecated]
    #[serde(skip_serializing_if = "Option::is_none")]
    pub price: Option<f64>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub rating: Option<i64>,

    /// Contains the "main" content of the news entry
    pub content: String,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub question: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub version: Option<String>,

    #[serde(rename = "coffeeTime", skip_serializing_if = "Option::is_none")]
    pub coffee_time: Option<chrono::NaiveTime>,

    #[serde(rename = "g-recaptcha-response", skip_serializing_if = "Option::is_none")]
    pub captcha: Option<String>,

    #[serde(rename = "media.fields", skip_serializing_if = "Option::is_none")]
    pub media_fields: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub payload: Option<serde_json::Value>,
}

