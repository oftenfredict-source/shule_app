# Parent Student Results — Mobile API

Web UI: `http://{HOST}/parentResults`  
Mobile base: `{HOST}/api/v1/parent`  
Auth: `Authorization: Bearer {token}` (parent only)

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |

Never send `parentID` / `schoolID`.

---

## 1. Flow

```text
Option A — Quick open (recommended):
  1. GET /results/hub
        → show children + result_cards[]
  2. Tap a card → call card.open_path:
     GET /results?student=8606&exam=165&type=exam&term=first_term&year=2026&academic_yearID=26

Option B — Step-by-step picker (same as website):
  1. GET /results/hub                         → pick child (studentID)
  2. GET /academic-years?student={studentID}  → pick academic_yearID
  3. Pick term: first_term | second_term
  4. GET /exams?term={term}&academic_yearID={academic_yearID}  → pick examID
  5. GET /results?student={studentID}&exam={examID}&type=exam&term={term}&academic_yearID={academic_yearID}
```

For a **Term Report** instead of a single exam:  
`GET /results?student={studentID}&type=report&term={term}&academic_yearID={academic_yearID}`

---

## 2. Results Hub

`GET /results/hub`  
Optional query: `?student={studentID}`

**200**

```json
{
  "success": true,
  "message": "Student results hub ready",
  "data": {
    "title": "Student Results",
    "web_path": "/parentResults",
    "students": [
      {
        "studentID": 8606,
        "first_name": "Christina",
        "last_name": "Okello",
        "admission_number": "ADM261201130816002",
        "class": "FORM ONE",
        "subclass": "FORM ONE A"
      }
    ],
    "selected_studentID": 8606,
    "academic_years": [
      { "academic_yearID": 26, "label": "2026", "calendar_year": 2026, "is_selected": true }
    ],
    "terms": ["first_term", "second_term"],
    "exams": [
      { "examID": 165, "exam_name": "Form One Midterm Demo 2026", "year": 2026, "term": "first_term", "academic_yearID": 26 }
    ],
    "result_cards": [
      {
        "studentID": 8606,
        "student_name": "Christina Okello",
        "examID": 165,
        "exam_name": "Form One Midterm Demo 2026",
        "term": "first_term",
        "year": 2026,
        "academic_yearID": 26,
        "subject_count": 9,
        "average_marks": 74.7,
        "open": {
          "student": 8606,
          "exam": 165,
          "type": "exam",
          "term": "first_term",
          "year": 2026,
          "academic_yearID": 26
        },
        "open_path": "/results?student=8606&exam=165&type=exam&term=first_term&year=2026&academic_yearID=26"
      }
    ]
  }
}
```

---

## 3. Picker helpers

### Academic years
`GET /academic-years?student={studentID}` → `data.options[]` (`academic_yearID`, `label`, `calendar_year`, `is_selected`).

### Published exams
`GET /exams?term=first_term&academic_yearID=26` → `exams[]` (`examID`, `exam_name`, `academic_yearID`, `year`).

---

## 4. Result Sheet

`GET /results`

| Query | Required | Values |
|---|---|---|
| `student` (or `studentID`) | yes | `studentID` |
| `academic_yearID` | recommended | From hub / academic-years |
| `year` | if no `academic_yearID` | e.g. `2026` |
| `term` | yes | `first_term` \| `second_term` |
| `type` | defaults to `exam` if `exam` sent | `exam` \| `report` |
| `exam` (or `examID`) | when `type=exam` | `examID` |

**200**

```json
{
  "success": true,
  "message": "Results retrieved successfully",
  "data": {
    "has_results": true,
    "colour_key": [
      { "key": "pass", "label": "Pass", "color": "#198754" },
      { "key": "fail", "label": "Fail", "color": "#dc3545" },
      { "key": "incomplete", "label": "Incomplete", "color": "#ffc107" }
    ],
    "results": [
      {
        "exam": {
          "examID": 165,
          "exam_name": "Form One Midterm Demo 2026",
          "year": 2026
        },
        "student": {
          "studentID": 8606,
          "first_name": "Christina",
          "last_name": "Okello",
          "admission_number": "ADM261201130816002",
          "class": "FORM ONE",
          "subclass": "FORM ONE A"
        },
        "summary": {
          "student_name": "Christina Okello",
          "subject_count": 9,
          "total_marks": 672,
          "average": 75,
          "average_marks": 74.7,
          "total_points": 9,
          "exam_division": "I.9",
          "total_division": "I.9",
          "position": 1,
          "total_students": 1,
          "pdf_endpoint": "GET /results/pdf?student=8606&exam=165&type=exam&term=first_term&year=2026"
        },
        "subjects": [
          {
            "resultID": 271871,
            "subject_name": "Mathematics",
            "marks": "84.00",
            "marks_display": 84,
            "grade": "A",
            "remark": "Excellent",
            "status_key": "pass"
          }
        ]
      }
    ]
  }
}
```

### Save results (PDF)

`GET /results/pdf?student=8606&exam=165&type=exam&term=first_term&year=2026`

Returns `application/pdf` (same PDF as website *"Click here to save the results (PDF)"*). Use `summary.pdf_endpoint` directly.

Only results released by the school (`parent_status=enabled` and `status` in `allowed|approved`) are returned.

---

## 5. cURL

```bash
# Hub
curl -s "http://192.168.100.113:5000/api/v1/parent/results/hub" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Exam sheet
curl -s "http://192.168.100.113:5000/api/v1/parent/results?student=8606&exam=165&type=exam&term=first_term&academic_yearID=26" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
