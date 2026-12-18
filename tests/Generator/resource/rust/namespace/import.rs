mod FooBar;

use crate::student::Student;
use crate::student_map::StudentMap;
use serde::{Deserialize, Serialize};

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct Import {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub students: Option<My::Import::StudentMap>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub student: Option<My::Import::Student>,
}

