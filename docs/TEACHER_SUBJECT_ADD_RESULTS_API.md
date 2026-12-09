# Teacher Add Results (My Subjects) — Mobile API

Web UI: `/teacherSubjects` → **select subject** → **Add Result**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Subject-first entry (same as the subject card modal).  

**Edit Result** (load existing marks first): **`docs/TEACHER_SUBJECT_EDIT_RESULTS_API.md`**.  
**View Results** (read-only, includes closed entry): **`docs/TEACHER_SUBJECT_VIEW_RESULTS_API.md`**.  
Bulk Exams menu (year → exam → class → subject) is separate: **`docs/TEACHER_EXAM_API.md`** → `GET /add-results`.

Gate: school `result_button_status` / `capabilities.can_add_results`. Hide Add Result when `can_add_results === false`.

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `application/json` (or form fields for save) |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow — select subject first

```text
1. GET /subject-results/subjects
      → picker (only if can_add_results)
2. Teacher selects class_subjectID
3. GET /subject-results/hub?class_subjectID={id}
      → duo papers (if any) + examinations with enter_result
4. If is_duo: pick componentID from my_papers
5. GET /subject-students?class_subjectID={id}
      → students (only can_enter_result for marks)
6. User picks exam_id from hub.examinations
7. Optional: GET /subjects/{id}/results/{examID}  (existing marks / edit)
8. Optional: exam attendance lock for Absent students
9. POST /subject-results/save
```

Without `class_subjectID` on hub → **422** `subject_required`.

---

## 2. Endpoints

All paths relative to `/api/v1/teacher`.

### 2.1 Select subject (picker)

`GET /subject-results/subjects`

**200**

```json
{
  "success": true,
  "can_add_results": true,
  "result_button_status": true,
  "message": "Select a subject to add results",
  "subjects": [
    {
      "class_subjectID": 1573,
      "subjectID": 247,
      "subject_name": "Biology",
      "subject_code": "BIO",
      "class_label": "Form 2 - A",
      "classID": 9,
      "subclassID": 21,
      "is_duo_subject": false,
      "my_papers": [],
      "can_add_results": true
    }
  ]
}
```

If `can_add_results` is false at the root, hide Add Result for the whole school (same as web).

Duo: `my_papers[]` may already list assigned papers (`componentID`, `max_marks`).

---

### 2.2 Subject hub (papers + exams)

`GET /subject-results/hub?class_subjectID={id}`  
Alias: `GET /subjects/{classSubjectID}/results-hub`

**200**

```json
{
  "success": true,
  "can_add_results": true,
  "class_subjectID": 1573,
  "subject_name": "Biology",
  "is_duo": false,
  "my_papers": [],
  "all_papers": [],
  "examinations": [
    {
      "exam_id": 45,
      "exam_name": "Midterm",
      "year": 2026,
      "year_label": "2026",
      "enter_result": true,
      "exam_category": "school_exam",
      "term": "first_term",
      "is_term_closed": false,
      "start_date": "2026-03-01",
      "end_date": "2026-03-10"
    }
  ],
  "next_steps": {
    "students": "GET /subject-students?class_subjectID=1573",
    "existing_marks": "GET /subjects/1573/results/{examID}",
    "save": "POST /subject-results/save"
  }
}
```

| Field | UI |
|---|---|
| `is_duo` / `my_papers` | Paper picker before exam (web DUO flow) |
| `examinations` | Only exams with **entry open** (`enter_result`) |
| `is_term_closed` | Disable if true |

For **View Results** (closed exams too):  
`GET /subjects/{classSubjectID}/examinations?for_view=1`

---

### 2.3 Students for the form

`GET /subject-students?class_subjectID={id}`  

See **`docs/TEACHER_SUBJECT_STUDENTS_API.md`**.

Only show mark inputs when `can_enter_result === true`. Grey out inactive enrollments.

---

### 2.4 Load existing marks (Edit)

`GET /subjects/{classSubjectID}/results/{examID}`

Optional query: `componentID` for duo.  
Also: `GET /subjects/{classSubjectID}/results/{examID}/template` (Excel), `.../pdf`.

---

### 2.5 Duo papers (standalone)

`GET /subjects/{classSubjectID}/papers`

Same data as hub `my_papers` / `all_papers`.

---

### 2.6 Save (same as website `/save_subject_results`)

`POST /subject-results/save`

Preferred for My Subjects (supports `componentID`, `test_week`, stringified `results`).

```json
{
  "class_subjectID": 1573,
  "examID": 45,
  "componentID": null,
  "test_week": null,
  "all_subclasses": 0,
  "results": [
    { "studentID": 901, "marks": 72, "grade": "B", "remark": "" },
    { "studentID": 902, "marks": 45, "grade": "D", "remark": "" }
  ]
}
```

`results` may also be a **JSON string** (large classes).

| Field | Notes |
|---|---|
| `componentID` | Required for duo when teacher enters one paper |
| `test_week` | Weekly/monthly tests period label when exam needs it |
| Marks | Respect paper `max_marks` for duo; else typically 0–100 |

**200** success message.  
**409** results already exist for that week/test.  
**422** validation.  
**403/404** unauthorized / missing subject.

Alternate (Teaching API snake_case): `POST /results/save` with `class_subject_id`, `exam_id`, `results[].student_id` — see `docs/TEACHER_TEACHING_API.md`. Prefer **`/subject-results/save`** for this screen.

---

### 2.7 Excel helpers

| Action | Endpoint |
|---|---|
| Template | `GET /subjects/{classSubjectID}/results/{examID}/template` |
| Parse only | `POST /results/parse-excel` (multipart) |
| Upload/save | `POST /results/upload-excel` |

---

## 3. UI mapping

| Web | API |
|---|---|
| Add Result button | Show if `can_add_results` |
| Subject card | `GET /subject-results/subjects` |
| Open modal | `GET /subject-results/hub?class_subjectID=` |
| Duo paper select | `my_papers[].componentID` |
| Exam select | `examinations[].exam_id` |
| Student grid | `GET /subject-students` |
| Save | `POST /subject-results/save` |
| View Results | `examinations?for_view=1` + `GET .../results/{examID}` |

---

## 4. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

curl -s -H "Authorization: Bearer $TOKEN" "$BASE/subject-results/subjects"

CS=1573
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subject-results/hub?class_subjectID=$CS"

curl -s -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" \
  -d '{"class_subjectID":1573,"examID":45,"results":[{"studentID":901,"marks":72}]}' \
  "$BASE/subject-results/save"
```

Related: `docs/TEACHER_SUBJECT_EDIT_RESULTS_API.md` · `docs/TEACHER_SUBJECT_VIEW_RESULTS_API.md` · `docs/TEACHER_EXAM_API.md` (bulk Add Results) · `docs/TEACHER_SUBJECT_STUDENTS_API.md` · `docs/TEACHER_TEACHING_API.md` · `docs/TEACHER_MOBILE_API.md`.
