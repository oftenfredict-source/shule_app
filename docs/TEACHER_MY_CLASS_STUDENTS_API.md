# Teacher Class Students — Mobile API

Web UI: `/AdmitedClasses` → **Manage** → **View Students** (Class Students modal)  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same data as `GET get_subclass_students/{subclassID}` (header academic-year enrollments, Active vs Other tabs, stats, view/edit/delete/fingerprint).

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `multipart/form-data` for update with photo |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow

```text
1. GET /my-class                          → pick class
2. GET /my-class/manage/{subclassID}      → tap View Students
3. GET /my-class/students/hub?subclassID= → stats + tabs
4. GET /my-class/students?subclassID=&tab=active
5. Optional: detail / edit / delete / fingerprint / export
```

Coordinator:

```text
GET /my-class/students/hub?classID={id}&coordinator=true
GET /my-class/students?classID={id}&coordinator=true&enrollment_status=all
```

---

## 2. Hub

`GET /my-class/students/hub?subclassID=202`

**200** — `statistics`, `tabs.active|other`, `endpoints`, `students_preview` (first 5 active).

---

## 3. List

`GET /my-class/students?subclassID=202&enrollment_status=all`  
Alias: `GET /my-class/students/202`

| Query | Notes |
|---|---|
| `subclassID` | Class-teacher stream (required unless coordinator) |
| `classID` + `coordinator=true` | Coordinator all streams |
| `enrollment_status` | `Active` (default for stats) · `all` (web default load) · Transferred/Completed/Dropped/Cancelled |
| `tab` | `active` · `other` (filters returned list) |
| `gender` / `genderFilter` | `Male` · `Female` |
| `subclassFilter` | Coordinator only — one stream |

**200**

```json
{
  "success": true,
  "title": "Class Students",
  "class": {
    "subclassID": 202,
    "classID": 97,
    "class_name": "FORM ONE",
    "subclass_name": "FORM ONE A",
    "display_name": "FORM ONE FORM ONE A"
  },
  "tab": "active",
  "statistics": {
    "total_students": 6,
    "male_count": 3,
    "female_count": 3,
    "health_issues_count": 0
  },
  "counts": { "active": 6, "other": 0, "total_returned": 6 },
  "students": [
    {
      "studentID": 758553781,
      "admission_number": "…",
      "full_name": "…",
      "gender": "Female",
      "subclass_display": "FORM ONE - FORM ONE A",
      "parent_name": "…",
      "photo_url": "https://…",
      "enrollment_status": "Active",
      "has_health_issues": false,
      "fingerprint_id": null,
      "actions": {
        "detail": "GET /my-class/students/detail/758553781",
        "edit": "GET /my-class/students/edit/758553781",
        "delete": "DELETE /my-class/students/758553781",
        "fingerprint": "POST /my-class/students/fingerprint"
      }
    }
  ]
}
```

Stats always reflect **Active** enrollments (same as the website modal cards).

---

## 4. View Student Details / edit / update / delete

Web modal: **View Student Details** (`viewStudentModal`) — tabs **Student Particulars** + **Academic Details**.

| Action | Method | Path |
|---|---|---|
| View details (full) | `GET` | `/my-class/students/detail/{studentID}` |
| Edit form (all fields) | `GET` | `/my-class/students/edit/{studentID}` |
| Save | `POST` | `/my-class/students/update` |
| Delete | `DELETE` | `/my-class/students/{studentID}` |

### 4.0 View Student Details

`GET /my-class/students/detail/{studentID}`

Same content as the website eye icon → Student Details modal.

**200** includes:

| Block | Use |
|---|---|
| `tabs` | Particulars / Academic |
| `student` | All particulars (identity, enrollment, health flags, parent, emergency, registration, sponsor, fingerprint, photo) |
| `health` | Alert summary (`has_alert`, `conditions[]`, good/alert label) — same badges as web |
| `sections` | Suggested UI sections / field order |
| `academic` | Academic Details hub payload (years + widgets) — same as §4.0a |
| `actions` | edit / update / delete / fingerprint |

