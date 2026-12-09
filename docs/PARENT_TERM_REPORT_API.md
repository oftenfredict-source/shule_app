# Parent Term Report — Mobile API

Web UI: `http://{HOST}/parentReport`  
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
1. GET /reports/hub
      → students[] + published report_cards[] (each with open_path & pdf_path)

2. Open a term report:
   GET /reports?student=8606&term=first_term&year=2026
      → colour_key, summary (student_name, total_marks, average, exam_division, position, pdf_endpoint), subjects[]

3. Save / Download PDF:
   GET /reports/pdf?student=8606&type=report&term=first_term&year=2026
```

---

## 2. Hub

`GET /reports/hub`

**200**

```json
{
  "success": true,
  "message": "Term reports hub ready",
  "data": {
    "title": "Term Report",
    "web_path": "/parentReport",
    "students": [
      { "studentID": 8606, "student_name": "Christina Okello", "class": "FORM ONE", "subclass": "FORM ONE A" }
    ],
    "terms": ["first_term", "second_term"],
    "report_cards": [
      {
        "studentID": 8606,
        "student_name": "Christina Okello",
        "class_name": "FORM ONE",
        "term": "first_term",
        "term_label": "First term",
        "year": 2026,
        "open_path": "/reports?student=8606&term=first_term&year=2026",
        "pdf_path": "/reports/pdf?student=8606&term=first_term&year=2026&type=report"
      }
    ]
  }
}
```

---

## 3. Term Report Sheet

`GET /reports?student={studentID}&term=first_term&year=2026`

**200**

```json
{
  "success": true,
  "message": "Term report retrieved successfully",
  "data": {
    "title": "Term Report",
    "term": "first_term",
    "term_label": "First term",
    "year": 2026,
    "school_closing_date": "2026-06-26",
    "school_opening_date": "2026-07-13",
    "colour_key": [
      { "key": "pass", "label": "Pass", "color": "#198754" },
      { "key": "fail", "label": "Fail", "color": "#dc3545" },
      { "key": "incomplete", "label": "Incomplete", "color": "#ffc107" }
    ],
    "summary": {
      "student_name": "Christina Okello",
      "subject_count": 9,
      "total_marks": 672,
      "average": 75,
      "average_marks": 74.7,
      "total_points": 9,
      "exam_division": "I.9",
      "position": 1,
      "total_students": 1,
      "pdf_endpoint": "GET /reports/pdf?student=8606&type=report&term=first_term&year=2026"
    },
    "subjects": [
      {
        "subjectID": 247,
        "subject_name": "Mathematics",
        "marks": 84,
        "marks_display": 84,
        "grade": "A",
        "remark": "Excellent",
        "status_key": "pass"
      }
    ]
  }
}
```

---

## 4. Save / Download PDF

`GET /reports/pdf?student=8606&type=report&term=first_term&year=2026` → `application/pdf`.

---

## 5. cURL

```bash
# Hub
curl -s "http://192.168.100.113:5000/api/v1/parent/reports/hub" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Term report
curl -s "http://192.168.100.113:5000/api/v1/parent/reports?student=8606&term=first_term&year=2026" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# PDF
curl -L -o term_report.pdf \
  "http://192.168.100.113:5000/api/v1/parent/reports/pdf?student=8606&type=report&term=first_term&year=2026" \
  -H "Authorization: Bearer TOKEN"
```
