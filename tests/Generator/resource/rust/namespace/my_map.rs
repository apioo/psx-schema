mod FooBar;

use crate::human_type::HumanType;
use crate::student::Student;
use serde::{Deserialize, Serialize};

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct MyMap {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub matricle_number: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub first_name: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub parent: Option<My::Import::HumanType>,
}