**Particulars fields (in `student`)**  
`full_name`, `admission_number`, `photo_url`, `status`, `gender`, `date_of_birth`, `admission_date`, `class`, `address`, health flags + details, `parent{full_name,phone,email,occupation,relationship}`, emergency contacts, registering officer + declaration date, birth cert / religion / nationality / immunization, enrollment status/year, sponsor, fingerprint.

### 4.0a Academic Details

Web tab: **Academic Details** (`academic-pane`) — year selector then expandable widgets  
Class / Results / Attendance / Payments / Debts (Madeni).

```text
GET /my-class/students/detail/{studentID}/academic
GET /my-class/students/detail/{studentID}/academic?academic_year_id=26
```

**200**

```json
{
  "success": true,
  "title": "Academic Details",
  "studentID": 758553780,
  "student_name": "Daniel Ngugi",
  "academic": {
    "years": [
      {
        "academic_yearID": 26,
        "year": 2026,
        "year_name": "2026",
        "status": "Active",
        "is_active": true
      }
    ],
    "selected_academic_year_id": 26,
    "widgets": [
      { "key": "class", "label": "Class", "endpoint": "GET …/academic/class?academic_year_id={id}" },
      { "key": "results", "label": "Results", "steps": ["terms", "exams", "exam-results / term-report"] },
      { "key": "attendance", "label": "Attendance" },
      { "key": "payments", "label": "Payments" },
      { "key": "debits", "label": "Debts (Madeni)" }
    ]
  }
}
```

**Flow (same as website)**

1. Show year picker from `academic.years` (`is_active` preselected).
2. After year selected, enable widgets. Pass `academic_year_id` (alias `academic_yearID`).
3. `year_status` (`Active` / `Closed`) is optional — server fills it from the year row if omitted.
4. Open one widget at a time.

| Widget | Method | Path | Notes |
|---|---|---|---|
| Years | `GET` | `/academic/years` | Same list as hub |
| Class | `GET` | `/academic/class?academic_year_id=` | Enrollment-first class (works when `students.subclassID` is null) |
| Streams | `GET` | `/academic/subclasses?academic_year_id=&class_id=` | After tapping a class |
| Terms | `GET` | `/academic/terms?academic_year_id=` | Results step 1 |
| Exams | `GET` | `/academic/exams?academic_year_id=&term=` | `term` = `first_term` \| `second_term` \| `third_term` (`term_id` alias OK) |
| Exam results | `GET` | `/academic/exam-results?academic_year_id=&exam_id=&term=` | Subject marks + position |
| Term report | `GET` | `/academic/term-report?academic_year_id=&term=` | Averaged term report |
| Attendance | `GET` | `/academic/attendance?academic_year_id=` | Optional `from_date`, `to_date`, `month` |
| Payments | `GET` | `/academic/payments?academic_year_id=` | Fee payments for year |
| Debts | `GET` | `/academic/debts?academic_year_id=` | Cumulative debts + `total_debt` |

Also: `…/results-pdf`, `…/attendance-pdf`, `…/attendance-excel`.  
`student_id` is taken from the path automatically.

**Class response (enrollment-first)**

```json
{
  "success": true,
  "title": "Class",
  "widget": "class",
  "count": 1,
  "classes": [
    {
      "class_id": 97,
      "class_name": "FORM ONE",
      "subclasses_endpoint": "GET /my-class/students/detail/758553780/academic/subclasses?academic_year_id=26&class_id=97"
    }
  ]
}
```

**Results chain**

```text
terms → exams?term=first_term → exam-results?exam_id=165
                              ↘ term-report?term=first_term
```

Each terms/exams row includes the next `*_endpoint` for the app.

### 4.1 Edit form — all Class Management fields

`GET /my-class/students/edit/{studentID}`

Returns the same fields as the website Edit Student modal, plus dropdowns and a render schema.

**200**

