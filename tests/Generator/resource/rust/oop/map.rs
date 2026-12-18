use serde::{Deserialize, Serialize};

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct Map<P, T> {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub total_results: Option<i64>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub parent: Option<P>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub entries: Option<Vec<T>>,
}

