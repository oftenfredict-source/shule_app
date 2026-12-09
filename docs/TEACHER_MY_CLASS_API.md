# Teacher My Class — Mobile API

Web UI: `/AdmitedClasses` → **Manage** → Class Management widgets  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Mirrors class-teacher and coordinator “My Class” management. Use the clean JSON hubs below — do not rely on HTML page bridges for the list or manage menu.

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `application/json` or `multipart/form-data` (imports / signature) |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow

```text
1. GET /my-class
      → assigned streams (class teacher)
2. Tap Manage on a class
3. GET /my-class/manage/{subclassID}
      → Class Management menu (same widgets as website)
4. Call the endpoint(s) for the chosen action
```

Coordinator (multi-stream main class):

```text
1. GET /my-class?coordinator=true
2. GET /my-class/manage?classID={classID}&coordinator=true
```

---

## 2. List classes

`GET /my-class`

Optional: `?coordinator=true`

### Class teacher `200`

```json
{
  "success": true,
  "view": "class_teacher",
  "academic_year_label": "2026",
  "count": 1,
  "classes": [
    {
      "role": "class_teacher",
      "subclassID": 42,
      "subclass_name": "FORM ONE A",
      "classID": 7,
      "class_name": "FORM ONE",
      "display_name": "FORM ONE FORM ONE A",
      "student_count": 35,
      "subject_count": 8,
      "subjects": [],
      "manage_endpoint": "GET /my-class/manage/42"
    }
  ],
  "next_step": "GET /my-class/manage/{subclassID}"
}
```

### Coordinator `200`

```json
{
  "success": true,
  "view": "coordinator",
  "classes": [
    {
      "role": "coordinator",
      "classID": 7,
      "class_name": "FORM ONE",
      "display_name": "FORM ONE (Coordinator)",
      "student_count": 90,
      "subclasses_count": 3,
      "subclasses": [{ "subclassID": 42, "subclass_name": "FORM ONE A" }],
      "manage_endpoint": "GET /my-class/manage?classID=7&coordinator=true"
    }
  ]
}
```

---

## 3. Manage menu (Class Management)

`GET /my-class/manage/{subclassID}`  
`GET /my-class/manage?classID={classID}&coordinator=true`

Returns the same widgets as the website:

| Widget | Class teacher | Coordinator |
|---|---|---|
| Quick Registration | yes | no |
| Quick Template | yes | no |
| Quick Import | yes | no |
| Enroll Student | yes — **`docs/TEACHER_MY_CLASS_ENROLL_API.md`** | no |
| View Students | yes | yes |
| View Parents | yes | yes |
| View Results | yes | yes |
| System Attendance | yes | yes |
| Fingerprint Attendance | yes | yes |
| Send Attendance SMS | yes | yes |
| Subject Management | yes | yes |
| Teacher Signature | yes | yes |

### Example `200` (class teacher)

```json
{
  "success": true,
  "role": "class_teacher",
  "title": "Class Management (FORM ONE FORM ONE A)",
  "class": {
    "subclassID": 42,
    "classID": 7,
    "class_name": "FORM ONE",
    "subclass_name": "FORM ONE A",
    "display_name": "FORM ONE FORM ONE A"
  },
  "actions": [
    {
      "key": "quick_registration",
      "label": "Quick Registration",
      "available": true,
      "endpoints": { "register": "POST /my-class/quick-register" }
    },
    {
      "key": "view_students",
      "label": "View Students",
      "endpoints": { "list": "GET /my-class/students/42" }
    }
  ],
  "signature": {
    "has_signature": false,
    "upload": "POST /signature",
    "delete": "POST /signature/delete"
  }
}
```

Build the Manage screen from `actions[]` (`label`, `description`, `available`, `endpoints`).

---

## 4. Action endpoints

All paths relative to `/api/v1/teacher`. Same web controllers as the portal.

### 4.1 Quick Registration / Template / Import / Enroll

