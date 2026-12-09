# Teacher Subject Students — Mobile API

Web UI: `/teacherSubjects` → **select subject** → **Students**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same rules as the website modal (`get_subject_students`): header academic year enrollments, optional-subject electors, exam numbers, Active vs inactive enrollment flags.

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Accept-Language` | `en` or `sw` |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow — select subject first

```text
1. GET /subject-students/subjects
      → picker (subject + class + students_count)
2. Teacher selects one → keep class_subjectID
3. GET /subject-students?class_subjectID={id}
   or  GET /subjects/{classSubjectID}/students
4. Show list (photo, name, exam no, enrollment badge, health flags)
```

Without `class_subjectID`, list returns **422** `error_code: "subject_required"`.

---

## 2. Endpoints

All paths relative to `/api/v1/teacher`.

### 2.1 Select subject (picker)

`GET /subject-students/subjects`

**200**

```json
{
  "success": true,
  "message": "Select a subject to view students",
  "subjects": [
    {
      "class_subjectID": 1573,
      "subjectID": 247,
      "subject_name": "Biology",
      "subject_code": "BIO",
      "class_label": "Form 2 - A",
      "classID": 9,
      "subclassID": 21,
      "student_status": "Required",
      "is_optional": false,
      "students_count": 24
    }
  ]
}
```

| Field | Use |
|---|---|
| `class_subjectID` | Required for the list call |
| `subject_name` + `class_label` | Picker row |
| `students_count` | Active enrollments badge (header year) |
| `is_optional` | Optional subjects use election list on the server |

You may also reuse `GET /subjects` if the app already has that screen.

---

### 2.2 Students for selected subject

`GET /subject-students?class_subjectID={id}`  
Alias: `GET /subjects/{classSubjectID}/students`

Optional (advanced, same as web bulk): `&all_subclasses=1` when viewing all streams of a main class.

**200**

```json
{
  "success": true,
  "message": "Students retrieved successfully",
  "class_subjectID": 1573,
  "subjectID": 247,
  "subject_name": "Biology",
  "active_enrollment_count": 22,
  "total_students": 24,
  "enrollment_scope": "header_year_active_editable",
  "students": [
    {
      "studentID": 901,
      "admission_number": "ADM001",
      "examination_number": "0123/0001",
      "first_name": "Neema",
      "middle_name": "",
      "last_name": "Juma",
      "full_name": "Neema Juma",
      "gender": "Female",
      "date_of_birth": "2010-04-12",
      "photo": "https://host/userImages/….jpg",
      "photo_filename": "….jpg",
      "subclassID": 21,
      "subclass_name": "A",
      "class_name": "Form 2",
      "class_label": "Form 2 - A",
      "enrollmentID": 4401,
      "enrollment_status": "Active",
      "can_enter_result": true,
      "has_health_condition": false,
      "is_disabled": false,
      "has_epilepsy": false,
      "has_allergies": false
    }
  ]
}
```

| Field | UI |
|---|---|
| `examination_number` / `admission_number` | Index / admission column |
| `photo` | Avatar (full URL) |
| `can_enter_result` | Active badge; grey row when `false` |
| `enrollment_status` | Active / Suspended / … |
| `has_health_condition` | Show warning icon when `true` |
| `active_enrollment_count` | “Active: N” vs `total_students` |

**422** `error_code: "no_active_enrollments"` — no Active enrollments for header year (same warning as web).

**403** — subject not taught by this teacher.

**422** `subject_required` — forgot to pick a subject.

---

## 3. UI mapping

| Web | API |
|---|---|
| Subject card → Students | `GET /subject-students/subjects` then list |
| Table of students | `GET /subject-students?class_subjectID=` |
| Active / inactive row | `can_enter_result` |
| Health alert icon | `has_health_condition` |
| Exam / admission no | `examination_number`, `admission_number` |

This endpoint is **read-only** (view list). Results / attendance / election use their own APIs.

---

## 4. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

curl -s -H "Authorization: Bearer $TOKEN" "$BASE/subject-students/subjects"

CS=1573
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subject-students?class_subjectID=$CS"
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subjects/$CS/students"
```

Related: `docs/TEACHER_MOBILE_API.md` · Notes: `docs/TEACHER_SUBJECT_NOTES_API.md` · Home Package: `docs/TEACHER_HOME_PACKAGE_API.md`.