```json
{
  "success": true,
  "title": "Edit Student",
  "student": {
    "studentID": 758553780,
    "first_name": "Daniel",
    "middle_name": null,
    "last_name": "Ngugi",
    "gender": "Male",
    "admission_number": "…",
    "date_of_birth": "2014-01-01",
    "admission_date": "2026-01-15",
    "status": "Active",
    "parentID": 12,
    "address": "…",
    "photo_url": "https://…",
    "birth_certificate_number": null,
    "religion": null,
    "nationality": null,
    "general_health_condition": null,
    "has_disability": false,
    "disability_details": null,
    "has_chronic_illness": false,
    "chronic_illness_details": null,
    "is_disabled": false,
    "has_epilepsy": false,
    "has_allergies": false,
    "allergies_details": null,
    "immunization_details": null,
    "emergency_contact_name": null,
    "emergency_contact_relationship": null,
    "emergency_contact_phone": null,
    "declaration_date": null,
    "registering_officer_name": null,
    "registering_officer_title": null,
    "sponsor_id": null,
    "sponsorship_percentage": null
  },
  "parents": [{ "parentID": 12, "label": "Jane Doe (2557…)", "phone": "2557…" }],
  "sponsors": [{ "sponsor_id": 1, "sponsor_name": "…" }],
  "form_sections": [
    { "key": "basic", "label": "Basic information", "fields": [/* … */] },
    { "key": "identity", "label": "Identity", "fields": [/* … */] },
    { "key": "health_flags", "label": "Health flags", "fields": [/* checkboxes */] },
    { "key": "health_details", "label": "Health details", "fields": [/* … */] },
    { "key": "emergency", "label": "Emergency contact", "fields": [/* … */] },
    { "key": "official", "label": "Official / sponsorship", "fields": [/* photo + sponsor */] }
  ],
  "update": {
    "method": "POST",
    "endpoint": "/my-class/students/update",
    "required": ["studentID", "first_name", "last_name", "gender", "admission_number"]
  }
}
```

Build the Edit screen from `form_sections` (do not hard-code a short field list). Use `parents` / `sponsors` for selects.

### 4.2 Save update

`POST /my-class/students/update`

- Prefer `multipart/form-data` when uploading `photo` (jpg/jpeg/png ≤10MB).
- Send **all** editable fields from the form (same names as `student` / `form_sections`).
- Checkboxes: `has_disability`, `has_chronic_illness`, `is_disabled`, `has_epilepsy`, `has_allergies` as `"1"` or `"0"` (JSON `true`/`false` also accepted).

---

## 5. Fingerprint

`POST /my-class/students/fingerprint`

```json
{ "student_id": 758553781 }
```

Same as website `send_student_to_fingerprint`. If the student already has a fingerprint ID, the server responds accordingly.

---

## 6. Export PDF / Excel

Same actions as Class Students modal **Export PDF** / **Export Excel** (Active enrolled for the class/stream).

| Method | Path | Response |
|---|---|---|
| `GET` | `/my-class/students/export/pdf?subclassID=202` | `application/pdf` file download |
| `GET` | `/my-class/students/export/excel?subclassID=202` | CSV download (`text/csv`, same server export as admin students Excel) |

Coordinator: `?classID=&coordinator=true` (optional `subclassFilter=`, `gender=`).  
Optional: `status=Active` (default), `gender=Male|Female`, `health=good|bad`.

```bash
curl -L -o students.pdf \
  "http://192.168.100.113:5000/api/v1/teacher/my-class/students/export/pdf?subclassID=202" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/pdf"

curl -L -o students.xlsx \
  "http://192.168.100.113:5000/api/v1/teacher/my-class/students/export/excel?subclassID=202" \
  -H "Authorization: Bearer TOKEN"
```

---

## 7. Errors

| Status | `error_code` | When |
|---|---|---|
| `401` | — | Bad token |
| `403` | `forbidden_subclass` / `forbidden_class` | Not assigned |
| `422` | `subclass_required` / `class_required` | Missing scope |
| `200` + empty | `no_enrollments` | Year has no enrollments |

---

## 8. cURL

```bash
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/students/hub?subclassID=202" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/students?subclassID=202&enrollment_status=all&tab=active" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