| Action | Method | Path | Notes |
|---|---|---|---|
| Quick Registration | `POST` | `/my-class/quick-register` | JSON/form; include `subclassID` |
| Quick Template | `GET` | `/my-class/quick-template?subclass_id=` | Excel file download |
| Quick Import | `POST` | `/my-class/quick-import` | multipart `file` + `subclass_id` |
| Enroll hub | `GET` | `/my-class/enroll/hub?subclassID=` | tabs Enroll / Enrolled |
| Enroll candidates | `GET` | `/my-class/enroll/candidates?subclassID=` | `unenrolled_only=1` default |
| Enroll | `POST` | `/my-class/enroll` | `{ subclassID, studentIDs: [] }` |
| Enrolled list | `GET` | `/my-class/enroll/enrolled?subclassID=` | |
| Remove enrollment | `POST` | `/my-class/enroll/remove` | `{ enrollmentIDs: [] }` |

Full hand-off: **`docs/TEACHER_MY_CLASS_ENROLL_API.md`**.

Class-teacher only (website hides these for coordinator).

### 4.2 View Students (Class Students)

Web modal: Class Management → **View Students** / **Class Students**  
(`GET get_subclass_students/{subclassID}` with Active / Other Enrollments tabs)

| Method | Path | Notes |
|---|---|---|
| `GET` | `/my-class/students/hub?subclassID=` | Tabs + stats + endpoints |
| `GET` | `/my-class/students?subclassID=&enrollment_status=all` | Full list (same as web load) |
| `GET` | `/my-class/students?subclassID=&tab=active` | Active Enrolled tab |
| `GET` | `/my-class/students?subclassID=&tab=other` | Other Enrollments tab |
| `GET` | `/my-class/students/{subclassID}` | Compat alias for list |
| `GET` | `/my-class/students/detail/{studentID}` | View Student Details (Particulars + Academic tabs/widgets) |
| `GET` | `/my-class/students/detail/{id}/academic` | Academic Details hub (year picker + widgets) |
| `GET` | `/my-class/students/detail/{id}/academic/*` | Class / Results / Attendance / Payments / Debts widgets |
| `GET` | `/my-class/students/edit/{studentID}` | Full Edit form (all website fields + `form_sections`, parents, sponsors) |
| `POST` | `/my-class/students/update` | Save all fields (multipart if photo) |
| `DELETE` | `/my-class/students/{studentID}` | Delete student |
| `POST` | `/my-class/students/fingerprint` | Send to fingerprint device (`student_id`) |
| `GET` | `/my-class/students/export/pdf?subclassID=` | PDF download (Active class list) |
| `GET` | `/my-class/students/export/excel?subclassID=` | Excel download |

Edit + export details: **`docs/TEACHER_MY_CLASS_STUDENTS_API.md`**.

Coordinator: add `classID=` + `coordinator=true` (optional `subclassFilter=`, `genderFilter=`).

**Hub `200`**

```json
{
  "success": true,
  "title": "Class Students",
  "class": { "subclassID": 202, "display_name": "FORM ONE FORM ONE A" },
  "statistics": { "total_students": 6, "male_count": 3, "female_count": 3, "health_issues_count": 0 },
  "tabs": {
    "active": { "label": "Active Enrolled", "count": 6, "endpoint": "GET /my-class/students?subclassID=202&enrollment_status=Active&tab=active" },
    "other": { "label": "Other Enrollments", "count": 0, "endpoint": "GET /my-class/students?subclassID=202&enrollment_status=all&tab=other" }
  }
}
```

**List row** includes: `studentID`, names, `admission_number`, `gender`, `subclass_display`, `parent_name`, `photo_url`, `enrollment_status`, health flags, fingerprint fields, and `actions`.

Full hand-off detail: keep using this section; Class Students is part of My Class Manage.

### 4.3 View Parents / Parents/Guardians

Full contract: **`docs/TEACHER_MY_CLASS_PARENTS_API.md`**

Parents of **Active enrolled** students (enrollment-first).

| Method | Path |
|---|---|
| `GET` | `/my-class/parents/hub?subclassID=` |
| `GET` | `/my-class/parents?subclassID=` |
| `GET` | `/my-class/parents?classID=&coordinator=true` |
| `GET` | `/my-class/parents/detail/{parentID}` |
| `GET` | `/my-class/parents/edit/{parentID}` |
| `POST` | `/my-class/parents/update` |
| `DELETE` | `/my-class/parents/{parentID}` |
| `GET` | `/my-class/parents/export/pdf?subclassID=` |

### 4.4 View Results

Same screen as website:

`http://{HOST}/manageResults?payload={base64}`

Mobile:

| Method | Path |
|---|---|
| `GET` | `/my-class/results?payload={base64}` |
| `GET` | `/my-class/results?subclassID=` (opens stream; then pick exam) |
| `GET` | `/my-class/results?classID=&coordinator=true` |

`payload` is **base64** of a query string (exact website format), e.g.:

```text
term=&year=2026&type=exam&status=Active&class=97&subclass=202&subclassID=202&examID=165&grade=&gender=&week=all&subjectID=&rank_by=average&result_format=both
```

→

```text
GET /api/v1/teacher/my-class/results?payload=dGVybT0meWVhcj0yMDI2JnR5cGU9ZXhhbSZzdGF0dXM9QWN0aXZlJmNsYXNzPTk3JnN1YmNsYXNzPTIwMiZzdWJjbGFzc0lEPTIwMiZleGFtSUQ9MTY1JmdyYWRlPSZnZW5kZXI9JndlZWs9YWxsJnN1YmplY3RJRD0mcmFua19ieT1hdmVyYWdlJnJlc3VsdF9mb3JtYXQ9Ym90aA==
```

Plain query params also work (no base64):

```text
GET /my-class/results?class=97&subclass=202&subclassID=202&examID=165&type=exam&status=Active&week=all&rank_by=average&result_format=both&year=2026
```

From Manage, website only sends `payload=base64(subclassID=202)`. Response includes `available_exams` — pick `examID` and call again with full filters/`payload`.

**200** includes: `filters`, `available_exams`, `students`, `results` (keyed by `studentID`, same shape as web `resultsData`), `payload`, `web_path`.

### 4.5 System Attendance (manual)

Class teacher:

| Method | Path |
|---|---|
| `GET` | `/my-class/attendance/overview?subclassID=` |
| `GET` | `/my-class/attendance?subclassID=` |
| `POST` | `/my-class/attendance` |
| `POST` | `/my-class/attendance/update` |
| `DELETE` | `/my-class/attendance/{attendanceID}` |

Coordinator: `GET /my-class/attendance/manage?classID=&coordinator=true`

> Not the teacher GPS punch screen (`GET /system-attendance`). That is staff check-in/out.

### 4.6 Fingerprint Attendance

| Method | Path |
|---|---|
| `GET` | `/my-class/fingerprint/saved` |
| `GET` | `/my-class/fingerprint/report` |
| `GET` | `/my-class/fingerprint/report-pdf` |

Pass the same class/subclass filters the website modal uses.

### 4.7 Send Attendance SMS

Full contract: **`docs/TEACHER_MY_CLASS_ATTENDANCE_SMS_API.md`**

Requires Super Admin **Attendance SMS Schedule** ≠ `none`. Otherwise hub/recipients return 403 *This feature is not allowed in your school.*

| Method | Path |
|---|---|
| `GET` | `/my-class/attendance-sms/hub` |
| `GET` | `/my-class/attendance-sms/schedule-info` |
| `GET` | `/my-class/attendance-sms/recipients` |
| `POST` | `/my-class/attendance-sms/send` |

### 4.8 Subject Management

| Method | Path |
|---|---|
| `GET` | `/my-class/subjects/{subclassID}` |
| `GET` | `/my-class/subjects/electors/{classSubjectID}` |
| `POST` | `/my-class/subjects/election` |
| `POST` | `/my-class/subjects/deselect` |

### 4.9 Teacher Signature

| Method | Path | Body |
|---|---|---|
| `POST` | `/signature` | multipart `signature` (jpg/png/gif/webp/svg ≤5MB) |
| `POST` | `/signature/delete` | — |

Hub includes `signature.has_signature` / `signature_url`.

---

## 5. Errors

| Status | When |
|---|---|
| `401` | Missing / invalid teacher token |
| `403` | Class/stream not assigned to this teacher |
| `422` | Missing `subclassID` / `classID`, or coordinator class is not multi-stream |

---

## 6. cURL

```bash
# List
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Manage menu
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/manage/42" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Students
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/students/42" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
